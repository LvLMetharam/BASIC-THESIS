<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Account Settings | PulsePoint</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            min-height: 100vh;
            color: #374151;
            position: relative;
            overflow-x: hidden;
        }
        
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 100%;
            background: 
                radial-gradient(circle at 15% 50%, rgba(255, 255, 255, 0.4) 0%, transparent 25%),
                radial-gradient(circle at 85% 30%, rgba(255, 255, 255, 0.3) 0%, transparent 25%);
            z-index: -1;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .pulse-glow {
            animation: pulse-glow 3s infinite;
        }   
        
        @keyframes pulse-glow {
            0% { box-shadow: 0 0 10px rgba(185, 28, 28, 0.3); }
            50% { box-shadow: 0 0 20px rgba(185, 28, 28, 0.5); }
            100% { box-shadow: 0 0 10px rgba(185, 28, 28, 0.3); }
        }
        
        .slide-up {
            animation: slideUp 0.8s ease-out forwards;
            opacity: 0;
            transform: translateY(30px);
        }
        
        @keyframes slideUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .hover-scale {
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        }
        
        .hover-scale:hover {
            transform: translateY(-5px) scale(1.02);
        }
        
        .settings-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.27, 1.55);
            border: 1px solid rgba(185, 28, 28, 0.2);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }
        
        .input-field {
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.7);
            border: 1px solid rgba(185, 28, 28, 0.2);
            color: #374151;
        }
        
        .input-field:focus {
            border-color: #b91c1c;
            box-shadow: 0 0 0 3px rgba(185, 28, 28, 0.2);
        }
        
        .btn-primary {
            background: linear-gradient(to right, #8B0000, #b91c1c, #991b1b);
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(185, 28, 28, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(185, 28, 28, 0.4);
        }
        
        .btn-primary:after {
            content: '';
            position: absolute;
            top: -50%;
            left: -60%;
            width: 20%;
            height: 200%;
            background: rgba(255,255,255,0.3);
            transform: rotate(30deg);
            transition: all 0.5s;
        }
        
        .btn-primary:hover:after {
            left: 120%;
        }
        
        .profile-picture {
            transition: all 0.5s ease;
            border: 3px solid rgba(185, 28, 28, 0.2);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .profile-picture:hover {
            border-color: #b91c1c;
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(185, 28, 28, 0.3);
        }
        
        .file-upload {
            position: relative;
            overflow: hidden;
            display: inline-block;
            cursor: pointer;
        }
        
        .file-input {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }
        
        .icon-hover {
            transition: all 0.3s ease;
        }
        
        .icon-hover:hover {
            transform: scale(1.2);
            color: #b91c1c;
        }
        
        .tab-button {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .tab-button::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: #b91c1c;
            transition: width 0.3s ease;
        }
        
        .tab-button.active::after {
            width: 100%;
        }
        
        .tab-button:hover::after {
            width: 100%;
        }
        
        .back-btn {
            transition: all 0.3s ease;
        }
        
        .back-btn:hover {
            transform: translateX(-5px);
        }
        
        .role-badge {
            transition: all 0.3s ease;
            background: linear-gradient(to right, #8B0000, #b91c1c);
        }
        
        .role-badge:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(185, 28, 28, 0.2);
        }
        
        .premium-glow {
            box-shadow: 0 0 30px rgba(185, 28, 28, 0.15);
        }
        
        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: -1;
            overflow: hidden;
        }
        
        .shape {
            position: absolute;
            opacity: 0.1;
            background: linear-gradient(45deg, #b91c1c, #8B0000);
            border-radius: 50%;
        }
        
        .shape:nth-child(1) {
            width: 200px;
            height: 200px;
            top: -100px;
            left: -100px;
            animation: float 15s infinite ease-in-out;
        }
        
        .shape:nth-child(2) {
            width: 150px;
            height: 150px;
            bottom: -75px;
            right: -75px;
            animation: float 18s infinite ease-in-out reverse;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(5deg); }
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(185, 28, 28, 0.15);
        }
    </style>
</head>
<body class="font-sans">

    <!-- Floating shapes in background -->
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <!-- Back Button -->
    <div class="container mx-auto px-4 py-6">
        <a href="{{ url()->previous() }}" class="back-btn inline-flex items-center text-[#b91c1c] font-semibold hover:text-[#8B0000] transition-all">
            <i class="fas fa-arrow-left mr-2"></i> Back to Dashboard
        </a>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8 max-w-5xl">
        <div class="text-center mb-10 slide-up">
            <h1 class="text-4xl font-bold text-[#b91c1c] mb-4 flex items-center justify-center gap-3">
                <i class="fas fa-user-cog"></i> Account Settings
            </h1>
            <p class="text-gray-600 text-lg">Manage your profile and security preferences</p>
        </div>

        <!-- Profile Card -->
        <div class="settings-card rounded-2xl overflow-hidden p-8 mb-10 slide-up premium-glow" style="animation-delay: 0.1s;">
            <div class="flex flex-col md:flex-row items-center md:items-start gap-8">
                <!-- Profile Picture -->
                <div class="relative">
                    @if($user->profile_picture)
                        <img src="{{ asset('storage/'.$user->profile_picture) }}" 
                             class="w-32 h-32 rounded-full object-cover profile-picture shadow-lg">
                    @else
                        <div class="w-32 h-32 rounded-full bg-gradient-to-br from-[#f8bebe] to-[#fecaca] flex items-center justify-center text-gray-500 profile-picture shadow-lg">
                            <i class="fas fa-user text-4xl"></i>
                        </div>
                    @endif
                    
                    <!-- Upload Badge -->
                    <div class="absolute -bottom-2 -right-2 bg-[#b91c1c] text-white rounded-full p-2 shadow-lg cursor-pointer file-upload" title="Change profile picture">
                        <i class="fas fa-camera"></i>
                        <input type="file" name="profile_picture" class="file-input" id="profile-upload">
                    </div>
                </div>
                
                <!-- User Info -->
                <div class="text-center md:text-left flex-1">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2 flex items-center justify-center md:justify-start gap-2">
                        <i class="fas fa-user text-[#b91c1c]"></i> {{ $user->name }}
                    </h2>
                    <p class="text-gray-600 mb-3 flex items-center justify-center md:justify-start gap-2">
                        <i class="fas fa-envelope"></i> {{ $user->email }}
                    </p>
                    <span class="role-badge inline-flex items-center px-3 py-1 text-white rounded-full text-sm font-medium">
                        <i class="fas fa-shield-alt mr-1"></i> {{ ucfirst($user->role) }}
                    </span>
                    
                    <p class="text-sm text-gray-500 mt-4 flex items-center justify-center md:justify-start gap-2">
                        <i class="fas fa-info-circle"></i> Member since {{ $user->created_at->format('F Y') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Settings Tabs -->
        <div class="flex border-b border-gray-200 mb-8 slide-up" style="animation-delay: 0.2s;">
            <button id="profile-tab" class="tab-button active px-6 py-3 text-lg font-medium text-[#b91c1c] flex items-center gap-2">
                <i class="fas fa-user-edit"></i> Profile Information
            </button>
            <button id="password-tab" class="tab-button px-6 py-3 text-lg font-medium text-gray-500 flex items-center gap-2">
                <i class="fas fa-lock"></i> Change Password
            </button>
        </div>

        <!-- Profile Information Section -->
        <div id="profile-section" class="settings-card rounded-2xl p-8 mb-8 slide-up premium-glow" style="animation-delay: 0.3s;">
            <h2 class="text-xl font-semibold mb-6 flex items-center gap-2 text-gray-800">
                <i class="fas fa-user-edit text-[#b91c1c]"></i> Edit Profile Information
            </h2>

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6 flex items-center glass-effect">
                    <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('account.update') }}" method="POST" enctype="multipart/form-data" id="profile-form">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block font-medium mb-2 flex items-center gap-2 text-gray-700">
                            <i class="fas fa-signature text-[#b91c1c]"></i> Full Name
                        </label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                            class="w-full input-field rounded-lg p-3 focus:outline-none" required>
                    </div>

                    <div>
                        <label class="block font-medium mb-2 flex items-center gap-2 text-gray-700">
                            <i class="fas fa-envelope text-[#b91c1c]"></i> Email Address
                        </label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                            class="w-full input-field rounded-lg p-3 focus:outline-none" required>
                    </div>
                </div>

                <div class="mt-6">
                    <label class="block font-medium mb-2 flex items-center gap-2 text-gray-700">
                        <i class="fas fa-image text-[#b91c1c]"></i> Profile Picture
                    </label>
                    <div class="file-upload bg-gray-50 rounded-lg p-4 text-center border-2 border-dashed border-gray-300 hover:border-[#b91c1c] transition-colors">
                        <i class="fas fa-cloud-upload-alt text-3xl text-[#b91c1c] mb-2"></i>
                        <p class="text-gray-600">Click to upload or drag and drop</p>
                        <p class="text-sm text-gray-500">SVG, PNG, JPG or GIF (max. 5MB)</p>
                        <input type="file" name="profile_picture" class="file-input" id="profile-picture-upload">
                    </div>
                </div>

                <div class="mt-8">
                    <button type="submit" class="btn-primary text-white px-6 py-3 rounded-xl font-semibold flex items-center gap-2 hover-scale">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>

        <!-- Change Password Section -->
        <div id="password-section" class="settings-card rounded-2xl p-8 mb-8 hidden slide-up premium-glow" style="animation-delay: 0.4s;">
            <h2 class="text-xl font-semibold mb-6 flex items-center gap-2 text-gray-800">
                <i class="fas fa-lock text-[#b91c1c]"></i> Change Password
            </h2>

            <form action="{{ route('account.password') }}" method="POST" id="password-form">
                @csrf
                <div class="space-y-6">
                    <div>
                        <label class="block font-medium mb-2 flex items-center gap-2 text-gray-700">
                            <i class="fas fa-key text-[#b91c1c]"></i> Current Password
                        </label>
                        <div class="relative">
                            <input type="password" name="current_password" class="w-full input-field rounded-lg p-3 focus:outline-none pr-10" required>
                            <i class="fas fa-eye-slash absolute right-3 top-3.5 text-gray-400 cursor-pointer toggle-password"></i>
                        </div>
                    </div>

                    <div>
                        <label class="block font-medium mb-2 flex items-center gap-2 text-gray-700">
                            <i class="fas fa-lock text-[#b91c1c]"></i> New Password
                        </label>
                        <div class="relative">
                            <input type="password" name="new_password" class="w-full input-field rounded-lg p-3 focus:outline-none pr-10" required>
                            <i class="fas fa-eye-slash absolute right-3 top-3.5 text-gray-400 cursor-pointer toggle-password"></i>
                        </div>
                    </div>

                    <div>
                        <label class="block font-medium mb-2 flex items-center gap-2 text-gray-700">
                            <i class="fas fa-lock text-[#b91c1c]"></i> Confirm New Password
                        </label>
                        <div class="relative">
                            <input type="password" name="new_password_confirmation" class="w-full input-field rounded-lg p-3 focus:outline-none pr-10" required>
                            <i class="fas fa-eye-slash absolute right-3 top-3.5 text-gray-400 cursor-pointer toggle-password"></i>
                        </div>
                    </div>

                    <div class="mt-8">
                        <button type="submit" class="btn-primary text-white px-6 py-3 rounded-xl font-semibold flex items-center gap-2 hover-scale">
                            <i class="fas fa-sync-alt"></i> Update Password
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-6 text-gray-600 text-sm mt-10">
        <p>© 2024 PulsePoint. All rights reserved. <span class="text-[#b91c1c]">Premium Healthcare Solution</span></p>
    </footer>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab functionality
    const profileTab = document.getElementById('profile-tab');
    const passwordTab = document.getElementById('password-tab');
    const profileSection = document.getElementById('profile-section');
    const passwordSection = document.getElementById('password-section');
    
    profileTab.addEventListener('click', function() {
        profileTab.classList.add('active', 'text-[#b91c1c]');
        profileTab.classList.remove('text-gray-500');
        passwordTab.classList.remove('active', 'text-[#b91c1c]');
        passwordTab.classList.add('text-gray-500');
        profileSection.classList.remove('hidden');
        passwordSection.classList.add('hidden');
    });
    
    passwordTab.addEventListener('click', function() {
        passwordTab.classList.add('active', 'text-[#b91c1c]');
        passwordTab.classList.remove('text-gray-500');
        profileTab.classList.remove('active', 'text-[#b91c1c]');
        profileTab.classList.add('text-gray-500');
        passwordSection.classList.remove('hidden');
        profileSection.classList.add('hidden');
    });
    
    // Toggle password visibility
    const togglePasswordButtons = document.querySelectorAll('.toggle-password');
    togglePasswordButtons.forEach(button => {
        button.addEventListener('click', function() {
            const input = this.previousElementSibling;
            if (input.type === 'password') {
                input.type = 'text';
                this.classList.remove('fa-eye-slash');
                this.classList.add('fa-eye');
            } else {
                input.type = 'password';
                this.classList.remove('fa-eye');
                this.classList.add('fa-eye-slash');
            }
        });
    });
    
    // File upload preview
    const profileUpload = document.getElementById('profile-picture-upload');
    if (profileUpload) {
        profileUpload.addEventListener('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    document.querySelector('.profile-picture').src = event.target.result;
                }
                reader.readAsDataURL(e.target.files[0]);
            }
        });
    }
    
    // Slide-up animations
    const slideUpElements = document.querySelectorAll('.slide-up');
    slideUpElements.forEach((element, index) => {
        setTimeout(() => {
            element.style.opacity = '1';
            element.style.transform = 'translateY(0)';
        }, index * 100 + 100);
    });
    
    // Add hover effects
    const hoverElements = document.querySelectorAll('.hover-scale');
    hoverElements.forEach(element => {
        element.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px) scale(1.02)';
        });
        
        element.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
});
</script>
        
</body>
</html>