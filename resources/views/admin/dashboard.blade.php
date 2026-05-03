<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — Playventory</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="font-family: 'Inter', sans-serif; background: #F1F5F9; min-height: 100vh; display: flex; align-items: center; justify-content: center;">
    <div style="text-align: center; background: white; padding: 60px; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
        <div style="font-size: 48px; margin-bottom: 16px;">🛡️</div>
        <h1 style="font-size: 28px; font-weight: 800; color: #0F172A; margin-bottom: 8px;">Admin Dashboard</h1>
        <p style="color: #64748B; margin-bottom: 24px;">Welcome, {{ auth()->user()->name }}! Full dashboard coming soon.</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" style="padding: 12px 32px; background: #DC2626; color: white; border: none; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer;">Sign Out</button>
        </form>
    </div>
</body>
</html>