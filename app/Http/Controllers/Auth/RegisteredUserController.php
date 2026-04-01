<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\User\UserPricing;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $roles = \Spatie\Permission\Models\Role::all()->except([1]);
        $pricing = UserPricing::select('pricing')->where('by_role', '=', 'default')->first();
        return view('auth.register', compact('roles', 'pricing'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'phone' => ['required', 'string', 'max:10', 'min:10', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'state' => ['required'],
            'district' => ['required'],
            'subdistrict' => ['required'],
            'village' => ['required'],
        ]);
        if (session('email_verified_otp') !== $request->email) {
            return back()->withErrors(['email' => 'Please verify your email first']);
        }
        if ($request->input('role') == 'Admin') {
            return redirect()->route('dashboard')->with('error', 'Admin registration is not allowed through this form.');
        }
        $lastuser = User::orderBy('id', 'desc')->first()->id + 1;
        $username = env('APP_NAME') . str_pad($lastuser, 4, '0', STR_PAD_LEFT);
        $address = [
            'state' => $request->state,
            'district' => $request->district,
            'subdistrict' => $request->subdistrict,
            'village' => $request->village,
        ];
        $user = User::create([
            'username' => $username,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'email_verified_at' => now(),
            'address' => $address,
            'status' => '0',
        ]);

        event(new Registered($user));
        $user->syncRoles($request->input('role'));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
