<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PinController extends Controller
{
    /**
     * Verifikasi PIN user yang lagi login.
     * Rate limit-nya diatur di route (throttle:5,1).
     */
    public function verify(Request $request)
    {
        $request->validate([
            'pin' => ['required', 'string', 'digits:6'],
        ]);

        $user = Auth::user();

        if (! $user->hasPin()) {
            return response()->json([
                'valid' => false,
                'pin_not_set' => true,
                'message' => 'You have not set a PIN yet. Please set your PIN on the profile page.',
            ], 200);
        }

        if (! Hash::check($request->pin, $user->pin)) {
            return response()->json([
                'valid' => false,
                'message' => 'Incorrect PIN',
            ], 200);
        }

        return response()->json(['valid' => true]);
    }
}
