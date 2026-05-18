<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MHC School</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <div class="w-64 bg-blue-900 text-white p-6">
            <h2 class="text-2xl font-bold mb-10">MHC School</h2>
          <nav class="mt-10">
    <a href="/admin/dashboard" class="block py-2.5 px-4 rounded transition hover:bg-blue-800 {{ request()->is('admin/dashboard') ? 'bg-blue-800' : '' }}">
        <i class="fas fa-th-large mr-2"></i> dashboard
    </a>

    <a href="{{ route('departments.index') }}" class="block py-2.5 px-4 rounded transition hover:bg-blue-800 mt-2 {{ request()->is('admin/departments*') ? 'bg-blue-800' : '' }}">
        <i class="fas fa-building mr-2"></i> depart.... mg
    </a>

    <a href="{{ route('students.index') }}" class="block py-2.5 px-4 rounded transition hover:bg-blue-800 mt-2 {{ request()->is('admin/students*') ? 'bg-blue-800 border-b-2 border-white' : '' }}">
        <i class="fas fa-user-graduate mr-2"></i> student mg
    </a>

 <a href="{{ route('departments.index') }}" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-blue-50 transition {{ request()->routeIs('departments.*') ? 'bg-blue-100 text-blue-900' : 'text-gray-600' }}">
    <i class="fas fa-building"></i>
    <span class="font-bold">Department Mg</span>
</a>

<a href="{{ route('departments.index') }}" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-blue-50 transition">
    <i class="fas fa-book"></i>
    <span class="font-bold">Course Mg</span>
</a>
</nav>
        </div>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="flex justify-between items-center p-4 bg-white shadow-sm">
                <span class="font-semibold italic text-gray-700">Admin Panel</span>
                <div class="flex items-center space-x-4">
                    <span>{{ Auth::user()->username }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="text-red-500 text-sm">Logout</button>
                    </form>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto p-6">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>