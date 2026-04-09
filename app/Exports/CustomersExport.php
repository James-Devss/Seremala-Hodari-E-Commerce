<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CustomersExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return User::where('id', '!=', Auth::id()) // 1. Exclude the person currently downloading it
                    ->where('email', 'NOT LIKE', '%seremalahodariadmin@gmail.com%') // 2. Ignore uppercase/lowercase & spaces
                    ->where('name', 'NOT LIKE', '%Admin%') // 3. Exclude ANY test account that has "Admin" in the name
                    ->withCount('orders')
                    ->withSum('orders', 'total_amount')
                    ->get();
    }

    public function headings(): array
    {
        return ['Customer ID', 'Name', 'Email', 'Phone Number', 'Total Orders Made', 'Total Amount Spent (Ksh)', 'Account Created Date'];
    }

    public function map($user): array
    {
        return [
            $user->id,
            $user->name,
            $user->email,
            $user->phone ?? 'Not Provided',
            $user->orders_count ?? 0,
            $user->orders_sum_total_amount ?? 0,
            $user->created_at->format('Y-m-d')
        ];
    }
}