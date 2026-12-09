<?php
require_once 'config/auth.php';
wajib_admin();
$today = date('Y-m-d');
$tanggal = $_POST['tanggal'] ?? $_GET['tanggal'] ?? $today;
$kelas = trim($_POST['kelas'] ?? $_GET['kelas'] ?? '');
$error = ''; $success = '';
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) $tanggal = $today;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_absensi'])) {
    $statuses = $_POST['absensi'] ?? [];
    $allowed = ['Hadir','Izin','Sakit','Alpa'];
    if (!$kelas) $error = 'Pilih kelas terlebih dahulu.';
    elseif (!$statuses) $error = 'Tidak ada siswa pada kelas ini.';
    else {
        $conn->begin_transaction();
        try {
            $check = $conn->prepare('SELECT id FROM siswa WHERE id=? AND kelas=?');
            $save = $conn->prepare('INSERT INTO absensi (siswa_id,tanggal,status,keterangan) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE status=VALUES(status), keterangan=VALUES(keterangan)');
            foreach ($statuses as $sid => $status) {
                $sid = (int)$sid;
                if (!in_array($status, $allowed, true)) continue;
                $check->bind_param('is', $sid, $kelas); $check->execute();
                if ($check->get_result()->num_rows === 0) continue;
                $ket = trim($_POST['keterangan'][$sid] ?? '');
                $save->bind_param('isss', $sid, $tanggal, $status, $ket); $save->execute();
            }
            $conn->commit(); $success = 'Absensi berhasil disimpan atau diperbarui.';
        } catch (Throwable $e) { $conn->rollback(); $error = 'Gagal menyimpan absensi. Periksa database dan coba lagi.'; }
    }
}
$kelasList = $conn->query("SELECT DISTINCT kelas FROM siswa ORDER BY kelas");
$students = [];
if ($kelas !== '') {
    $stmt = $conn->prepare("SELECT s.id,s.nis,s.nama,s.foto,a.status,a.keterangan FROM siswa s LEFT JOIN absensi a ON a.siswa_id=s.id AND a.tanggal=? WHERE s.kelas=? ORDER BY s.nama");
    $stmt->bind_param('ss', $tanggal, $kelas); $stmt->execute(); $students = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Absensi Harian</title><link rel="stylesheet" href="style.css"></head><body><div class="layout"><aside class="sidebar"><div class="brand">✦ SISWA<span style="color:#60a5fa">KU</span><small>SISTEM INFORMASI SEKOLAH</small></div><div class="nav-title">MENU UTAMA</div><nav class="nav"><a href="index.php">▦ &nbsp; Dashboard</a><a href="tambah.php">＋ &nbsp; Tambah Siswa</a><a class="active" href="absensi.php">▣ &nbsp; Absensi Harian</a><a href="rekap_absensi.php">▤ &nbsp; Rekap Absensi</a></nav></aside><main class="main"><div class="topbar"><div><h1>Absensi Harian</h1><div class="sub">Catat kehadiran siswa berdasarkan kelas dan tanggal.</div></div><div class="admin">◉ &nbsp; Administrator</div></div>
<section class="panel"><div class="panel-head"><div><h2>Input Kehadiran Siswa</h2><div class="sub">Pilih kelas dan tanggal untuk menampilkan daftar siswa.</div></div></div>
<?php if($error):?><div class="alert"><?=e($error)?></div><?php endif?><?php if($success):?><div style="padding:12px 14px;background:#dcfce7;color:#166534;border-radius:9px;margin-bottom:15px;font-size:13px"><?=e($success)?></div><?php endif?>
<form method="get" class="filter-row no-print"><div class="field"><label>Tanggal</label><input type="date" name="tanggal" value="<?=e($tanggal)?>" required></div><div class="field"><label>Kelas</label><select name="kelas" required><option value="">Pilih kelas</option><?php while($k=$kelasList->fetch_assoc()):?><option value="<?=e($k['kelas'])?>" <?=$kelas===$k['kelas']?'selected':''?>><?=e($k['kelas'])?></option><?php endwhile?></select></div><button class="btn">Tampilkan Siswa</button></form>
<?php if($kelas!==''):?>
<form method="post"><input type="hidden" name="tanggal" value="<?=e($tanggal)?>"><input type="hidden" name="kelas" value="<?=e($kelas)?>"><div class="panel-head"><div><h2>Kelas <?=e($kelas)?></h2><div class="sub">Tanggal: <?=e(date('d-m-Y',strtotime($tanggal)))?> · <?=count($students)?> siswa</div></div><button class="btn no-print" name="simpan_absensi" value="1" type="submit">Simpan Semua Absensi</button></div>
<div class="table-wrap"><table><thead><tr><th>NO</th><th>NIS</th><th>NAMA SISWA</th><th>STATUS KEHADIRAN</th><th>KETERANGAN</th></tr></thead><tbody>
<?php if($students):foreach($students as $i=>$s):$st=$s['status']?:'Hadir';?><tr><td><?=$i+1?></td><td><?=e($s['nis'])?></td><td><?=e($s['nama'])?></td><td><select class="status-select status-<?=e($st)?>" name="absensi[<?=$s['id']?>]" onchange="this.className='status-select status-'+this.value"><option <?=$st==='Hadir'?'selected':''?>>Hadir</option><option <?=$st==='Izin'?'selected':''?>>Izin</option><option <?=$st==='Sakit'?'selected':''?>>Sakit</option><option <?=$st==='Alpa'?'selected':''?>>Alpa</option></select></td><td><input name="keterangan[<?=$s['id']?>]" placeholder="Opsional" value="<?=e($s['keterangan']??'')?>"></td></tr><?php endforeach;else:?><tr><td colspan="5" class="empty">Belum ada siswa pada kelas ini. Tambahkan data siswa terlebih dahulu.</td></tr><?php endif?></tbody></table></div>
<?php if($students):?><div class="note">Status awal siswa yang belum pernah diabsen adalah Hadir. Pastikan ubah status siswa yang Izin, Sakit, atau Alpa sebelum menyimpan.</div><button class="btn no-print" name="simpan_absensi" value="1">Simpan Semua Absensi</button><?php endif?></form><?php else:?><div class="empty">Pilih tanggal dan kelas, lalu klik <b>Tampilkan Siswa</b>.</div><?php endif?></section></main></div></body></html>
