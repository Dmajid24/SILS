@extends('layouts.library')

@section('content')

    <div class="max-w-6xl mx-auto space-y-8">
         @if (auth()->user()->role=='admin')
            <a href="{{ route('admin.dashboard') }}"
                class="inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-700 font-medium transition">
                    &#8592; {{ __('books.back_to_library') }}
            </a>
        @else
            <a href="{{ route('borrowed.index') }}"
                class="inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-700 font-medium transition">
                    &#8592; {{ __('books.back_to_library') }}
            </a>
        @endif
        {{-- HEADER --}}
        <div>
            <h1 class="text-3xl font-bold text-slate-800">{{ __('borrowed.detail_title') }}</h1>
            <p class="text-gray-500">{{ __('borrowed.detail_subtitle_admin') }}</p>
        </div>
    
        <div class="grid lg:grid-cols-3 gap-8">
    
            {{-- ================= BOOK INFO ================= --}}
            <div class="lg:col-span-2 bg-white rounded-2xl shadow p-6">
                <h2 class="text-lg font-semibold mb-4 text-gray-700">📚 {{ __('borrowed.book_info') }}</h2>
                <div class="flex gap-6">
                    <img src="{{ $borrowing->book->cover ? asset('storage/'.$borrowing->book->cover) : 'https://via.placeholder.com/60x80' }}"
                        class="w-28 h-40 object-cover rounded-lg shadow">
                    <div>
                        <h3 class="text-xl font-bold text-slate-800">{{ $borrowing->book->title }}</h3>
                        <p class="text-gray-600">{{ $borrowing->book->author }}</p>
                        <p class="text-gray-500 text-sm mt-2">{{ Str::limit($borrowing->book->description, 150) }}</p>
                    </div>
                </div>
            </div>
    
            {{-- ================= USER INFO ================= --}}
            <div class="bg-white rounded-2xl shadow p-6">
                <h2 class="text-lg font-semibold mb-4 text-gray-700">👤 {{ __('borrowed.borrower') }}</h2>
                <p class="font-semibold text-slate-800">{{ $borrowing->user->first_name }} {{ $borrowing->user->last_name }}</p>
                <p class="text-gray-500 text-sm">{{ $borrowing->user->email }}</p>
                <p class="mt-3 text-sm">
                    <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700">
                        {{ ucfirst($borrowing->user->role) }}
                    </span>
                </p>
            </div>
        </div>
    
        {{-- ================= TRANSACTION INFO ================= --}}
        <div class="bg-white rounded-2xl shadow p-6">
            <h2 class="text-lg font-semibold mb-6 text-gray-700">📄 {{ __('borrowed.transaction') }}</h2>
            <div class="grid md:grid-cols-4 gap-6 text-sm">
                <div>
                    <p class="text-gray-400">{{ __('borrowed.requested') }}</p>
                    <p class="font-semibold">{{ $borrowing->created_at->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-400">{{ __('borrowed.status_1') }}</p>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                        @if($borrowing->status=='requested') bg-yellow-100 text-yellow-700
                        @elseif($borrowing->status=='approved') bg-blue-100 text-blue-700
                        @elseif($borrowing->status=='rejected') bg-red-100 text-red-700
                        @elseif($borrowing->status=='borrowed') bg-green-100 text-green-700
                        @elseif($borrowing->status=='returned') bg-gray-200 text-gray-700
                        @else bg-red-100 text-red-600
                        @endif">
                        {{ __('borrowed.status.'.$borrowing->status) }}
                    </span>
                </div>
                <div>
                    <p class="text-gray-400">{{ __('borrowed.due') }}</p>
                    <p class="font-semibold">{{ $borrowing->due_date ? $borrowing->due_date->format('d M Y') : '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-400">{{ __('borrowed.returned') }}</p>
                    <p class="font-semibold">{{ $borrowing->return_date ? $borrowing->return_date->format('d M Y') : '-' }}</p>
                </div>
            </div>
    
            {{-- ================= ACTION ================= --}}
            @if(auth()->user()->role == 'admin')

                <div class="mt-8 flex gap-3">
                
                    @if($borrowing->status == 'requested')
                
                        <button onclick="openModal('approveModal')"
                            class="px-5 py-2 rounded-lg bg-green-600 hover:bg-green-700 text-white">
                            {{ __('borrowed.admin_action.approve') }}
                        </button>
                
                        <button onclick="openModal('rejectModal')"
                            class="px-5 py-2 rounded-lg bg-red-500 hover:bg-red-600 text-white">
                            {{ __('borrowed.admin_action.reject') }}
                        </button>
                
                    @elseif($borrowing->status == 'approved')
                
                        <button onclick="openModal('borrowedModal')"
                            class="px-5 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white">
                            {{ __('borrowed.admin_action.mark_borrowed') }}
                        </button>
                
                    @elseif($borrowing->status == 'borrowed')
                
                        <button onclick="openModal('returnedModal')"
                            class="px-5 py-2 rounded-lg bg-orange-600 hover:bg-orange-700 text-white">
                            {{ __('borrowed.admin_action.mark_returned') }}
                        </button>
                
                    @endif
                
                </div>
            
            @endif
        </div>
    </div>
    @if(auth()->user()->role=='admin')    
        {{-- ================= APPROVE MODAL ================= --}}
        <div id="approveModal"
             class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 px-4">
        
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-6">
        
                <h2 class="text-xl font-bold text-gray-800 mb-1">
                    Approve Borrow Request
                </h2>
        
                <p class="text-sm text-gray-500 mb-6">
                    Set the return due date before approving this borrowing request.
                </p>
        
                <div class="bg-gray-50 rounded-xl p-4 mb-5">
        
                    <p class="font-semibold text-gray-800">
                        {{ $borrowing->book->title }}
                    </p>
        
                    <p class="text-sm text-gray-500">
                        {{ $borrowing->user->first_name }}
                        {{ $borrowing->user->last_name }}
                    </p>
        
                </div>
        
                <form method="POST"
                      action="{{ route('borrowed.approve', $borrowing) }}"">
        
                    @csrf
        
                    <div class="space-y-5">
        
                        <div>
        
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Return Due Date
                            </label>
        
                            <input
                                type="date"
                                name="due_date"
                                min="{{ now()->format('Y-m-d') }}"
                                value="{{ now()->addDays(7)->format('Y-m-d') }}"
                                class="w-full rounded-xl border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
        
                        </div>
        
                        <div>
        
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Notes (Optional)
                            </label>
        
                            <textarea
                                name="notes"
                                rows="3"
                                class="w-full rounded-xl border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                                placeholder="Additional information..."></textarea>
        
                        </div>
        
                        <div class="flex justify-end gap-3 pt-2">
        
                            <button
                                type="button"
                                onclick="closeModal('approveModal')"
                                class="px-5 py-2 rounded-xl border border-gray-300 text-gray-600 hover:bg-gray-100">
        
                                Cancel
        
                            </button>
        
                            <button
                                type="submit"
                                class="px-5 py-2 rounded-xl bg-green-600 hover:bg-green-700 text-white">
        
                                Approve
        
                            </button>
        
                        </div>
        
                    </div>
        
                </form>
        
            </div>
        
        </div>
        {{-- ================= REJECT MODAL ================= --}}
        <div id="rejectModal"
             class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 px-4">
        
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
        
                <h2 class="text-xl font-bold text-red-600">
                    Reject Borrow Request
                </h2>
        
                <p class="text-sm text-gray-500 mt-2">
                    Are you sure you want to reject this borrowing request?
                    This action cannot be undone.
                </p>
        
                <div class="bg-red-50 rounded-xl p-4 mt-5">
        
                    <p class="font-semibold text-gray-800">
                        {{ $borrowing->book->title }}
                    </p>
        
                    <p class="text-sm text-gray-500">
                        {{ $borrowing->user->first_name }}
                        {{ $borrowing->user->last_name }}
                    </p>
        
                </div>
        
                <form method="POST"
                      action="{{ route('borrowed.reject', $borrowing) }}"
                      class="mt-6">
        
                    @csrf
        
                    <div class="mb-4">
        
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Reject Reason (Optional)
                        </label>
        
                        <textarea
                            name="reject_reason"
                            rows="3"
                            class="w-full rounded-xl border-gray-300 focus:ring-red-500 focus:border-red-500"
                            placeholder="Example: Book is under maintenance..."></textarea>
        
                    </div>
        
                    <div class="flex justify-end gap-3">
        
                        <button
                            type="button"
                            onclick="closeModal('rejectModal')"
                            class="px-5 py-2 rounded-xl border border-gray-300 text-gray-600 hover:bg-gray-100">
        
                            Cancel
        
                        </button>
        
                        <button
                            type="submit"
                            class="px-5 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white">
        
                            Reject Request
        
                        </button>
        
                    </div>
        
                </form>
        
            </div>
        
        </div>
        {{-- ================= BORROWED MODAL ================= --}}
        <div id="borrowedModal"
             class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 px-4">
        
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
        
                <h2 class="text-xl font-bold text-gray-800">
                    Confirm Book Pickup
                </h2>
        
                <p class="text-sm text-gray-500 mt-2">
                    The borrower has collected the book.
                    This action will reduce the stock and change the status to Borrowed.
                </p>
        
                <div class="bg-blue-50 rounded-xl p-4 mt-5">
        
                    <p class="font-semibold">
                        {{ $borrowing->book->title }}
                    </p>
        
                    <p class="text-sm text-gray-500">
                        {{ $borrowing->user->first_name }}
                        {{ $borrowing->user->last_name }}
                    </p>
        
                </div>
        
                <form method="POST"
                    action="{{ route('borrowed.markBorrowed', $borrowing) }}"
                      class="mt-6">
        
                    @csrf
        
                    <div class="flex justify-end gap-3">
        
                        <button
                            type="button"
                            onclick="closeModal('borrowedModal')"
                            class="px-5 py-2 rounded-xl border">
        
                            Cancel
        
                        </button>
        
                        <button
                            type="submit"
                            class="px-5 py-2 rounded-xl bg-indigo-600 text-white">
        
                            Mark Borrowed
        
                        </button>
        
                    </div>
        
                </form>
        
            </div>
        
        </div>
        
        {{-- ================= RETURNED MODAL ================= --}}
        <div id="returnedModal"
             class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 px-4">
        
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
        
                <h2 class="text-xl font-bold">
                    Confirm Return
                </h2>
        
                <p class="text-gray-500 text-sm mt-2">
                    Mark this borrowing as returned.
                    Book stock will automatically increase.
                </p>
        
                <form method="POST"
                     action="{{ route('borrowed.returned', $borrowing) }}""
                      class="mt-6">
        
                    @csrf
        
                    <div class="flex justify-end gap-3">
        
                        <button
                            type="button"
                            onclick="closeModal('returnedModal')"
                            class="px-5 py-2 rounded-xl border">
        
                            Cancel
        
                        </button>
        
                        <button
                            class="px-5 py-2 rounded-xl bg-orange-600 text-white">
        
                            Mark Returned
        
                        </button>
        
                    </div>
        
                </form>
        
            </div>
        
        </div>
    @endif
    <script>
        function openModal(id) {
            document.getElementById(id).classList.replace('hidden', 'flex');
        }
        function closeModal(id) {
            document.getElementById(id).classList.replace('flex', 'hidden');
        }
    </script>

@endsection