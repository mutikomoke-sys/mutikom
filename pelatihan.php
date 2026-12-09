<?php
require_once 'config/auth.php';
wajib_admin();
$pesan='';
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['nama'])){
 $nama=trim($_POST['nama']); $ket=trim($_POST['keterangan']??'');
 if($nama!==''){$st=$conn->prepare('INSERT INTO jenis_pelatihan(nama,keterangan) VALUES(?,?)');$st->bind_param('ss',$nama,$ket);$st->execute();$pesan='Jenis pelatihan berhasil ditambahkan.';}else{$pesan='Nama jenis pelatihan wajib diisi.';}
}
if(isset($_GET['hapus'])){$id=(int)$_GET['hapus'];$st=$conn->prepare('DELETE FROM jenis_pelatihan WHERE id=?');$st->bind_param('i',$id);$st->execute();header('Location: pelatihan.php');exit;}
$data=$conn->query('SELECT p.*,COUNT(DISTINCT s.id) jumlah_soal FROM jenis_pelatihan p LEFT JOIN soal_ujian s ON s.pelatihan_id=p.id GROUP BY p.id ORDER BY p.nama');
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Jenis Pelatihan</title><link rel="stylesheet" href="style.css"></head><body><div class="layout"><aside class="sidebar"><div class="brand">✦ SISWA<span style="color:#60a5fa">KU</span><small>SISTEM INFORMASI SEKOLAH</small></div><div class="nav-title">MENU UTAMA</div><nav class="nav"><a href="index.php">▦ Dashboard</a><a href="absensi.php">▣ Absensi</a><a class="active" href="pelatihan.php">▤ Jenis Pelatihan</a><a href="soal_ujian.php">✎ Bank Soal</a><a href="ujian.php">☑ Kerjakan Ujian</a><a href="hasil_ujian.php">★ Hasil & Skor</a></nav></aside><main class="main"><div class="topbar"><div><h1>Jenis Pelatihan</h1><div class="sub">Kelola kategori pelatihan untuk mengelompokkan soal dan hasil ujian.</div></div><div class="admin">Administrator</div></div>
<?php if($pesan):?><div class="alert" style="background:#dcfce7;color:#166534"><?=e($pesan)?></div><?php endif;?>
<section class="panel"><div class="panel-head"><h2>Tambah Jenis Pelatihan</h2></div><form method="post" class="form-grid"><div class="field"><label>Nama Pelatihan</label><input name="nama" required placeholder="Contoh: Digital Marketing"></div><div class="field"><label>Keterangan</label><input name="keterangan" placeholder="Deskripsi singkat (opsional)"></div><div class="full"><button class="btn">＋ Simpan Jenis Pelatihan</button></div></form></section>
<section class="panel" style="margin-top:18px"><div class="panel-head"><h2>Daftar Jenis Pelatihan</h2></div><div class="table-wrap"><table><thead><tr><th>NO</th><th>JENIS PELATIHAN</th><th>KETERANGAN</th><th>JUMLAH SOAL</th><th>AKSI</th></tr></thead><tbody><?php $no=1;while($r=$data->fetch_assoc()):?><tr><td><?=$no++?></td><td><b><?=e($r['nama'])?></b></td><td><?=e($r['keterangan'])?></td><td><?=$r['jumlah_soal']?></td><td><a class="btn small red" href="?hapus=<?=$r['id']?>" onclick="return confirm('Hapus jenis pelatihan ini? Data soal/hasil terkait juga akan terhapus.')">Hapus</a></td></tr><?php endwhile;?></tbody></table></div></section></main></div></body></html>
