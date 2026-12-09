<?php
/**
 * Pembaca XLSX sederhana (tanpa Composer) - memakai ZipArchive + SimpleXML.
 * Mengembalikan array baris pertama sheet pertama: [ [kolom1, kolom2, ...], ... ]
 */
function baca_xlsx($path)
{
    if (!class_exists('ZipArchive')) {
        throw new Exception("Ekstensi PHP zip belum aktif (aktifkan extension=zip di php.ini).");
    }
    $zip = new ZipArchive();
    if ($zip->open($path) !== true) {
        throw new Exception("File XLSX tidak dapat dibuka / rusak.");
    }

    // Shared strings
    $shared = [];
    $ss = $zip->getFromName('xl/sharedStrings.xml');
    if ($ss !== false) {
        $xml = simplexml_load_string($ss);
        foreach ($xml->si as $si) {
            if (isset($si->t)) {
                $shared[] = (string)$si->t;
            } else {
                $teks = '';
                foreach ($si->r as $r) { $teks .= (string)$r->t; }
                $shared[] = $teks;
            }
        }
    }

    // Cari sheet pertama
    $sheetFile = 'xl/worksheets/sheet1.xml';
    if ($zip->locateName($sheetFile) === false) {
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $n = $zip->getNameIndex($i);
            if (strpos($n, 'xl/worksheets/') === 0 && substr($n, -4) === '.xml') { $sheetFile = $n; break; }
        }
    }
    $data = $zip->getFromName($sheetFile);
    $zip->close();
    if ($data === false) {
        throw new Exception("Sheet tidak ditemukan di file XLSX.");
    }

    $xml = simplexml_load_string($data);
    $rows = [];
    foreach ($xml->sheetData->row as $row) {
        $baris = [];
        foreach ($row->c as $c) {
            $ref = (string)$c['r'];
            $kol = preg_replace('/\d+/', '', $ref);
            $idx = 0;
            for ($i = 0; $i < strlen($kol); $i++) {
                $idx = $idx * 26 + (ord($kol[$i]) - 64);
            }
            $idx--;
            $tipe = (string)$c['t'];
            if ($tipe === 's') {
                $nilai = $shared[(int)$c->v] ?? '';
            } elseif ($tipe === 'inlineStr') {
                $nilai = (string)$c->is->t;
            } else {
                $nilai = (string)$c->v;
            }
            $baris[$idx] = $nilai;
        }
        if ($baris) {
            $max = max(array_keys($baris));
            $lengkap = [];
            for ($i = 0; $i <= $max; $i++) { $lengkap[$i] = $baris[$i] ?? ''; }
            $rows[] = $lengkap;
        }
    }
    return $rows;
}

function baca_csv($path)
{
    $rows = [];
    $h = fopen($path, 'r');
    if (!$h) throw new Exception("File CSV tidak dapat dibuka.");
    // Deteksi pemisah (; atau ,)
    $first = fgets($h);
    rewind($h);
    $sep = (substr_count($first, ';') > substr_count($first, ',')) ? ';' : ',';
    // Buang BOM UTF-8
    if (fgets($h, 4) !== "\xEF\xBB\xBF") rewind($h);
    while (($r = fgetcsv($h, 0, $sep)) !== false) {
        if (count(array_filter($r, fn($v) => trim((string)$v) !== '')) > 0) $rows[] = $r;
    }
    fclose($h);
    return $rows;
}
