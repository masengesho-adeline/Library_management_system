<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Books') }}</h2>
            @can('book-create')
                <a href="{{ route('books.create') }}" class="px-4 py-2 bg-navy-700 text-white rounded-md hover:bg-navy-800 text-sm">Add Book</a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Search & Filter -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                <form method="GET" action="{{ route('books.index') }}">
                    <div class="flex gap-4">
                        <div class="flex-1">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by title, author, or ISBN..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-navy-500 focus:ring-navy-500 text-sm" style="height: 56px; padding: 0 20px; font-size: 16px;">
                        </div>
                        <div class="w-48">
                            <select name="category_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-navy-500 focus:ring-navy-500 text-sm h-full">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="px-6 py-3 bg-navy-700 text-white rounded-md hover:bg-navy-800 text-sm">Search</button>
                    </div>
                </form>
            </div>

            <!-- Books Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($books as $book)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition">
                        <a href="{{ route('books.show', $book) }}">
                            @if($book->cover_image)
                                <img src="{{ Storage::url($book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gradient-to-br from-navy-100 to-teal-100 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-navy-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                </div>
                            @endif
                        </a>
                        <div class="p-4">
                            <a href="{{ route('books.show', $book) }}" class="text-lg font-medium text-gray-900 hover:text-navy-600">{{ $book->title }}</a>
                            <p class="text-sm text-gray-500 mt-1">{{ $book->author }}</p>
                            @if($book->category)
                                <span class="inline-block mt-2 text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded">{{ $book->category->name }}</span>
                            @endif
                            <div class="mt-3 flex items-center justify-between">
                                <span class="text-sm {{ $book->available_quantity > 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $book->available_quantity }} / {{ $book->quantity }} available
                                </span>
                                @if($book->available_quantity > 0)
                                    <form action="{{ route('borrows.store') }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="book_id" value="{{ $book->id }}">
                                        <button type="submit" class="text-sm text-navy-600 hover:text-navy-800">Borrow</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 text-gray-500">
                        <p>No books found.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $books->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
