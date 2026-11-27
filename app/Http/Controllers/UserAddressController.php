<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddressUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;

class UserAddressController extends Controller
{
    /**
     * Update the user's address information.
     */
    public function update(AddressUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        $addressData = $request->only([
            'postal_code',
            'kecamatan',
            'address',
            'city',
            'province',
            'country',
        ]);

        $user->userAddress()->updateOrCreate(
            ['user_id' => $user->id],
            $addressData
        );

        return Redirect::route('profile.edit')->with('status', 'address-updated');
    }
}
