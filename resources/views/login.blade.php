<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | B.A.S.I.C</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

        * { box-sizing: border-box; margin: 0; padding: 0; }

        html, body { height: 100%; width: 100%; overflow: hidden; }

        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            height: 100vh;
            cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="%23b91c1c" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>') 12 12, auto;
        }

        .left-panel {
            width: 40%;
            height: 100vh;
            background: linear-gradient(160deg, #b91c1c 0%, #7f1d1d 50%, #450a0a 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 32px 36px;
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

        .brand-logo {
            width: 64px; height: 64px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            border: 3px solid rgba(255,255,255,0.3);
            margin-bottom: 14px;
            animation: pulse-glow-white 2s infinite;
            position: relative; z-index: 1;
        }
        @keyframes pulse-glow-white {
            0%   { box-shadow: 0 0 8px rgba(255,255,255,0.2); }
            50%  { box-shadow: 0 0 24px rgba(255,255,255,0.5), 0 0 40px rgba(255,255,255,0.2); }
            100% { box-shadow: 0 0 8px rgba(255,255,255,0.2); }
        }

        .brand-tagline {
            font-size: 11px; letter-spacing: 3px; text-transform: uppercase;
            color: rgba(255,255,255,0.5); margin-bottom: 8px;
            position: relative; z-index: 1;
        }
        .brand-name {
            font-size: 42px; font-weight: 800; color: white;
            line-height: 1; margin-bottom: 10px;
            position: relative; z-index: 1;
        }
        .brand-desc {
            font-size: 13px; color: rgba(255,255,255,0.65);
            text-align: center; line-height: 1.6; max-width: 260px;
            position: relative; z-index: 1;
        }

        .icon-stage {
            margin-top: 16px; width: 110px; height: 110px;
            position: relative; z-index: 1;
        }
        .icon-stage .input-icon {
            position: absolute; top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0; transition: opacity 0.4s ease;
        }
        .icon-stage .input-icon.active { opacity: 1; animation: bounce-icon 0.6s ease; }
        @keyframes bounce-icon {
            0%, 100% { transform: translate(-50%, -50%); }
            40% { transform: translate(-50%, calc(-50% - 8px)); }
            60% { transform: translate(-50%, calc(-50% - 5px)); }
        }
        .email-icon { width: 80px; height: 80px; }
        .password-icon { width: 120px; height: 110px; }

        .stat-pill {
            display: flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 999px;
            padding: 6px 14px; color: white;
            font-size: 12px; font-weight: 500;
            position: relative; z-index: 1;
            backdrop-filter: blur(4px);
        }

        .right-panel {
            flex: 1;
            height: 100vh;
            background: linear-gradient(to bottom, #fecaca, #fee2e2, #fef2f2);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            padding: 28px 44px;
            position: relative;
            overflow: hidden;
        }

        .right-orb {
            position: absolute; border-radius: 50%;
            background: rgba(185,28,28,0.06);
            pointer-events: none;
            animation: pulse-glow 3s ease-in-out infinite;
        }
        @keyframes pulse-glow {
            0%   { box-shadow: 0 0 5px rgba(185,28,28,0.2); }
            50%  { box-shadow: 0 0 20px rgba(185,28,28,0.4); }
            100% { box-shadow: 0 0 5px rgba(185,28,28,0.2); }
        }

        .login-card {
            background: linear-gradient(135deg, #ffffff 0%, #fff7f7 100%);
            border-radius: 20px;
            padding: 28px 30px;
            border-left: 5px solid #b91c1c;
            box-shadow: 0 16px 40px rgba(185,28,28,0.1);
            animation: slideUp 0.7s ease-out forwards;
            opacity: 0; transform: translateY(20px);
            width: 100%; max-width: 420px;
        }
        @keyframes slideUp { to { opacity: 1; transform: translateY(0); } }

        .input-field {
            width: 100%;
            padding: 11px 11px 11px 42px;
            border: 1px solid #fca5a5;
            border-radius: 12px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px; background: white; color: #374151;
            transition: all 0.3s ease;
        }
        .input-field:focus {
            outline: none; border-color: #b91c1c;
            box-shadow: 0 0 0 3px rgba(185,28,28,0.12);
        }
        .input-wrapper { position: relative; }
        .input-icon-left {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%);
            color: #b91c1c; font-size: 13px; pointer-events: none;
        }
        .input-icon-right {
            position: absolute; right: 14px; top: 50%;
            transform: translateY(-50%);
            color: #9ca3af; cursor: pointer; transition: color 0.2s;
        }
        .input-icon-right:hover { color: #b91c1c; }

        .btn-login {
            width: 100%; padding: 12px;
            background: linear-gradient(to right, #8B0000, #b91c1c, #991b1b);
            color: white; font-family: 'Poppins', sans-serif;
            font-size: 14px; font-weight: 700;
            border: none; border-radius: 12px; cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(185,28,28,0.35);
            position: relative; overflow: hidden;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-login::before {
            content: ''; position: absolute; top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
            transition: left 0.5s;
        }
        .btn-login:hover::before { left: 100%; }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 10px 28px rgba(185,28,28,0.45); }

        .btn-signup {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            width: 100%; padding: 10px;
            background: transparent; color: #b91c1c;
            font-family: 'Poppins', sans-serif; font-size: 13px; font-weight: 600;
            border: 2px solid #b91c1c; border-radius: 12px;
            text-decoration: none; transition: all 0.3s ease;
            position: relative; overflow: hidden;
        }
        .btn-signup::before {
            content: ''; position: absolute; top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(185,28,28,0.06), transparent);
            transition: left 0.4s;
        }
        .btn-signup:hover::before { left: 100%; }
        .btn-signup:hover { background: #b91c1c; color: white; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(185,28,28,0.3); }

        .divider {
            display: flex; align-items: center; gap: 12px;
            color: #d1d5db; font-size: 12px; margin: 12px 0;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1; height: 1px; background: #fca5a5;
        }

        .alert-success {
            background: #f0fdf4; border: 1px solid #86efac;
            color: #15803d; border-radius: 12px; padding: 12px 16px;
            font-size: 13px; display: flex; align-items: center; gap: 8px;
        }
        .alert-error {
            background: #fff1f2; border: 1px solid #fca5a5;
            color: #b91c1c; border-radius: 12px; padding: 12px 16px; font-size: 13px;
        }

        @media (max-width: 768px) {
            body { flex-direction: column; overflow: auto; }
            .left-panel { width: 100%; height: auto; padding: 32px 24px; }
            .icon-stage { display: none; }
            .right-panel { height: auto; overflow-y: auto; padding: 32px 24px; align-items: center; }
            .login-card { max-width: 100%; }
        }
    </style>
</head>
<body>

    <div class="left-panel">
        <div class="left-orb" style="width:220px;height:220px;top:10%;left:-60px;"></div>
        <div class="left-orb" style="width:160px;height:160px;bottom:15%;right:-40px;animation-delay:1.5s;"></div>
        <div class="left-orb" style="width:100px;height:100px;top:55%;left:30%;animation-delay:0.8s;"></div>

        <div class="brand-logo">
            <img src="/gallery/character.png" alt="B.A.S.I.C Logo" style="width:42px;height:42px;object-fit:contain;">
        </div>

        <p class="brand-tagline">Blood Administration System</p>
        <h1 class="brand-name">B.A.S.I.C</h1>
        <p class="brand-desc">
            Bridging donors and healthcare — managing blood supply, schedules, and inventory in real time.
        </p>

        <div class="icon-stage" id="iconStage">
            <img src="/gallery/icneutrallogin.gif" class="input-icon email-icon active" alt="Email icon" id="emailIcon">
            <img src="/gallery/charactersamaypassulit.gif" class="input-icon password-icon" alt="Password icon" id="passwordIcon">
        </div>

        <div style="display:flex;flex-direction:column;gap:8px;margin-top:18px;position:relative;z-index:1;">
            <div class="stat-pill">
                <i class="fas fa-tint" style="color:#fca5a5;font-size:13px;"></i>
                Blood Management System
            </div>
            <div class="stat-pill">
                <i class="fas fa-shield-alt" style="color:#fca5a5;font-size:13px;"></i>
                For thesis purposes only
            </div>
        </div>
    </div>

    <div class="right-panel">
        <div class="right-orb" style="width:180px;height:180px;top:-40px;right:-40px;"></div>
        <div class="right-orb" style="width:120px;height:120px;bottom:60px;left:-30px;animation-delay:1s;"></div>

        <a href="{{ url('/') }}"
           style="position:absolute;top:20px;right:24px;
                  display:inline-flex;align-items:center;gap:7px;
                  font-family:'Poppins',sans-serif;font-size:12px;font-weight:600;
                  color:#b91c1c;background:white;
                  border:1.5px solid #fca5a5;border-radius:999px;
                  padding:7px 16px;text-decoration:none;
                  box-shadow:0 2px 8px rgba(185,28,28,0.1);
                  transition:all 0.2s ease;z-index:10;"
           onmouseover="this.style.background='#b91c1c';this.style.color='white';this.style.borderColor='#b91c1c';this.style.boxShadow='0 4px 14px rgba(185,28,28,0.3)';"
           onmouseout="this.style.background='white';this.style.color='#b91c1c';this.style.borderColor='#fca5a5';this.style.boxShadow='0 2px 8px rgba(185,28,28,0.1)';">
            <i class="fas fa-home" style="font-size:11px;"></i> Home
        </a>

        <div class="login-card">
            <div style="margin-bottom:18px;">
                <p style="font-size:11px;color:#9ca3af;letter-spacing:2px;text-transform:uppercase;margin-bottom:4px;">Welcome back</p>
                <h2 style="font-size:22px;font-weight:800;color:#b91c1c;line-height:1.2;">
                    Sign in to your<br>account
                </h2>
                <p style="font-size:12px;color:#6b7280;margin-top:6px;">Enter your credentials to continue.</p>
            </div>

            @if(session('status'))
                <div class="alert-success" style="margin-bottom:16px;">
                    <i class="fas fa-check-circle"></i> {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert-error" style="margin-bottom:16px;">
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;font-weight:600;">
                        <i class="fas fa-exclamation-circle"></i> Please fix the following:
                    </div>
                    <ul style="list-style:disc;padding-left:20px;margin-top:4px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:14px;">
                    <div class="input-wrapper">
                        <i class="fas fa-envelope input-icon-left"></i>
                        <input type="email" name="email" placeholder="Email address"
                               class="input-field" id="emailInput" value="{{ old('email') }}" required>
                    </div>

                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon-left"></i>
                        <input type="password" name="password" placeholder="Password"
                               class="input-field" id="passwordInput" required>
                        <i class="fas fa-eye-slash input-icon-right" id="togglePassword"></i>
                    </div>

                    <div style="margin-top:4px;">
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

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Log In
                </button>
            </form>

            <div style="margin-top:12px;">
                <button type="button" onclick="toggleSample()" id="sampleToggle"
                    style="width:100%;display:flex;align-items:center;gap:8px;
                           background:linear-gradient(135deg,#fff1f2,#ffe4e6);
                           border:1px dashed #fca5a5;border-radius:12px;
                           padding:11px 16px;cursor:pointer;
                           font-family:'Poppins',sans-serif;font-size:13px;font-weight:600;
                           color:#b91c1c;transition:all 0.2s ease;">
                    <i class="fas fa-flask" style="font-size:13px;"></i>
                    <span style="flex:1;text-align:left;">Demo / Sample Accounts</span>
                    <i class="fas fa-chevron-down" id="sampleChevron" style="font-size:11px;transition:transform 0.3s;"></i>
                </button>

                <div id="samplePanel" style="display:none;margin-top:8px;border-radius:14px;overflow:hidden;border:1px solid #fecaca;">
                    <div style="padding:12px 14px;background:#fff7f7;border-bottom:1px solid #fecaca;">
                        <div style="margin-bottom:8px;">
                            <span style="display:inline-flex;align-items:center;gap:5px;
                                         background:linear-gradient(135deg,#b91c1c,#991b1b);
                                         color:white;font-size:11px;font-weight:700;
                                         padding:3px 10px;border-radius:999px;">
                                <i class="fas fa-user-md" style="font-size:10px;"></i> Healthcare
                            </span>
                        </div>
                        <div style="display:flex;flex-direction:column;gap:5px;">
                            <div style="display:flex;align-items:center;gap:8px;font-size:12px;color:#374151;">
                                <i class="fas fa-envelope" style="color:#b91c1c;width:14px;flex-shrink:0;"></i>
                                <span style="font-family:monospace;background:#fee2e2;padding:2px 8px;border-radius:6px;color:#b91c1c;font-weight:600;flex:1;">hcworker1&#64;gmail.com</span>
                                <button type="button" onclick="fillLogin('hcworker1@gmail.com','pass1234')"
                                    style="flex-shrink:0;font-size:11px;font-family:'Poppins',sans-serif;
                                           font-weight:600;color:#b91c1c;background:white;
                                           border:1px solid #fca5a5;border-radius:8px;
                                           padding:4px 12px;cursor:pointer;transition:all 0.2s;"
                                    onmouseover="this.style.background='#b91c1c';this.style.color='white';"
                                    onmouseout="this.style.background='white';this.style.color='#b91c1c';">
                                    Use
                                </button>
                            </div>
                            <div style="display:flex;align-items:center;gap:8px;font-size:12px;color:#374151;">
                                <i class="fas fa-lock" style="color:#b91c1c;width:14px;flex-shrink:0;"></i>
                                <span style="font-family:monospace;background:#fee2e2;padding:2px 8px;border-radius:6px;color:#b91c1c;font-weight:600;">pass1234</span>
                            </div>
                        </div>
                    </div>

                    <div style="padding:12px 14px;background:#fffbfb;">
                        <div style="margin-bottom:8px;">
                            <span style="display:inline-flex;align-items:center;gap:5px;
                                         background:linear-gradient(135deg,#dc2626,#b91c1c);
                                         color:white;font-size:11px;font-weight:700;
                                         padding:3px 10px;border-radius:999px;">
                                <i class="fas fa-hand-holding-heart" style="font-size:10px;"></i> Donor
                            </span>
                        </div>
                        <div style="display:flex;flex-direction:column;gap:5px;">
                            <div style="display:flex;align-items:center;gap:8px;font-size:12px;color:#374151;">
                                <i class="fas fa-envelope" style="color:#b91c1c;width:14px;flex-shrink:0;"></i>
                                <span style="font-family:monospace;background:#fee2e2;padding:2px 8px;border-radius:6px;color:#b91c1c;font-weight:600;flex:1;">donor1&#64;gmail.com</span>
                                <button type="button" onclick="fillLogin('donor1@gmail.com','pass1234')"
                                    style="flex-shrink:0;font-size:11px;font-family:'Poppins',sans-serif;
                                           font-weight:600;color:#b91c1c;background:white;
                                           border:1px solid #fca5a5;border-radius:8px;
                                           padding:4px 12px;cursor:pointer;transition:all 0.2s;"
                                    onmouseover="this.style.background='#b91c1c';this.style.color='white';"
                                    onmouseout="this.style.background='white';this.style.color='#b91c1c';">
                                    Use
                                </button>
                            </div>
                            <div style="display:flex;align-items:center;gap:8px;font-size:12px;color:#374151;">
                                <i class="fas fa-lock" style="color:#b91c1c;width:14px;flex-shrink:0;"></i>
                                <span style="font-family:monospace;background:#fee2e2;padding:2px 8px;border-radius:6px;color:#b91c1c;font-weight:600;">pass1234</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="divider">or</div>

            <div style="text-align:center;margin-bottom:6px;">
                <p style="font-size:12px;color:#6b7280;margin-bottom:8px;">
                    <i class="fas fa-user-plus" style="color:#b91c1c;margin-right:4px;"></i>
                    Don't have an account?
                </p>
                <a href="{{ route('signup.form') }}" class="btn-signup">
                    <i class="fas fa-user-edit"></i> Create Account
                </a>
            </div>
        </div>

        <p style="margin-top:12px;font-size:11px;color:#9ca3af;text-align:left;max-width:400px;">
            © 2025 B.A.S.I.C · All rights reserved ·
            <span style="color:#b91c1c;font-weight:600;">For thesis purposes only</span>
        </p>
    </div>

    @include('partials.chat')

    {!! app('captcha')->renderJs() !!}

<script>
document.addEventListener('DOMContentLoaded', function () {
    const emailInput    = document.getElementById('emailInput');
    const passwordInput = document.getElementById('passwordInput');
    const emailIcon     = document.getElementById('emailIcon');
    const passwordIcon  = document.getElementById('passwordIcon');
    const togglePw      = document.getElementById('togglePassword');

    function showEmail() {
        emailIcon.classList.add('active');
        passwordIcon.classList.remove('active');
    }
    function showPassword() {
        passwordIcon.classList.add('active');
        emailIcon.classList.remove('active');
    }

    emailInput.addEventListener('focus', showEmail);
    passwordInput.addEventListener('focus', showPassword);
    emailInput.addEventListener('blur', function () {
        if (document.activeElement !== passwordInput) showEmail();
    });

    togglePw.addEventListener('click', function () {
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            this.classList.replace('fa-eye-slash', 'fa-eye');
        } else {
            passwordInput.type = 'password';
            this.classList.replace('fa-eye', 'fa-eye-slash');
        }
    });

    window.fillLogin = function (email, password) {
        emailInput.value = email;
        passwordInput.value = password;
        passwordInput.dispatchEvent(new Event('focus'));
        [emailInput, passwordInput].forEach(el => {
            el.style.borderColor = '#22c55e';
            el.style.boxShadow = '0 0 0 3px rgba(34,197,94,0.15)';
            setTimeout(() => {
                el.style.borderColor = '';
                el.style.boxShadow = '';
            }, 1200);
        });
    };

    window.toggleSample = function () {
        const panel = document.getElementById('samplePanel');
        const chevron = document.getElementById('sampleChevron');
        const isOpen = panel.style.display !== 'none';
        panel.style.display = isOpen ? 'none' : 'block';
        chevron.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
    };

    const container = document.querySelector('.right-panel');
    for (let i = 0; i < 8; i++) {
        const cell = document.createElement('div');
        const size = Math.random() * 30 + 8;
        Object.assign(cell.style, {
            position: 'absolute',
            width: size + 'px',
            height: size + 'px',
            borderRadius: '50%',
            background: 'rgba(185,28,28,0.06)',
            left: Math.random() * 90 + '%',
            top: Math.random() * 90 + '%',
            pointerEvents: 'none',
            animation: `pulse-glow ${Math.random() * 4 + 3}s ease-in-out infinite`,
            animationDelay: Math.random() * 3 + 's',
            zIndex: '0',
        });
        container.appendChild(cell);
    }
});
</script>
</body>
</html>