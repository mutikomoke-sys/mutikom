<?php
// Template CSV; buka di Excel lalu simpan sebagai .xlsx bila perlu.
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="template_soal.csv"');
echo "\xEF\xBB\xBF";
$o = fopen('php://output', 'w');
fputcsv($o, ['Pertanyaan', 'Opsi A', 'Opsi B', 'Opsi C', 'Opsi D', 'Kunci']);
fputcsv($o, ['Ibu kota Indonesia adalah...', 'Bandung', 'Jakarta', 'Surabaya', 'Medan', 'B']);
fputcsv($o, ['2 + 3 = ...', '4', '5', '6', '7', 'B']);
fclose($o);
