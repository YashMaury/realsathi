<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Validator;

class OtpController extends Controller
{
    public function sendEmailOtp(Request $request)
    {
        $rules = [
            'email' => 'required|email',
        ];

        if ($request->type === 'register') {
            $rules['email'] .= '|unique:users,email';
        } else {
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ]);
        }

        $otp = rand(100000, 999999);

        DB::table('password_otps')->updateOrInsert(
            [
                'email' => $request->email,
                'type' => 'register'
            ],
            [
                'otp' => Hash::make($otp),
                'expires_at' => Carbon::now()->addMinutes(10),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $type = $request->type ?? 'register';

        $subjectMap = [
            'register' => 'Registration OTP',
            'reset' => 'Password Reset OTP',
            'verify' => 'Email Verification OTP',
        ];

        $messageMap = [
            'register' => "Your registration OTP is: $otp",
            'reset' => "Your password reset OTP is: $otp",
            'verify' => "Your email verification OTP is: $otp",
        ];

        Mail::raw($messageMap[$type], function ($msg) use ($request, $subjectMap, $type) {
            $msg->to($request->email)
                ->subject($subjectMap[$type]);
        });
        return response()->json([
            'success' => true,
            'message' => 'OTP sent successfully'
        ]);
    }

    public function verifyEmailOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6'
        ]);

        $record = DB::table('password_otps')
            ->where('email', $request->email)
            ->where('type', 'register')
            ->first();

        if (!$record) {
            return response()->json(['success' => false, 'message' => 'Invalid OTP']);
        }

        if (Carbon::now()->gt($record->expires_at)) {
            return response()->json(['success' => false, 'message' => 'OTP expired']);
        }

        if (!Hash::check($request->otp, $record->otp)) {
            return response()->json(['success' => false, 'message' => 'Incorrect OTP']);
        }

        if ($request->type === 'verify') {
            $user = User::where('email', $request->email)->first();

            if ($user && !$user->hasVerifiedEmail()) {
                $user->markEmailAsVerified();
            }
        }
        // Mark verified (optional session flag)
        session(['email_verified_otp' => $request->email]);

        DB::table('password_otps')
            ->where('email', $request->email)
            ->where('type', 'reset')
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Email verified'
        ]);
    }
}
