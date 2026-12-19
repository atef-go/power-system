<?php

namespace App\Exports;

use App\Models\Transformer;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Enumerable;

class TransformersExport implements FromCollection, WithHeadings
{
    public function collection(): Enumerable
{
    return Transformer::select(
        'id',
        'location',
        'installation_location',
        'transformer_type',
        'transformer_capacity_kva',
        'installation_date',
        'date_entered_into_service',
        'maintenance_date',
        'maintenance_cost'
    )->get();
}

public function headings(): array
{
    return [
        'الرقم التسلسلي',
        'الموقع',
        'المكان',
        'النوع',
        'القدرة',
        'تاريخ التركيب',
        'تاريخ دخول الخدمة',
        'تاريخ الصيانة',
        'تكلفة الصيانة',
    ];
}
}