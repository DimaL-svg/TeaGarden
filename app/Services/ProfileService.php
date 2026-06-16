<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ProfileService
{

    public function updateProfile(User $user, array $data): User
    {
        $user->name = $data['name'];
        $user->phone = $data['phone'] ?? $user->phone;
        $user->save();
        return $user;
    }

    public function updatePassword(User $user, string $newPassword): User
    {
        $user->password = Hash::make($newPassword);
        $user->save();
        return $user;
    }
}