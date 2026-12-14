{{-- ================= MOBILE CARD ================= --}}
<div class="grid gap-4 lg:hidden">

    @forelse($registrationRequests as $request)
    
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 space-y-4">
        
            <div class="flex items-center gap-3">
        
                <div class="w-14 h-14 rounded-full flex items-center justify-center text-white font-bold text-lg bg-gradient-to-br from-indigo-500 to-purple-500 shadow">
                    {{ strtoupper(substr($request->name,0,1)) }}
                </div>
        
                <div class="min-w-0">
                    <p class="font-bold text-gray-800 truncate">
                        {{ $request->first_name }} {{ $request->last_name }}
                    </p>
        
                    <p class="text-xs text-gray-400 truncate">
                        {{ $request->email }}
                    </p>
                </div>
        
            </div>
        
            <div class="flex items-center justify-between">
        
                <span class="text-xs text-gray-400">
                    {{ __('registration_requests.identity_number') }}
                </span>
        
                <span class="font-semibold text-sm text-gray-700">
                    {{ $request->identity_number }}
                </span>
        
            </div>
        
            <div class="flex items-center justify-between">
        
                <span class="text-xs text-gray-400">
                    {{ __('registration_requests.email_verification') }}
                </span>
        
                @if($request->email_verified_at)
        
                    <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase bg-green-100 text-green-700">
                        {{ __('registration_requests.verified') }}
                    </span>
        
                @else
        
                    <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase bg-red-100 text-red-700">
                        {{ __('registration_requests.not_verified') }}
                    </span>
        
                @endif
        
            </div>
        
            <div class="grid grid-cols-2 gap-2">
        
                <a href="{{ route('admin.users.registration.show',$request->id) }}"
                   class="text-center py-2 rounded-xl bg-indigo-50 text-indigo-600 font-semibold text-sm">
        
                    👁 {{ __('registration_requests.view') }}
        
                </a>
        
                <button
                    class="py-2 rounded-xl bg-green-50 text-green-600 font-semibold text-sm">
        
                    ✔ {{ __('registration_requests.approve') }}
        
                </button>
        
            </div>
        
        </div>
        
        @empty
        
        <div class="bg-white rounded-2xl p-10 text-center text-gray-400 shadow">
        
            {{ __('registration_requests.empty') }}
        
        </div>
        
    @endforelse

</div>

{{-- ================= DESKTOP TABLE ================= --}}
<div class="hidden lg:block bg-white/70 backdrop-blur-xl rounded-3xl shadow-xl border border-white/40 overflow-hidden">

    <div class="overflow-x-auto">
    
        <table class="w-full text-sm">
    
            <thead class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider">
            
                <tr>
                
                    <th class="p-5 text-left">
                        {{ __('registration_requests.table.user') }}
                    </th>
                
                    <th class="p-5 text-left">
                        {{ __('registration_requests.table.identity_number') }}
                    </th>
                
                    <th class="p-5 text-left">
                        {{ __('registration_requests.table.email_verification') }}
                    </th>
                
                    <th class="p-5 text-center">
                        {{ __('registration_requests.table.action') }}
                    </th>
                
                </tr>
                
            </thead>
    
            <tbody class="divide-y divide-gray-100">
            
            @forelse($registrationRequests as $request)
            
            <tr class="hover:bg-white/60 transition">
            
                <td class="p-5">
            
                    <div class="flex items-center gap-4">
            
                        <div class="w-12 h-12 rounded-full flex items-center justify-center text-white font-bold bg-gradient-to-br from-indigo-500 to-purple-500">
            
                            {{ strtoupper(substr($request->first_name,0,1)) }}
            
                        </div>
            
                        <div>
            
                            <p class="font-bold text-gray-800">
            
                                {{ $request->first_name }} {{ $request->last_name }}
            
                            </p>
            
                            <p class="text-xs text-gray-400">
            
                                {{ $request->email }}
            
                            </p>
            
                        </div>
            
                    </div>
            
                </td>
            
                <td class="px-6 py-4">

                    @if($request->role == 'student')
                        {{ $request->nim }}
                
                    @elseif($request->role == 'lecturer')
                        {{ $request->nip }}
                
                    @elseif($request->role == 'staff')
                        {{ $request->employee_id }}
                
                    @endif
                
                </td>
            
                <td class="p-5">
            
                    @if($request->email_verified_at)
            
                        <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase bg-green-100 text-green-700">
            
                            {{ __('registration_requests.verified') }}
            
                        </span>
            
                    @else
            
                        <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase bg-red-100 text-red-700">
            
                            {{ __('registration_requests.not_verified') }}
            
                        </span>
            
                    @endif
            
                </td>
            
                <td class="p-5">
            
                    <div class="flex justify-center gap-2">
            
                        <a href="{{ route('admin.users.registration.show',$request->id) }}"
                           class="p-2 bg-white border border-gray-200 rounded-lg shadow-sm hover:text-indigo-600">
            
                            👁
            
                        </a>
            
                    </div>
            
                </td>
            
            </tr>
            
            @empty
                
                <tr>
                
                    <td colspan="4" class="text-center py-20 text-gray-400">
                    
                    {{ __('registration_requests.empty') }}
                    
                    </td>
                
                </tr>
            
            @endforelse
            
            </tbody>
    
        </table>
    
    </div>

</div>

<div class="py-4">

    {{ $registrationRequests->links() }}

</div>