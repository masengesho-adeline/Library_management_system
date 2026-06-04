<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('New Borrow') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <form action="{{ route('borrows.store') }}" method="POST">
                    @csrf

                    <div class="mb-6">
                        <label for="user_id" class="block text-sm font-medium text-gray-700 mb-1">Borrower *</label>
                        <select name="user_id" id="user_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-navy-500 focus:ring-navy-500" required>
                            <option value="">Select a user...</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->student_id ?? $user->email }}) - {{ $user->current_borrows }}/5 active
                                </option>
                            @endforeach
                        </select>
                        @error('user_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-6">
                        <label for="book_id" class="block text-sm font-medium text-gray-700 mb-1">Book *</label>
                        <select name="book_id" id="book_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-navy-500 focus:ring-navy-500" required>
                            <option value="">Select a book...</option>
                            @foreach($books as $book)
                                <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                    {{ $book->title }} by {{ $book->author }} ({{ $book->available_quantity }} available)
                                </option>
                            @endforeach
                        </select>
                        @error('book_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-6">
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes (optional)</label>
                        <textarea name="notes" id="notes" rows="2" class="w-full rounded-md border-gray-300 shadow-sm focus:border-navy-500 focus:ring-navy-500">{{ old('notes') }}</textarea>
                        @error('notes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                        <p class="text-sm text-blue-700">
                            <strong>Note:</strong> The due date will be automatically set to 14 days from today.
                            The system will check borrowing eligibility (limit & fines) before processing.
                        </p>
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit" class="px-6 py-2 bg-navy-700 text-white rounded-md hover:bg-navy-800">Create Borrow</button>
                        <a href="{{ route('borrows.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
