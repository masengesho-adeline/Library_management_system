<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Edit Book') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $book->title) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-navy-500 focus:ring-navy-500" required>
                            @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="author" class="block text-sm font-medium text-gray-700 mb-1">Author *</label>
                            <input type="text" name="author" id="author" value="{{ old('author', $book->author) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-navy-500 focus:ring-navy-500" required>
                            @error('author') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="isbn" class="block text-sm font-medium text-gray-700 mb-1">ISBN</label>
                            <input type="text" name="isbn" id="isbn" value="{{ old('isbn', $book->isbn) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-navy-500 focus:ring-navy-500">
                            @error('isbn') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="publisher" class="block text-sm font-medium text-gray-700 mb-1">Publisher</label>
                            <input type="text" name="publisher" id="publisher" value="{{ old('publisher', $book->publisher) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-navy-500 focus:ring-navy-500">
                            @error('publisher') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="published_year" class="block text-sm font-medium text-gray-700 mb-1">Published Year</label>
                            <input type="number" name="published_year" id="published_year" value="{{ old('published_year', $book->published_year) }}" min="1800" max="{{ date('Y') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-navy-500 focus:ring-navy-500">
                            @error('published_year') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                            <select name="category_id" id="category_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-navy-500 focus:ring-navy-500">
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="language" class="block text-sm font-medium text-gray-700 mb-1">Language</label>
                            <input type="text" name="language" id="language" value="{{ old('language', $book->language) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-navy-500 focus:ring-navy-500">
                            @error('language') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="pages" class="block text-sm font-medium text-gray-700 mb-1">Pages</label>
                            <input type="number" name="pages" id="pages" value="{{ old('pages', $book->pages) }}" min="1" class="w-full rounded-md border-gray-300 shadow-sm focus:border-navy-500 focus:ring-navy-500">
                            @error('pages') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="quantity" class="block text-sm font-medium text-gray-700 mb-1">Quantity *</label>
                            <input type="number" name="quantity" id="quantity" value="{{ old('quantity', $book->quantity) }}" min="{{ $book->quantity - $book->available_quantity }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-navy-500 focus:ring-navy-500" required>
                            <p class="text-xs text-gray-500 mt-1">Currently {{ $book->available_quantity }} of {{ $book->quantity }} available. Min: {{ $book->quantity - $book->available_quantity }}</p>
                            @error('quantity') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="location" class="block text-sm font-medium text-gray-700 mb-1">Shelf Location</label>
                            <input type="text" name="location" id="location" value="{{ old('location', $book->location) }}" placeholder="e.g., A-12" class="w-full rounded-md border-gray-300 shadow-sm focus:border-navy-500 focus:ring-navy-500">
                            @error('location') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
                            <select name="status" id="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-navy-500 focus:ring-navy-500" required>
                                <option value="available" {{ old('status', $book->status) == 'available' ? 'selected' : '' }}>Available</option>
                                <option value="damaged" {{ old('status', $book->status) == 'damaged' ? 'selected' : '' }}>Damaged</option>
                                <option value="lost" {{ old('status', $book->status) == 'lost' ? 'selected' : '' }}>Lost</option>
                                <option value="discarded" {{ old('status', $book->status) == 'discarded' ? 'selected' : '' }}>Discarded</option>
                            </select>
                            @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" id="description" rows="4" class="w-full rounded-md border-gray-300 shadow-sm focus:border-navy-500 focus:ring-navy-500">{{ old('description', $book->description) }}</textarea>
                        @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-6">
                        <label for="cover_image" class="block text-sm font-medium text-gray-700 mb-1">Cover Image</label>
                        @if($book->cover_image)
                            <div class="mb-2">
                                <img src="{{ Storage::url($book->cover_image) }}" alt="{{ $book->title }}" class="h-24 object-cover rounded">
                            </div>
                        @endif
                        <input type="file" name="cover_image" id="cover_image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-navy-50 file:text-navy-700 hover:file:bg-navy-100">
                        @error('cover_image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit" class="px-6 py-2 bg-navy-700 text-white rounded-md hover:bg-navy-800">Update Book</button>
                        <a href="{{ route('books.show', $book) }}" class="text-sm text-gray-500 hover:text-gray-700">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
