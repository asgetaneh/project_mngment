<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? env('APP_NAME', 'PMS - Project Management System') }}</title>
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    
    
</head>
<body class="bg-gray-300 text-slate-900">

    @auth
        <!-- Authenticated Layout with Sidebar -->
        <div class="flex h-screen overflow-hidden">
            
            <!-- Sidebar -->
            <x-partials.sidebar />

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col main-content overflow-hidden">
                
                <!-- Top Header -->
                

                <!-- Page Content -->
                <main class=" overflow-auto p-8">
                    {{ $slot }}
                </main>
            </div>
        </div>

    @else
        <!-- Guest / Landing Page Layout -->
        <div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white">
            
            <!-- Guest Header -->
            <header class="bg-slate-900/80 backdrop-blur-md border-b border-white/10">
                <nav class="max-w-7xl mx-auto px-8 py-5 flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-tasks text-3xl text-blue-400"></i>
                        <span class="text-2xl font-bold">PMS</span>
                    </div>
                    
                    <div class="flex items-center gap-8">
                        <a href="{{ route('login') }}" class="hover:text-blue-400 transition">Login</a>
                        <a href="{{ route('register') }}" 
                           class="bg-blue-600 hover:bg-blue-700 px-6 py-2.5 rounded-2xl font-medium transition">
                            Get Started
                        </a>
                    </div>
                </nav>
            </header>

            <!-- Guest Content -->
            <main class="max-w-7xl mx-auto px-8 py-12">
                {{ $slot }}
            </main>
        </div>
    @endauth

</body>
</html>