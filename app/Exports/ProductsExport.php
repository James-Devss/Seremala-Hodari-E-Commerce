<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Product::with('category')->get();
    }

    public function headings(): array
    {
        return ['Product ID', 'Name', 'Category', 'Selling Price (Ksh)', 'Stock Quantity', 'Stock Status', 'Date Added'];
    }

    public function map($product): array
    {
        return [
            $product->id,
            $product->name,
            $product->category->name ?? 'Uncategorized',
            $product->price,
            $product->stock_quantity,
            $product->stock_quantity <= 5 ? 'LOW STOCK ALERT' : 'Healthy',
            $product->created_at->format('Y-m-d')
        ];
    }
}