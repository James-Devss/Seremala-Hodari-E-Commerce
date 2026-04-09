<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class OrdersExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        // Eager load relationships to prevent N+1 query issues
        return Order::with(['user', 'orderItems.product'])->latest()->get();
    }

    public function headings(): array
    {
        return ['Order ID', 'Customer Name', 'Product Name(s)', 'Total Items', 'Total Amount (Ksh)', 'Payment Method', 'Payment Status', 'Order Status', 'Date Created'];
    }

    public function map($order): array
    {
        // Get a comma-separated list of all products in this specific order
        $productNames = $order->orderItems->pluck('product.name')->implode(', ');
        $totalItems = $order->orderItems->sum('quantity');

        return [
            $order->order_number ?? $order->id,
            $order->user->name ?? 'Guest Checkout',
            $productNames,
            $totalItems,
            $order->total_amount,
            $order->payment_method ?? 'M-Pesa',
            strtoupper($order->payment_status ?? 'pending'),
            strtoupper($order->status),
            $order->created_at->format('Y-m-d H:i')
        ];
    }
}