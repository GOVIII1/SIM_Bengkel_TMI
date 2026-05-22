<?php
namespace App\Imports;

use App\Models\Sparepart;
use Maatwebsite\Excel\Concerns\ToModel;

class SparepartImport implements ToModel
{
    public function model(array $row)
    {
        if (!isset($row[1]) || !is_numeric($row[1])) {
            return null;
        }

        return new Sparepart([
            'nama_part' => $row[0],
            'harga'     => $row[1], 
            'stok'      => $row[2], 
        ]);
    }
}