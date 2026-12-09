<?php
require_once 'config/auth.php';
wajib_admin();
$q = trim($_GET['q'] ?? '');
$sql = "SELECT * FROM siswa";
if ($q !== '') {
    $stmt = $conn->prepare("SELECT * FROM siswa WHERE nama LIKE CONCAT('%',?,'%') OR nis LIKE CONCAT('%',?,'%') OR kelas LIKE CONCAT('%',?,'%') ORDER BY id DESC");
    $stmt->bind_param("sss", $q, $q, $q);
} else {
    $stmt = $conn->prepare("SELECT * FROM siswa ORDER BY id DESC");
}
$stmt->execute();
$siswa = $stmt->get_result();
$total = (int)$conn->query("SELECT COUNT(*) n FROM siswa")->fetch_assoc()['n'];
$laki = (int)$conn->query("SELECT COUNT(*) n FROM siswa WHERE jk='Laki-laki'")->fetch_assoc()['n'];
$perempuan = (int)$conn->query("SELECT COUNT(*) n FROM siswa WHERE jk='Perempuan'")->fetch_assoc()['n'];
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Data Siswa Mutikom</title><link rel="stylesheet" href="style.css"></head><body>
<div class="layout"><aside class="sidebar"><div class="brand">✦ MUTIKOM<span style="color:#60a5fa">KU</span><small>SISTEM INFORMASI MUTIKOM</small></div><div class="nav-title">MENU UTAMA</div><nav class="nav"><a class="active" href="index.php">▦ &nbsp; Dashboard</a><a href="akun_siswa.php">♙ &nbsp; Akun Siswa</a><a href="ganti_password.php">⚿ &nbsp; Ganti Password</a><a href="tambah.php">＋ &nbsp; Tambah Siswa</a><a href="absensi.php">▣ &nbsp; Absensi Harian</a><a href="rekap_absensi.php">▤ &nbsp; Rekap Absensi</a><a href="pelatihan.php">▤ &nbsp; Jenis Pelatihan</a><a href="soal_ujian.php">✎ &nbsp; Bank Soal Ujian</a><a href="ujian.php">☑ &nbsp; Kerjakan Ujian</a><a href="hasil_ujian.php">★ &nbsp; Hasil & Skor</a><a href="kartu_ujian.php">▣ &nbsp; Kartu Ujian</a><a href="sertifikat.php">🏅 &nbsp; Sertifikat Siswa</a></nav></aside>
<main class="main"><div class="topbar"><div><h1>Dashboard Siswa</h1><div class="sub">Selamat datang di sistem informasi data siswa Mutikom.</div></div><div class="admin">◉ &nbsp; Administrator · <a href="logout.php">Keluar</a></div></div>
<section class="stats"><div class="stat"><span class="stat-icon">♙</span><div class="stat-label">Total Siswa</div><div class="stat-num"><?= $total ?></div></div><div class="stat"><span class="stat-icon">♂</span><div class="stat-label">Siswa Laki-laki</div><div class="stat-num"><?= $laki ?></div></div><div class="stat"><span class="stat-icon">♀</span><div class="stat-label">Siswa Perempuan</div><div class="stat-num"><?= $perempuan ?></div></div></section>
<section class="panel"><div class="panel-head"><div><h2>Data Siswa</h2><div class="sub">Kelola seluruh data siswa Mutikom</div></div><a class="btn" href="tambah.php">＋ Tambah Siswa</a></div>
<form class="search" method="get"><input name="q" placeholder="Cari nama, NIS, atau kelas..." value="<?= e($q) ?>"><button class="btn">Cari</button><a class="btn gray" href="index.php">Reset</a></form>
<table><thead><tr><th>NO</th><th>IDENTITAS SISWA</th><th>NIS</th><th>KELAS</th><th>JENIS KELAMIN</th><th>AKSI</th></tr></thead><tbody>
<?php if($siswa->num_rows): $no=1; while($row=$siswa->fetch_assoc()): ?>
<tr><td><?= $no++ ?></td><td><div class="student"><?php if($row['foto'] && file_exists(__DIR__.'/uploads/'.$row['foto'])): ?><img class="avatar" src="uploads/<?= e($row['foto']) ?>"><?php else: ?><div class="avatar" style="display:grid;place-items:center">👤</div><?php endif ?><div><?= e($row['nama']) ?><div class="muted"><?= e($row['email'] ?: 'Tidak ada email') ?></div></div></div></td><td><?= e($row['nis']) ?></td><td><span class="badge"><?= e($row['kelas']) ?></span></td><td><?= e($row['jk']) ?></td><td><div class="actions"><a class="btn small" href="detail.php?id=<?= $row['id'] ?>">Detail</a><a class="btn small gray" href="edit.php?id=<?= $row['id'] ?>">Edit</a><a class="btn small red" href="hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus data siswa ini?')">Hapus</a></div></td></tr>
<?php endwhile; else: ?><tr><td colspan="6" class="empty">Belum ada data siswa. Silakan tambahkan data siswa.</td></tr><?php endif; ?>
</tbody></table></section></main></div></body></html>
