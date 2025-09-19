<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Signup | PulsePoint</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fecaca 0%, #fee2e2 50%, #fef2f2 100%);
            cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="%23b91c1c" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>') 12 12, auto;
            min-height: 100vh;
        }

        .custom-cursor {
            cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="%23b91c1c" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>') 12 12, auto;
        }
        
        .pulse-glow {
            animation: pulse-glow 2s infinite;
        }
        
        @keyframes pulse-glow {
            0% { box-shadow: 0 0 5px rgba(185, 28, 28, 0.3); }
            50% { box-shadow: 0 0 20px rgba(185, 28, 28, 0.6), 0 0 30px rgba(185, 28, 28, 0.4); }
            100% { box-shadow: 0 0 5px rgba(185, 28, 28, 0.3); }
        }
        
        .signup-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(185, 28, 28, 0.1);
            transition: all 0.3s ease;
        }
        
        .signup-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(185, 28, 28, 0.15);
        }
        
        .input-group {
            position: relative;
            margin-bottom: 1.5rem;
        }
        
        .input-field {
            width: 100%;
            padding: 0.875rem 1rem 0.875rem 3.5rem;
            border: 2px solid #e5e7eb;
            border-radius: 0.75rem;
            background: rgba(255, 255, 255, 0.9);
            transition: all 0.3s ease;
            font-size: 1rem;
        }
        
        .input-field:focus {
            outline: none;
            border-color: #b91c1c;
            background: white;
            transform: scale(1.02);
            box-shadow: 0 4px 12px rgba(185, 28, 28, 0.2);
        }
        
        .input-field.valid {
            border-color: #22c55e;
            background: rgba(34, 197, 94, 0.05);
        }
        
        .input-field.invalid {
            border-color: #ef4444;
            background: rgba(239, 68, 68, 0.05);
        }
        
        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            transition: color 0.3s ease;
        }
        
        .input-field:focus + .input-icon {
            color: #b91c1c;
        }
        
        .input-field.valid + .input-icon {
            color: #22c55e;
        }
        
        .input-field.invalid + .input-icon {
            color: #ef4444;
        }
        
        .back-btn {
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        }
        
        .back-btn:hover {
            transform: translateX(-5px) scale(1.05);
        }
        
        .signup-btn {
            background: linear-gradient(135deg, #b91c1c 0%, #991b1b 100%);
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        }
        
        .signup-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(185, 28, 28, 0.3);
        }
        
        .signup-btn:disabled {
            background: #9ca3af;
            cursor: not-allowed;
            transform: none;
        }
        
        .password-strength {
            height: 4px;
            border-radius: 2px;
            margin-top: 0.5rem;
            transition: all 0.3s ease;
            background: #e5e7eb;
        }
        
        .strength-weak { 
            background: linear-gradient(90deg, #ef4444 25%, #e5e7eb 25%);
        }
        
        .strength-medium { 
            background: linear-gradient(90deg, #f59e0b 50%, #e5e7eb 50%);
        }
        
        .strength-strong { 
            background: linear-gradient(90deg, #10b981 75%, #e5e7eb 25%);
        }
        
        .strength-excellent { 
            background: #10b981;
        }
        
        .bg-gradient-radial {
            background: radial-gradient(circle, rgba(255,255,255,0.4) 0%, rgba(255,255,255,0) 70%);
        }
        
        .blood-drop {
            filter: drop-shadow(0 4px 8px rgba(185, 28, 28, 0.3));
        }
        
        
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            transform: translateX(400px);
            transition: transform 0.3s ease-out;
        }
        
        .notification.show {
            transform: translateX(0);
        }
        
        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.3);
            transform: scale(0);
            animation: ripple-animation 0.6s linear;
            pointer-events: none;
        }
        
        @keyframes ripple-animation {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
        
        .form-progress {
            height: 4px;
            background: #e5e7eb;
            border-radius: 2px;
            overflow: hidden;
            margin-bottom: 2rem;
        }
        
        .form-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #b91c1c, #991b1b);
            border-radius: 2px;
            transition: width 0.3s ease;
            width: 0%;
        }
        
        .field-check {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0;
            transition: all 0.3s ease;
        }
        
        .field-check.visible {
            opacity: 1;
        }
        
        .blood-character {
            transition: all 0.3s ease;
        }
        
        .blood-character:hover {
            transform: scale(1.1);
        }
    </style>
