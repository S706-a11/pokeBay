@extends('layouts.app')

@section('title', 'Order History - PokéBay')

@section('content')
    <div class="container mx-auto p-6 max-w-4xl">
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-700 p-6 rounded-t-2xl shadow-lg">
            <h2 class="text-3xl font-bold text-white mb-2">My Order History</h2>
            <p class="text-indigo-100">View and manage your Pokémon purchases</p>
        </div>

        <!-- Orders List -->
        <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-b-2xl shadow-2xl mb-8">
            @if($orders->count() > 0)
                <div class="p-6">
                    <div class="grid gap-6">
                        @foreach($orders as $order)
                            <div
                                class="bg-gray-800 rounded-xl overflow-hidden transition-all duration-300 hover:shadow-xl hover:bg-gray-750">
                                <!-- Order Header -->
                                <div class="bg-gray-700 p-4 flex flex-col md:flex-row justify-between items-start md:items-center">
                                    <div class="flex items-center mb-3 md:mb-0">
                                        <div
                                            class="w-10 h-10 rounded-full bg-gradient-to-br from-yellow-400 to-yellow-500 mr-3 flex items-center justify-center">
                                            <i class="fas fa-receipt text-gray-900"></i>
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-semibold text-white">Order #{{ $order->id }}</h3>
                                            <p class="text-gray-300 text-sm">{{ $order->created_at->format('d M Y, h:i A') }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <span class="px-3 py-1 rounded-full bg-green-600 text-white text-sm">
                                            ${{ number_format($order->total_price, 2) }}
                                        </span>
                                        <a href="{{ route('orders.show', $order->id) }}"
                                            class="px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white rounded-lg transition-all duration-200 transform hover:scale-105">
                                            View Details
                                        </a>
                                    </div>
                                </div>

                                <!-- Order Summary -->
                                <div class="p-4 border-t border-gray-700">
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($order->orderItems->take(5) as $item)
                                            <div class="px-3 py-1 bg-gray-700 rounded-full text-gray-300 text-sm flex items-center">
                                                <div
                                                    class="w-4 h-4 rounded-full bg-gradient-to-br from-blue-400 to-purple-500 mr-2 flex items-center justify-center text-xs">
                                                    {{ strtoupper(substr($item->pokemon->name ?? 'P', 0, 1)) }}
                                                </div>
                                                {{ $item->pokemon->name ?? 'Unknown Pokémon' }} × {{ $item->quantity }}
                                            </div>
                                        @endforeach

                                        @if($order->orderItems->count() > 5)
                                            <div class="px-3 py-1 bg-gray-700 rounded-full text-gray-300 text-sm">
                                                +{{ $order->orderItems->count() - 5 }} more
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Pagination -->
                <div class="p-6 border-t border-gray-700">
                    {{ $orders->links() }}
                </div>
            @else
                <div class="p-12 text-center">
                    <div class="w-20 h-20 bg-gray-700 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <i class="fas fa-shopping-bag text-3xl text-gray-500"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">No Orders Yet</h3>
                    <p class="text-gray-400 mb-6">Looks like you haven't caught any Pokémon yet!</p>
                    <a href="{{ route('pokemons.index') }}"
                        class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-medium rounded-xl inline-flex items-center transition-all duration-200 transform hover:scale-105">
                        <i class="fas fa-shopping-cart mr-2"></i>
                        Shop Now
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection