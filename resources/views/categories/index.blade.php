<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Categories') }}</h2>
            @can('category-create')
                <a href="{{ route('categories.create') }}" class="px-4 py-2 bg-navy-700 text-white rounded-md hover:bg-navy-800 text-sm">Add Category</a>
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

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-6">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider pb-3">Name</th>
                                <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider pb-3">Slug</th>
                                <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider pb-3">Books</th>
                                <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider pb-3">Status</th>
                                @can('category-edit')
                                    <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider pb-3">Actions</th>
                                @endcan
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="py-3 text-sm font-medium text-gray-900">{{ $category->name }}</td>
                                    <td class="py-3 text-sm text-gray-500">{{ $category->slug }}</td>
                                    <td class="py-3 text-sm text-gray-500">{{ $category->books_count }}</td>
                                    <td class="py-3">
                                        <span class="px-2 py-1 text-xs rounded-full {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ $category->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    @can('category-edit')
                                        <td class="py-3">
                                            <div class="flex gap-2">
                                                <a href="{{ route('categories.edit', $category) }}" class="text-sm text-navy-600 hover:text-navy-800">Edit</a>
                                                @can('category-delete')
                                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Delete this category?')">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="text-sm text-red-600 hover:text-red-800">Delete</button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </td>
                                    @endcan
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-gray-500">No categories found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-4">{{ $categories->links() }}</div>
        </div>
    </div>
</x-app-layout>
