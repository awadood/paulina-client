<?php
declare(strict_types=1);

namespace App\Actions;

use App\Http\Rules\LetterSpaceRule;
use App\Http\Rules\PhoneNumberRule;
use App\Models\Client;
use App\Models\Package;
use App\Models\User;
use App\Util\Constant;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Fortify\Rules\Password;

/**
 * Class CreateClientUser
 * @package App\Actions\Fortify
 * @author Abdul Wadood
 */
class CreateClientUser implements CreatesNewUsers
{
    /**
     * Validates and create a new client user. And assigns the client role and
     * sync the permissions. Furthermore it inserts a row in clients table.
     *
     * @param array $input
     * @return \App\Models\User
     * @throws \Illuminate\Validation\ValidationException
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:rfc,dns', Rule::unique(User::class)],
            'password' => ['required', 'string', new Password()],
            'contact_person' => ['required', new LetterSpaceRule()],
            'contact_number' => ['required', new PhoneNumberRule()],
            'package_id' => ['required', 'integer'],
            'notes' => ['string', 'max:255'],
        ])->validate();


        DB::beginTransaction();

        $user = User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'user_status_code' => Constant::USER_STATUS_ACTIVE,
        ]);
        $user->assignRole($input['user_type']);

        if (Arr::exists($input, 'permissions') && count($input['permissions']) > 0) {
            // in case permissions are given, update the permissions regardless of role.
            $user->syncPermissions($input['permissions']);
        }

        $package = Package::find($input['package_id']);
        Client::create([
            'name' => $input['name'],
            'contact_person' => $input['contact_person'],
            'contact_number' => $input['contact_number'],
            'package_expiry' => Carbon::now()->addDays($package->duration),
            'package_id' => $package->id,
            'user_id' => $user->id,
        ]);

        DB::commit();

        return $user;
    }
}
