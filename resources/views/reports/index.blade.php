@extends('layouts.clean')

@section('content')
<div class="container" style="background: #f0f2f5; padding: 30px; min-height: 100vh; font-family: 'Inter', sans-serif;">

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="color: #2D3748; margin: 0; font-size: 28px;">Business Reports</h1>
            <p style="color: #718096; margin: 5px 0 0 0;">Analytics for SparkleClean Management System</p>
        </div>
        <button onclick="window.print()" style="background: #6366F1; color: white; padding: 10px 20px; border-radius: 8px; border: none; font-weight: 600; cursor: pointer;">
            Print Report
        </button>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;">
        <div style="background: white; padding: 25px; border-radius: 16px; border: 1px solid #E2E8F0; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
            <span style="color: #6366F1; font-weight: bold; font-size: 12px; text-transform: uppercase;">Total Revenue</span>
            <h2 style="color: #1A202C; margin: 10px 0 0 0; font-size: 32px;">${{ number_format($totalRevenue ?? 0, 2) }}</h2>
        </div>

        <div style="background: white; padding: 25px; border-radius: 16px; border: 1px solid #E2E8F0; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
            <span style="color: #6366F1; font-weight: bold; font-size: 12px; text-transform: uppercase;">Orders Processed</span>
            <h2 style="color: #1A202C; margin: 10px 0 0 0; font-size: 32px;">{{ $totalOrders ?? 0 }}</h2>
        </div>

        <div style="background: white; padding: 25px; border-radius: 16px; border: 1px solid #E2E8F0; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
            <span style="color: #F56565; font-weight: bold; font-size: 12px; text-transform: uppercase;">Low Stock Items</span>
            <h2 style="color: #1A202C; margin: 10px 0 0 0; font-size: 32px;">{{ $lowStockCount ?? 0 }}</h2>
        </div>
    </div>

    <div style="background: white; border-radius: 16px; border: 1px solid #E2E8F0; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
        <div style="padding: 20px; border-bottom: 1px solid #E2E8F0; background: #F8FAFC;">
            <h3 style="margin: 0; color: #2D3748; font-size: 18px;">Recent Activity</h3>
        </div>
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: #F1F5F9;">
                    <th style="padding: 15px; color: #4A5568; font-size: 13px;">Order ID</th>
                    <th style="padding: 15px; color: #4A5568; font-size: 13px;">Customer</th>
                    <th style="padding: 15px; color: #4A5568; font-size: 13px;">Status</th>
                    <th style="padding: 15px; color: #4A5568; font-size: 13px; text-align: right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders ?? [] as $order)
                <tr style="border-bottom: 1px solid #EDF2F7;">
                    <td style="padding: 15px; font-weight: 600; color: #6366F1;">#{{ $order->id }}</td>
                    <td style="padding: 15px; color: #2D3748;">{{ $order->customer_name }}</td>
                    <td style="padding: 15px;">
                        <span style="padding: 4px 12px; border-radius: 20px; font-size: 12px; background: #DEF7EC; color: #03543F;">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td style="padding: 15px; text-align: right; font-weight: bold; color: #2D3748;">
                        ${{ number_format($order->total_price, 2) }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="padding: 40px; text-align: center; color: #A0AEC0;">
                        No data available for the selected period.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 30px;">
        <a href="@if(auth()->user()->isAdmin() ?? (auth()->user()->role ?? '') === 'admin')
            {{ route('admin.dashboard') }}
        @else
            {{ route('staff.dashboard') }}
        @endif" style="color: #6366F1; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;">
            <span>&larr;</span> Return to Dashboard
        </a>
    </div>
</div>

<style>
    @media print {
        button, a { display: none !important; }
        .container { padding: 0 !important; background: white !important; }
        body { background: white !important; }
    }
</style>
@endsection
