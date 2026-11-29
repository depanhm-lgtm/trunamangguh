<?php
$c = new mysqli('localhost', 'root', '', 'orgsys');
if ($c->connect_error) die('Connection failed');

echo "Memperbaiki data kehadiran_kegiatan...\n";
$c->query("UPDATE kehadiran_kegiatan SET sisa = jumlah_denda WHERE jumlah_dibayar = 0 AND sisa != jumlah_denda");
echo "Affected rows: " . $c->affected_rows . "\n";

echo "Memperbaiki data kehadiran_rotasi...\n";
$c->query("UPDATE kehadiran_rotasi SET sisa = jumlah_denda WHERE jumlah_dibayar = 0 AND sisa != jumlah_denda");
echo "Affected rows: " . $c->affected_rows . "\n";

echo "Selesai!";
