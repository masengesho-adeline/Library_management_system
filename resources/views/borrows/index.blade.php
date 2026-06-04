<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Borrows') }}</h2>
            @can('borrow-create')
                <a href="{{ route('borrows.create') }}" class="px-4 py-2 bg-navy-700 text-white rounded-md hover:bg-navy-800 text-sm">New Borrow</a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-6">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider pb-3">User</th>
                                <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider pb-3">Book</th>
                                <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider pb-3">Borrowed</th>
                                <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider pb-3">Due</th>
                                <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider pb-3">Status</th>
                                <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider pb-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($borrows as $borrow)
                                <tr class="border-b border-gray-100">
                                    <td class="py-3 text-sm">{{ $borrow->user->name }}</td>
                                    <td class="py-3 text-sm">{{ Str::limit($borrow->book->title, 40) }}</td>
                                    <td class="py-3 text-sm text-gray-500">{{ $borrow->borrow_date->format('M d, Y') }}</td>
                                    <td class="py-3 text-sm text-gray-500">{{ $borrow->due_date->format('M d, Y') }}</td>
                                    <td class="py-3">
                                        <span class="px-2 py-1 text-xs rounded-full
                                            @if($borrow->status === 'active') bg-blue-100 text-blue-800
                                            @elseif($borrow->status === 'overdue') bg-red-100 text-red-800
                                            @elseif($borrow->status === 'returned') bg-green-100 text-green-800
                                            @else bg-gray-100 text-gray-800
                                            @endif">
                                            {{ ucfirst($borrow->status) }}
                                        </span>
                                    </td>
                                    <td class="py-3">
                                        <a href="{{ route('borrows.show', $borrow) }}" class="text-sm text-navy-600 hover:text-navy-800">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-gray-500">No borrows found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-4">{{ $borrows->links() }}</div>
        </div>
    </div>
</x-app-layout>
