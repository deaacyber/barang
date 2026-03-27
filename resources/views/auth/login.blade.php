<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Manajemen Barang Pro.com</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite('resources/css/app.css')
    <style>
        /* ... Style CSS Anda yang lama tetap sama ... */
        body {
            background: linear-gradient(-45deg, #0f172a, #1e293b, #1e1b4b, #0f172a);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
        }

        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .input-gradient-focus:focus-within {
            border-color: rgba(255, 255, 255, 0.5);
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.1);
        }

        #loginBtn {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        #loginBtn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(255, 255, 255, 0.3);
        }

        #loginBtn:active:not(:disabled) {
            transform: translateY(0);
        }

        .loading-pulse {
            animation: pulse 1.5s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: .5; }
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    
    <div id="bg-target" class="login-bg-container absolute inset-0 -z-10">
        <div class="bg-overlay"></div>
    </div>

    <div class="glass-card w-full max-w-md p-8 md:p-12 rounded-[2.5rem] shadow-2xl">
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white/10 rounded-2xl mb-4 border border-white/20">
                <i class="fas fa-boxes-stacked text-white text-2xl"></i>
            </div>
            <h1 class="text-4xl font-extrabold text-white tracking-tight mb-2">Welcome Back</h1>
            <p class="text-white/50 text-sm font-medium">Manajemen Barang Pro.com</p>
        </div>
        
        <form id="loginForm" method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf
            
            <div class="relative group input-gradient-focus rounded-2xl transition-all">
                <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                    <i class="fas fa-user text-white/30 group-focus-within:text-white transition-colors"></i>
                </div>
                <input type="text" name="username" placeholder="Username" required
                       class="w-full pl-12 pr-6 py-4 bg-white/5 border border-white/10 rounded-2xl text-white placeholder-white/30 outline-none transition-all">
            </div>
            
            <div class="relative group input-gradient-focus rounded-2xl transition-all">
                <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                    <i class="fas fa-lock text-white/30 group-focus-within:text-white transition-colors"></i>
                </div>
                
                <input type="password" name="password" id="passwordInput" placeholder="Password" required
                       class="w-full pl-12 pr-12 py-4 bg-white/5 border border-white/10 rounded-2xl text-white placeholder-white/30 outline-none transition-all">
                
                <div class="absolute inset-y-0 right-0 pr-5 flex items-center cursor-pointer z-10" id="togglePassword">
                    <i class="fas fa-eye text-white/30 hover:text-white transition-colors"></i>
                </div>
            </div>
            
            <button type="submit" id="loginBtn"
                    class="w-full py-4 bg-white text-slate-900 font-bold rounded-2xl transition-all shadow-xl text-lg flex items-center justify-center space-x-2">
                <span id="btnText">Masuk Ke Sistem</span>
            </button>
        </form>

        <p class="text-center mt-8 text-white/30 text-xs">
            &copy; 2026 Pro.com - Inventory Solution
        </p>
    </div>

    <script>
        // 3. Script untuk logika Show/Hide Password
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#passwordInput');

        togglePassword.addEventListener('click', function () {
            // Cek tipe saat ini, jika password ubah ke text, dan sebaliknya
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Ubah ikon mata (buka/tutup)
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });

        // Script Submit Form yang lama
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const btn = document.getElementById('loginBtn');
            const btnText = document.getElementById('btnText');
            
            btn.disabled = true;
            btn.classList.add('loading-pulse');
            btnText.innerHTML = '<i class="fas fa-circle-notch animate-spin mr-2"></i> Memproses...';

            setTimeout(() => {
                this.submit(); 
            }, 800); 
        });
    </script>
</body>
</html>