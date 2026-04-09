<x-app-layout>

    @php
        // 1. Sales Overview (Last 6 Months)
        $salesMonths = [];
        $salesTotals = [];
        for ($i = 5; $i >= 0; $i--) {
            $start = now()->subMonths($i)->startOfMonth();
            $end = now()->subMonths($i)->endOfMonth();
            $salesMonths[] = $start->format('M');
            $salesTotals[] = \App\Models\Order::whereNotIn('status', ['cancelled', 'failed'])
                ->whereBetween('created_at', [$start, $end])
                ->sum('total_amount');
        }
        $maxSale = max($salesTotals) ?: 1; // Prevent division by zero
        $salesHeights = array_map(function($sale) use ($maxSale) {
            return ($sale / $maxSale) * 80; // Max height is 80% to leave room for the line graph
        }, $salesTotals);

        // 2. Inventory Status (Products with lowest stock)
        $inventoryProducts = \App\Models\Product::orderBy('stock_quantity', 'asc')->take(3)->get();

        // 3. Top Selling Products
        $topProducts = \App\Models\Product::withCount(['orderItems as total_sold' => function($query) {
            $query->select(\Illuminate\Support\Facades\DB::raw('SUM(quantity)'));
        }])->orderByDesc('total_sold')->take(3)->get();

        // 4. Activity Log (Combine recent Users, Orders, and Products)
        $recentUsers = \App\Models\User::latest()->take(3)->get()->map(function($u) {
            return (object) ['type' => 'user', 'message' => 'New user "'.$u->name.'" registered', 'time' => $u->created_at, 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', 'color' => 'bg-blue-400'];
        });
        $recentOrders = \App\Models\Order::latest('updated_at')->take(3)->get()->map(function($o) {
            return (object) ['type' => 'order', 'message' => 'Order #'.substr($o->order_number, 4).' marked as '.$o->status, 'time' => $o->updated_at, 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'color' => 'bg-orange-400'];
        });
        $recentProducts = \App\Models\Product::latest('updated_at')->take(3)->get()->map(function($p) {
            return (object) ['type' => 'product', 'message' => 'Product "'.$p->name.'" updated', 'time' => $p->updated_at, 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'color' => 'bg-cyan-400'];
        });
        $activities = $recentUsers->concat($recentOrders)->concat($recentProducts)->sortByDesc('time')->take(4);
    @endphp

    <div class="fixed inset-0 z-[100] flex bg-[#f4f7fa] font-sans antialiased text-gray-900 overflow-hidden">
        
        <aside class="w-64 bg-[#1a202e] text-gray-400 flex flex-col h-full shadow-2xl z-20">
            <div class="h-20 flex items-center px-6 border-b border-gray-800/50">
                <div class="font-black text-white flex items-center gap-3">
                    <div class="bg-orange-500 text-white rounded-md p-1.5 text-xl font-bold tracking-tighter leading-none">SH</div>
                    <div class="leading-tight text-sm tracking-wide">
                        Seremala Hodari<br><span class="text-xs text-gray-400 font-medium">Furnitures</span>
                    </div>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto py-6 space-y-1">
                <a href="#" class="flex items-center gap-4 px-6 py-3 bg-gradient-to-r from-blue-600/20 to-transparent border-l-4 border-blue-500 text-white">
                    <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" fill-rule="evenodd"></path></svg>
                    <span class="font-semibold text-sm">Dashboard</span>
                </a>
                <a href="{{ route('admin.products.index') }}" class="flex items-center gap-4 px-6 py-3 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    <span class="font-semibold text-sm">Products</span>
                </a>
                <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-4 px-6 py-3 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    <span class="font-semibold text-sm">Orders</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-4 px-6 py-3 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                    <span class="font-semibold text-sm">Categories</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="flex items-center gap-4 px-6 py-3 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <span class="font-semibold text-sm">Users</span>
                </a>
                
                <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-4 px-6 py-3 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    <span class="font-semibold text-sm">Reports</span>
                </a>
                
                <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-4 px-6 py-3 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span class="font-semibold text-sm">Settings</span>
                </a>
            </nav>

            <div class="px-6 py-6 border-t border-gray-800/50">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-4 hover:text-white transition-colors w-full text-left">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        <span class="font-semibold text-sm">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden h-full">
            
            <header class="h-20 bg-[#1a202e] flex items-center justify-between px-8 text-white shadow-md z-10">
                <div class="font-semibold tracking-wide text-[15px]">Welcome, {{ Auth::user()->name }}</div>
                <div class="flex items-center gap-6">
                    
                    @php
                        $pendingOrdersCount = \App\Models\Order::where('status', 'pending')->count();
                        $lowStockCount = \App\Models\Product::where('stock_quantity', '<=', 5)->count();
                        $totalNotifications = $pendingOrdersCount + $lowStockCount;
                    @endphp

                    <div class="relative cursor-pointer" id="notification-bell" onclick="toggleNotifications()">
                        <svg class="w-5 h-5 text-gray-400 hover:text-white transition" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"></path></svg>
                        
                        @if($totalNotifications > 0)
                            <span class="absolute -top-1.5 -right-1.5 bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full border border-[#1a202e]">
                                {{ $totalNotifications > 9 ? '9+' : $totalNotifications }}
                            </span>
                        @endif

                        <div id="notification-dropdown" class="absolute right-0 mt-4 w-72 bg-white rounded-xl shadow-2xl border border-gray-100 hidden z-50 overflow-hidden origin-top-right text-left cursor-default">
                            <div class="px-4 py-3 border-b border-gray-100 bg-gray-50/50">
                                <h3 class="font-bold text-gray-900 text-sm">Notifications</h3>
                            </div>
                            <div class="max-h-80 overflow-y-auto text-gray-800">
                                @if($totalNotifications === 0)
                                    <div class="p-6 text-center text-sm text-gray-500 font-medium">No new alerts right now.</div>
                                @else
                                    @if($pendingOrdersCount > 0)
                                        <a href="{{ route('admin.orders.index') }}" class="flex items-start gap-3 p-4 hover:bg-gray-50 border-b border-gray-50 transition block">
                                            <div class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center shrink-0">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-gray-800">New Orders Pending</p>
                                                <p class="text-xs text-gray-500 mt-0.5 font-medium">You have {{ $pendingOrdersCount }} order(s) waiting for payment confirmation.</p>
                                            </div>
                                        </a>
                                    @endif

                                    @if($lowStockCount > 0)
                                        <a href="{{ route('admin.products.index') }}" class="flex items-start gap-3 p-4 hover:bg-gray-50 transition block">
                                            <div class="w-8 h-8 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center shrink-0">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-gray-800">Low Inventory Alert</p>
                                                <p class="text-xs text-gray-500 mt-0.5 font-medium">{{ $lowStockCount }} product(s) have 5 or less items in stock.</p>
                                            </div>
                                        </a>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('messages.index') }}" class="relative cursor-pointer hover:text-white transition">
                        <svg class="w-5 h-5 text-gray-400 hover:text-white transition" fill="currentColor" viewBox="0 0 20 20"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path></svg>
                        
                        @php
                            $unreadMessages = \App\Models\Message::where('receiver_id', auth()->id())
                                                                 ->where('is_read', false)
                                                                 ->count();
                        @endphp
                        
                        @if($unreadMessages > 0)
                            <span class="absolute -top-1.5 -right-1.5 bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full border border-[#1a202e]">
                                {{ $unreadMessages > 9 ? '9+' : $unreadMessages }}
                            </span>
                        @endif
                    </a>

                    <div x-data="{ open: false }" class="relative border-l border-gray-700 pl-6">
                        <button @click="open = !open" class="flex items-center gap-3 text-white hover:text-gray-300 transition-colors focus:outline-none">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-blue-500 to-purple-500 flex items-center justify-center font-bold text-xs shadow-inner">
                                {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                            </div>
                            <span class="font-semibold text-sm">{{ Auth::user()->name ?? 'Admin' }}</span>
                            <svg class="w-4 h-4 text-gray-400 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>

                        <div x-show="open" 
                             @click.away="open = false" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="transform opacity-0 scale-95 translate-y-2"
                             x-transition:enter-end="transform opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="transform opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="transform opacity-0 scale-95 translate-y-2"
                             class="absolute right-0 mt-4 w-48 bg-white rounded-xl shadow-xl py-2 z-50 border border-gray-100" 
                             style="display: none;">
                            
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-[#4a362c] font-medium transition-colors">
                                Profile Settings
                            </a>
                            
                            <hr class="my-1 border-gray-100">

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 font-bold flex items-center gap-2 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    Secure Logout
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto p-8">
                
                @if(session('success'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg mb-6 text-sm font-semibold shadow-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-100 flex justify-between items-end relative overflow-hidden">
                        <div>
                            <div class="text-gray-800 font-bold text-sm mb-2 tracking-wide">Total Sales</div>
                            <div class="text-3xl font-extrabold text-gray-900 tracking-tight">Ksh {{ number_format($allOrders->whereNotIn('status', ['failed', 'cancelled'])->sum('total_amount')) }}</div>
                        </div>
                        <div class="w-12 h-10 border-b-4 border-emerald-400 flex items-end gap-1 pb-1 opacity-70">
                            <div class="w-1/3 bg-emerald-400 h-1/2"></div>
                            <div class="w-1/3 bg-emerald-400 h-3/4"></div>
                            <div class="w-1/3 bg-emerald-400 h-full"></div>
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-100 flex justify-between items-end relative overflow-hidden">
                        <div>
                            <div class="text-gray-800 font-bold text-sm mb-2 tracking-wide">Orders Pending</div>
                            <div class="text-3xl font-extrabold text-gray-900 tracking-tight">{{ $pendingOrdersCount }}</div>
                        </div>
                        <div class="text-4xl text-red-400 opacity-80 pb-1">🛋️</div>
                    </div>

                    <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-100 flex justify-between items-end relative overflow-hidden">
                        <div>
                            <div class="text-gray-800 font-bold text-sm mb-2 tracking-wide">Products in Stock</div>
                            <div class="text-3xl font-extrabold text-gray-900 tracking-tight">{{ \App\Models\Product::count() }}</div>
                            <div class="text-emerald-500 text-xs mt-2 font-bold flex items-center gap-1">
                                {{ $lowStockCount }} <span class="text-gray-400 font-medium">Low Stock</span>
                            </div>
                        </div>
                        <div class="text-4xl text-emerald-500 opacity-80 pb-1">🛏️</div>
                    </div>

                    <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-100 flex justify-between items-end relative overflow-hidden">
                        <div>
                            <div class="text-gray-800 font-bold text-sm mb-2 tracking-wide">Total Users</div>
                            <div class="text-3xl font-extrabold text-gray-900 tracking-tight">{{ \App\Models\User::count() }}</div>
                        </div>
                        <div class="text-4xl text-gray-600 opacity-80 pb-1">🛒</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                    
                    <div class="lg:col-span-2 bg-white rounded-lg shadow-sm border border-gray-100 p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="font-bold text-gray-800 text-lg">Sales Overview</h3>
                        </div>
                        <div class="text-xs text-gray-500 mb-4">Monthly Sales & Orders</div>
                        
                        <div class="relative h-48 w-full border-b border-l border-gray-200 flex items-end justify-between px-2 pb-0 pt-4">
                            
                            @foreach($salesMonths as $index => $month)
                                <div class="w-1/6 flex flex-col items-center justify-end h-full gap-2 relative group">
                                    
                                    <div class="absolute -top-8 bg-gray-900 text-white text-[10px] font-bold px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition z-20 whitespace-nowrap">
                                        Ksh {{ number_format($salesTotals[$index]) }}
                                    </div>
                                    
                                    <div class="absolute w-3 h-3 bg-white border-2 border-emerald-400 rounded-full z-10" style="bottom: {{ $salesHeights[$index] + 15 }}%"></div>
                                    
                                    <div class="flex items-end gap-1 w-full justify-center" style="height: {{ $salesHeights[$index] }}%">
                                        <div class="w-1/3 bg-blue-500 hover:bg-blue-600 rounded-t-sm h-full transition-all"></div>
                                        <div class="w-1/3 bg-blue-400 hover:bg-blue-500 rounded-t-sm h-[80%] transition-all"></div>
                                    </div>
                                    <span class="text-[10px] text-gray-400 font-semibold absolute -bottom-5">{{ $month }}</span>
                                </div>
                            @endforeach
                            
                            <svg class="absolute inset-0 h-full w-full pointer-events-none z-0" preserveAspectRatio="none" id="sales-line-svg">
                                <path id="sales-line-path" d="" fill="none" stroke="#34d399" stroke-width="2"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 flex flex-col h-full">
                        <h3 class="font-bold text-gray-800 text-lg mb-6">Inventory Status</h3>
                        <div class="flex-1 space-y-5">
                            @forelse($inventoryProducts as $invProduct)
                                <div class="flex items-center justify-between border-b border-gray-50 pb-4 last:border-0">
                                    <div class="flex items-center gap-4">
                                        @if($invProduct->image)
                                            <div class="w-10 h-10 rounded overflow-hidden shadow-sm">
                                                <img src="{{ asset('storage/' . $invProduct->image) }}" class="w-full h-full object-cover">
                                            </div>
                                        @else
                                            <div class="w-10 h-10 bg-gray-100 text-gray-400 rounded flex items-center justify-center text-xs">📦</div>
                                        @endif
                                        <span class="font-bold text-sm text-gray-800 truncate max-w-[120px]">{{ $invProduct->name }}</span>
                                    </div>
                                    
                                    @if($invProduct->stock_quantity <= 5)
                                        <div class="flex items-center gap-2 text-sm font-bold text-red-500 bg-red-50 px-2 py-1 rounded">
                                            {{ $invProduct->stock_quantity }} <span class="text-red-400 font-normal text-[10px] uppercase tracking-wider">Low</span>
                                        </div>
                                    @else
                                        <div class="flex items-center gap-2 text-sm font-bold text-emerald-500">
                                            {{ $invProduct->stock_quantity }} <span class="text-gray-400 font-normal text-xs">in Stock</span>
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <p class="text-xs text-gray-400 text-center py-4">No products in inventory.</p>
                            @endforelse
                        </div>
                        <div class="mt-4 text-right">
                            <a href="{{ route('admin.products.index') }}" class="text-blue-600 font-semibold text-sm hover:underline">View All ></a>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    
                    <div class="lg:col-span-2 flex flex-col gap-6">
                        
                        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="font-bold text-gray-800 text-lg">Recent Orders</h3>
                                <a href="{{ route('admin.orders.index') }}" class="text-blue-600 font-semibold text-sm hover:underline">View All ></a>
                            </div>
                            
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-sm text-gray-800">
                                    <thead class="border-b border-gray-200">
                                        <tr>
                                            <th class="py-3 font-bold text-gray-900">Order ID</th>
                                            <th class="py-3 font-bold text-gray-900">Customer</th>
                                            <th class="py-3 font-bold text-gray-900">Status Action</th>
                                            <th class="py-3 font-bold text-gray-900 text-right">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @forelse($allOrders->take(5) as $order)
                                            <tr class="hover:bg-gray-50 transition">
                                                <td class="py-4 font-semibold text-gray-500">#{{ substr($order->order_number, 4) }}</td>
                                                <td class="py-4 font-bold">{{ $order->user->name ?? 'Customer' }}</td>
                                                <td class="py-4">
                                                    <form action="{{ route('orders.update-status', $order->id) }}" method="POST" class="inline-block">
                                                        @csrf
                                                        @method('PATCH')
                                                        
                                                        @php
                                                            $status = strtolower($order->status);
                                                            $colorClass = 'bg-gray-100 text-gray-600';
                                                            if($status === 'pending') $colorClass = 'bg-green-400 text-white';
                                                            if($status === 'shipped') $colorClass = 'bg-blue-500 text-white';
                                                            if($status === 'cancelled' || $status === 'failed') $colorClass = 'bg-red-400 text-white';
                                                        @endphp

                                                        <select name="status" onchange="this.form.submit()" class="text-[10px] font-black tracking-widest uppercase rounded px-2 py-1 cursor-pointer border-none outline-none appearance-none text-center shadow-sm {{ $colorClass }}" style="padding-right: 8px;">
                                                            <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>PENDING</option>
                                                            <option value="shipped" {{ $status == 'shipped' ? 'selected' : '' }}>SHIPPED</option>
                                                            <option value="delivered" {{ $status == 'delivered' ? 'selected' : '' }}>DELIVERED</option>
                                                            <option value="cancelled" {{ $status == 'cancelled' ? 'selected' : '' }}>CANCELLED</option>
                                                        </select>
                                                    </form>
                                                </td>
                                                <td class="py-4 font-bold text-right">Ksh {{ number_format($order->total_amount) }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="4" class="py-4 text-center text-gray-500">No orders yet.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div>
                            <h3 class="font-bold text-gray-800 text-lg mb-4">Activity Log</h3>
                            <div class="space-y-4">
                                @forelse($activities as $activity)
                                    <div class="flex items-start justify-between">
                                        <div class="flex items-center gap-3">
                                            <div class="{{ $activity->color }} rounded p-0.5 text-white shadow">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="{{ $activity->icon }}"></path></svg>
                                            </div>
                                            <span class="text-sm font-bold text-gray-800">{{ $activity->message }}</span>
                                        </div>
                                        <span class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($activity->time)->diffForHumans() }}</span>
                                    </div>
                                @empty
                                    <p class="text-xs text-gray-400">No recent activity.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-1 bg-white rounded-lg shadow-sm border border-gray-100 p-6">
                        <h3 class="font-bold text-gray-800 text-lg mb-6">Top Selling Products</h3>
                        <div class="space-y-6">
                            
                            @forelse($topProducts as $topProduct)
                                <div class="flex items-center justify-between border-b border-gray-50 pb-4 last:border-0">
                                    <div class="flex items-center gap-4">
                                        <div>
                                            <div class="font-bold text-sm text-gray-800 truncate max-w-[140px]">{{ $topProduct->name }}</div>
                                            <div class="text-xs text-gray-400 font-semibold mt-1">{{ $topProduct->total_sold ?? 0 }} Sales</div>
                                        </div>
                                    </div>
                                    @if($topProduct->image)
                                        <div class="w-16 h-12 bg-gray-100 rounded object-cover overflow-hidden shadow-sm">
                                            <img src="{{ asset('storage/' . $topProduct->image) }}" class="w-full h-full object-cover">
                                        </div>
                                    @else
                                        <div class="w-16 h-12 bg-gray-50 text-gray-300 rounded flex items-center justify-center text-xs border border-gray-100">📦</div>
                                    @endif
                                </div>
                            @empty
                                <p class="text-xs text-gray-400 text-center">Not enough data to display top products.</p>
                            @endforelse

                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>
    
    <script>
        function toggleNotifications() {
            const dropdown = document.getElementById('notification-dropdown');
            dropdown.classList.toggle('hidden');
        }

        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('notification-dropdown');
            const bell = document.getElementById('notification-bell');
            if (dropdown && !dropdown.classList.contains('hidden') && !bell.contains(event.target)) {
                dropdown.classList.add('hidden');
            }
        });

        // Draw the dynamic SVG line for the Sales Graph
        document.addEventListener("DOMContentLoaded", function() {
            const path = document.getElementById("sales-line-path");
            if(!path) return;
            
            // Get the heights we calculated in PHP
            const heights = {!! json_encode($salesHeights) !!};
            
            // Calculate X and Y coordinates for the 6 points
            // SVG box is roughly width 100%, height 100%
            let d = "";
            const numPoints = heights.length;
            
            for(let i=0; i<numPoints; i++) {
                // X progresses evenly from ~8% to ~92% across the 6 columns
                let x = 8 + (i * (84 / (numPoints - 1))); 
                
                // Y is inverted (0 is top, 100 is bottom). Height is percentage from bottom.
                // We add 15 to match the offset of the floating dots
                let y = 100 - (heights[i] + 15);
                
                if(i === 0) {
                    d += `M ${x} ${y} `;
                } else {
                    d += `L ${x} ${y} `;
                }
            }
            
            // We use vector-effect so the path scales correctly with the SVG box
            path.setAttribute("d", d);
            path.setAttribute("vector-effect", "non-scaling-stroke");
        });
    </script>
</x-app-layout>