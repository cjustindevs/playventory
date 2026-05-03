<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Playventory | Game & Console Borrowing System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .glass-modal { background: rgba(10, 11, 16, 0.95); backdrop-filter: blur(24px); position: fixed; inset: 0; z-index: 100; display: flex; align-items: center; justify-content: center; padding: 2rem; }
        .auth-card { background: #161925; border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 3.5rem; width: 100%; max-width: 520px; padding: 4.5rem; box-shadow: 0 40px 80px -15px rgba(0, 0, 0, 0.7); }
        .bento-grid { display: grid; grid-template-columns: repeat(12, 1fr); gap: 1.5rem; }
        .bento-item { background: rgba(22, 25, 37, 0.6); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 2.5rem; padding: 2.5rem; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        .bento-item:hover { transform: translateY(-8px); border-color: rgba(99, 102, 241, 0.4); box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.5); }
        .input-pill { background: #0f111a; border: 1px solid #2d3748; border-radius: 1.5rem; padding: 1.25rem 1.75rem; width: 100%; transition: all 0.3s ease; }
        .input-pill:focus { border-color: #6366f1; ring: 2px; outline: none; background: #161925; }
    </style>
</head>
<body class="bg-[#0f111a] text-white selection:bg-indigo-500/30 overflow-x-hidden">

    <!-- Background Decoration -->
    <div class="fixed inset-0 -z-10 pointer-events-none">
        <div class="absolute top-[-20%] left-[-10%] w-[70%] h-[70%] bg-indigo-600/10 blur-[150px] rounded-full"></div>
        <div class="absolute bottom-[-20%] right-[-10%] w-[70%] h-[70%] bg-purple-600/10 blur-[150px] rounded-full"></div>
    </div>

    <!-- Navigation -->
    <nav class="flex justify-between items-center px-12 py-10 max-w-7xl mx-auto">
        <div class="flex items-center gap-4 group cursor-pointer">
            <div class="bg-indigo-600 p-3 rounded-2xl shadow-xl shadow-indigo-600/20 group-hover:rotate-12 transition-transform">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v12a1 1 0 01-1 1H5a1 1 0 01-1-1V8a1 1 0 011-1h3a1 1 0 001-1V4z"></path></svg>
            </div>
            <span class="text-2xl font-black uppercase tracking-tighter">Playventory</span>
        </div>

        <div class="flex items-center gap-10">
            @auth
                <a href="{{ auth()->user()->isAdmin ? route('admin.dashboard') : route('dashboard') }}" class="bg-indigo-600 hover:bg-indigo-500 px-8 py-3.5 rounded-2xl font-black uppercase text-[11px] tracking-widest transition-all">Portal</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="font-bold uppercase tracking-widest text-[11px] text-gray-500 hover:text-white transition">Sign Out</button>
                </form>
            @else
                <button onclick="toggleModal('loginModal')" class="font-bold uppercase tracking-widest text-[11px] text-gray-400 hover:text-white transition">Sign In</button>
                <button onclick="toggleModal('registerModal')" class="bg-indigo-600 hover:bg-indigo-500 px-8 py-3.5 rounded-2xl font-black uppercase text-[11px] tracking-widest transition-all">Get Started</button>
            @endauth
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="flex flex-col items-center text-center pt-28 pb-40 px-6 max-w-6xl mx-auto">
        <div class="px-5 py-2 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 text-[10px] font-black uppercase tracking-[0.25em] mb-12">
            Automated Asset Monitoring & Accountability
        </div>
        <h1 class="text-7xl md:text-9xl font-black uppercase tracking-tighter leading-[0.8] mb-12">
            Gaming Access, <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-500 via-purple-500 to-indigo-500">Simplified.</span>
        </h1>
        <p class="text-gray-400 text-xl max-w-3xl mb-16 leading-relaxed font-medium">
            A centralized web platform for managing shared game resources. From request tracking to penalty enforcement, we ensure every asset is accounted for[cite: 1, 2].
        </p>
        <div class="flex gap-8">
            <button onclick="toggleModal('registerModal')" class="bg-indigo-600 hover:bg-indigo-500 px-14 py-6 rounded-[2.5rem] font-black uppercase tracking-widest text-sm transition-all shadow-2xl shadow-indigo-600/40 active:scale-95">Explore Collection</button>
        </div>
    </header>

    <!-- Project Scope (Bento Grid) -->
    <section class="max-w-7xl mx-auto px-12 pb-48">
        <h2 class="text-xs font-black uppercase tracking-[0.4em] text-indigo-500 mb-12 text-center">System Capabilities</h2>
        <div class="bento-grid">
            <div class="bento-item col-span-12 md:col-span-8">
                <h3 class="text-3xl font-black uppercase mb-4 text-white">Automated Borrowing</h3>
                <p class="text-gray-500 leading-relaxed">Centralize item records and manage borrow requests digitally. Reduce human error and misplaced manual logbooks.</p>
            </div>
            <div class="bento-item col-span-12 md:col-span-4 bg-gradient-to-br from-indigo-600/20 to-transparent">
                <h3 class="text-2xl font-black uppercase mb-4 text-white">Real-Time Monitoring</h3>
                <p class="text-gray-500 text-sm">Track availability, due dates, and item conditions instantly across the institution.</p>
            </div>
            <div class="bento-item col-span-12 md:col-span-4">
                <h3 class="text-2xl font-black uppercase mb-4 text-white">Price Tracking</h3>
                <p class="text-gray-500 text-sm">Maintain financial oversight with detailed item value logs for better asset protection.</p>
            </div>
            <div class="bento-item col-span-12 md:col-span-8">
                <h3 class="text-3xl font-black uppercase mb-4 text-white">Strict Accountability</h3>
                <p class="text-gray-500 leading-relaxed">Automated penalty assessment for lost or damaged items. Clear procedures for replacement or financial recovery.</p>
            </div>
        </div>
    </section>

    <!-- Modals -->
    @guest
    <div id="loginModal" class="hidden glass-modal">
        <div class="auth-card relative">
            <button onclick="toggleModal('loginModal')" class="absolute top-10 right-10 text-gray-500 hover:text-white transition-colors">✕</button>
            <div class="mb-14 text-center">
                <h2 class="text-4xl font-black uppercase tracking-tight text-white mb-3">Login</h2>
                <p class="text-gray-500 text-[10px] font-bold uppercase tracking-[0.3em]">Credentials Required</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-8">
                @csrf
                <div class="space-y-6">
                    <input type="email" name="email" required placeholder="Email Address" class="input-pill">
                    <input type="password" name="password" required placeholder="Password" class="input-pill">
                </div>
                
                <div class="flex items-center justify-between px-3">
                    <label class="flex items-center cursor-pointer group">
                        <input type="checkbox" name="remember" class="peer sr-only">
                        <div class="w-6 h-6 border-2 border-gray-700 rounded-xl bg-white/5 peer-checked:bg-indigo-600 peer-checked:border-indigo-600 transition-all"></div>
                        <span class="ml-4 text-[11px] font-bold text-gray-500 group-hover:text-gray-400 uppercase tracking-widest">Remember Me</span>
                    </label>
                </div>

                <button type="submit" class="w-full bg-indigo-600 py-6 rounded-[1.75rem] font-black uppercase tracking-widest text-xs shadow-xl shadow-indigo-600/20 active:scale-95 transition-all">Sign In</button>
            </form>
        </div>
    </div>
    @endguest

    <script>
    // 1. Improved Toggle Function
    function toggleModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        
        // Toggle the hidden class
        modal.classList.toggle('hidden');
        
        // Prevent background scrolling when modal is open
        if (!modal.classList.contains('hidden')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = 'auto';
        }
    }

    // 2. Handle Outside Clicks to Close
    window.onclick = function(event) {
        if (event.target.classList.contains('glass-modal')) {
            toggleModal(event.target.id);
        }
    }
</script>
</body>
</html>