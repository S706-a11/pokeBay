@extends('layouts.app')

@section('title', 'Order #' . $order->id . ' - PokéBay')

@section('content')
    <div class="container mx-auto p-6 max-w-4xl">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('orders.index') }}"
                class="inline-flex items-center text-indigo-400 hover:text-indigo-300 transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                Back to Order History
            </a>
        </div>

        <!-- Order Receipt Card -->
        <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl shadow-2xl overflow-hidden">
            <!-- Header -->
            <div class="relative bg-gradient-to-r from-indigo-600 to-purple-700 p-8 text-center">
                <h2 class="text-3xl font-bold text-white mb-1">Order Receipt</h2>
                <p class="text-indigo-100 text-lg">Order #{{ $order->id }}</p>

                <!-- Order Status Badge -->
                <div class="absolute top-4 right-4">
                    <span class="px-4 py-1 rounded-full bg-green-600 text-white text-sm font-medium">
                        Completed
                    </span>
                </div>

                <!-- Decorative Pokéballs -->
                <div class="absolute -bottom-3 left-0 w-full flex justify-center">
                    <div class="flex space-x-4">
                        @foreach(range(1, 5) as $i)
                            <div
                                class="w-6 h-6 rounded-full bg-white border-2 border-gray-800 flex items-center justify-center">
                                <div class="w-2 h-2 rounded-full bg-red-500"></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Order Info -->
            <div class="p-6 md:p-8">
                <!-- Order ID and Date -->
                <div class="flex flex-col md:flex-row justify-between items-start mb-6 bg-gray-800 rounded-xl p-4">
                    <div>
                        <h3 class="text-lg font-medium text-gray-300">Order ID</h3>
                        <p class="text-2xl font-mono text-yellow-400">#{{ $order->id }}</p>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <h3 class="text-lg font-medium text-gray-300">Date</h3>
                        <p class="text-xl text-white">{{ $order->created_at->format('d M Y, h:i A') }}</p>
                    </div>
                </div>

                <!-- Order Items -->
                <h3 class="text-xl font-bold text-white mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z"
                            clip-rule="evenodd"></path>
                    </svg>
                    Your Pokémon
                </h3>

                <!-- Order Items Table -->
                <div class="overflow-x-auto rounded-xl">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gradient-to-r from-indigo-800 to-purple-800 text-white text-left">
                                <th class="p-4 rounded-tl-xl">Pokémon</th>
                                <th class="p-4 text-right">Price</th>
                                <th class="p-4 text-center">Qty</th>
                                <th class="p-4 text-right rounded-tr-xl">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            @foreach ($order->orderItems as $item)
                                <tr class="text-gray-200 hover:bg-gray-700 transition-colors">
                                    <td class="p-4 flex items-center">
                                        <div
                                            class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-purple-500 mr-3 flex items-center justify-center">
                                            {{ strtoupper(substr($item->pokemon->name ?? 'P', 0, 1)) }}
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="font-medium">{{ $item->pokemon->name ?? 'Unknown Pokémon' }}</span>
                                            @if(isset($item->is_discounted) && $item->is_discounted)
                                                <span class="text-xs text-green-400">Discount Applied</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="p-4 text-right">${{ number_format($item->price, 2) }}</td>
                                    <td class="p-4 text-center">
                                        <span class="px-3 py-1 bg-gray-700 rounded-full">{{ $item->quantity }}</span>
                                    </td>
                                    <td class="p-4 text-right font-bold text-green-400">
                                        ${{ number_format($item->price * $item->quantity, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Order Summary -->
                <div class="mt-6 bg-gray-800 rounded-xl overflow-hidden">
                    <!-- Subtotal -->
                    <div class="p-4 flex justify-between items-center border-b border-gray-700">
                        <span class="text-lg text-gray-300">Subtotal</span>
                        <span class="text-lg font-medium text-white">${{ number_format($order->subtotal, 2) }}</span>
                    </div>

                    <!-- Discount (if applicable) -->
                    @if(isset($order->discount) && $order->discount > 0)
                        <div class="p-4 flex justify-between items-center border-b border-gray-700">
                            <span class="text-lg text-gray-300">
                                Discount
                                @if(isset($order->promotion_code) && $order->promotion_code)
                                    <span class="text-sm text-purple-400">({{ $order->promotion_code }})</span>
                                @endif
                            </span>
                            <span class="text-lg font-medium text-red-400">-${{ number_format($order->discount, 2) }}</span>
                        </div>
                    @endif

                    <!-- Tax -->
                    <div class="p-4 flex justify-between items-center border-b border-gray-700">
                        <span class="text-lg text-gray-300">Tax</span>
                        <span class="text-lg font-medium text-white">${{ number_format($order->tax ?? 0, 2) }}</span>
                    </div>

                    <!-- Grand Total -->
                    <div class="p-4 flex justify-between items-center bg-gray-700">
                        <span class="text-xl font-semibold text-white">Grand Total</span>
                        <span class="text-2xl font-bold text-green-400">${{ number_format($order->total_price, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Bottom Actions -->
            <div class="p-6 bg-gray-900 flex flex-col sm:flex-row justify-between items-center gap-4">
                <!-- Download Receipt Button -->
                <a href="{{ route('orders.download', $order->id) }}"
                    class="w-full sm:w-auto px-6 py-3 bg-gradient-to-r from-yellow-500 to-yellow-400 hover:from-yellow-600 hover:to-yellow-500 text-gray-900 font-medium rounded-xl flex items-center justify-center transition-all duration-200 transform hover:scale-105">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    Download Receipt
                </a>

                <!-- Back to Orders Button -->
                <a href="{{ route('orders.index') }}"
                    class="w-full sm:w-auto px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-medium rounded-xl flex items-center justify-center transition-all duration-200 transform hover:scale-105">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Orders
                </a>
            </div>
        </div>
    </div>
@endsection