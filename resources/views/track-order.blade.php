<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Your Order - SparkleClean</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-slate-50 font-sans antialiased">

    <div class="min-h-screen flex items-center justify-center p-6">
        <div class="max-w-md w-full bg-white rounded-2xl shadow-xl overflow-hidden">
            
            <div class="bg-blue-600 p-8 text-center text-white">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-white/20 rounded-full mb-4">
                    <i class="fas fa-soap text-2xl"></i>
                </div>
                <h2 class="text-2xl font-bold">Track Your Laundry Order</h2>
                <p class="text-blue-100 mt-2 text-sm">Enter your Order ID to check real-time status</p>
            </div>

            <div class="p-8">
                <form action="{{ route('orders.search') }}" method="GET" class="space-y-4">
                    <div>
                        <label for="order_id" class="block text-sm font-semibold text-gray-700 mb-1">Order ID</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                <i class="fas fa-hashtag"></i>
                            </span>
                            <input type="text" name="order_id" id="order_id" required
                                class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200" 
                                placeholder="e.g., 101"
                                value="{{ request('order_id') }}">
                        </div>
                    </div>
                    
                    <button type="submit" 
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg shadow-lg transform active:scale-95 transition duration-150 flex items-center justify-center gap-2">
                        <i class="fas fa-search"></i>
                        Track Now
                    </button>
                </form>

                <div class="mt-8 space-y-4">
                    @if(request()->has('order_id') && !$order)
                        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded text-red-700 text-sm">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-exclamation-circle"></i>
                                <span>No order found with ID <strong>{{ request('order_id') }}</strong></span>
                            </div>
                        </div>
                    @endif

                    @if($order)
                        <div class="bg-slate-50 rounded-xl p-6 border border-slate-100 shadow-inner">
                            <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4">Order Found!</h3>
                            
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-500 text-sm italic">Status:</span>
                                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold uppercase tracking-wider">
                                        {{ $order->status ?? 'Processing' }}
                                    </span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500 text-sm italic">Customer:</span>
                                    <span class="font-medium text-gray-800">{{ $order->customer_name }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500 text-sm italic">Service:</span>
                                    <span class="font-medium text-gray-800">{{ $order->service_type }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500 text-sm italic">Weight:</span>
                                    <span class="font-medium text-gray-800">{{ $order->weight }} kg</span>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</body>
</html>