<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center px-4">
    <div class="bg-white w-full max-w-md rounded-xl border border-gray-200 p-8 shadow-sm">
        <h2 class="text-2xl font-semibold text-gray-800 text-center mb-6">Edit User</h2>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-lg px-4 py-3 mb-5">
                @foreach ($errors->all() as $error)
                    <p class="text-sm text-red-600">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-600 mb-1">Full name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                    class="w-full h-10 px-3 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-600 mb-1">Email address</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                    class="w-full h-10 px-3 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-600 mb-1">Age</label>
                <input type="number" name="age" value="{{ old('age', $user->age) }}"
                    class="w-full h-10 px-3 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div class="flex gap-3">
                <button type="submit"
                    class="flex-1 h-10 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
                    Update
                </button>
                <a href="{{ route('admin') }}"
                    class="flex-1 h-10 flex items-center justify-center border border-gray-300 hover:bg-gray-50 text-gray-600 text-sm font-medium rounded-lg transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</body>
</html>