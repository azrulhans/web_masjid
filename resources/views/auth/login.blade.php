<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login</title>
    <!-- Favicon -->
    <link rel="icon" type="img/logo.jpg" href="{{ asset('img/logo.jpg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            margin: 0;
            font-family: 'Figtree', sans-serif;
        }
        .login-container {
            display: flex;
            min-height: 100vh;
        }
        .login-left {
            flex: 0.7; /* 70% di desktop */
            background: url('{{ asset('img/foto_gta.jpg') }}') no-repeat center center;
            background-size: cover;
        }
        .login-right {
            flex: 0.3; /* 30% di desktop */
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            padding: 2rem;
        }
        .login-box {
            width: 100%;
            max-width: 380px;
        }
        .login-title {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
            text-align: center;
            color: #333;
        }
        .login-subtitle {
            text-align: center;
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 2rem;
        }
        .btn-login {
            background: #ff9800;
            color: #fff;
            font-weight: bold;
            width: 100%;
            padding: 0.75rem;
            border-radius: 0.375rem;
            transition: 0.3s;
            border: none;
        }
        .btn-login:hover {
            background: #e68900;
        }
        .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
            color: #555;
        }
        footer {
            text-align: center;
            font-size: 0.75rem;
            color: #666;
            margin-top: 2rem;
        }

        /* Responsif Tablet */
        @media (max-width: 992px) {
            .login-left {
                flex: 0.5;
            }
            .login-right {
                flex: 0.5;
            }
        }

        /* Responsif Mobile */
        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }
            .login-left {
                height: 40vh;
                flex: none;
            }
            .login-right {
                flex: none;
                width: 100%;
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Bagian Kiri: Foto -->
        <div class="login-left"></div>

        <!-- Bagian Kanan: Form Login -->
        <div class="login-right">
            <div class="login-box">
                <h2 class="login-title">Admin Dashboard</h2>
                <p class="login-subtitle">Masjid Daarussalaam - Griya Tugu Asri | Depok</p>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-4">
                        <x-text-input id="email" class="block w-full" type="email" name="email" :value="old('email')" required autofocus placeholder="Username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-text-input id="password" class="block w-full" type="password" name="password" required autocomplete="current-password" placeholder="Password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Ingat Saya -->
                    <div class="remember-me">
                        <input id="remember_me" type="checkbox" name="remember">
                        <label for="remember_me">Ingat Saya</label>
                    </div>

                    <button type="submit" class="btn-login">Login</button>
                </form>
            <div class="go-home">
                <a href="{{ url('/') }}">← Kembali ke Home</a>
            </div>
                <footer>
                    © Masjid Daarussalaam - Griya Tugu Asri | All Right Reserved 2025
                </footer>
            </div>
        </div>
    </div>
</body>
<style>
.go-home {
    text-align: left;
    margin-top: 15px;
}
.go-home a {
    color: #007bff; 
    text-decoration: none;
    font-size: 14px;
    transition: 0.3s;
}
.go-home a:hover {
    text-decoration: underline;
}
</style>

</html>
