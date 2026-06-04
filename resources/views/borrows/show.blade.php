<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('borrows.index') }}" class="text-sm text-navy-600 hover:text-navy-800">← Back to Borrows</a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Borrow #{{ $borrow->id }}</h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">{{ session('error') }}</div>
            @endif

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-6 border-b border-gray-200 bg-gray-50">
                    <div class="flex justify-between items-center">
                        <div>
                            <span class="px-3 py-1 text-sm rounded-full
                                @if($borrow->status === 'active') bg-blue-100 text-blue-800
                                @elseif($borrow->status === 'overdue') bg-red-100 text-red-800
                                @elseif($borrow->status === 'returned') bg-green-100 text-green-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($borrow->status) }}
                            </span>
                        </div>
                        <div class="flex gap-2">
                            @if(in_array($borrow->status, ['active', 'overdue']))
                                @can('borrow-return')
                                    <form action="{{ route('borrows.return', $borrow) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 text-sm">Mark Returned</button>
                                    </form>
                                @endcan
                                @if($borrow->canRenew())
                                    <form action="{{ route('borrows.renew', $borrow) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 bg-navy-600 text-white rounded-md hover:bg-navy-700 text-sm">Renew</button>
                                    </form>
                                @endif
                                @can('borrow-return')
                                    <form action="{{ route('borrows.lost', $borrow) }}" method="POST" class="inline" onsubmit="return confirm('Mark this book as lost? A 5,000 RWF fee will be applied.')">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 text-sm">Mark Lost</button>
                                    </form>
                                @endcan
                            @endif
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Book Info -->
                        <div>
                            <h3 class="text-sm font-medium text-gray-900 uppercase mb-3">Book</h3>
                            <div class="flex gap-4">
                                <div class="w-20 h-28 bg-gradient-to-br from-navy-100 to-teal-100 rounded flex items-center justify-center shrink-0">
                                    @if($borrow->book->cover_image)
                                        <img src="{{ Storage::url($borrow->book->cover_image) }}" alt="{{ $borrow->book->title }}" class="w-full h-full object-cover rounded">
                                    @else
                                        <svg class="w-8 h-8 text-navy-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13"/>
                                        </svg>
                                    @endif
                                </div>
                                <div>
                                    <a href="{{ route('books.show', $borrow->book) }}" class="text-lg font-medium text-gray-900 hover:text-navy-600">{{ $borrow->book->title }}</a>
                                    <p class="text-sm text-gray-500">{{ $borrow->book->author }}</p>
                                    <p class="text-xs text-gray-400 mt-1">ISBN: {{ $borrow->book->isbn ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Borrower Info -->
                        <div>
                            <h3 class="text-sm font-medium text-gray-900 uppercase mb-3">Borrower</h3>
                            <p class="text-lg font-medium text-gray-900">{{ $borrow->user->name }}</p>
                            <p class="text-sm text-gray-500">{{ $borrow->user->email }}</p>
                            @if($borrow->user->student_id)
                                <p class="text-sm text-gray-500">Student ID: {{ $borrow->user->student_id }}</p>
                            @endif
                            @if($borrow->user->phone)
                                <p class="text-sm text-gray-500">Phone: {{ $borrow->user->phone }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Dates -->
                    <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-gray-50 rounded-lg p-4">
                            <span class="text-xs text-gray-500 uppercase">Borrowed</span>
                            <p class="text-sm font-medium mt-1">{{ $borrow->borrow_date->format('M d, Y') }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <span class="text-xs text-gray-500 uppercase">Due Date</span>
                            <p class="text-sm font-medium mt-1 {{ $borrow->status === 'overdue' ? 'text-red-600' : '' }}">{{ $borrow->due_date->format('M d, Y') }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <span class="text-xs text-gray-500 uppercase">Returned</span>
                            <p class="text-sm font-medium mt-1">{{ $borrow->return_date ? $borrow->return_date->format('M d, Y') : 'Not returned' }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <span class="text-xs text-gray-500 uppercase">Renewals</span>
                            <p class="text-sm font-medium mt-1">{{ $borrow->renewal_count }}</p>
                        </div>
                    </div>

                    @if($borrow->days_overdue > 0)
                        <div class="mt-4 bg-red-50 border border-red-200 rounded-lg p-4">
                            <p class="text-sm text-red-700">
                                <strong>{{ $borrow->days_overdue }} day(s) overdue.</strong>
                                Fine: {{ $borrow->days_overdue * 50 }} RWF (50 RWF/day)
                            </p>
                        </div>
                    @endif

                    <!-- Fine Info -->
                    @if($borrow->fine)
                        <div class="mt-4 bg-amber-50 border border-amber-200 rounded-lg p-4">
                            <h4 class="text-sm font-medium text-amber-800">Fine Details</h4>
                            <div class="mt-2 flex justify-between text-sm">
                                <span class="text-amber-700">Amount: {{ number_format($borrow->fine->amount, 0) }} RWF</span>
                                <span class="text-amber-700">Status: {{ ucfirst($borrow->fine->status) }}</span>
                            </div>
                        </div>
                    @endif

                    @if($borrow->notes)
                        <div class="mt-4">
                            <h4 class="text-sm font-medium text-gray-900">Notes</h4>
                            <p class="text-sm text-gray-600 mt-1">{{ $borrow->notes }}</p>
                        </div>
                    @endif

                    @if($borrow->processor)
                        <div class="mt-4 text-xs text-gray-400">
                            Processed by: {{ $borrow->processor->name }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
