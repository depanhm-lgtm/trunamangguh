<?php namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class ClearData extends BaseCommand
{
    protected $group = 'Maintenance';
    protected $name = 'data:clear';
    protected $description = 'Hapus data semua tabel kecuali tabel yang dipertahankan.';
    protected $usage = 'data:clear --confirm=HAPUS [--keep=tabel1,tabel2,...]';
    protected $options = [
        'confirm' => 'Wajib: HAPUS',
        'keep'    => 'Daftar tabel yang dipertahankan (comma-separated)',
    ];

    public function run(array $params)
    {
        $confirm = (string) (CLI::getOption('confirm') ?? '');
        if ($confirm !== 'HAPUS') {
            CLI::error('Dibatalkan. Jalankan dengan: php spark data:clear --confirm=HAPUS');
            return;
        }

        $keepOpt = (string) (CLI::getOption('keep') ?? '');
        $defaultKeep = [
            'anggota',
            'pengguna_sistem',
            'kegiatan',
            'migrations',
            'pengaturan_sistem',
        ];
        $keepTables = $keepOpt !== ''
            ? array_values(array_filter(array_map(static fn($s) => strtolower(trim($s)), explode(',', $keepOpt))))
            : $defaultKeep;

        $db = \Config\Database::connect();
        $tables = $db->listTables();

        $toTruncate = [];
        foreach ($tables as $t) {
            $name = strtolower((string) $t);
            if (in_array($name, $keepTables, true)) {
                continue;
            }
            $toTruncate[] = (string) $t;
        }

        CLI::write('Keep: ' . implode(', ', $keepTables), 'yellow');
        CLI::write('Truncate: ' . count($toTruncate) . ' tabel', 'yellow');

        $db->query('SET FOREIGN_KEY_CHECKS=0');
        foreach ($toTruncate as $t) {
            $db->query('TRUNCATE TABLE `' . str_replace('`', '``', $t) . '`');
        }
        $db->query('SET FOREIGN_KEY_CHECKS=1');

        CLI::newLine();
        CLI::write('Selesai. Ringkasan jumlah data:', 'green');
        foreach ($keepTables as $t) {
            if (!in_array($t, array_map('strtolower', $tables), true)) {
                CLI::write('- ' . $t . ': (tidak ada)', 'yellow');
                continue;
            }
            $row = $db->query('SELECT COUNT(*) AS c FROM `' . str_replace('`', '``', $t) . '`')->getRowArray();
            CLI::write('- ' . $t . ': ' . (int) ($row['c'] ?? 0));
        }
    }
}
