<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Khoirin Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #020617;
            --primary: #7c3aed;
            --secondary: #db2777;
            --card-bg: rgba(15, 23, 42, 0.4);
            --border-color: rgba(255, 255, 255, 0.08);
        }
        body {
            background-color: var(--bg-dark);
            color: #f8fafc;
            font-family: 'Inter', sans-serif;
        }
        .glass {
            background: var(--card-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-color);
        }
        .sidebar-link:hover {
            background: rgba(124, 58, 237, 0.1);
            color: var(--primary);
        }
        .sidebar-link.active {
            background: rgba(124, 58, 237, 0.2);
            color: var(--primary);
            border-right: 4px solid var(--primary);
        }
    </style>
</head>
<body class="min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 glass border-r border-white/5 flex flex-col">
        <div class="p-8 font-bold text-2xl tracking-tighter text-transparent bg-clip-text bg-gradient-to-r from-purple-500 to-pink-500">
            &lt;ADMIN/&gt;
        </div>
        
        <nav class="flex-1 px-4 space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center gap-3 p-4 rounded-xl transition-all {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span>📊</span> Dashboard
            </a>
            <a href="{{ route('admin.experiences') }}" class="sidebar-link flex items-center gap-3 p-4 rounded-xl transition-all {{ request()->routeIs('admin.experiences*') ? 'active' : '' }}">
                <span>💼</span> Experiences
            </a>
            <a href="{{ route('admin.works') }}" class="sidebar-link flex items-center gap-3 p-4 rounded-xl transition-all {{ request()->routeIs('admin.works*') ? 'active' : '' }}">
                <span>🚀</span> Works
            </a>
            <a href="{{ route('admin.certificates') }}" class="sidebar-link flex items-center gap-3 p-4 rounded-xl transition-all {{ request()->routeIs('admin.certificates*') ? 'active' : '' }}">
                <span>📜</span> Certificates
            </a>
        </nav>

        <div class="p-4">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full p-4 rounded-xl bg-red-500/10 text-red-500 hover:bg-red-500/20 transition-all flex items-center justify-center gap-2">
                    <span>🚪</span> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-10 overflow-y-auto">
        @if(session('success'))
            <div class="mb-8 p-4 bg-emerald-500/20 border border-emerald-500/50 text-emerald-400 rounded-2xl">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-8 p-4 bg-red-500/20 border border-red-500/50 text-red-400 rounded-2xl">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>
