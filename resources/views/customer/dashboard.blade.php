@extends('layouts.clean')

@section('content')
@section('content')
<nav style="position: absolute; top: 0; right: 0; padding: 20px;">
    @if (Route::has('login'))
        <div>
            @auth
                <a href="{{ url('/dashboard') }}" style="text-decoration: none; color: #6366F1; font-weight: 600; font-size: 14px; background: white; padding: 8px 16px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); border: 1px solid #E2E8F0;">
                    Admin Panel
                </a>
            @else
                <a href="{{ route('login') }}" style="text-decoration: none; color: #4A5568; font-weight: 600; font-size: 14px; background: white; padding: 8px 16px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); border: 1px solid #E2E8F0; transition: 0.3s;" onmouseover="this.style.color='#6366F1'" onmouseout="this.style.color='#4A5568'">
                    Admin Login
                </a>
            @endauth
        </div>
    @endif
</nav>

<div style="min-height: 100vh; background-color: #F7FAFC; font-family: 'Inter', sans-serif; padding: 60px 20px;">
    ...
<div style="min-height: 100vh; background-color: #F7FAFC; font-family: 'Inter', sans-serif; padding: 40px 20px;">
    
    <div style="max-width: 800px; margin: 0 auto; text-align: center; margin-bottom: 50px;">
        <h1 style="color: #1A202C; font-size: 32px; margin-bottom: 10px;">Order Tracker</h1>
        <p style="color: #718096; font-size: 18px;">Track your laundry status in real-time.</p>
    </div>

    <div style="max-width: 500px; margin: 0 auto 40px auto;">
        <form action="{{ route('customer.track') }}" method="GET" style="display: flex; gap: 10px; background: white; padding: 8px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
            <input type="text" name="order_id" value="{{ $search ?? '' }}" placeholder="Enter Order ID (e.g., 1)" 
                   style="flex: 1; border: none; padding: 12px; outline: none; font-size: 16px; border-radius: 8px;">
            <button type="submit" style="background: #6366F1; color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: 0.3s;" onmouseover="this.style.background='#4F46E5'" onmouseout="this.style.background='#6366F1'">
                Track Order
            </button>
        </form>
    </div>

    @if($order)
        <div style="max-width: 600px; margin: 0 auto; background: white; border-radius: 20px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); overflow: hidden; border: 1px solid #E2E8F0;">
            <div style="background: #6366F1; padding: 20px; color: white; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-weight: 600; font-size: 18px;">Order #{{ $order->id }}</span>
                <span style="background: rgba(255,255,255,0.2); padding: 4px 12px; border-radius: 20px; font-size: 12px; text-transform: uppercase; letter-spacing: 1px;">
                    {{ $order->status }}
                </span>
            </div>

            <div style="padding: 30px;">
                <div style="margin-bottom: 30px;">
                    <p style="margin: 0; color: #718096; font-size: 14px;">Customer Name</p>
                    <p style="margin: 5px 0 0 0; color: #2D3748; font-weight: 600; font-size: 18px;">{{ $order->customer_name }}</p>
                </div>

                <div style="position: relative; margin-top: 40px; padding-bottom: 20px;">
                    <div style="height: 6px; background: #EDF2F7; border-radius: 10px; width: 100%;"></div>
                    
                    @php
                        $progress = ['pending' => '20%', 'processing' => '60%', 'completed' => '100%'];
                        $width = $progress[$order->status] ?? '10%';
                    @endphp

                    <div style="height: 6px; background: #6366F1; border-radius: 10px; width: {{ $width }}; position: absolute; top: 0; transition: width 1s ease-in-out;"></div>
                    
                    <div style="display: flex; justify-content: space-between; margin-top: 15px; font-size: 12px; color: #718096; font-weight: 700;">
                        <span style="{{ $order->status == 'pending' ? 'color: #6366F1' : '' }}">RECEIVED</span>
                        <span style="{{ $order->status == 'processing' ? 'color: #6366F1' : '' }}">WASHING</span>
                        <span style="{{ $order->status == 'completed' ? 'color: #6366F1' : '' }}">READY</span>
                    </div>
                </div>
            </div>
            
            <div style="background: #F8FAFC; padding: 20px; text-align: center; border-top: 1px solid #E2E8F0;">
                <p style="margin: 0; color: #718096; font-size: 13px;">Please present your Order ID when picking up your laundry.</p>
            </div>
        </div>
    @elseif(request()->has('order_id'))
        <div style="max-width: 400px; margin: 0 auto; text-align: center; background: #FFF5F5; padding: 20px; border-radius: 12px; border: 1px solid #FEB2B2;">
            <p style="color: #C53030; margin: 0; font-weight: 600;">Order ID not found. Please double-check your receipt.</p>
        </div>
    @endif
</div>
@endsection