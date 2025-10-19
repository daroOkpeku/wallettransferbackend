<?php

namespace App\Http\Repository;

use App\Http\Repository\Contracts\ProfileRepositoryInterface;
use App\Models\User;

class ProfileRepository implements ProfileRepositoryInterface
{

    public function editprofile($validated)
    {
        $user = User::find(auth()->id());
        if ($user) {
            $user->update([
                'firstname' => $validated['firstname'] ? $validated['firstname'] : $user->firstname,
                'lastname' => $validated['lastname'] ? $validated['lastname'] : $user->lastname,
            ]);

            return response()->json(['word' => 'you have edited your account'], 200);
        }
    }
}
