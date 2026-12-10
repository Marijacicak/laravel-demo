<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class KeycloakController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('keycloak')->redirect();
    }

    public function callback()
    {
        try {
            $user = Socialite::driver('keycloak')->user();
        } catch (\Exception $e) {
            Log::error('Keycloak auth failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect('/login')->with('error', 'Failed to authenticate with Keycloak: ' . $e->getMessage());
        }

        $authUser = User::where('keycloak_id', $user->getId())->first();

        if ($authUser) {
            Auth::login($authUser);
            return redirect('/dashboard');
        }

        $authUser = User::where('email', $user->getEmail())->first();

        if ($authUser) {
            $authUser->update(['keycloak_id' => $user->getId()]);
        } else {
            $authUser = User::create([
                'name' => $user->getName(),
                'email' => $user->getEmail(),
                'keycloak_id' => $user->getId(),
            ]);
        }

        Auth::login($authUser);
        return redirect('/dashboard');
    }
}
