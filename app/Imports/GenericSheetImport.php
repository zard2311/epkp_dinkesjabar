<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

/**
 * Kelas import generik untuk membaca file Excel ke array.
 * Digunakan oleh Artisan import commands (deployment-time only).
 */
class GenericSheetImport implements WithHeadingRow
{
    use Importable;
}
