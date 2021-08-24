<?php
declare(strict_types=1);

namespace Paulina\Appointment\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AppointmentService;
use App\Models\AppointmentStatus;
use App\Models\Employee;
use Illuminate\Http\JsonResponse;
use Paulina\Appointment\Http\Requests\AppointmentRequest;
use Paulina\Appointment\Http\Requests\AppointmentTimeRequest;
use Paulina\Appointment\Http\Requests\PaymentStatusRequest;
use Paulina\Appointment\Http\Requests\ServiceStatusRequest;
use Paulina\Appointment\Http\Requests\SpecialistRequest;
use Paulina\Appointment\Repository\Contracts\IAppointmentRepository;
use Paulina\Appointment\Transformers\AppointmentServiceTransformer;
use Paulina\Appointment\Transformers\AppointmentTransformer;
use Paulina\Customer\Repository\Contracts\ICustomerRepository;

/**
 * Class AppointmentController
 * @package Paulina\Appointment\Http\Controllers
 * @author Abdul Wadood
 */
class AppointmentController extends Controller
{
    private IAppointmentRepository $repository;

    private ICustomerRepository $customerRepository;

    public function __construct(IAppointmentRepository $repository, ICustomerRepository $customerRepository)
    {
        $this->repository = $repository;
        $this->customerRepository = $customerRepository;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function agenda(): JsonResponse
    {
        $date = request()->validate(['agenda_date' => 'date_format:Y-m-d']);
        $services = $this->repository->listAppointments((int) session('client_id'), $date['agenda_date']);
        $services = fractal()->collection($services)->transformWith(new AppointmentServiceTransformer());
        return response()->json($services->toArray());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Paulina\Appointment\Http\Requests\AppointmentRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(AppointmentRequest $request): JsonResponse
    {
        $data = $request->all();
        $user = auth()->user();
        $customer = $this->customerRepository->find($data['customer_id']);
        $data['customer_name'] = $customer->name;
        $data['contact_number'] = $customer->contact_number;
        $data['user_id'] = $user->id;
        $data['client_id'] = session('client_id');
        foreach ($data['services'] as $key => $service) {
            $data['services'][$key]['client_id'] = $data['client_id'];
        }

        $appointment = $this->repository->create($data);
        $appointment = fractal()->item($appointment)->transformWith(new AppointmentTransformer())->toArray();

        return response()->json($appointment, 201);
    }

    /**
     * Changes payment status of the appointment service.
     *
     * @param \Paulina\Appointment\Http\Requests\PaymentStatusRequest $request
     * @param \App\Models\AppointmentService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function changePaymentStatus(PaymentStatusRequest $request, AppointmentService $service): JsonResponse
    {
        $this->repository->changePaymentStatus($service, $request->status, session('user_id'));
        return response()->json();
    }

    /**
     * Changes status of the appointment service.
     *
     * @param \Paulina\Appointment\Http\Requests\ServiceStatusRequest $request
     * @param \App\Models\AppointmentService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function changeServiceStatus(ServiceStatusRequest $request, AppointmentService $service): JsonResponse
    {
        $this->repository->changeServiceStatus($service->id, $request->status, $request->notes, session('user_id'));
        return response()->json();
    }

    /**
     * Changes employee of the appointment service.
     *
     * @param \Paulina\Appointment\Http\Requests\SpecialistRequest $request
     * @param \App\Models\AppointmentService $service
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function changeSpecialist(SpecialistRequest $request, AppointmentService $service): JsonResponse
    {
        $employee = Employee::findOrFail($request->employee_id);
        parent::isIllegalAttempt($employee);

        $this->repository->changeSpecialist(
            $service,
            $request->employee_id,
            $request->employee_preferred,
            session('user_id'),
        );
        return response()->json();
    }

    /**
     * Changes appointment time of the appointment service.
     *
     * @param \Paulina\Appointment\Http\Requests\AppointmentTimeRequest $request
     * @param \App\Models\AppointmentService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function changeAppointmentTime(AppointmentTimeRequest $request, AppointmentService $service): JsonResponse
    {
        $this->repository->changeTime($service, $request->start_time, $request->end_time, session('user_id'));
        return response()->json();
    }

    /**
     * provides with the data after applying all validations.
     * @return array
     */
    private function validatedData(): array
    {
        return [];
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Appointment $appointment
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Appointment $appointment): JsonResponse
    {
        return response()->json($appointment);
    }

    /**
     * @param \App\Models\Appointment $appointment
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Appointment $appointment): JsonResponse
    {
        $data = $this->validatedData();//TODO whether to keep this method or not.

        $this->repository->update($appointment, $data);

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\Appointment $appointment
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Appointment $appointment): JsonResponse
    {
        $this->repository->destroy($appointment->id);

        return response()->json([], 204);
    }
}
