<?php namespace App\Services\Core;

class PembuatKode
{
    public static function generate($prefix, $table = null, $column = null)
    {
        $datePart = date('Ymd');
        $randomPart = strtoupper(substr(uniqid(), -6));
        $kode = "{$prefix}-{$datePart}-{$randomPart}";

        // Validasi unik jika tabel dan kolom disediakan
        if ($table && $column) {
            try {
                $db = \Config\Database::connect();
                if ($db->tableExists($table) && $db->fieldExists($column, $table)) {
                    $existing = $db->table($table)
                        ->select($column)
                        ->where($column, $kode)
                        ->limit(1)
                        ->get()
                        ->getRow();

                    if ($existing) {
                        return self::generate($prefix, $table, $column);
                    }
                }
            } catch (\Throwable $e) {
                return $kode;
            }
        }

        return $kode;
    }

    public static function generateStruk()
    {
        return 'STR-' . date('YmdHis') . '-' . rand(1000, 9999);
    }
}
