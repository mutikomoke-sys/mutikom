<?php
require_once 'config/auth.php';
wajib_admin();
$id=(int)($_GET['id']??0);$stmt=$conn->prepare("SELECT * FROM siswa WHERE id=?");$stmt->bind_param("i",$id);$stmt->execute();$d=$stmt->get_result()->fetch_assoc();
if(!$d){http_response_code(404);die('Data siswa tidak ditemukan. <a href="index.php">Kembali</a>');}
$foto=($d['foto']&&is_file(__DIR__.'/uploads/'.$d['foto']))?'uploads/'.rawurlencode($d['foto']):'';
?><!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Detail Siswa</title><link rel="stylesheet" href="style.css"></head><body><div class="layout"><aside class="sidebar"><div class="brand">✦ SISWA<span style="color:#60a5fa">KU</span><small>SISTEM INFORMASI SEKOLAH</small></div><nav class="nav"><a class="active" href="index.php">▦ &nbsp; Dashboard</a><a href="tambah.php">＋ &nbsp; Tambah Siswa</a><a href="absensi.php">▣ &nbsp; Absensi Harian</a><a href="rekap_absensi.php">▤ &nbsp; Rekap Absensi</a></nav></aside><main class="main"><div class="topbar"><div><h1>Detail Siswa</h1><div class="sub">Informasi lengkap identitas siswa.</div></div><a class="btn gray" href="index.php">← Kembali</a></div><section class="panel"><div class="profile"><?php if($foto):?><img src="<?=e($foto)?>" alt="Foto siswa"><?php else:?><div class="avatar" style="width:105px;height:105px;display:grid;place-items:center;font-size:32px">👤</div><?php endif?><div><h2 style="margin:0 0 8px"><?=e($d['nama'])?></h2><span class="badge">NIS: <?=e($d['nis'])?></span><div class="muted" style="margin-top:9px"><?=e($d['kelas'])?> · <?=e($d['jk'])?></div></div></div><div class="detail-grid">
<div class="detail-item"><span>Tempat, Tanggal Lahir</span><strong><?=e($d['tempat_lahir'])?>, <?=e(date('d-m-Y',strtotime($d['tanggal_lahir'])))?></strong></div>
<div class="detail-item"><span>Jenis Kelamin</span><strong><?=e($d['jk'])?></strong></div>
<div class="detail-item"><span>Kelas</span><strong><?=e($d['kelas'])?></strong></div>
<div class="detail-item"><span>Jurusan</span><strong><?=e($d['jurusan']?:'-')?></strong></div>
<div class="detail-item"><span>Nomor HP</span><strong><?=e($d['no_hp']?:'-')?></strong></div>
<div class="detail-item"><span>Email</span><strong><?=e($d['email']?:'-')?></strong></div>
<div class="detail-item full" style="grid-column:1/-1"><span>Alamat</span><strong><?=nl2br(e($d['alamat']))?></strong></div></div><div style="margin-top:20px"><a class="btn" href="edit.php?id=<?=$d['id']?>">Edit Data</a> <button class="btn gray" onclick="window.print()">Cetak</button></div></section></main></div></body></html>
