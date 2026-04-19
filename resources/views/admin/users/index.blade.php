<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Registered Users') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div id="user-alert" class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm flex justify-between items-center transition-opacity duration-500">
                    <span class="font-semibold">{{ session('success') }}</span>
                    <button onclick="document.getElementById('user-alert').style.display='none'" class="text-green-700 hover:text-green-900 text-lg font-bold outline-none">&times;</button>
                </div>
                <script>setTimeout(() => { let b = document.getElementById('user-alert'); if(b){ b.style.opacity='0'; setTimeout(()=>b.style.display='none',500); } }, 4000);</script>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">User</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Email Address</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Joined</th>
                            <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        
                        {{-- Variable to catch the master admin during the loop --}}
                        @php $masterAdmin = null; @endphp

                        @foreach($users as $user)
                            
                            {{-- 1. Hide the old admin account completely --}}
                            @if($user->email === 'admin@seremalahodari.com')
                                @continue
                            @endif

                            {{-- 2. Catch the active Master Admin and skip rendering them for now --}}
                            @if($user->email === 'seremalahodariadmin@gmail.com')
                                @php $masterAdmin = $user; @endphp
                                @continue
                            @endif

                            {{-- 3. Render all normal users --}}
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-blue-500 to-purple-500 flex items-center justify-center font-bold text-xs text-white shadow-inner">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div class="text-sm font-bold text-gray-900">{{ $user->name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $user->email }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->created_at->format('M d, Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right flex items-center justify-end gap-3">
                                    <a href="{{ route('admin.users.show', $user->id) }}" class="text-blue-600 hover:text-blue-900 font-bold text-sm transition">View</a>
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this user?');" class="inline-block">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 font-bold text-sm bg-red-50 px-3 py-1.5 rounded-lg transition">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                        {{-- 4. Render the Master Admin at the very bottom (if they are on the current page) --}}
                        @if($masterAdmin)
                            <tr class="bg-gray-50/80 hover:bg-gray-100 transition border-t border-gray-200">
                                <td class="px-6 py-4 whitespace-nowrap flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-gray-700 to-gray-900 flex items-center justify-center font-bold text-xs text-white shadow-inner">
                                        {{ substr($masterAdmin->name, 0, 1) }}
                                    </div>
                                    <div class="text-sm font-bold text-gray-900">{{ $masterAdmin->name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $masterAdmin->email }}</td>
                                
                                {{-- Removed Date Joined --}}
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400 font-bold">&mdash;</td>
                                
                                <td class="px-6 py-4 whitespace-nowrap text-right flex items-center justify-end gap-3">
                                    <span class="text-[10px] font-black text-gray-600 uppercase tracking-widest bg-gray-200 border border-gray-300 px-3 py-1.5 rounded-lg shadow-sm">Master Admin</span>
                                </td>
                            </tr>
                        @endif

                    </tbody>
                </table>
                <div class="mt-4 p-4">{{ $users->links() }}</div>
            </div>

        </div>
    </div>
</x-app-layout>