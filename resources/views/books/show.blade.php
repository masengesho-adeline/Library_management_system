<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <a href="{{ route('books.index') }}" class="text-sm text-navy-600 hover:text-navy-800">← Back to Books</a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight mt-1">{{ $book->title }}</h2>
            </div>
            @can('book-edit')
                <a href="{{ route('books.edit', $book) }}" class="px-4 py-2 bg-navy-700 text-white rounded-md hover:bg-navy-800 text-sm">Edit</a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="md:flex">
                    <div class="md:w-1/3">
                        @if($book->cover_image)
                            <img src="{{ Storage::url($book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-96 object-cover">
                        @else
                            <div class="w-full h-96 bg-gradient-to-br from-navy-100 to-teal-100 flex items-center justify-center">
                                <svg class="w-24 h-24 text-navy-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="md:w-2/3 p-8">
                        <h3 class="text-2xl font-bold text-gray-900">{{ $book->title }}</h3>
                        <p class="text-lg text-gray-600 mt-1">by {{ $book->author }}</p>

                        <div class="mt-6 grid grid-cols-2 gap-4">
                            <div>
                                <span class="text-xs text-gray-500 uppercase">ISBN</span>
                                <p class="text-sm font-medium">{{ $book->isbn ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 uppercase">Publisher</span>
                                <p class="text-sm font-medium">{{ $book->publisher ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 uppercase">Category</span>
                                <p class="text-sm font-medium">{{ $book->category->name ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 uppercase">Language</span>
                                <p class="text-sm font-medium">{{ $book->language }}</p>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 uppercase">Pages</span>
                                <p class="text-sm font-medium">{{ $book->pages ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 uppercase">Location</span>
                                <p class="text-sm font-medium">{{ $book->location ?? 'N/A' }}</p>
                            </div>
                        </div>

                        <div class="mt-6 flex items-center gap-4">
                            <div class="flex items-center">
                                <span class="text-2xl font-bold {{ $book->available_quantity > 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $book->available_quantity }}
                                </span>
                                <span class="ml-2 text-sm text-gray-500">of {{ $book->quantity }} available</span>
                            </div>
                            @if($book->available_quantity > 0 && auth()->user()->canBorrow())
                                <form action="{{ route('borrows.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="book_id" value="{{ $book->id }}">
                                    <button type="submit" class="px-6 py-2 bg-navy-700 text-white rounded-md hover:bg-navy-800">Borrow This Book</button>
                                </form>
                            @endif
                        </div>

                        @if($book->description)
                            <div class="mt-6">
                                <h4 class="text-sm font-medium text-gray-900 uppercase mb-2">Description</h4>
                                <p class="text-gray-600 leading-relaxed">{{ $book->description }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Reviews -->
            <div class="mt-6 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Reviews</h3>
                @auth
                    <form action="{{ route('reviews.store', $book) }}" method="POST" class="mb-6">
                        @csrf
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Rating</label>
                            <div class="flex gap-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="rating" value="{{ $i }}" class="sr-only peer">
                                        <span class="text-2xl peer-checked:text-yellow-400 text-gray-300 hover:text-yellow-400">★</span>
                                    </label>
                                @endfor
                            </div>
                        </div>
                        <div class="mb-3">
                            <textarea name="comment" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-navy-500 focus:ring-navy-500 text-sm" placeholder="Share your thoughts..."></textarea>
                        </div>
                        <button type="submit" class="px-4 py-2 bg-navy-700 text-white rounded-md hover:bg-navy-800 text-sm">Submit Review</button>
                    </form>
                @endauth

                <div class="space-y-4">
                    @forelse($book->reviews as $review)
                        <div class="border-b border-gray-100 pb-4 last:border-0">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-900">{{ $review->user->name }}</span>
                                <span class="text-yellow-400">
                                    @for($i = 1; $i <= 5; $i++)
                                        {{ $i <= $review->rating ? '★' : '☆' }}
                                    @endfor
                                </span>
                            </div>
                            @if($review->comment)
                                <p class="text-sm text-gray-600 mt-1">{{ $review->comment }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">No reviews yet. Be the first!</p>
                    @endforelse
                </div>
            </div>

            <!-- Related Books -->
            @if($relatedBooks->count() > 0)
                <div class="mt-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Related Books</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach($relatedBooks as $related)
                            <a href="{{ route('books.show', $related) }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md transition">
                                <h4 class="font-medium text-sm">{{ Str::limit($related->title, 40) }}</h4>
                                <p class="text-xs text-gray-500 mt-1">{{ $related->author }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
