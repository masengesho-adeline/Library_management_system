<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Users') }}</h2>
            @can('user-create')
                <a href="{{ route('users.create') }}" class="px-4 py-2 bg-navy-700 text-white rounded-md hover:bg-navy-800 text-sm">Add User</a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">{{ session('error') }}</div>
            @endif

            <!-- Search & Filter -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                <form method="GET" action="{{ route('users.index') }}">
                    <div class="flex gap-4">
                        <div class="flex-1">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email, or student ID..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-navy-500 focus:ring-navy-500 text-sm" style="height: 48px; padding: 0 16px;">
                        </div>
                        <div class="w-48">
                            <select name="role" class="w-full rounded-md border-gray-300 shadow-sm focus:border-navy-500 focus:ring-navy-500 text-sm" style="height: 48px;">
                                <option value="">All Roles</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}" {{ request('role') == $role->name ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="px-6 py-2 bg-navy-700 text-white rounded-md hover:bg-navy-800 text-sm">Search</button>
                    </div>
                </form>
            </div>

            <!-- Users Table -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-6">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider pb-3">Name</th>
                                <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider pb-3">Email</th>
                                <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider pb-3">Role</th>
                                <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider pb-3">Student ID</th>
                                <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider pb-3">Status</th>
                                <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider pb-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="py-3 text-sm font-medium text-gray-900">{{ $user->name }}</td>
                                    <td class="py-3 text-sm text-gray-500">{{ $user->email }}</td>
                                    <td class="py-3">
                                        @foreach($user->roles as $role)
                                            <span class="px-2 py-1 text-xs rounded-full
                                                @if($role->name === 'admin') bg-red-100 text-red-800
                                                @elseif($role->name === 'librarian') bg-blue-100 text-blue-800
                                                @elseif($role->name === 'parent') bg-purple-100 text-purple-800
                                                @else bg-green-100 text-green-800
                                                @endif">
                                                {{ ucfirst($role->name) }}
                                            </span>
                                        @endforeach
                                    </td>
                                    <td class="py-3 text-sm text-gray-500">{{ $user->student_id ?? 'N/A' }}</td>
                                    <td class="py-3">
                                        <span class="px-2 py-1 text-xs rounded-full {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td class="py-3">
                                        <div class="flex gap-2">
                                            <a href="{{ route('users.edit', $user) }}" class="text-sm text-navy-600 hover:text-navy-800">Edit</a>
                                            @can('user-delete')
                                                @if($user->id !== auth()->id())
                                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Delete this user?')">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="text-sm text-red-600 hover:text-red-800">Delete</button>
                                                    </form>
                                                @endif
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-gray-500">No users found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-4">{{ $users->links() }}</div>
        </div>
    </div>
</x-app-layout>
