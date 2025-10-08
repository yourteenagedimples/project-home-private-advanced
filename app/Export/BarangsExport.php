<?php

namespace App\Export;

use App\Models\Barang;
use Maatwebsite\Excel\Concerns\FromCollection;

class BarangsExport implements FromCollection
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Barang::all();
    }
}