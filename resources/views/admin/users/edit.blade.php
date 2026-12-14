@extends('layouts.library')

@section('content')

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-0 space-y-6 sm:space-y-8">
    
        {{-- ================= HEADER ================= --}}
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold flex items-center gap-2 flex-wrap">
                <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                    {{ __('users.edit_title') }}
                </span>
                <span>✏️</span>
            </h1>
    
            <p class="text-sm sm:text-base text-gray-500 mt-1">
                {{ __('users.edit_subtitle') }}
            </p>
        </div>
    
        {{-- ================= ERROR ================= --}}
        @if($errors->any())
        <div class="bg-red-100 text-red-700 px-4 py-3 rounded-2xl text-sm">
            <ul class="space-y-1">
                @foreach($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
    
        {{-- ================= CARD ================= --}}
        <div class="bg-white/80 backdrop-blur-xl border border-white/40 rounded-3xl shadow-xl p-5 sm:p-8">
    
            <form id="editUserForm"
                  action="{{ route('admin.users.update', $user->id) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-6">
    
                @csrf
                @method('PUT')
    
                {{-- ================= USER PHOTO ================= --}}
                <div class="border-b pb-6">
                
                    <label class="text-sm font-medium text-gray-600 block mb-4">
                        Profile Photo
                    </label>
                
                    <div class="flex items-center gap-5">
                
                        @if($user->photo)
                            <img
                                id="photoPreview"
                                src="{{ asset('storage/'.$user->photo) }}"
                                class="w-24 h-24 rounded-full object-cover border-2 border-gray-300 shadow">
                        @else
                            <img
                                id="photoPreview"
                                src="https://placehold.co/120x120/e5e7eb/6b7280?text=Photo"
                                class="w-24 h-24 rounded-full object-cover border-2 border-gray-300 shadow">
                        @endif
                
                        <div>
                
                            <label
                                for="photo"
                                class="cursor-pointer px-5 py-3 rounded-xl bg-indigo-600 text-white hover:bg-indigo-700 transition">
                
                                Change Photo
                
                            </label>
                
                            <input
                                id="photo"
                                type="file"
                                name="photo"
                                accept="image/*"
                                class="hidden"
                                onchange="previewPhoto(event)">
                
                            <p class="text-xs text-gray-500 mt-2">
                                JPG, JPEG, PNG (Max 2MB)
                            </p>
                
                        </div>
                
                    </div>
                
                </div>
    
                {{-- ================= NAME ================= --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    
                    <div>
                        <label class="text-sm font-medium text-gray-600 mb-1 block">
                            {{ __('users.first_name') }}
                        </label>
    
                        <input
                            name="first_name"
                            value="{{ old('first_name', $user->first_name) }}"
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white shadow-sm focus:ring-2 focus:ring-indigo-400 outline-none transition">
                    </div>
    
                    <div>
                        <label class="text-sm font-medium text-gray-600 mb-1 block">
                            {{ __('users.last_name') }}
                        </label>
    
                        <input
                            name="last_name"
                            value="{{ old('last_name', $user->last_name) }}"
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white shadow-sm focus:ring-2 focus:ring-indigo-400 outline-none transition">
                    </div>
    
                </div>
    
                {{-- ================= EMAIL ================= --}}
                <div>
                    <label class="text-sm font-medium text-gray-600 mb-1 block">
                        {{ __('users.email_address') }}
                    </label>
    
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white shadow-sm focus:ring-2 focus:ring-indigo-400 outline-none transition">
                </div>
    
                {{-- ================= ROLE ================= --}}
                <div>
                    <label class="text-sm font-medium text-gray-600 mb-1 block">
                        {{ __('users.user_role') }}
                    </label>
    
                    <select
                        name="role"
                        id="role"
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white shadow-sm focus:ring-2 focus:ring-indigo-400 outline-none transition">
    
                        <option value="student" {{ $user->role == 'student' ? 'selected' : '' }}>
                            👤 {{ __('users.roles.student') }}
                        </option>
    
                        <option value="lecturer" {{ $user->role == 'lecturer' ? 'selected' : '' }}>
                            🎓 {{ __('users.roles.lecturer') }}
                        </option>
    
                        <option value="staff" {{ $user->role == 'staff' ? 'selected' : '' }}>
                            🧑‍💼 {{ __('users.roles.staff') }}
                        </option>
    
                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>
                            👑 {{ __('users.roles.admin') }}
                        </option>
    
                    </select>
                </div>
    
                {{-- ================= BUTTON ================= --}}
                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4">
    
                    <a href="{{ route('admin.users.index') }}"
                       class="w-full sm:w-auto text-center px-5 py-3 rounded-xl border border-gray-300 text-gray-600 hover:bg-gray-100 transition">
                        {{ __('users.cancel') }}
                    </a>
    
                    <button
                        type="button"
                        onclick="openEditUserModal()"
                        class="w-full sm:w-auto px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl shadow hover:scale-[1.02] transition font-medium">
                        {{ __('users.update_user') }}
                    </button>
    
                </div>
    
            </form>
    
        </div>
    
    </div>
    
    {{-- ================= MODAL ================= --}}
    <div id="editUserModal"
         class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-[9999] px-4">
    
        <div class="bg-white rounded-2xl shadow-2xl p-5 sm:p-6 max-w-sm w-full text-center animate-fadeIn">
    
            <h2 class="text-lg font-semibold text-gray-800 mb-3">
                {{ __('users.confirm_update') }}
            </h2>
    
            <p class="text-gray-500 text-sm mb-6">
                {{ __('users.confirm_update_msg') }}
            </p>
    
            <div class="flex flex-col gap-3">
    
                <button
                    onclick="submitEditForm()"
                    class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 px-6 rounded-xl hover:scale-[1.02] transition font-medium">
                    {{ __('users.yes_update') }}
                </button>
    
                <button
                    onclick="closeEditUserModal()"
                    class="w-full py-3 rounded-xl bg-gray-100 text-gray-600 hover:bg-gray-200 transition text-sm">
                    {{ __('users.cancel') }}
                </button>
    
            </div>
    
        </div>
    
    </div>
    
    <script>
    function openEditUserModal(){
        const modal = document.getElementById('editUserModal');
        modal.classList.replace('hidden', 'flex');
        document.body.classList.add('overflow-hidden');
    }
    
    function closeEditUserModal(){
        const modal = document.getElementById('editUserModal');
        modal.classList.replace('flex', 'hidden');
        document.body.classList.remove('overflow-hidden');
    }
    
    function submitEditForm(){
        document.getElementById('editUserForm').submit();
    }
    
    document.getElementById('editUserModal').addEventListener('click', function(e){
        if(e.target === this){
            closeEditUserModal();
        }
    });
    
    function previewPhoto(event){

    const reader = new FileReader();

    reader.onload = function(){

        document.getElementById('photoPreview').src = reader.result;

    }

    reader.readAsDataURL(event.target.files[0]);

}
    </script>
    
    <style>
    @keyframes fadeIn{
        from{
            opacity:0;
            transform:scale(.95);
        }
        to{
            opacity:1;
            transform:scale(1);
        }
    }
    .animate-fadeIn{
        animation:fadeIn .2s ease-out;
    }
    </style>

@endsection