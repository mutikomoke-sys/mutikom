<?php
require_once 'config/auth.php';
require_once 'xlsx_reader.php';
wajib_admin();

$pesan = '';
$tipe = 'sukses';
$gagal = [];
$jenis = $conn->query('SELECT id,nama FROM jenis_pelatihan ORDER BY nama');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pid = (int)($_POST['pelatihan_id'] ?? 0);
        if (!$pid) throw new Exception('Pilih jenis pelatihan terlebih dahulu.');

        $cek = $conn->prepare('SELECT id FROM jenis_pelatihan WHERE id=?');
        $cek->bind_param('i', $pid);
        $cek->execute();
        if (!$cek->get_result()->fetch_assoc()) throw new Exception('Jenis pelatihan tidak ditemukan.');

        if (!isset($_FILES['file_soal']) || $_FILES['file_soal']['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Pilih file soal terlebih dahulu.');
        }
        $f = $_FILES['file_soal'];
        if ($f['size'] > 5 * 1024 * 1024) throw new Exception('Ukuran file maksimal 5 MB.');

        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        if ($ext === 'xlsx')    $rows = baca_xlsx($f['tmp_name']);
        elseif ($ext === 'csv') $rows = baca_csv($f['tmp_name']);
        else throw new Exception('Format file harus .xlsx atau .csv');

        if (count($rows) < 2) throw new Exception('File kosong atau hanya berisi header.');
        array_shift($rows); // buang header

        $st = $conn->prepare('INSERT INTO soal_ujian(pelatihan_id,pertanyaan,opsi_a,opsi_b,opsi_c,opsi_d,kunci) VALUES(?,?,?,?,?,?,?)');
        $ok = 0;
        $conn->begin_transaction();
        foreach ($rows as $i => $r) {
            $no = $i + 2; // nomor baris di Excel
            $t = trim($r[0] ?? '');
            $a = trim($r[1] ?? ''); $b = trim($r[2] ?? '');
            $c = trim($r[3] ?? ''); $d = trim($r[4] ?? '');
            $k = strtoupper(trim($r[5] ?? ''));

            if ($t === '' && $a === '' && $b === '' && $c === '' && $d === '') continue; // baris kosong
            if ($t === '' || $a === '' || $b === '' || $c === '' || $d === '') {
                $gagal[] = "Baris $no: pertanyaan dan opsi A-D wajib diisi."; continue;
            }
            if (!in_array($k, ['A', 'B', 'C', 'D'], true)) {
                $gagal[] = "Baris $no: kunci harus A, B, C, atau D (terisi: '$k')."; continue;
            }
            $st->bind_param('issssss', $pid, $t, $a, $b, $c, $d, $k);
            if ($st->execute()) $ok++;
            else $gagal[] = "Baris $no: gagal disimpan.";
        }
        $conn->commit();
        $pesan = "Impor selesai: $ok soal berhasil disimpan, " . count($gagal) . " baris dilewati.";
        if ($ok === 0) $tipe = 'error';
    } catch (Exception $ex) {
        $pesan = $ex->getMessage();
        $tipe = 'error';
    }
}
$warna = $tipe === 'sukses' ? 'background:#dcfce7;color:#166534' : 'background:#fee2e2;color:#991b1b';
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Impor Soal dari Excel</title><link rel="stylesheet" href="style.css"></head><body><div class="layout"><aside class="sidebar"><div class="brand">✦ SISWA<span style="color:#60a5fa">KU</span><small>SISTEM INFORMASI SEKOLAH</small></div><div class="nav-title">MENU UTAMA</div><nav class="nav"><a href="index.php">▦ Dashboard</a><a href="absensi.php">▣ Absensi</a><a href="pelatihan.php">▤ Jenis Pelatihan</a><a class="active" href="soal_ujian.php">✎ Bank Soal</a><a href="ujian.php">☑ Kerjakan Ujian</a><a href="hasil_ujian.php">★ Hasil & Skor</a></nav></aside><main class="main"><div class="topbar"><div><h1>Impor Soal dari Excel</h1><div class="sub">Unggah banyak soal pilihan ganda sekaligus ke Bank Soal.</div></div><div class="admin">Administrator</div></div>

<?php if ($pesan): ?><div class="alert" style="<?= $warna ?>"><?= e($pesan) ?></div><?php endif; ?>

<?php if ($gagal): ?>
<section class="panel" style="margin-bottom:18px"><div class="panel-head"><h2>Baris yang dilewati</h2></div>
<ul style="margin:0;padding-left:22px;color:#b91c1c;font-size:14px;line-height:1.7"><?php foreach ($gagal as $g): ?><li><?= e($g) ?></li><?php endforeach; ?></ul></section>
<?php endif; ?>

<section class="panel"><div class="panel-head"><h2>Unggah File Soal</h2></div>
<form method="post" enctype="multipart/form-data">
<div class="field"><label>Jenis Pelatihan</label><select name="pelatihan_id" required><option value="">-- Pilih Pelatihan --</option><?php while ($p = $jenis->fetch_assoc()): ?><option value="<?= $p['id'] ?>" <?= ((int)($_POST['pelatihan_id'] ?? 0) === (int)$p['id']) ? 'selected' : '' ?>><?= e($p['nama']) ?></option><?php endwhile; ?></select></div>
<div class="field"><label>File Soal (.xlsx atau .csv, maks 5 MB)</label><input type="file" name="file_soal" accept=".xlsx,.csv" required></div>
<button class="btn">⇪ Impor Soal</button>
<a class="btn" href="template_soal.php" style="background:#64748b">⇩ Unduh Template</a>
<a class="btn" href="soal_ujian.php" style="background:#94a3b8">Kembali</a>
</form></section>

<section class="panel" style="margin-top:18px"><div class="panel-head"><h2>Format Kolom File</h2></div>
<p style="font-size:14px">Baris pertama adalah header. Semua soal dalam satu file masuk ke jenis pelatihan yang dipilih di atas.</p>
<div class="table-wrap"><table><thead><tr><th>A</th><th>B</th><th>C</th><th>D</th><th>E</th><th>F</th></tr></thead><tbody><tr><td>Pertanyaan</td><td>Opsi A</td><td>Opsi B</td><td>Opsi C</td><td>Opsi D</td><td>Kunci (A/B/C/D)</td></tr></tbody></table></div></section>
</main></div></body></html>
