<?php

namespace App\Exports;

use App\Models\MasterItem;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MasterItemExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return MasterItem::all();
    }

    public function headings(): array
    {
        return [
            'id',
            'Kode',
            'Nama',
            'Harga_Beli',
            'No',
            'Supplier',
            'Jenis',
            'created_at',
            'updated_at',
        ];
    }
}
