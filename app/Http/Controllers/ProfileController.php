<?php

namespace App\Http\Controllers;

use App\Services\ProfileService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    protected ProfileService $profileService;

    public function __construct(ProfileService $profileService)
    {
        $this->profileService = $profileService;
    }


    public function index(Request $request): View
    {
        $user = auth()->user();
        $currentTab = $request->get('tab', 'dashboard');
        
        $orders = [];
        if ($currentTab === 'orders') {
            $orders = $user->orders; 
        }

        return view('pages.profile', compact('user', 'orders', 'currentTab'));
    }


    public function update(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'], 
        ]);

        $this->profileService->updateProfile(auth()->user(), $validatedData);

        return redirect()->back()->with('success', 'Профіль оновлено!');
    }


    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $this->profileService->updatePassword(auth()->user(), $request->password);

        return redirect()->back()->with('success', 'Пароль успішно змінено!');
    }
}