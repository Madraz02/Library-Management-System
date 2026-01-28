<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    public function showlogin()
    {
        return view('auth.login');
    }

    public function showregister()
    {
        return view('auth.register');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|regex:/^01[0-9]{8,9}$/', // Ensure phone follows Malaysia format
            'address' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'role' => 'required|in:user,admin',
            
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        if ($request->role === 'admin' && $request->admin_key !== config('auth.admin_key', 'admin')) {
            return back()->withErrors(['admin_key' => 'Invalid admin key'])->withInput();
        }

        $user = new User([
            'first_name' => $request->firstName,
            'last_name' => $request->lastName,
            'name' => $request->firstName . ' ' . $request->lastName, // Concatenate first and last name
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone, // Ensure phone is saved correctly
            'address' => $request->address, // Ensure address is saved correctly
            'role' => $request->role,
        ]);

        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $photoName = time() . '.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('images/user'), $photoName);
            $user->photo = $photoName;
        }

        $user->save();

        return redirect()->route('login')->with('success', 'Registration successful! Please login.');
    }

    
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended($this->redirectBasedOnRole());
        }

        if (!User::where('email', $request->email)->exists()) {
            return back()->with('error', 'invalid_email')->onlyInput('email');
        }

        return back()->with('error', 'wrong_password')->onlyInput('email');
    }

    protected function redirectBasedOnRole()
    {
        $user = Auth::user();

        return $user->isAdmin() ? route('admin.dashboard') : route('home');
    }
}