</head>
<body class="custom-cursor">
    <!-- Background Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-20 h-20 bg-white opacity-10 rounded-full pulse-glow"></div>
        <div class="absolute bottom-40 right-20 w-16 h-16 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay: 0.5s;"></div>
        <div class="absolute top-1/3 right-1/4 w-24 h-24 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay: 1s;"></div>
        <div class="absolute bg-gradient-radial w-full h-full"></div>
    </div>

    <!-- Header -->
    <header class="w-full bg-white shadow-lg sticky top-0 z-50">
        <div class="w-full px-6 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo and Back Button -->
                <div class="flex items-center gap-4">
                    <!-- Back Button -->
                    <button onclick="goBack()" class="back-btn flex items-center gap-2 px-4 py-2 text-[#b91c1c] hover:bg-[#fee2e2] rounded-full transition-all">
                        <i class="fas fa-arrow-left text-lg"></i>
                        <span class="hidden sm:inline">Back</span>
                    </button>
                    
                   <!-- Logo -->
<div class="flex items-center gap-3">
    <div class="w-12 h-12 bg-[#b91c1c] flex items-center justify-center rounded-full pulse-glow">
        <img src="{{ asset('gallery/character.png') }}" alt="PulsePoint Logo" class="w-8 h-8">
    </div>
    <div>
        <h1 class="text-2xl font-bold text-[#b91c1c]">PulsePoint</h1>
        <p class="text-sm text-gray-600">Blood Inventory Management System</p>
    </div>
