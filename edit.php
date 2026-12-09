<?php
require_once 'config/auth.php';
wajib_admin();
$id=(int)($_GET['id']??0); $stmt=$conn->prepare("SELECT * FROM siswa WHERE id=?"); $stmt->bind_param("i",$id); $stmt->execute(); $data=$stmt->get_result()->fetch_assoc();
if(!$data){http_response_code(404);die('Data siswa tidak ditemukan. <a href="index.php">Kembali</a>');}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $nis=trim($_POST['nis']??'');$nama=trim($_POST['nama']??'');$jk=$_POST['jk']??'';$tempat=trim($_POST['tempat_lahir']??'');$tanggal=$_POST['tanggal_lahir']??'';$kelas=trim($_POST['kelas']??'');$jurusan=trim($_POST['jurusan']??'');$alamat=trim($_POST['alamat']??'');$hp=trim($_POST['no_hp']??'');$email=trim($_POST['email']??'');$foto=$data['foto'];
    if(!$nis||!$nama||!$jk||!$tempat||!$tanggal||!$kelas||!$alamat)$error='Mohon lengkapi semua kolom wajib.';
    if(!$error&&!empty($_FILES['foto']['name'])){
        $ext=strtolower(pathinfo($_FILES['foto']['name'],PATHINFO_EXTENSION));
        if(!in_array($ext,['jpg','jpeg','png','webp'])||$_FILES['foto']['size']>2*1024*1024)$error='Foto harus JPG/PNG/WEBP dan maksimal 2 MB.';
        else{$new=uniqid('siswa_',true).'.'.$ext;if(move_uploaded_file($_FILES['foto']['tmp_name'],__DIR__.'/uploads/'.$new)){if($foto&&is_file(__DIR__.'/uploads/'.$foto))unlink(__DIR__.'/uploads/'.$foto);$foto=$new;}else $error='Upload foto gagal.';}
    }
    if(!$error){$up=$conn->prepare("UPDATE siswa SET nis=?,nama=?,jk=?,tempat_lahir=?,tanggal_lahir=?,kelas=?,jurusan=?,alamat=?,no_hp=?,email=?,foto=? WHERE id=?");$up->bind_param("sssssssssssi",$nis,$nama,$jk,$tempat,$tanggal,$kelas,$jurusan,$alamat,$hp,$email,$foto,$id);if($up->execute()){header('Location: index.php');exit;}else $error=$up->errno===1062?'NIS sudah digunakan siswa lain.':'Gagal memperbarui data.';}
    $data=array_merge($data,compact('nis','nama','jk','tempat','tanggal','kelas','jurusan','alamat','hp','email','foto'));
}
function val($d,$k){return e($d[$k]??'');}
?><!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Edit Siswa</title><link rel="stylesheet" href="style.css"></head><body><div class="layout"><aside class="sidebar"><div class="brand">✦ SISWA<span style="color:#60a5fa">KU</span><small>SISTEM INFORMASI SEKOLAH</small></div><nav class="nav"><a href="index.php">▦ &nbsp; Dashboard</a><a href="tambah.php">＋ &nbsp; Tambah Siswa</a><a href="absensi.php">▣ &nbsp; Absensi Harian</a><a href="rekap_absensi.php">▤ &nbsp; Rekap Absensi</a></nav></aside><main class="main"><div class="topbar"><div><h1>Edit Data Siswa</h1><div class="sub">Perbarui informasi siswa.</div></div><a class="btn gray" href="index.php">← Kembali</a></div><section class="panel"><?php if($error):?><div class="alert"><?=e($error)?></div><?php endif?><form method="post" enctype="multipart/form-data"><div class="form-grid">
<div class="field"><label>NIS *</label><input name="nis" required value="<?=val($data,'nis')?>"></div><div class="field"><label>Nama Lengkap *</label><input name="nama" required value="<?=val($data,'nama')?>"></div>
<div class="field"><label>Jenis Kelamin *</label><select name="jk"><option value="Laki-laki" <?=$data['jk']==='Laki-laki'?'selected':''?>>Laki-laki</option><option value="Perempuan" <?=$data['jk']==='Perempuan'?'selected':''?>>Perempuan</option></select></div><div class="field"><label>Kelas *</label><input name="kelas" required value="<?=val($data,'kelas')?>"></div>
<div class="field"><label>Tempat Lahir *</label><input name="tempat_lahir" required value="<?=val($data,'tempat_lahir')?>"></div><div class="field"><label>Tanggal Lahir *</label><input type="date" name="tanggal_lahir" required value="<?=val($data,'tanggal_lahir')?>"></div>
<div class="field"><label>Jurusan</label><input name="jurusan" value="<?=val($data,'jurusan')?>"></div><div class="field"><label>Nomor HP</label><input name="no_hp" value="<?=val($data,'no_hp')?>"></div>
<div class="field"><label>Email</label><input type="email" name="email" value="<?=val($data,'email')?>"></div><div class="field"><label>Ganti Foto (maks. 2 MB)</label><input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp"></div>
<div class="field full"><label>Alamat Lengkap *</label><textarea name="alamat" rows="3" required><?=val($data,'alamat')?></textarea></div></div><button class="btn">Simpan Perubahan</button> <a class="btn gray" href="index.php">Batal</a></form></section></main></div></body></html>
