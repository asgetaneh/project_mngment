<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ICT-PMS | Jimma University</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal">

    <nav class="flex items-center justify-between px-10 py-5 bg-white shadow-sm border-b border-gray-200">
        <div class="text-2xl font-black text-slate-900 tracking-tighter">ICT-PMS</div>
        
        <div class="hidden md:flex space-x-8 text-sm font-medium text-gray-500 uppercase tracking-widest">
            <a href="/" class="hover:text-indigo-900 transition">Home</a>
            <a href="#" class="hover:text-indigo-900 transition">About</a>
            <a href="#" class="hover:text-indigo-900 transition">Features</a>
            <a href="#" class="hover:text-indigo-900 transition">Contact Us</a>
        </div>

        <div class="flex items-center space-x-6">
            <a href="/login" class="text-gray-700 font-bold hover:text-indigo-900 transition">Login</a>
            <a href="/register" class="bg-indigo-700 hover:bg-indigo-800 text-white px-8 py-2.5 rounded-lg font-bold shadow-lg shadow-indigo-200 transition">Register</a>
        </div>
    </nav>

    <div class="bg-slate-950 pt-24 pb-48 text-center text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10 pointer-events-none">
            <div class="absolute inset-0" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 40px 40px;"></div>
        </div>

        <div class="relative z-10">
            <h1 class="text-6xl font-extrabold mb-6 tracking-tight">
                Jimma University <span class="text-indigo-400">ICT Directorate</span>
            </h1>
            <p class="text-2xl font-light text-slate-300 max-w-2xl mx-auto leading-relaxed">
                Centralized Project Management System for specialized technical teams.
            </p>
        </div>
    </div>

    <div class="max-w-5xl mx-auto -mt-32 px-4 relative z-20">
        <div class="bg-white rounded-2xl shadow-2xl p-16 text-center border border-gray-100">
            <div class="flex justify-center mb-10">
                <div class="bg-slate-100 p-8 rounded-full text-slate-900 ring-8 ring-slate-50">
                    <svg class="w-20 h-20" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"></path>
                    </svg>
                </div>
            </div>

            <h2 class="text-4xl font-bold text-slate-900 mb-6 tracking-tight">Restricted Access</h2>
            <p class="text-gray-500 text-xl max-w-2xl mx-auto leading-relaxed mb-10">
                This platform is strictly for the Jimma University ICT Directorate. 
                Please log in to manage your specialized team, track milestones, and view project reports.
            </p>

            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="/login" class="bg-slate-900 text-white px-10 py-4 rounded-xl font-bold text-lg hover:bg-black transition shadow-xl">Get Started</a>
                <a href="#" class="border-2 border-gray-200 text-gray-600 px-10 py-4 rounded-xl font-bold text-lg hover:bg-gray-50 transition">Learn More</a>
            </div>
        </div>
    </div>

    <div class="max-w-5xl mx-auto mt-20 pb-20 grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
        <div class="p-6">
            <div class="text-slate-400 uppercase text-xs tracking-widest font-black mb-2">Security</div>
            <div class="text-2xl font-bold text-slate-800">✓ SECURE DATA</div>
        </div>
        <div class="p-6">
            <div class="text-slate-400 uppercase text-xs tracking-widest font-black mb-2">Authority</div>
            <div class="text-2xl font-bold text-slate-800">✓ TRUSTED BY TEAMS</div>
        </div>
        <div class="p-6">
            <div class="text-slate-400 uppercase text-xs tracking-widest font-black mb-2">Performance</div>
            <div class="text-2xl font-bold text-slate-800">✓ 100% RELIABLE</div>
        </div>
    </div>

</body>
</html>