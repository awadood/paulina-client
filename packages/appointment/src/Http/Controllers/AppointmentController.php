<?php
declare(strict_types=1);

namespace Paulina\Appointment\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AppointmentService;
use App\Models\AppointmentStatus;
use Illuminate\Http\JsonResponse;
use Paulina\Appointment\Http\Requests\AppointmentRequest;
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
     * Display a listing of the resource.
     *
     * @param \App\Models\AppointmentService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function changeServiceStatus(AppointmentService $service): JsonResponse
    {
        $data = $this->validatedData();
        $this->repository->changeServiceStatus(
            $service->id,
            $data['status'],
            $data['notes'],
            session('user_id'),
        );
        return response()->json();
    }

    /**
     * provides with the data after applying all validations.
     * @return array
     */
    private function validatedData(): array
    {
        $statuses = implode(',', [
            AppointmentStatus::SCHEDULED,
            AppointmentStatus::ONGOING,
            AppointmentStatus::COMPLETED,
            AppointmentStatus::CANCELED,
            AppointmentStatus::CLIENT_NOT_APPEARED,
        ]);
        $rules = [
            'status' => ['required', 'string', 'max:255', 'in:' . $statuses],
            'notes' => ['string', 'max:255'],
        ];
        return request()->validate($rules);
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
        $data = $this->validatedData();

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
