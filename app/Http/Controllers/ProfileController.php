<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Nampilin halaman profil + form set PIN.
     */
    public function edit()
    {
        return view('profile', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Simpan PIN baru (di-hash pakai bcrypt).
     */
    public function updatePin(Request $request)
    {
        $request->validate([
            'pin' => ['required', 'string', 'digits:6'],
            'pin_confirmation' => ['required', 'string', 'same:pin'],
        ], [
            'pin.digits' => 'PIN must be exactly 6 digits.',
            'pin_confirmation.same' => 'PIN confirmation does not match.',
        ]);

        $user = Auth::user();
        $user->pin = Hash::make($request->pin);
        $user->save();

        return back()->with('status', 'PIN saved successfully.');
    }
}
