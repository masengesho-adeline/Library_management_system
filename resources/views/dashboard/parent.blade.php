<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Parent Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Children's Active Borrows -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Children's Borrows</h3>
                    </div>
                    <div class="p-6">
                        @forelse($children as $child)
                            <div class="mb-4 pb-4 border-b border-gray-100 last:border-0 last:mb-0 last:pb-0">
                                <h4 class="font-medium text-gray-900 mb-2">{{ $child->name }}</h4>
                                @php $childBorrows = $childrenBorrows->where('user_id', $child->id); @endphp
                                @if($childBorrows->count() > 0)
                                    <div class="space-y-2">
                                        @foreach($childBorrows as $borrow)
                                            <div class="flex justify-between text-sm">
                                                <span>{{ $borrow->book->title }}</span>
                                                <span class="text-gray-500">Due: {{ $borrow->due_date->format('M d') }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-sm text-gray-500">No active borrows</p>
                                @endif
                            </div>
                        @empty
                            <p class="text-gray-500">No children linked to your account.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Children's Fines -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Pending Fines</h3>
                    </div>
                    <div class="p-6">
                        @forelse($childrenFines as $fine)
                            <div class="flex justify-between items-center py-2 border-b border-gray-100 last:border-0">
                                <div>
                                    <p class="text-sm font-medium">{{ $fine->user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $fine->borrow->book->title }}</p>
                                </div>
                                <span class="text-sm text-red-600">{{ number_format($fine->amount - $fine->paid_amount, 0) }} RWF</span>
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm">No pending fines.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
