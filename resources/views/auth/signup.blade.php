<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Signup | B.A.S.I.C</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

        * { box-sizing: border-box; margin: 0; padding: 0; }

        html, body { height: 100%; }

        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            min-height: 100vh;
            cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="%23b91c1c" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>') 12 12, auto;
        }

        .left-panel {
            width: 38%;
            min-height: 100vh;
            background: linear-gradient(160deg, #b91c1c 0%, #7f1d1d 50%, #450a0a 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px 36px;
            position: relative;
            overflow: hidden;
            flex-shrink: 0;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            border-radius: 50%;
            border: 60px solid rgba(255,255,255,0.05);
            top: -120px; left: -120px;
        }
        .left-panel::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            border-radius: 50%;
            border: 50px solid rgba(255,255,255,0.05);
            bottom: -80px; right: -80px;
        }

        .left-orb {
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.06);
            animation: pulse-orb 4s ease-in-out infinite;
        }
        @keyframes pulse-orb {
            0%, 100% { transform: scale(1); opacity: 0.06; }
            50% { transform: scale(1.08); opacity: 0.1; }
        }

        .pulse-glow { animation: pulse-glow 2s infinite; }
        @keyframes pulse-glow {
            0%   { box-shadow: 0 0 5px rgba(185,28,28,0.3); }
            50%  { box-shadow: 0 0 20px rgba(185,28,28,0.6), 0 0 30px rgba(185,28,28,0.4); }
            100% { box-shadow: 0 0 5px rgba(185,28,28,0.3); }
        }

        .pulse-glow-white { animation: pulse-glow-white 2s infinite; }
        @keyframes pulse-glow-white {
            0%   { box-shadow: 0 0 8px rgba(255,255,255,0.2); }
            50%  { box-shadow: 0 0 24px rgba(255,255,255,0.5), 0 0 40px rgba(255,255,255,0.2); }
            100% { box-shadow: 0 0 8px rgba(255,255,255,0.2); }
        }

        .brand-logo {
            width: 64px; height: 64px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            border: 3px solid rgba(255,255,255,0.3);
            margin-bottom: 16px;
            position: relative; z-index: 1;
        }

        .stat-pill {
            display: flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 999px;
            padding: 7px 16px;
            color: white; font-size: 12px; font-weight: 500;
            position: relative; z-index: 1;
            backdrop-filter: blur(4px);
        }

        .right-panel {
            flex: 1;
            background: linear-gradient(to bottom, #fecaca, #fee2e2, #fef2f2);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 32px 40px;
            position: relative;
            overflow-y: auto;
        }

        .right-panel::-webkit-scrollbar { width: 5px; }
        .right-panel::-webkit-scrollbar-track { background: transparent; }
        .right-panel::-webkit-scrollbar-thumb { background: #fca5a5; border-radius: 4px; }

        .right-orb {
            position: absolute;
            border-radius: 50%;
            background: rgba(185,28,28,0.06);
            pointer-events: none;
            animation: pulse-glow 3s ease-in-out infinite;
        }

        .signup-card {
            background: linear-gradient(135deg, #ffffff 0%, #fff7f7 100%);
            border-radius: 20px;
            border-left: 5px solid #b91c1c;
            box-shadow: 0 16px 40px rgba(185,28,28,0.1);
            padding: 32px 28px;
            width: 100%;
            max-width: 460px;
            animation: slideUp 0.7s ease-out forwards;
            opacity: 0;
            transform: translateY(20px);
        }

        @keyframes slideUp { to { opacity: 1; transform: translateY(0); } }

        .input-group {
            position: relative;
            margin-bottom: 12px;
        }

        .input-field {
            width: 100%;
            padding: 11px 38px 11px 40px;
            border: 1px solid #fca5a5;
            border-radius: 12px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            background: white;
            color: #374151;
            transition: all 0.3s ease;
            appearance: none;
        }

        .input-field:focus {
            outline: none;
            border-color: #b91c1c;
            box-shadow: 0 0 0 3px rgba(185,28,28,0.12);
        }

        .input-field.valid   { border-color: #22c55e; background: #f0fdf4; }
        .input-field.invalid { border-color: #ef4444; background: #fef2f2; }

        .input-icon {
            position: absolute; left: 13px; top: 50%;
            transform: translateY(-50%);
            color: #fca5a5; font-size: 13px;
            pointer-events: none; transition: color 0.3s;
        }

        .input-field:focus ~ .input-icon  { color: #b91c1c; }
        .input-field.valid  ~ .input-icon { color: #22c55e; }
        .input-field.invalid ~ .input-icon { color: #ef4444; }

        .field-check {
            position: absolute; right: 12px; top: 50%;
            transform: translateY(-50%);
            opacity: 0; transition: opacity 0.3s;
        }
        .field-check.visible { opacity: 1; }

        .form-progress {
            height: 3px;
            background: #fecaca;
            border-radius: 2px;
            overflow: hidden;
            margin-bottom: 20px;
        }
        .form-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #b91c1c, #991b1b);
            border-radius: 2px;
            transition: width 0.3s ease;
            width: 0%;
        }

        .password-strength {
            height: 3px; border-radius: 2px;
            margin-top: 4px; transition: all 0.3s ease;
            background: #fecaca;
        }
        .strength-weak      { background: linear-gradient(90deg, #ef4444 25%, #fecaca 25%); }
        .strength-medium    { background: linear-gradient(90deg, #f59e0b 50%, #fecaca 50%); }
        .strength-strong    { background: linear-gradient(90deg, #22c55e 75%, #fecaca 25%); }
        .strength-excellent { background: #22c55e; }

        .btn-submit {
            width: 100%;
            padding: 13px;
            background: linear-gradient(to right, #8B0000, #b91c1c, #991b1b);
            color: white;
            font-family: 'Poppins', sans-serif;
            font-size: 14px; font-weight: 700;
            border: none; border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(185,28,28,0.3);
            display: flex; align-items: center; justify-content: center; gap: 8px;
            position: relative; overflow: hidden;
        }
        .btn-submit::before {
            content: ''; position: absolute; top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
            transition: left 0.5s;
        }
        .btn-submit:hover:not(:disabled)::before { left: 100%; }
        .btn-submit:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 10px 26px rgba(185,28,28,0.4); }
        .btn-submit:disabled { background: #d1d5db; cursor: not-allowed; box-shadow: none; transform: none; }

        .benefits-card {
            background: linear-gradient(135deg, #ffffff 0%, #fff1f2 100%);
            border-left: 4px solid #b91c1c;
            border-radius: 16px;
            padding: 20px 24px;
            width: 100%; max-width: 460px;
            margin-top: 16px;
            box-shadow: 0 8px 20px rgba(185,28,28,0.07);
        }

        .ripple {
            position: absolute; border-radius: 50%;
            background: rgba(255,255,255,0.3);
            transform: scale(0);
            animation: ripple-anim 0.6s linear;
            pointer-events: none;
        }
        @keyframes ripple-anim { to { transform: scale(4); opacity: 0; } }

        @media (max-width: 768px) {
            body { flex-direction: column; }
            .left-panel { width: 100%; min-height: auto; padding: 32px 24px; }
            .right-panel { padding: 28px 20px; }
            .signup-card { padding: 24px 20px; }
        }
    </style>
</head>
<body>

    <div class="left-panel">
        <div class="left-orb" style="width:200px;height:200px;top:5%;left:-60px;"></div>
        <div class="left-orb" style="width:150px;height:150px;bottom:10%;right:-40px;animation-delay:1.5s;"></div>
        <div class="left-orb" style="width:90px;height:90px;top:50%;left:35%;animation-delay:0.8s;"></div>

        <div class="brand-logo pulse-glow-white">
            <img src="{{ asset('gallery/character.png') }}" alt="B.A.S.I.C Logo" style="width:42px;height:42px;object-fit:contain;">
        </div>

        <p style="font-size:11px;letter-spacing:3px;text-transform:uppercase;color:rgba(255,255,255,0.5);margin-bottom:8px;position:relative;z-index:1;">Create Your Account</p>
        <h1 style="font-size:40px;font-weight:800;color:white;line-height:1;margin-bottom:10px;position:relative;z-index:1;">B.A.S.I.C</h1>
        <p style="font-size:13px;color:rgba(255,255,255,0.65);text-align:center;line-height:1.6;max-width:240px;position:relative;z-index:1;">
            Join our community of blood donors and help save lives every day.
        </p>

        <div style="margin:20px 0;position:relative;z-index:1;width:100px;height:100px;">
            <img src="{{ asset('gallery/icneutral.gif') }}" alt="Character" style="width:100%;height:100%;object-fit:contain;filter:drop-shadow(0 4px 10px rgba(0,0,0,0.3));">
        </div>

        <div style="display:flex;flex-direction:column;gap:8px;position:relative;z-index:1;">
            <div class="stat-pill">
                <i class="fas fa-heartbeat" style="color:#fca5a5;font-size:12px;"></i>
                One donation saves up to 3 lives
            </div>
            <div class="stat-pill">
                <i class="fas fa-users" style="color:#fca5a5;font-size:12px;"></i>
                Join our donor community
            </div>
            <div class="stat-pill">
                <i class="fas fa-shield-alt" style="color:#fca5a5;font-size:12px;"></i>
                For thesis purposes only
            </div>
        </div>

        <div style="display:flex;gap:10px;margin-top:28px;position:relative;z-index:1;">
            <button onclick="goBack()"
                style="display:inline-flex;align-items:center;gap:6px;
                       background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.25);
                       color:white;font-family:'Poppins',sans-serif;font-size:12px;font-weight:600;
                       padding:7px 16px;border-radius:999px;cursor:pointer;transition:all 0.2s;"
                onmouseover="this.style.background='rgba(255,255,255,0.25)';"
                onmouseout="this.style.background='rgba(255,255,255,0.12)';">
                <i class="fas fa-arrow-left" style="font-size:11px;"></i> Back
            </button>
            <a href="{{ url('/') }}"
                style="display:inline-flex;align-items:center;gap:6px;
                       background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.25);
                       color:white;font-family:'Poppins',sans-serif;font-size:12px;font-weight:600;
                       padding:7px 16px;border-radius:999px;text-decoration:none;transition:all 0.2s;"
                onmouseover="this.style.background='rgba(255,255,255,0.25)';"
                onmouseout="this.style.background='rgba(255,255,255,0.12)';">
                <i class="fas fa-home" style="font-size:11px;"></i> Home
            </a>
        </div>
    </div>

    <div class="right-panel">
        <div class="right-orb" style="width:160px;height:160px;top:-40px;right:-40px;"></div>
        <div class="right-orb" style="width:100px;height:100px;bottom:40px;left:-20px;animation-delay:1s;"></div>

        <a href="/login"
           style="position:absolute;top:20px;right:24px;
                  display:inline-flex;align-items:center;gap:7px;
                  font-family:'Poppins',sans-serif;font-size:12px;font-weight:600;
                  color:#b91c1c;background:white;
                  border:1.5px solid #fca5a5;border-radius:999px;
                  padding:7px 16px;text-decoration:none;
                  box-shadow:0 2px 8px rgba(185,28,28,0.1);
                  transition:all 0.2s ease;z-index:10;"
           onmouseover="this.style.background='#b91c1c';this.style.color='white';this.style.borderColor='#b91c1c';"
           onmouseout="this.style.background='white';this.style.color='#b91c1c';this.style.borderColor='#fca5a5';">
            <i class="fas fa-sign-in-alt" style="font-size:11px;"></i> Log In
        </a>

        <div class="signup-card" style="margin-top:48px;">
            <div style="margin-bottom:16px;">
                <p style="font-size:11px;color:#9ca3af;letter-spacing:2px;text-transform:uppercase;margin-bottom:4px;">New here?</p>
                <h2 style="font-size:22px;font-weight:800;color:#b91c1c;line-height:1.2;">
                    Create your<br>donor account
                </h2>
                <p style="font-size:12px;color:#6b7280;margin-top:5px;">Fill in your details to get started.</p>
            </div>

            <div class="form-progress">
                <div class="form-progress-bar" id="formProgress"></div>
            </div>

            @if($errors->any())
                <div style="background:#fff1f2;border:1px solid #fca5a5;color:#b91c1c;border-radius:12px;padding:12px 16px;margin-bottom:14px;font-size:12px;">
                    <div style="display:flex;align-items:center;gap:6px;margin-bottom:4px;font-weight:600;">
                        <i class="fas fa-exclamation-circle"></i> Please fix the following:
                    </div>
                    <ul style="list-style:disc;padding-left:18px;margin-top:4px;">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('signup.store') }}" method="POST" id="signupForm">
                @csrf

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:0 12px;">
                    <div class="input-group" style="grid-column:1/-1;">
                        <input type="text" id="nameField" name="name" value="{{ old('name') }}"
                               placeholder="Full name" class="input-field" maxlength="45" required>
                        <i class="fas fa-user input-icon"></i>
                        <div class="field-check"><i class="fas fa-check-circle" style="color:#22c55e;font-size:13px;"></i></div>
                    </div>

                    <div class="input-group" style="grid-column:1/-1;">
                        <input type="email" name="email" value="{{ old('email') }}"
                               placeholder="Email address" class="input-field" id="emailField" required>
                        <i class="fas fa-envelope input-icon"></i>
                        <div class="field-check"><i class="fas fa-check-circle" style="color:#22c55e;font-size:13px;"></i></div>
                    </div>

                    <div class="input-group" style="grid-column:1/-1;">
                        <input type="password" name="password"
                               placeholder="Password (8-10 chars, Aa1@)" class="input-field" id="passwordField" required>
                        <i class="fas fa-lock input-icon"></i>
                        <button type="button" id="togglePassword"
                            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);
                                   background:none;border:none;color:#9ca3af;cursor:pointer;font-size:13px;padding:0;"
                            onmouseover="this.style.color='#b91c1c';"
                            onmouseout="this.style.color='#9ca3af';">
                            <i class="fas fa-eye"></i>
                        </button>
                        <div class="password-strength" id="passwordStrength"></div>
                    </div>

                    <div class="input-group" style="grid-column:1/-1;">
                        <input type="password" name="password_confirmation"
                               placeholder="Confirm password" class="input-field" id="confirmPasswordField" required>
                        <i class="fas fa-shield-alt input-icon"></i>
                        <div class="field-check"><i class="fas fa-check-circle" style="color:#22c55e;font-size:13px;"></i></div>
                    </div>

                    <div class="input-group">
                        <input type="text" name="contact_number" value="{{ old('contact_number') }}"
                               placeholder="+639123456789" class="input-field" maxlength="13" required>
                        <i class="fas fa-phone input-icon"></i>
                    </div>

                    <div class="input-group">
                        <input type="number" name="age" value="{{ old('age') }}"
                               placeholder="Age" class="input-field" min="18" max="65" required>
                        <i class="fas fa-birthday-cake input-icon"></i>
                    </div>

                    <div class="input-group">
                        <select name="sex" class="input-field" required>
                            <option value="">Sex</option>
                            <option value="Male" {{ old('sex')=='Male' ? 'selected':'' }}>Male</option>
                            <option value="Female" {{ old('sex')=='Female' ? 'selected':'' }}>Female</option>
                        </select>
                        <i class="fas fa-venus-mars input-icon"></i>
                    </div>

                    <div class="input-group">
                        <select name="blood_type" class="input-field" required>
                            <option value="">Blood type</option>
                            @foreach(['A+','A-','B+','B-','O+','O-','AB+','AB-','Unknown'] as $bt)
                                <option value="{{ $bt }}" {{ old('blood_type') == $bt ? 'selected' : '' }}>
                                    {{ $bt }}
                                </option>
                            @endforeach
                        </select>
                        <i class="fas fa-tint input-icon"></i>
                    </div>

                    <div style="grid-column:1/-1; margin-top:-6px; margin-bottom:6px;">
                        <p style="font-size:11px;color:#b91c1c;line-height:1.4;">
                            If you do not know your blood type, please undergo a blood test first.
                            You may select "Unknown" for now.
                        </p>
                    </div>

                    <div class="input-group" style="grid-column:1/-1;">
                        <input type="text" name="address" value="{{ old('address') }}"
                               placeholder="Address" class="input-field" required>
                        <i class="fas fa-map-marker-alt input-icon"></i>
                    </div>

                    <div style="grid-column:1/-1; margin-bottom:12px;">
                        <label style="display:block;font-size:12px;font-weight:600;color:#b91c1c;margin-bottom:6px;">
                            Verification
                        </label>

                        <div style="margin-bottom:8px;">
                            {!! app('captcha')->display() !!}
                        </div>

                        @error('g-recaptcha-response')
                            <div style="font-size:12px;color:#b91c1c;margin-top:4px;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <div style="margin-bottom:14px;">
                    <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;font-size:12px;color:#6b7280;line-height:1.5;">
                        <input type="checkbox" id="termsCheck" required
                               style="margin-top:2px;width:14px;height:14px;accent-color:#b91c1c;flex-shrink:0;">
                        I agree to the
                        <a href="{{ url('/terms') }}" target="_blank">Terms of Service</a>
                        <a href="{{ url('/privacy') }}" target="_blank">Privacy Policy</a>,
                        and confirm I am eligible to donate blood.
                    </label>
                </div>

                <button type="submit" id="submitBtn" class="btn-submit" disabled>
                    <i class="fas fa-user-plus"></i>
                    <span id="buttonText">Create Donor Account</span>
                    <span id="buttonSpinner" style="display:none;"><i class="fas fa-spinner fa-spin"></i></span>
                </button>
            </form>

            <div style="text-align:center;margin-top:16px;padding-top:14px;border-top:1px solid #fecaca;">
                <p style="font-size:12px;color:#6b7280;">
                    Already have an account?
                    <a href="/login" style="color:#b91c1c;font-weight:700;text-decoration:none;margin-left:4px;">Sign in here</a>
                </p>
            </div>
        </div>

        <div class="benefits-card">
            <h3 style="font-size:14px;font-weight:700;color:#b91c1c;margin-bottom:14px;display:flex;align-items:center;gap:8px;">
                <i class="fas fa-heart"></i> Why Become a Donor?
            </h3>
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;text-align:center;">
                <div>
                    <div style="width:44px;height:44px;background:#fee2e2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 8px;">
                        <i class="fas fa-life-ring" style="color:#b91c1c;font-size:16px;"></i>
                    </div>
                    <p style="font-size:12px;font-weight:600;color:#374151;">Save Lives</p>
                    <p style="font-size:11px;color:#9ca3af;">Help people in need</p>
                </div>
                <div>
                    <div style="width:44px;height:44px;background:#dcfce7;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 8px;">
                        <i class="fas fa-heart" style="color:#16a34a;font-size:16px;"></i>
                    </div>
                    <p style="font-size:12px;font-weight:600;color:#374151;">Health Benefits</p>
                    <p style="font-size:11px;color:#9ca3af;">Better circulation</p>
                </div>
                <div>
                    <div style="width:44px;height:44px;background:#dbeafe;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 8px;">
                        <i class="fas fa-users" style="color:#2563eb;font-size:16px;"></i>
                    </div>
                    <p style="font-size:12px;font-weight:600;color:#374151;">Community</p>
                    <p style="font-size:11px;color:#9ca3af;">Same noble goals</p>
                </div>
            </div>
        </div>

        <p style="margin-top:16px;margin-bottom:24px;font-size:11px;color:#9ca3af;text-align:center;max-width:460px;">
            © 2025 B.A.S.I.C · All rights reserved ·
            <span style="color:#b91c1c;font-weight:600;">For thesis purposes only</span>
        </p>
    </div>

    @include('partials.chat')

    {!! app('captcha')->renderJs() !!}

<script>
document.addEventListener('DOMContentLoaded', function () {
    const nameField            = document.getElementById('nameField');
    const emailField           = document.getElementById('emailField');
    const passwordField        = document.getElementById('passwordField');
    const confirmPasswordField = document.getElementById('confirmPasswordField');
    const termsCheck           = document.getElementById('termsCheck');
    const submitBtn            = document.getElementById('submitBtn');
    const formProgress         = document.getElementById('formProgress');
    const togglePassword       = document.getElementById('togglePassword');
    const passwordStrength     = document.getElementById('passwordStrength');

    const ageField             = document.querySelector('input[name="age"]');
    const contactField         = document.querySelector('input[name="contact_number"]');
    const bloodTypeField       = document.querySelector('select[name="blood_type"]');

    const nameRegex = /^[A-Za-z\s]{1,45}$/;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,10}$/;
    const contactRegex = /^\+63\d{10}$/;

    window.goBack = function () {
        if (history.length > 1) history.back();
        else window.location.href = '/';
    };

    function validateField(field, fn) {
        const ok = fn();
        const check = field.parentElement.querySelector('.field-check');

        field.classList.toggle('valid', ok);
        field.classList.toggle('invalid', !ok);

        if (check) check.classList.toggle('visible', ok);

        updateProgress();
        return ok;
    }

    nameField.addEventListener('input', function () {
        const value = this.value.trim();
        validateField(this, () =>
            value.length >= 3 &&
            value.length <= 45 &&
            nameRegex.test(value)
        );
    });

    emailField.addEventListener('input', function () {
        validateField(this, () => emailRegex.test(this.value.trim()));
    });

    passwordField.addEventListener('input', function () {
        const pw = this.value;
        const strength = calcStrength(pw);

        passwordStrength.className = 'password-strength ' + strength;
        validateField(this, () => passwordRegex.test(pw));

        if (confirmPasswordField.value) {
            validateField(confirmPasswordField, () =>
                confirmPasswordField.value === pw && passwordRegex.test(passwordField.value)
            );
        }
    });

    confirmPasswordField.addEventListener('input', function () {
        validateField(this, () =>
            this.value === passwordField.value && passwordRegex.test(passwordField.value)
        );
    });

    if (ageField) {
        ageField.addEventListener('input', function () {
            const age = parseInt(this.value, 10);
            validateField(this, () => !isNaN(age) && age >= 18 && age <= 65);
        });
    }

    if (contactField) {
        contactField.addEventListener('input', function () {
            validateField(this, () => contactRegex.test(this.value.trim()));
        });
    }

    if (bloodTypeField) {
        bloodTypeField.addEventListener('change', function () {
            validateField(this, () => this.value.trim() !== '');
        });
    }

    termsCheck.addEventListener('change', updateProgress);

    function calcStrength(pw) {
        let s = 0;
        if (pw.length >= 8 && pw.length <= 10) s++;
        if (/[a-z]/.test(pw)) s++;
        if (/[A-Z]/.test(pw)) s++;
        if (/[0-9]/.test(pw)) s++;
        if (/[^A-Za-z0-9]/.test(pw)) s++;

        return s <= 2 ? 'strength-weak'
             : s === 3 ? 'strength-medium'
             : s === 4 ? 'strength-strong'
             : 'strength-excellent';
    }

    togglePassword.addEventListener('click', function () {
        const type = passwordField.type === 'password' ? 'text' : 'password';
        passwordField.type = type;
        this.querySelector('i').className = type === 'password'
            ? 'fas fa-eye'
            : 'fas fa-eye-slash';
    });

    function updateProgress() {
        let p = 0;

        [
            nameField,
            emailField,
            passwordField,
            confirmPasswordField,
            ageField,
            contactField,
            bloodTypeField
        ].forEach(f => {
            if (f && f.classList.contains('valid')) p += 10;
        });

        if (termsCheck.checked) p += 30;

        formProgress.style.width = p + '%';
        submitBtn.disabled = p < 100;
    }

    document.getElementById('signupForm').addEventListener('submit', function () {
        document.getElementById('buttonText').style.display = 'none';
        document.getElementById('buttonSpinner').style.display = 'inline';
        submitBtn.disabled = true;
    });

    submitBtn.addEventListener('click', function (e) {
        if (!this.disabled) {
            const rect = this.getBoundingClientRect();
            const r = document.createElement('span');
            const size = Math.max(rect.width, rect.height);

            r.style.cssText = `width:${size}px;height:${size}px;left:${e.clientX - rect.left - size / 2}px;top:${e.clientY - rect.top - size / 2}px`;
            r.className = 'ripple';
            this.appendChild(r);

            setTimeout(() => r.remove(), 600);
        }
    });

    updateProgress();
});
</script>
</body>
</html>