</div>              

                <div class="flex justify-end gap-6">
                <a href="/" class="text-gray-700 hover:text-[#b91c1c] transition-colors flex items-center gap-2">
                    <i class="fas fa-home"></i>
                    <span>Home</span>
                </a>
                <a href="/login" class="px-4 py-2 text-[#b91c1c] border-2 border-[#b91c1c] rounded-full hover:bg-[#b91c1c] hover:text-white transition-all">
                    <i class="fas fa-sign-in-alt mr-2"></i>
                    Login
                </a>
            </div>
        </div>
        </div>
    </header>

    <div class="min-h-screen flex items-center justify-center p-6 relative z-10">
        <div class="w-full max-w-md">
            <!-- Signup Card -->
            <div class="signup-card rounded-2xl shadow-2xl p-8">
                <!-- Header with Blood Character -->
                <div class="text-center mb-8">
                    <!-- Blood Drop Character -->
                    <div class="blood-character mx-auto mb-4 w-24 h-24">
                        <img src="{{ asset('gallery/icneutral.gif') }}" alt="Blood Drop Character" class="w-full h-full object-contain blood-drop">
                    </div>
                    
                    <h2 class="text-3xl font-bold text-[#b91c1c] mb-2">Join PulsePoint!</h2>
                    <p class="text-gray-600 mb-4">Become a life-saving hero in your community</p>
                    
                    <!-- Form Progress -->
                    <div class="form-progress">
                        <div class="form-progress-bar" id="formProgress"></div>
                    </div>
                </div>

                <!-- Error Messages -->
                @if ($errors->any())
                    <div class="bg-red-50 border-2 border-red-200 text-red-800 p-4 rounded-xl mb-6">
                        <div class="flex items-center gap-2 mb-2">
                            <i class="fas fa-exclamation-circle text-red-500"></i>
                            <span class="font-semibold">Please fix the following errors:</span>
                        </div>
                        <ul class="list-disc ml-6 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li class="text-sm">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Signup Form -->
                <form action="{{ route('signup.store') }}" method="POST" id="signupForm">
                    @csrf   

                    <div class="input-group">
                        <input type="text" 
                               name="name" 
                               value="{{ old('name') }}"
                               placeholder="Enter your full name"
                               class="input-field" 
                               id="nameField"
                               required>
                        <i class="fas fa-user input-icon"></i>
                        <div class="field-check">
                            <i class="fas fa-check-circle text-green-500"></i>
                        </div>
                    </div>

                    <div class="input-group">
                        <input type="email" 
                               name="email" 
                               value="{{ old('email') }}"
                               placeholder="Enter your email address"
                               class="input-field"
                               id="emailField"
                               required>

                               
                        <i class="fas fa-envelope input-icon"></i>
                        <div class="field-check">
                            <i class="fas fa-check-circle text-green-500"></i>
                        </div>
                    </div>

                    <div class="input-group">
                        <input type="password" 
                               name="password"
                               placeholder="Create a strong password"
                               class="input-field"
                               id="passwordField"
                               required>
                        <i class="fas fa-lock input-icon"></i>
                        <button type="button" 
                                id="togglePassword" 
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-[#b91c1c] transition-colors">
                            <i class="fas fa-eye"></i>
                        </button>
                        <div class="password-strength" id="passwordStrength"></div>
                        <p class="text-xs text-gray-500 mt-2 flex items-center gap-1">
                            <i class="fas fa-info-circle"></i>
                            Minimum 8 characters with numbers and letters
                        </p>
                    </div>

                    <div class="input-group">
                        <input type="password" 
                               name="password_confirmation"
                               placeholder="Confirm your password"
                               class="input-field"
                               id="confirmPasswordField"
                               required>
                        <i class="fas fa-shield-alt input-icon"></i>
                        <div class="field-check">
                            <i class="fas fa-check-circle text-green-500"></i>
                        </div>
                    </div>

                    <!-- Terms Agreement -->
                    <div class="mb-6">
                        <label class="flex items-start gap-3 cursor-pointer">
                            <input type="checkbox" 
                                   class="mt-1 w-4 h-4 text-[#b91c1c] border-gray-300 rounded focus:ring-[#b91c1c]"
                                   id="termsCheck"
                                   required>
                            <span class="text-sm text-gray-700 leading-relaxed">
                                I agree to the 
                                <a href="#" class="text-[#b91c1c] hover:underline font-medium">Terms of Service</a> 
                                and 
                                <a href="#" class="text-[#b91c1c] hover:underline font-medium">Privacy Policy</a>, 
                                and confirm I am eligible to donate blood.
                            </span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            id="submitBtn"
                            class="signup-btn w-full text-white py-4 rounded-xl font-semibold text-lg flex items-center justify-center gap-2 relative overflow-hidden"
                            disabled>
                        <i class="fas fa-user-plus"></i>
                        <span id="buttonText">Create Donor Account</span>
                        <div id="buttonSpinner" class="hidden">
                            <i class="fas fa-spinner fa-spin"></i>
                        </div>
                    </button>
                </form>

                <!-- Login Link -->
                <div class="text-center mt-6 pt-6 border-t border-gray-200">
                    <p class="text-gray-600">
                        Already have an account? 
                        <a href="/login" class="text-[#b91c1c] font-semibold hover:text-[#991b1b] ml-1">
                            Sign in here
                        </a>
                    </p>
                </div>
            </div>

            <!-- Benefits Section -->
            <div class="mt-8 bg-white/90 backdrop-blur-sm rounded-xl p-6 shadow-lg">
                <h3 class="text-lg font-semibold text-[#b91c1c] mb-4 text-center">
                    <i class="fas fa-heart mr-2"></i>
                    Why Become a Donor?
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-center">
                    <div class="p-3">
                        <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-2">
                            <i class="fas fa-life-ring text-[#b91c1c]"></i>
                        </div>
                        <p class="text-sm font-medium text-gray-800">Save Lives</p>
                        <p class="text-xs text-gray-600">Help people</p>
                    </div>
                    <div class="p-3">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-2">
                            <i class="fas fa-heart text-green-600"></i>
                        </div>
                        <p class="text-sm font-medium text-gray-800">Health Benefits</p>
                        <p class="text-xs text-gray-600">Improve circulation</p>
                    </div>
                    <div class="p-3">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-2">
                            <i class="fas fa-users text-blue-600"></i>
                        </div>
                        <p class="text-sm font-medium text-gray-800">Community</p>
                        <p class="text-xs text-gray-600">Join the community with same goals</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notification -->
    <div id="notification" class="notification bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg">
        <i class="fas fa-check-circle mr-2"></i>
        <span id="notificationText">Form validation passed!</span>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('signupForm');
            const nameField = document.getElementById('nameField');
            const emailField = document.getElementById('emailField');
            const passwordField = document.getElementById('passwordField');
            const confirmPasswordField = document.getElementById('confirmPasswordField');
            const termsCheck = document.getElementById('termsCheck');
            const submitBtn = document.getElementById('submitBtn');
            const formProgress = document.getElementById('formProgress');
            const togglePassword = document.getElementById('togglePassword');
            const passwordStrength = document.getElementById('passwordStrength');

            // Back button functionality
            window.goBack = function() {
                if (history.length > 1) {
                    history.back();
                } else {
                    window.location.href = '/';
                }
            };

            // Form validation
            function validateField(field, validationFn) {
                const isValid = validationFn();
                const checkIcon = field.parentElement.querySelector('.field-check');
                
                if (isValid) {
                    field.classList.add('valid');
                    field.classList.remove('invalid');
                    checkIcon.classList.add('visible');
                } else {
                    field.classList.remove('valid');
                    field.classList.add('invalid');
                    checkIcon.classList.remove('visible');
                }
                
                updateProgress();
                return isValid;
            }

            // Name validation
            nameField.addEventListener('input', function() {
                validateField(this, () => this.value.trim().length >= 2);
            });

            // Email validation
            emailField.addEventListener('input', function() {
                validateField(this, () => {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    return emailRegex.test(this.value);
                });
            });

            // Password validation and strength
            passwordField.addEventListener('input', function() {
                const password = this.value;
                const strength = calculatePasswordStrength(password);
                
                passwordStrength.className = 'password-strength ' + strength.class;
                
                validateField(this, () => password.length >= 8);
                
                // Revalidate confirm password
                if (confirmPasswordField.value) {
                    validateField(confirmPasswordField, () => 
                        confirmPasswordField.value === password
                    );
                }
            });

            // Confirm password validation
            confirmPasswordField.addEventListener('input', function() {
                validateField(this, () => this.value === passwordField.value);
            });

            // Terms checkbox
            termsCheck.addEventListener('change', updateProgress);

            // Password strength calculation
            function calculatePasswordStrength(password) {
                if (password.length === 0) return { class: '', strength: 0 };
                
                let strength = 0;
                let className = '';
                
                if (password.length >= 8) strength++;
                if (/[a-z]/.test(password)) strength++;
                if (/[A-Z]/.test(password)) strength++;
                if (/[0-9]/.test(password)) strength++;
                if (/[^A-Za-z0-9]/.test(password)) strength++;
                
                if (strength <= 2) className = 'strength-weak';
                else if (strength === 3) className = 'strength-medium';
                else if (strength === 4) className = 'strength-strong';
                else className = 'strength-excellent';
                
                return { class: className, strength };
            }

            // Toggle password visibility
            togglePassword.addEventListener('click', function() {
                const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordField.setAttribute('type', type);
                
                const icon = this.querySelector('i');
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
            });

            // Update form progress
            function updateProgress() {
                let progress = 0;
                const fields = [nameField, emailField, passwordField, confirmPasswordField];
                
                fields.forEach(field => {
                    if (field.classList.contains('valid')) progress += 20;
                });
                
                if (termsCheck.checked) progress += 20;
                
                formProgress.style.width = progress + '%';
                submitBtn.disabled = progress < 100;
            }

            // Form submission
            form.addEventListener('submit', function(e) {
                const buttonText = document.getElementById('buttonText');
                const buttonSpinner = document.getElementById('buttonSpinner');
                
                buttonText.classList.add('hidden');
                buttonSpinner.classList.remove('hidden');
                submitBtn.disabled = true;
            });

            // Button ripple effect
            submitBtn.addEventListener('click', function(e) {
                if (!this.disabled) {
                    const rect = this.getBoundingClientRect();
                    const ripple = document.createElement('span');
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;
                    
                    ripple.style.width = ripple.style.height = size + 'px';
                    ripple.style.left = x + 'px';
                    ripple.style.top = y + 'px';
                    ripple.classList.add('ripple');
                    
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                }
            });

            // Show notification function
            function showNotification(message, type = 'success') {
                const notification = document.getElementById('notification');
                const notificationText = document.getElementById('notificationText');
                
                notification.className = `notification px-6 py-3 rounded-lg shadow-lg ${
                    type === 'success' ? 'bg-green-500' : 'bg-red-500'
                } text-white`;
                
                notificationText.textContent = message;
                notification.classList.add('show');
                
                setTimeout(() => {
                    notification.classList.remove('show');
                }, 3000);
            }

            // Initial progress update
            updateProgress();
        });
    </script>
</body>
</html>