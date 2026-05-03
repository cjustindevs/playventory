<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Playventory</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="font-family: 'Inter', sans-serif; margin: 0; padding: 0; background: #F1F5F9; min-height: 100vh; display: flex; align-items: center; justify-content: center;">

    <div style="display: flex; width: 1000px; min-height: 600px; background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 25px 80px rgba(0,0,0,0.1);">
        
        {{-- LEFT - Branding Panel --}}
        <div style="width: 45%; background: #0A0F1E; padding: 60px 48px; display: flex; flex-direction: column; justify-content: space-between; position: relative; overflow: hidden;">
            <div style="position: absolute; top: -80px; right: -80px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(37,99,235,0.2), transparent); border-radius: 50%;"></div>
            
            <div style="position: relative; z-index: 1;">
                <a href="/" style="display: flex; align-items: center; gap: 10px; text-decoration: none;">
                    <div style="width: 36px; height: 36px; background: #2563EB; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="white"><rect x="3" y="6" width="18" height="12" rx="2"/></svg>
                    </div>
                    <span style="font-size: 20px; font-weight: 700; color: white;">Playventory</span>
                </a>

                <div style="margin-top: 80px;">
                    <h2 style="font-size: 32px; font-weight: 800; color: white; line-height: 1.2; margin-bottom: 16px;">Welcome Back</h2>
                    <p style="font-size: 15px; color: #94A3B8; line-height: 1.6;">Sign in to manage your gaming inventory, track borrowing, and monitor your business.</p>
                </div>
            </div>
        </div>

        {{-- RIGHT - Login Form --}}
        <div style="width: 55%; padding: 60px 64px; display: flex; align-items: center;">
            <div style="width: 100%; max-width: 380px; margin: 0 auto;">
                
                <h1 style="font-size: 28px; font-weight: 800; color: #0F172A; margin-bottom: 8px;">Sign In</h1>
                <p style="font-size: 14px; color: #64748B; margin-bottom: 36px;">Enter your credentials to access your account</p>

                {{-- Session Status --}}
                @if (session('status'))
                    <div style="background: #F0FDF4; border: 1px solid #BBF7D0; color: #15803D; padding: 14px 16px; border-radius: 10px; font-size: 14px; margin-bottom: 24px;">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- Email --}}
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px;">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                            style="width: 100%; padding: 12px 16px; border: 1px solid #E2E8F0; border-radius: 10px; font-size: 14px; color: #0F172A; box-sizing: border-box; outline: none; transition: border-color 0.2s;"
                            onfocus="this.style.borderColor='#2563EB'"
                            onblur="this.style.borderColor='#E2E8F0'"
                            placeholder="you@example.com">
                        @error('email')
                            <p style="color: #DC2626; font-size: 12px; margin-top: 6px;">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div style="margin-bottom: 16px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                            <label style="font-size: 13px; font-weight: 600; color: #334155;">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" style="font-size: 12px; color: #2563EB; text-decoration: none; font-weight: 500;">Forgot password?</a>
                            @endif
                        </div>
                        <input type="password" name="password" required autocomplete="current-password"
                            style="width: 100%; padding: 12px 16px; border: 1px solid #E2E8F0; border-radius: 10px; font-size: 14px; color: #0F172A; box-sizing: border-box; outline: none;"
                            onfocus="this.style.borderColor='#2563EB'"
                            onblur="this.style.borderColor='#E2E8F0'"
                            placeholder="Enter your password">
                        @error('password')
                            <p style="color: #DC2626; font-size: 12px; margin-top: 6px;">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Remember Me --}}
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 28px;">
                        <input type="checkbox" name="remember" id="remember_me" style="width: 16px; height: 16px; accent-color: #2563EB;">
                        <label for="remember_me" style="font-size: 13px; color: #64748B;">Remember me</label>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" style="width: 100%; padding: 14px; background: #2563EB; color: white; font-size: 15px; font-weight: 600; border: none; border-radius: 12px; cursor: pointer; transition: background 0.2s;"
                        onmouseover="this.style.background='#1D4ED8'"
                        onmouseout="this.style.background='#2563EB'">
                        Sign In
                    </button>
                </form>

                {{-- Register Link --}}
                <p style="text-align: center; margin-top: 28px; font-size: 14px; color: #64748B;">
                    Don't have an account?
                    <a href="{{ route('register') }}" style="color: #2563EB; text-decoration: none; font-weight: 600;">Create one</a>
                </p>
            </div>
        </div>
    </div>

</body>
</html>