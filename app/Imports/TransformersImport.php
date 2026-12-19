<?php

namespace App\Imports;

use App\Models\Transformer;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class TransformersImport implements ToCollection
{
     public function collection(Collection $rows): void
//    public function collection(Collection $rows)
{
    foreach ($rows as $index => $row) {
        if ($index == 0) continue;
        if (empty($row[0]) && empty($row[2])) continue;

        // لو الرقم موجود قبل كده، حدثه، لو مش موجود، اعمل واحد جديد
        // وده هيمنع التكرار لما تعمل تصدير وبعدين استيراد
       Transformer::updateOrCreate(
    ['id' => $row[0]], // A
    [
        'location' => $row[1] ?? null, // B - الموقع
        'installation_location' => $row[2] ?? null, // C - مكان التركيب
        'transformer_type' => $row[3] ?? 'زيت', // D - النوع
        'transformer_capacity_kva' => $row[4] ?? null, // E - القدرة
        'installation_date' => $this->parseDate($row[5] ?? null), // F
        'date_entered_into_service' => $this->parseDate($row[6] ?? null), // G
        'maintenance_date' => $this->parseDate($row[7] ?? null), // H
        'maintenance_cost' => $row[8] ?? null, // I
    ]
);
    }
}
    private function parseDate($value)
    {
        if (empty($value)) return null;
        // لو التاريخ جاي رقم من الاكسيل
        if (is_numeric($value)) {
            try {
                return ExcelDate::excelToDateTimeObject($value)->format('Y-m-d');
            } catch (\Exception $e) {
                return null;
            }
        }
        // لو التاريخ جاي نص زي 2024-01-15
        try {
            return \Carbon\Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }
}
