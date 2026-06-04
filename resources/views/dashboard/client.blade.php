<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Active Borrows -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900">My Active Borrows</h3>
                    <a href="{{ route('books.index') }}" class="text-sm text-navy-600 hover:text-navy-800">Browse Books →</a>
                </div>
                <div class="p-6">
                    @if($activeBorrows->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($activeBorrows as $borrow)
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <h4 class="font-medium text-gray-900">{{ $borrow->book->title }}</h4>
                                    <p class="text-sm text-gray-500">{{ $borrow->book->author }}</p>
                                    <div class="mt-3 flex justify-between items-center">
                                        <span class="text-xs text-gray-500">Due: {{ $borrow->due_date->format('M d, Y') }}</span>
                                        <span class="text-xs {{ $borrow->status === 'overdue' ? 'text-red-600' : 'text-green-600' }}">
                                            {{ ucfirst($borrow->status) }}
                                        </span>
                                    </div>
                                    @if($borrow->canRenew())
                                        <form action="{{ route('borrows.renew', $borrow) }}" method="POST" class="mt-2">
                                            @csrf
                                            <button type="submit" class="w-full text-sm text-navy-600 hover:text-navy-800 underline">Renew</button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">No active borrows. <a href="{{ route('books.index') }}" class="text-navy-600 hover:underline">Browse books</a> to borrow.</p>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Pending Fines -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Fines</h3>
                    </div>
                    <div class="p-6">
                        @if($pendingFines->count() > 0)
                            <div class="space-y-3">
                                @foreach($pendingFines as $fine)
                                    <div class="flex justify-between items-center text-sm">
                                        <span>{{ $fine->borrow->book->title }}</span>
                                        <span class="font-medium text-red-600">{{ number_format($fine->amount - $fine->paid_amount, 0) }} RWF</span>
                                    </div>
                                @endforeach
                                <div class="border-t pt-3 flex justify-between font-medium">
                                    <span>Total Due</span>
                                    <span class="text-red-600">{{ number_format($pendingFines->sum(fn($f) => $f->amount - $f->paid_amount), 0) }} RWF</span>
                                </div>
                            </div>
                        @else
                            <p class="text-sm text-gray-500">No pending fines. Great job!</p>
                        @endif
                    </div>
                </div>

                <!-- Badges -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">My Badges</h3>
                    </div>
                    <div class="p-6">
                        @if($badges->count() > 0)
                            <div class="flex flex-wrap gap-3">
                                @foreach($badges as $badge)
                                    <div class="text-center" title="{{ $badge->description }}">
                                        <span class="text-2xl block">{{ $badge->icon }}</span>
                                        <span class="text-xs text-gray-500">{{ $badge->name }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-sm text-gray-500">Start borrowing books to earn badges!</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Available Books -->
            <div class="mt-6 bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Available Books</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach($availableBooks as $book)
                            <a href="{{ route('books.show', $book) }}" class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                                <h4 class="font-medium text-sm text-gray-900">{{ Str::limit($book->title, 40) }}</h4>
                                <p class="text-xs text-gray-500 mt-1">{{ $book->author }}</p>
                                <span class="text-xs text-green-600 mt-2 block">{{ $book->available_quantity }} available</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
