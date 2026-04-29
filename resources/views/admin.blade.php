<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 p-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Welcome Admin 👋</h1>

        @if (session('success'))
            <div class="bg-green-50 border border-green-200 rounded-lg px-4 py-3 mb-5">
                <p class="text-sm text-green-600">{{ session('success') }}</p>
            </div>
        @endif

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-gray-600 font-medium">#</th>
                        <th class="px-6 py-3 text-gray-600 font-medium">Name</th>
                        <th class="px-6 py-3 text-gray-600 font-medium">Email</th>
                        <th class="px-6 py-3 text-gray-600 font-medium">Age</th>
                        <th class="px-6 py-3 text-gray-600 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($users as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-gray-500">{{ $user->id }}</td>
                            <td class="px-6 py-4 text-gray-800 font-medium">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $user->age }}</td>
                            <td class="px-6 py-4 flex gap-2">
                                {{-- Update Button --}}
                                <a href="{{ route('admin.edit', $user) }}"
                                   class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-lg transition-colors">
                                    Edit
                                </a>
                                {{-- Delete Button --}}
                                <form method="POST" action="{{ route('admin.delete', $user) }}"
                                      onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white text-xs font-medium rounded-lg transition-colors">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-400">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
          <p class="text-end text-sm text-gray-500">
                <a href="{{ route('welcome') }}" class="text-indigo-600 font-medium hover:underline">Home page</a>
            </p>
    </div>
</body>
</html>