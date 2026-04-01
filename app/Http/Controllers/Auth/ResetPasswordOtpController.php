<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Carbon\Carbon;

class ResetPasswordOtpController extends Controller
{
    public function show()
    {
        return view('auth.reset-password');
    }

    public function reset(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
            'password' => 'required|confirmed|min:6',
        ]);

        $record = DB::table('password_otps')
            ->where('email', $request->email)
            ->where('type', 'reset')
            ->first();

        if (!$record) {
            return back()->withErrors(['otp' => 'Invalid OTP']);
        }

        if (Carbon::now()->gt($record->expires_at)) {
            return back()->withErrors(['otp' => 'OTP expired']);
        }

        if (!Hash::check($request->otp, $record->otp)) {
            return back()->withErrors(['otp' => 'Incorrect OTP']);
        }

        // Update password
        User::where('email', $request->email)
            ->update(['password' => Hash::make($request->password)]);

        // Delete OTP
        DB::table('password_otps')
            ->where('email', $request->email)
            ->where('type', 'reset')
            ->delete();
            
        return redirect()->route('login')->with('status', 'Password reset successful');
    }
}