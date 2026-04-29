<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50 flex items-center justify-center px-4">

    <div class="text-center max-w-lg w-full">

        {{-- Icon --}}
        <div class="flex justify-center mb-6">
            <div class="w-20 h-20 bg-indigo-600 rounded-2xl flex items-center justify-center shadow-lg">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2h5M12 12a4 4 0 100-8 4 4 0 000 8z"/>
                </svg>
            </div>
        </div>

        {{-- Title --}}
        <h1 class="text-4xl font-bold text-gray-800 mb-3">User Manager</h1>
        <p class="text-gray-500 text-base mb-10">A simple and clean way to manage your users.</p>

        {{-- Cards --}}
        <div class="grid grid-cols-2 gap-4 mb-10">

            <a href="{{ route('register') }}"
               class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md hover:border-indigo-300 transition-all group">
                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center mb-4 mx-auto group-hover:bg-indigo-600 transition-colors">
                    <svg class="w-6 h-6 text-indigo-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </div>
                <h2 class="text-sm font-semibold text-gray-700 group-hover:text-indigo-600 transition-colors">Add User</h2>
                <p class="text-xs text-gray-400 mt-1">Register a new user</p>
            </a>

            <a href="{{ route('admin') }}"
               class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md hover:border-purple-300 transition-all group">
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mb-4 mx-auto group-hover:bg-purple-600 transition-colors">
                    <svg class="w-6 h-6 text-purple-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 17v-2a4 4 0 014-4h0a4 4 0 014 4v2M12 7a4 4 0 100-8 4 4 0 000 8z"/>
                    </svg>
                </div>
                <h2 class="text-sm font-semibold text-gray-700 group-hover:text-purple-600 transition-colors">Admin Panel</h2>
                <p class="text-xs text-gray-400 mt-1">Manage all users</p>
            </a>

        </div>

        {{-- Footer --}}
        <p class="text-xs text-gray-400">Built with ❤️ using Laravel & Tailwind CSS</p>

    </div>

</body>
</html>