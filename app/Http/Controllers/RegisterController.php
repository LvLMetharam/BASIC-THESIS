<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Donor;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showSignupForm()
    {
        return view('auth.signup');
    }

    public function signup(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:100',
                'regex:/^[A-Za-z\s]+$/'
            ],
            'email' => 'required|email|unique:users,email',

            'password' => [
                'required',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,10}$/'
            ],

            'contact_number' => [
                'required',
                'regex:/^\+63\d{10}$/'
            ],

            'age' => 'required|integer|min:18|max:65',
            'sex' => 'required|in:Male,Female',
            'address' => 'required|string|max:255',
            'blood_type' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-,Unknown',
            'g-recaptcha-response' => 'required|captcha',
        ], [
            'name.required' => 'Full name is required.',
            'name.min' => 'Full name must be at least 3 characters.',
            'name.max' => 'Full name must not exceed 100 characters.',
            'name.regex' => 'Full name must contain letters and spaces only.',

            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',

            'password.required' => 'Password is required.',
            'password.confirmed' => 'Password confirmation does not match.',
            'password.regex' => 'Password must be 8 to 10 characters and include uppercase, lowercase, number, and special character.',

            'contact_number.required' => 'Contact number is required.',
            'contact_number.regex' => 'Contact number must start with +63 and have 10 digits after it.',

            'age.required' => 'Age is required.',
            'age.integer' => 'Age must be a valid number.',
            'age.min' => 'You must be at least 18 years old to register.',
            'age.max' => 'Maximum allowed age for registration is 65 years old.',

            'sex.required' => 'Sex is required.',
            'sex.in' => 'Please select Male or Female.',

            'address.required' => 'Address is required.',
            'address.max' => 'Address must not exceed 255 characters.',

            'blood_type.required' => 'Blood type is required.',
            'blood_type.in' => 'Please select a valid blood type or choose Unknown.',

            'g-recaptcha-response.required' => 'Please complete the reCAPTCHA.',
            'g-recaptcha-response.captcha' => 'reCAPTCHA verification failed. Please try again.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'donor',
        ]);

        Donor::create([
            'user_id'        => $user->id,
            'name'           => $request->name,
            'email'          => $request->email,
            'contact_number' => $request->contact_number,
            'age'            => $request->age,
            'sex'            => $request->sex,
            'address'        => $request->address,
            'blood_type'     => $request->blood_type,
        ]);

        Message::create([
            'name' => $user->name,
            'email' => $user->email,
            'message' => 'Welcome to B.A.S.I.C! You may message us here anytime for assistance with your donation, schedule, or account.',
        ]);

        $user->sendEmailVerificationNotification();

        return redirect()->route('login')->with(
            'status',
            'Account created successfully. Please check your email to verify your account before logging in.'
        );
    }

    public function apiSignup(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:100',
                'regex:/^[A-Za-z\s]+$/'
            ],
            'email' => 'required|email|unique:users,email',

            'password' => [
                'required',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,10}$/'
            ],

            'contact_number' => [
                'required',
                'regex:/^\+63\d{10}$/'
            ],

            'age' => 'required|integer|min:18|max:65',
            'sex' => 'required|in:Male,Female',
            'address' => 'required|string|max:255',
            'blood_type' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-,Unknown',
        ], [
            'name.required' => 'Full name is required.',
            'name.min' => 'Full name must be at least 3 characters.',
            'name.max' => 'Full name must not exceed 100 characters.',
            'name.regex' => 'Full name must contain letters and spaces only.',

            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',

            'password.required' => 'Password is required.',
            'password.confirmed' => 'Password confirmation does not match.',
            'password.regex' => 'Password must be 8 to 10 characters and include uppercase, lowercase, number, and special character.',

            'contact_number.required' => 'Contact number is required.',
            'contact_number.regex' => 'Contact number must start with +63 and have 10 digits after it.',

            'age.required' => 'Age is required.',
            'age.integer' => 'Age must be a valid number.',
            'age.min' => 'You must be at least 18 years old to register.',
            'age.max' => 'Maximum allowed age for registration is 65 years old.',

            'sex.required' => 'Sex is required.',
            'sex.in' => 'Please select Male or Female.',

            'address.required' => 'Address is required.',
            'address.max' => 'Address must not exceed 255 characters.',

            'blood_type.required' => 'Blood type is required.',
            'blood_type.in' => 'Please select a valid blood type or choose Unknown.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'donor',
        ]);

        $donor = Donor::create([
            'user_id'        => $user->id,
            'name'           => $request->name,
            'email'          => $request->email,
            'contact_number' => $request->contact_number,
            'age'            => $request->age,
            'sex'            => $request->sex,
            'address'        => $request->address,
            'blood_type'     => $request->blood_type,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'User registered successfully',
            'user' => $user,
            'donor' => $donor
        ], 201);
    }
}