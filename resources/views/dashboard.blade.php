<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-gray-800/50 backdrop-blur-sm border border-gray-700 rounded-xl p-6 hover:bg-gray-800/70 transition-all">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-sm text-gray-400 mb-1">Total Products</p>
                        <p class="text-3xl font-bold text-white mb-2">{{ $totalProducts }}</p>
                    </div>
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-3 rounded-lg shadow-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-800/50 backdrop-blur-sm border border-gray-700 rounded-xl p-6 hover:bg-gray-800/70 transition-all">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-sm text-gray-400 mb-1">Low Stock Items</p>
                        <p class="text-3xl font-bold text-amber-400 mb-2">{{ $lowStockProducts }}</p>
                    </div>
                    <div class="bg-gradient-to-br from-amber-500 to-amber-600 p-3 rounded-lg shadow-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-800/50 backdrop-blur-sm border border-gray-700 rounded-xl p-6 hover:bg-gray-800/70 transition-all">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-sm text-gray-400 mb-1">Total Value</p>
                        <p class="text-3xl font-bold text-emerald-400 mb-2">${{ number_format($totalValue, 2) }}</p>
                    </div>
                    <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 p-3 rounded-lg shadow-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-800/50 backdrop-blur-sm border border-gray-700 rounded-xl p-6 hover:bg-gray-800/70 transition-all">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-sm text-gray-400 mb-1">Recent Orders</p>
                        <p class="text-3xl font-bold text-white mb-2">{{ $recentOrders->count() }}</p>
                    </div>
                    <div class="bg-gradient-to-br from-purple-500 to-purple-600 p-3 rounded-lg shadow-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Activity -->
            <div class="bg-gray-800/50 backdrop-blur-sm border border-gray-700 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Recent Stock Movements</h3>
                <div class="space-y-3">
                    @forelse($recentMovements as $movement)
                    <div class="flex items-center justify-between pb-3 border-b border-gray-700 last:border-0">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-white truncate">{{ $movement->product->name }}</p>
                            <p class="text-xs text-gray-400">
                                {{ ucfirst($movement->type) }} - {{ $movement->quantity }} units
                            </p>
                        </div>
                        <span class="text-xs text-gray-500 ml-4">{{ $movement->created_at->diffForHumans() }}</span>
                    </div>
                    @empty
                    <p class="text-sm text-gray-400 text-center py-4">No recent movements</p>
                    @endforelse
                </div>
            </div>
            
            <!-- Recent Orders -->
            <div class="bg-gray-800/50 backdrop-blur-sm border border-gray-700 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Recent Orders</h3>
                <div class="space-y-3">
                    @forelse($recentOrders as $order)
                    <div class="flex items-center justify-between pb-3 border-b border-gray-700 last:border-0">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-white truncate">{{ $order->order_number }}</p>
                            <p class="text-xs text-gray-400">{{ $order->items->count() }} items</p>
                        </div>
                        <div class="text-right ml-4">
                            <p class="text-sm font-semibold text-white">${{ number_format($order->total, 2) }}</p>
                            <span class="text-xs px-2 py-1 rounded-full bg-blue-500/20 text-blue-400 border border-blue-500/30">
                                {{ $order->status }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <p class="text-sm text-gray-400 text-center py-4">No recent orders</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>