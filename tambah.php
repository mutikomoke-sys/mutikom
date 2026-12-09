<?php
require_once 'config/auth.php';
wajib_admin();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis=trim($_POST['nis']??''); $nama=trim($_POST['nama']??''); $jk=$_POST['jk']??'';
    $tempat=trim($_POST['tempat_lahir']??''); $tanggal=$_POST['tanggal_lahir']??'';
    $kelas=trim($_POST['kelas']??''); $jurusan=trim($_POST['jurusan']??'');
    $alamat=trim($_POST['alamat']??''); $hp=trim($_POST['no_hp']??''); $email=trim($_POST['email']??'');
    $foto='';
    if ($nis===''||$nama===''||$jk===''||$tempat===''||$tanggal===''||$kelas===''||$alamat==='') $error='Mohon lengkapi semua kolom wajib.';
    if (!$error && !in_array($jk,['Laki-laki','Perempuan'],true)) $error='Jenis kelamin tidak valid.';
    if (!$error && !empty($_FILES['foto']['name'])) {
        $ext=strtolower(pathinfo($_FILES['foto']['name'],PATHINFO_EXTENSION));
        if (!in_array($ext,['jpg','jpeg','png','webp']) || $_FILES['foto']['size']>2*1024*1024) $error='Foto harus JPG/PNG/WEBP dan maksimal 2 MB.';
        else { $foto=uniqid('siswa_',true).'.'.$ext; if(!move_uploaded_file($_FILES['foto']['tmp_name'],__DIR__.'/uploads/'.$foto)) $error='Upload foto gagal.'; }
    }
    if (!$error) {
        $stmt=$conn->prepare("INSERT INTO siswa(nis,nama,jk,tempat_lahir,tanggal_lahir,kelas,jurusan,alamat,no_hp,email,foto) VALUES(?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("sssssssssss",$nis,$nama,$jk,$tempat,$tanggal,$kelas,$jurusan,$alamat,$hp,$email,$foto);
        if($stmt->execute()){header('Location: index.php');exit;} else {$error=$stmt->errno===1062?'NIS sudah terdaftar.':'Gagal menyimpan data: '.$stmt->error;}
    }
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Tambah Siswa</title><link rel="stylesheet" href="style.css"></head><body><div class="layout"><aside class="sidebar"><div class="brand">✦ SISWA<span style="color:#60a5fa">KU</span><small>SISTEM INFORMASI SEKOLAH</small></div><div class="nav-title">MENU UTAMA</div><nav class="nav"><a href="index.php">▦ &nbsp; Dashboard</a><a class="active" href="tambah.php">＋ &nbsp; Tambah Siswa</a></nav></aside><main class="main"><div class="topbar"><div><h1>Tambah Data Siswa</h1><div class="sub">Masukkan identitas siswa dengan benar.</div></div><a class="btn gray" href="index.php">← Kembali</a></div><section class="panel"><div class="panel-head"><h2>Formulir Siswa Baru</h2></div><?php if($error): ?><div class="alert"><?= e($error) ?></div><?php endif ?><form method="post" enctype="multipart/form-data"><div class="form-grid">
<div class="field"><label>NIS *</label><input name="nis" required value="<?= e($_POST['nis']??'') ?>"></div><div class="field"><label>Nama Lengkap *</label><input name="nama" required value="<?= e($_POST['nama']??'') ?>"></div>
<div class="field"><label>Jenis Kelamin *</label><select name="jk" required><option value="">Pilih jenis kelamin</option><option>Laki-laki</option><option>Perempuan</option></select></div><div class="field"><label>Kelas *</label><input name="kelas" required placeholder="Contoh: X IPA 1" value="<?= e($_POST['kelas']??'') ?>"></div>
<div class="field"><label>Tempat Lahir *</label><input name="tempat_lahir" required value="<?= e($_POST['tempat_lahir']??'') ?>"></div><div class="field"><label>Tanggal Lahir *</label><input type="date" name="tanggal_lahir" required value="<?= e($_POST['tanggal_lahir']??'') ?>"></div>
<div class="field"><label>Jurusan</label><input name="jurusan" value="<?= e($_POST['jurusan']??'') ?>"></div><div class="field"><label>Nomor HP</label><input name="no_hp" value="<?= e($_POST['no_hp']??'') ?>"></div>
<div class="field"><label>Email</label><input type="email" name="email" value="<?= e($_POST['email']??'') ?>"></div><div class="field"><label>Foto Siswa (maks. 2 MB)</label><input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp"></div>
<div class="field full"><label>Alamat Lengkap *</label><textarea name="alamat" rows="3" required><?= e($_POST['alamat']??'') ?></textarea></div></div><button class="btn">Simpan Data</button> <a class="btn gray" href="index.php">Batal</a></form></section></main></div></body></html>
