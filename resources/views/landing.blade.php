<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Playventory — Professional Game & Console Borrowing Management for gaming centers, esports hubs, and entertainment venues.">
    <title>Playventory — Game & Console Borrowing Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="font-family: 'Inter', sans-serif; margin: 0; padding: 0;">

    {{-- ============================================ --}}
    {{-- HERO SPLIT SCREEN --}}
    {{-- ============================================ --}}
    <div style="display: flex; min-height: 100vh;">
        
        {{-- LEFT PANEL - Branding --}}
        <div style="width: 50%; background: #0A0F1E; display: flex; align-items: center; justify-content: center; padding: 80px 60px; box-sizing: border-box; position: relative; overflow: hidden;">
            
            {{-- Background Glow --}}
            <div style="position: absolute; top: -100px; right: -100px; width: 500px; height: 500px; background: radial-gradient(circle, rgba(37,99,235,0.15), transparent); border-radius: 50%; pointer-events: none;"></div>
            <div style="position: absolute; bottom: -100px; left: -100px; width: 400px; height: 400px; background: radial-gradient(circle, rgba(99,102,241,0.1), transparent); border-radius: 50%; pointer-events: none;"></div>

            <div style="position: relative; z-index: 1; max-width: 520px;">
                
                {{-- Top Navigation --}}
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 80px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 38px; height: 38px; background: linear-gradient(135deg, #2563EB, #6366F1); border-radius: 10px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(37,99,235,0.4);">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="white">
                                <path d="M21 6H3a1 1 0 00-1 1v10a1 1 0 001 1h18a1 1 0 001-1V7a1 1 0 00-1-1zm-9 4a2 2 0 110 4 2 2 0 010-4z"/>
                            </svg>
                        </div>
                        <span style="font-size: 22px; font-weight: 800; color: white; letter-spacing: -0.5px;">Play<span style="color: #3B82F6;">ventory</span></span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <a href="{{ route('login') }}" style="font-size: 14px; font-weight: 500; color: #9CA3AF; text-decoration: none; padding: 8px 16px; border-radius: 8px; transition: color 0.2s;">Sign In</a>
                        <a href="{{ route('register') }}" style="font-size: 14px; font-weight: 600; color: white; background: #2563EB; text-decoration: none; padding: 10px 20px; border-radius: 10px;">Get Started</a>
                    </div>
                </div>

                {{-- Main Heading --}}
                <h1 style="font-size: 58px; font-weight: 900; color: white; line-height: 1.08; margin: 0 0 4px 0; letter-spacing: -1px;">Join the Gaming</h1>
                <h2 style="font-size: 58px; font-weight: 900; color: #3B82F6; line-height: 1.08; margin: 0 0 28px 0; letter-spacing: -1px;">REVOLUTION</h2>

                {{-- Description --}}
                <p style="font-size: 17px; color: #9CA3AF; line-height: 1.7; margin-bottom: 16px; max-width: 460px;">
                    The complete management platform for <strong style="color: #D1D5DB;">gaming lounges</strong>, and <strong style="color: #D1D5DB;">entertainment centers</strong>. 
                </p>
                <p style="font-size: 17px; color: #9CA3AF; line-height: 1.7; margin-bottom: 40px; max-width: 460px;">
                    Track your entire inventory, manage customer borrowing, automate penalty enforcement, and get real-time visibility — all from one dashboard.
                </p>

                {{-- Call to Action --}}
                <a href="{{ route('register') }}" style="display: inline-block; padding: 16px 36px; background: #2563EB; color: white; font-size: 16px; font-weight: 700; border-radius: 10px; box-shadow: 0 8px 30px rgba(37,99,235,0.4); transition: background 0.2s, transform 0.1s;" onmouseover="this.style.background='#1D4ED8'; this.style.transform='translateY(-2px)';" onmouseout="this.style.background='#2563EB'; this.style.transform='translateY(0)';">
                    Explore the Collection
                </a>
            </div>
        </div>

        {{-- RIGHT PANEL - Dashboard Preview --}}
        <div style="width: 50%; background: #F1F5F9; display: flex; align-items: center; justify-content: center; padding: 60px;">
            <div style="width: 440px; background: white; border-radius: 18px; box-shadow: 0 25px 80px rgba(0,0,0,0.12); border: 1px solid #E2E8F0; overflow: hidden;">
                
                {{-- Browser Chrome --}}
                <div style="background: #F8FAFC; padding: 14px 18px; display: flex; align-items: center; gap: 10px; border-bottom: 1px solid #E2E8F0;">
                    <div style="display: flex; gap: 7px;">
                        <div style="width: 13px; height: 13px; background: #EF4444; border-radius: 50%;"></div>
                        <div style="width: 13px; height: 13px; background: #F59E0B; border-radius: 50%;"></div>
                        <div style="width: 13px; height: 13px; background: #10B981; border-radius: 50%;"></div>
                    </div>
                    <span style="font-size: 12px; color: #94A3B8; margin-left: 14px; font-family: 'SF Mono', 'Fira Code', monospace;">app.playventory.com</span>
                </div>

                {{-- Dashboard Body --}}
                <div style="padding: 26px;">
                    
                    {{-- Welcome Row --}}
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 26px;">
                        <div>
                            <div style="font-size: 12px; color: #94A3B8; text-transform: uppercase; letter-spacing: 0.5px;">Welcome back,</div>
                            <div style="font-size: 16px; font-weight: 700; color: #0F172A; margin-top: 2px;">User</div>
                            <div style="font-size: 11px; color: #94A3B8; margin-top: 2px;">Level 7 Gaming Lounge</div>
                        </div>
                        <div style="width: 38px; height: 38px; background: linear-gradient(135deg, #2563EB, #6366F1); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 14px; font-weight: 700;">AM</div>
                    </div>

                    {{-- Stats Grid 2x2 --}}
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 26px;">
                        <div style="background: #EFF6FF; border-radius: 14px; padding: 18px;">
                            <div style="font-size: 11px; font-weight: 600; color: #2563EB; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px;">Available</div>
                            <div style="font-size: 34px; font-weight: 800; color: #1D4ED8; line-height: 1;">36</div>
                            <div style="font-size: 11px; color: #60A5FA; margin-top: 4px;">Ready to borrow</div>
                        </div>
                        <div style="background: #F0FDF4; border-radius: 14px; padding: 18px;">
                            <div style="font-size: 11px; font-weight: 600; color: #16A34A; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px;">Checked Out</div>
                            <div style="font-size: 34px; font-weight: 800; color: #15803D; line-height: 1;">12</div>
                            <div style="font-size: 11px; color: #4ADE80; margin-top: 4px;">With customers</div>
                        </div>
                        <div style="background: #FEF2F2; border-radius: 14px; padding: 18px;">
                            <div style="font-size: 11px; font-weight: 600; color: #DC2626; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px;">Overdue</div>
                            <div style="font-size: 34px; font-weight: 800; color: #B91C1C; line-height: 1;">3</div>
                            <div style="font-size: 11px; color: #FCA5A5; margin-top: 4px;">Needs attention</div>
                        </div>
                        <div style="background: #FFFBEB; border-radius: 14px; padding: 18px;">
                            <div style="font-size: 11px; font-weight: 600; color: #D97706; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px;">Pending</div>
                            <div style="font-size: 34px; font-weight: 800; color: #B45309; line-height: 1;">5</div>
                            <div style="font-size: 11px; color: #FBBF24; margin-top: 4px;">Awaiting approval</div>
                        </div>
                    </div>

                    {{-- Live Activity Feed --}}
                    <div>
                        <div style="font-size: 10px; font-weight: 700; color: #94A3B8; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 14px;">Live Activity</div>
                        <div style="display: flex; flex-direction: column; gap: 12px;">
                            <div style="display: flex; align-items: center; justify-content: space-between;">
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="width: 34px; height: 34px; background: #F1F5F9; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 16px;">🎮</div>
                                    <div>
                                        <div style="font-size: 13px; font-weight: 600; color: #1E293B;">Elden Ring</div>
                                        <div style="font-size: 11px; color: #94A3B8;">Requested by Marcus</div>
                                    </div>
                                </div>
                                <span style="font-size: 11px; font-weight: 600; color: #D97706; background: #FEF3C7; padding: 5px 12px; border-radius: 50px;">Pending</span>
                            </div>
                            <div style="display: flex; align-items: center; justify-content: space-between;">
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="width: 34px; height: 34px; background: #F1F5F9; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 16px;">🕹️</div>
                                    <div>
                                        <div style="font-size: 13px; font-weight: 600; color: #1E293B;">PS5 Console #2</div>
                                        <div style="font-size: 11px; color: #94A3B8;">Checked out by Sarah</div>
                                    </div>
                                </div>
                                <span style="font-size: 11px; font-weight: 600; color: #16A34A; background: #DCFCE7; padding: 5px 12px; border-radius: 50px;">Active</span>
                            </div>
                            <div style="display: flex; align-items: center; justify-content: space-between;">
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="width: 34px; height: 34px; background: #F1F5F9; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 16px;">🎯</div>
                                    <div>
                                        <div style="font-size: 13px; font-weight: 600; color: #1E293B;">Zelda TOTK</div>
                                        <div style="font-size: 11px; color: #DC2626;">3 days overdue</div>
                                    </div>
                                </div>
                                <span style="font-size: 11px; font-weight: 600; color: #DC2626; background: #FEE2E2; padding: 5px 12px; border-radius: 50px;">Overdue</span>
                            </div>
                        </div>
                    </div>  
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================ --}}
    {{-- FEATURES SECTION --}}
    {{-- ============================================ --}}
    <section id="features" style="padding: 100px 0; background: white;">
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 40px;">
            
            <div style="text-align: center; margin-bottom: 70px;">
                <span style="font-size: 13px; font-weight: 700; color: #2563EB; text-transform: uppercase; letter-spacing: 1.5px;">Platform Features</span>
                <h2 style="font-size: 40px; font-weight: 900; color: #0F172A; margin: 16px 0;">Built for Gaming Businesses</h2>
                <p style="font-size: 18px; color: #64748B; max-width: 620px; margin: 0 auto; line-height: 1.6;">
                    Everything your gaming center needs to manage inventory, customers, and revenue — without the complexity.
                </p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px;">
                
                {{-- Feature 1 --}}
                <div style="padding: 32px; border: 1px solid #E2E8F0; border-radius: 16px;">
                    <div style="width: 48px; height: 48px; background: #EFF6FF; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                        <svg width="24" height="24" fill="none" stroke="#2563EB" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <h3 style="font-size: 19px; font-weight: 700; color: #0F172A; margin-bottom: 10px;">Complete Inventory Control</h3>
                    <p style="font-size: 14px; color: #64748B; line-height: 1.7;">Track every game disc, console, controller, and accessory with serial numbers, condition status, and replacement costs.</p>
                </div>

                {{-- Feature 2 --}}
                <div style="padding: 32px; border: 1px solid #E2E8F0; border-radius: 16px;">
                    <div style="width: 48px; height: 48px; background: #F5F3FF; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                        <svg width="24" height="24" fill="none" stroke="#7C3AED" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 style="font-size: 19px; font-weight: 700; color: #0F172A; margin-bottom: 10px;">Customer Management</h3>
                    <p style="font-size: 14px; color: #64748B; line-height: 1.7;">Register customers, track borrowing history, enforce membership tiers, and automatically restrict accounts with unpaid penalties.</p>
                </div>

                {{-- Feature 3 --}}
                <div style="padding: 32px; border: 1px solid #E2E8F0; border-radius: 16px;">
                    <div style="width: 48px; height: 48px; background: #F0FDF4; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                        <svg width="24" height="24" fill="none" stroke="#16A34A" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 style="font-size: 19px; font-weight: 700; color: #0F172A; margin-bottom: 10px;">Real-Time Availability</h3>
                    <p style="font-size: 14px; color: #64748B; line-height: 1.7;">Staff always knows what's available, what's checked out, and what's overdue. No more double-booking or lost items.</p>
                </div>

                {{-- Feature 4 --}}
                <div style="padding: 32px; border: 1px solid #E2E8F0; border-radius: 16px;">
                    <div style="width: 48px; height: 48px; background: #FEF2F2; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                        <svg width="24" height="24" fill="none" stroke="#DC2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <h3 style="font-size: 19px; font-weight: 700; color: #0F172A; margin-bottom: 10px;">Automated Penalties</h3>
                    <p style="font-size: 14px; color: #64748B; line-height: 1.7;">Lost a game? Damaged a controller? System auto-calculates charges based on replacement cost. Fair and transparent.</p>
                </div>

                {{-- Feature 5 --}}
                <div style="padding: 32px; border: 1px solid #E2E8F0; border-radius: 16px;">
                    <div style="width: 48px; height: 48px; background: #FFF7ED; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                        <svg width="24" height="24" fill="none" stroke="#EA580C" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <h3 style="font-size: 19px; font-weight: 700; color: #0F172A; margin-bottom: 10px;">Revenue Dashboard</h3>
                    <p style="font-size: 14px; color: #64748B; line-height: 1.7;">Track daily revenue from borrow fees, late charges, and penalties. See which items and time slots generate the most income.</p>
                </div>

                {{-- Feature 6 --}}
                <div style="padding: 32px; border: 1px solid #E2E8F0; border-radius: 16px;">
                    <div style="width: 48px; height: 48px; background: #F0FDFA; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                        <svg width="24" height="24" fill="none" stroke="#0D9488" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 style="font-size: 19px; font-weight: 700; color: #0F172A; margin-bottom: 10px;">Damage Protection</h3>
                    <p style="font-size: 14px; color: #64748B; line-height: 1.7;">Log item condition before and after each borrow. Photo documentation supported. Disputes resolved with clear evidence.</p>
                </div>
            </div>
        </div>
    </section>


    {{-- ============================================ --}}
    {{-- CTA SECTION --}}
    {{-- ============================================ --}}
    <section style="padding: 100px 0; background: white;">
        <div style="max-width: 700px; margin: 0 auto; text-align: center; padding: 0 40px;">
            <h2 style="font-size: 42px; font-weight: 900; color: #0F172A; margin-bottom: 16px;">Ready to Level Up Your Operations?</h2>
            <p style="font-size: 18px; color: #64748B; margin-bottom: 40px; line-height: 1.7;">Join gaming centers already using Playventory to manage thousands of items and serve their customers better.</p>
            <div style="display: flex; gap: 16px; justify-content: center;">
        </div>
    </section>

    {{-- ============================================ --}}
    {{-- FOOTER --}}
    {{-- ============================================ --}}
    <footer style="background: #0A0F1E; padding: 40px 0;">
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 40px; display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <div style="width: 28px; height: 28px; background: #2563EB; border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="white"><rect x="3" y="6" width="18" height="12" rx="2"/></svg>
                </div>
                <span style="font-size: 18px; font-weight: 700; color: white;">Playventory</span>
            </div>
            <p style="font-size: 14px; color: #64748B;">&copy; {{ date('Y') }} Playventory. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>