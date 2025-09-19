<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | PulsePoint</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to bottom, #fecaca, #fee2e2, #fef2f2);
            min-height: 100vh;
        }
        
        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(2deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }
        
        .pulse-glow {
            animation: pulse-glow 2s infinite;
        }   
        
        @keyframes pulse-glow {
            0% { box-shadow: 0 0 5px rgba(185, 28, 28, 0.3); }
            50% { box-shadow: 0 0 20px rgba(185, 28, 28, 0.6), 0 0 30px rgba(185, 28, 28, 0.4); }
            100% { box-shadow: 0 0 5px rgba(185, 28, 28, 0.3); }
        }
        
        .slide-up {
            animation: slideUp 0.6s ease-out forwards;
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
        
        .nav-item {
            position: relative;
            overflow: hidden;
        }
        
        .nav-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .nav-item:hover::before {
            left: 100%;
        }
        
        .login-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            backdrop-filter: blur(10px);
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.27, 1.55);
            border-left: 4px solid #b91c1c;
        }
        
        .input-field {
            transition: all 0.3s ease;
            border-bottom: 2px solid #F08A8A;
            background: rgba(255, 255, 255, 0.5);
        }
        
        .input-field:focus {
            border-bottom: 2px solid #b91c1c;
            box-shadow: 0 5px 15px rgba(185, 28, 28, 0.1);
        }
        
        .btn-login {
            background: linear-gradient(to right, #8B0000, #b91c1c, #991b1b);
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(185, 28, 28, 0.4);
            position: relative;
            overflow: hidden;
        }
        
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(185, 28, 28, 0.6);
        }
        
        .btn-login:after {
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
        
        .btn-login:hover:after {
            left: 120%;
        }
        
        .icon-container {
            position: relative;
            height: 140px;
            margin-bottom: 10px;
        }

         .email-icon {
            width: 100px;
            height: 100px;
        }

        .password-icon {
            width: 180px;  /* Adjust to your preference */
            height: 150px; /* Adjust to your preference */
        }
        
        .input-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0;
            transition: all 0.5s ease;
            filter: drop-shadow(0 5px 10px rgba(185, 28, 28, 0.3));
        }

        
        
        .input-icon.active {
            opacity: 1;
            animation: bounce 1s ease;
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {transform: translateY(-50%) translateX(-50%);}
            40% {transform: translateY(-55%) translateX(-50%);}
            60% {transform: translateY(-53%) translateX(-50%);}
        }
        
        .bg-gradient-radial {
            background: radial-gradient(circle, rgba(255,255,255,0.4) 0%, rgba(255,255,255,0) 70%);
        }
        
        .floating {
            animation: float 6s ease-in-out infinite;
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
        
        .blood-cell {
            position: absolute;
            border-radius: 50%;
            background: rgba(185, 28, 28, 0.1);
            animation: float 15s infinite linear;
            z-index: 0;
        }
        
        /* New hover effects */
        .btn-social {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-social:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 10px 20px rgba(185, 28, 28, 0.2);
        }
        
        .btn-social::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: all 0.5s;
        }
        
        .btn-social:hover::before {
            left: 100%;
        }
        
        .icon-hover {
            transition: all 0.3s ease;
        }
        
        .icon-hover:hover {
            transform: scale(1.2) rotate(5deg);
            color: #b91c1c;
        }
        
        .forgot-link {
            transition: all 0.3s ease;
            position: relative;
        }
        
        .forgot-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1px;
            background: #b91c1c;
            transition: width 0.3s ease;
        }
        
        .forgot-link:hover::after {
            width: 100%;
        }
        
        .remember-check {
            accent-color: #b91c1c;
            transition: all 0.3s ease;
        }
        
        .remember-check:hover {
            transform: scale(1.2);
        }
        
        .pulse-icon {
            animation: pulse-icon 2s infinite;
        }
        
        @keyframes pulse-icon {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body class="text-gray-800 font-sans">

    <!-- Animated blood cells in background -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-20 h-20 bg-[#b91c1c] opacity-10 rounded-full pulse-glow"></div>
        <div class="absolute bottom-40 right-20 w-16 h-16 bg-[#b91c1c] opacity-10 rounded-full pulse-glow" style="animation-delay: 0.5s;"></div>
        <div class="absolute top-1/3 right-1/4 w-24 h-24 bg-[#b91c1c] opacity-10 rounded-full pulse-glow" style="animation-delay: 1s;"></div>
        <div class="absolute bg-gradient-radial w-full h-full"></div>
        
        <!-- Blood cells will be generated by JavaScript -->
    </div>

    <!-- Navbar -->
    <nav class="w-full flex justify-between items-center px-8 py-4 bg-white/90 backdrop-blur-sm z-10 relative shadow-md">
        <!-- Logo -->
        <div class="flex items-center gap-2">
            <div class="w-10 h-10 bg-[#b91c1c] flex items-center justify-center rounded-full pulse-glow">
                <img src="/gallery/character.png" alt="PulsePoint Logo" class="h-6 w-6 object-contain">
            </div>
            <span class="font-bold text-2xl text-[#b91c1c]">PulsePoint</span>
        </div>

        <!-- Nav links with icons -->
        <div class="hidden md:flex gap-6 items-center">
            <a href="{{ url('/') }}" class="nav-link hover:text-[#b91c1c] font-medium flex items-center gap-2">
                <i class="fas fa-home icon-hover"></i> Home
            </a>
        
        </div>
    </nav>

   <!-- Login Section -->
<div class="flex items-center justify-center min-h-screen py-8 z-10 relative px-4">
    <div class="login-card rounded-2xl shadow-2xl overflow-hidden p-10 w-full max-w-md slide-up">
        <div class="text-center mb-8">
            <div class="flex justify-center mb-4">
                <div class=" items-center justify-center">
            
                </div>
            </div>
            <h2 class="text-3xl font-bold text-[#b91c1c] mb-2 flex items-center justify-center gap-2">
                <i class="fas fa-sign-in-alt"></i> Welcome Back!
            </h2>
            <p class="text-gray-600 flex items-center justify-center gap-2">
                <i class="fas fa-hand-wave"></i> Sign in to your PulsePoint account
            </p>
        </div>
        
        <!-- Icon container with animated icons -->
        <div class="icon-container">
            <img src="/gallery/icneutrallogin.gif" class="input-icon email-icon active" alt="Email icon">
            <img src="/gallery/charactersamaypassulit.gif" class="input-icon password-icon" alt="Password icon">
        </div>

        <!-- Flash Message -->
        @if (session('status'))
            <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6 text-sm border-l-4 border-green-500 flex items-center">
                <i class="fas fa-check-circle mr-2"></i> {{ session('status') }}
            </div>
        @endif

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6 text-sm border-l-4 border-red-500">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <span>Please fix the following errors:</span>
                </div>
                <ul class="mt-2 ml-5 list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf
            <div class="relative">
                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-[#b91c1c]">
                    <i class="far fa-envelope text-lg"></i>
                </div>
                <input type="email" name="email" placeholder="Email address"
                       class="w-full pl-12 pr-4 py-4 input-field focus:outline-none rounded-lg" required />
                <div class="absolute right-3 top-4 text-gray-400">
                    <i class="fas fa-user-circle"></i>
                </div>
            </div>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-[#b91c1c]">
                    <i class="fas fa-lock text-lg"></i>
                </div>
                <input type="password" name="password" placeholder="Password"
                       class="w-full pl-12 pr-4 py-4 input-field focus:outline-none rounded-lg" required />
                <div class="absolute right-3 top-4 text-gray-400">
                    <i class="fas fa-eye-slash cursor-pointer" id="togglePassword"></i>
                </div>
            </div>

           

            <button type="submit"
                    class="w-full py-4 btn-login text-white rounded-xl font-semibold text-lg hover-scale flex items-center justify-center gap-2">
                <i class="fas fa-sign-in-alt"></i> Log In
            </button>
        </form>

        <div class="relative my-6">
            <div class="absolute inset-0 flex items-center">
                
            </div>
            
        </div>

       

        
            <p class="text-gray-600 flex items-center justify-center gap-2">
                <i class="fas fa-user-plus"></i> Don't have an account?
            </p>
            <a href="{{ route('signup.form') }}" class="inline-block mt-3 px-6 py-3 border-2 border-[#b91c1c] text-[#b91c1c] rounded-xl font-semibold hover:bg-[#b91c1c] hover:text-white transition-all duration-300 hover-scale flex items-center justify-center gap-2">
                <i class="fas fa-user-edit"></i> Create Account
            </a>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="text-center py-6 text-gray-600 text-sm relative z-10">
    <div class="flex justify-center gap-6 mb-4">
        <a href="#" class="icon-hover"><i class="fab fa-facebook-f"></i></a>
        <a href="#" class="icon-hover"><i class="fab fa-twitter"></i></a>
        <a href="#" class="icon-hover"><i class="fab fa-instagram"></i></a>
        <a href="#" class="icon-hover"><i class="fab fa-linkedin-in"></i></a>
    </div>
    <p>© 2024 PulsePoint. All rights reserved.</p>
</footer>

<!-- Notification -->
<div id="notification" class="notification bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg">
    <i class="fas fa-check-circle mr-2"></i>
    <span id="notificationText">Action completed successfully!</span>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const emailInput = document.querySelector('input[name="email"]');
  const passwordInput = document.querySelector('input[name="password"]');
  const emailIcon = document.querySelector('.email-icon');
  const passwordIcon = document.querySelector('.password-icon');
  const togglePassword = document.getElementById('togglePassword');
  
  // Create animated blood cells in background
  createBloodCells();
  
  // Slide-up animation for login card
  const loginCard = document.querySelector('.slide-up');
  setTimeout(() => {
    loginCard.style.opacity = '1';
    loginCard.style.transform = 'translateY(0)';
  }, 100);
  
  // Switch to email icon when email input is focused
  emailInput.addEventListener('focus', function() {
    emailIcon.classList.add('active');
    passwordIcon.classList.remove('active');
  });
  
  // Switch to password icon when password input is focused
  passwordInput.addEventListener('focus', function() {
    emailIcon.classList.remove('active');
    passwordIcon.classList.add('active');
  });
  
  // If user goes back to email input, switch icon again
  emailInput.addEventListener('blur', function() {
    if (passwordInput !== document.activeElement) {
      emailIcon.classList.add('active');
      passwordIcon.classList.remove('active');
    }
  });
  
  // Toggle password visibility
  togglePassword.addEventListener('click', function() {
    if (passwordInput.type === 'password') {
      passwordInput.type = 'text';
      this.classList.remove('fa-eye-slash');
      this.classList.add('fa-eye');
    } else {
      passwordInput.type = 'password';
      this.classList.remove('fa-eye');
      this.classList.add('fa-eye-slash');
    }
  });
  
  // Function to create floating blood cells in background
  function createBloodCells() {
    const container = document.querySelector('.fixed.inset-0');
    const cellCount = 12;
    
    for (let i = 0; i < cellCount; i++) {
      const cell = document.createElement('div');
      cell.classList.add('blood-cell');
      
      // Random properties for each cell
      const size = Math.random() * 40 + 10;
      const left = Math.random() * 100;
      const animationDelay = Math.random() * 15;
      const animationDuration = Math.random() * 20 + 15;
      
      cell.style.width = `${size}px`;
      cell.style.height = `${size}px`;
      cell.style.left = `${left}%`;
      cell.style.animationDelay = `${animationDelay}s`;
      cell.style.animationDuration = `${animationDuration}s`;
      
      container.appendChild(cell);
    }
  }
  
  // Add hover effects to interactive elements
  const hoverElements = document.querySelectorAll('.hover-scale');
  
  hoverElements.forEach(element => {
    element.addEventListener('mouseenter', function() {
      this.style.transform = 'translateY(-5px) scale(1.02)';
    });
    
    element.addEventListener('mouseleave', function() {
      this.style.transform = 'translateY(0) scale(1)';
    });
  });
  
  // Add effects to social buttons
  const socialButtons = document.querySelectorAll('.btn-social');
  socialButtons.forEach(button => {
    button.addEventListener('mouseenter', function() {
      this.querySelector('i').style.transform = 'scale(1.2)';
    });
    
    button.addEventListener('mouseleave', function() {
      this.querySelector('i').style.transform = 'scale(1)';
    });
  });
});
</script>
        
</body>
</html>