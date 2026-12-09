<?php
require_once 'config/auth.php';
wajib_admin();
$bulan = $_GET['bulan'] ?? date('Y-m');
if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) $bulan = date('Y-m');
$kelas = trim($_GET['kelas'] ?? '');
$start = $bulan . '-01'; $end = date('Y-m-d', strtotime($start . ' +1 month'));
$kelasList = $conn->query("SELECT DISTINCT kelas FROM siswa ORDER BY kelas");
$sql = "SELECT s.id,s.nis,s.nama,s.kelas,
 SUM(a.status='Hadir') hadir, SUM(a.status='Izin') izin,
 SUM(a.status='Sakit') sakit, SUM(a.status='Alpa') alpa,
 COUNT(a.id) total
 FROM siswa s LEFT JOIN absensi a ON a.siswa_id=s.id AND a.tanggal>=? AND a.tanggal<?";
if($kelas!=='') $sql .= " WHERE s.kelas=?";
$sql .= " GROUP BY s.id,s.nis,s.nama,s.kelas ORDER BY s.kelas,s.nama";
$stmt=$conn->prepare($sql);
if($kelas!=='') $stmt->bind_param('sss',$start,$end,$kelas); else $stmt->bind_param('ss',$start,$end);
$stmt->execute();$rows=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$tot=['hadir'=>0,'izin'=>0,'sakit'=>0,'alpa'=>0];foreach($rows as $r){foreach($tot as $k=>$v)$tot[$k]+=(int)$r[$k];}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Rekap Absensi</title><link rel="stylesheet" href="style.css"></head><body><div class="layout"><aside class="sidebar"><div class="brand">✦ SISWA<span style="color:#60a5fa">KU</span><small>SISTEM INFORMASI SEKOLAH</small></div><div class="nav-title">MENU UTAMA</div><nav class="nav"><a href="index.php">▦ &nbsp; Dashboard</a><a href="tambah.php">＋ &nbsp; Tambah Siswa</a><a href="absensi.php">▣ &nbsp; Absensi Harian</a><a class="active" href="rekap_absensi.php">▤ &nbsp; Rekap Absensi</a></nav></aside><main class="main"><div class="topbar"><div><h1>Rekap Absensi</h1><div class="sub">Ringkasan kehadiran siswa per bulan.</div></div><div class="admin">◉ &nbsp; Administrator</div></div><section class="panel"><div class="panel-head"><div><h2>Laporan Bulanan</h2><div class="sub">Periode <?=e(date('F Y',strtotime($start)))?></div></div><button class="btn no-print" onclick="window.print()">Cetak Laporan</button></div>
<form method="get" class="filter-row no-print"><div class="field"><label>Bulan</label><input type="month" name="bulan" value="<?=e($bulan)?>"></div><div class="field"><label>Kelas</label><select name="kelas"><option value="">Semua kelas</option><?php while($k=$kelasList->fetch_assoc()):?><option value="<?=e($k['kelas'])?>" <?=$kelas===$k['kelas']?'selected':''?>><?=e($k['kelas'])?></option><?php endwhile?></select></div><button class="btn">Tampilkan</button><a class="btn gray" href="rekap_absensi.php">Reset</a></form>
<div class="summary-grid"><div class="summary-box"><span>Total Hadir</span><strong><?=$tot['hadir']?></strong></div><div class="summary-box"><span>Total Izin</span><strong><?=$tot['izin']?></strong></div><div class="summary-box"><span>Total Sakit</span><strong><?=$tot['sakit']?></strong></div><div class="summary-box"><span>Total Alpa</span><strong><?=$tot['alpa']?></strong></div></div>
<div class="table-wrap"><table><thead><tr><th>NO</th><th>NIS</th><th>NAMA SISWA</th><th>KELAS</th><th>HADIR</th><th>IZIN</th><th>SAKIT</th><th>ALPA</th><th>KEHADIRAN</th></tr></thead><tbody><?php if($rows):foreach($rows as $i=>$r):$pct=$r['total']?round(($r['hadir']/$r['total'])*100):0;?><tr><td><?=$i+1?></td><td><?=e($r['nis'])?></td><td><?=e($r['nama'])?></td><td><?=e($r['kelas'])?></td><td><?=$r['hadir']?></td><td><?=$r['izin']?></td><td><?=$r['sakit']?></td><td><?=$r['alpa']?></td><td><span class="badge"><?=$pct?>%</span></td></tr><?php endforeach;else:?><tr><td colspan="9" class="empty">Belum ada data siswa.</td></tr><?php endif?></tbody></table></div><div class="note">Persentase = jumlah Hadir ÷ jumlah absensi yang sudah dicatat × 100%. Hari yang belum diinput tidak dihitung.</div><div class="print-only" style="margin-top:35px">Mengetahui,<br><br><br>________________________<br>Kepala Sekolah</div></section></main></div></body></html>
