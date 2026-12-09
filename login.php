<?php
require_once 'config/auth.php';
if (sudah_login()) { header('Location: '.(is_admin()?'index.php':'portal_siswa.php')); exit; }
$pesan='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $username=trim($_POST['username']??''); $password=$_POST['password']??'';
    $st=$conn->prepare('SELECT id,username,password_hash,role,siswa_id,nama_lengkap FROM akun WHERE username=? LIMIT 1');
    $st->bind_param('s',$username); $st->execute(); $akun=$st->get_result()->fetch_assoc();
    if ($akun && password_verify($password,$akun['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['akun_id']=(int)$akun['id']; $_SESSION['username']=$akun['username'];
        $_SESSION['role']=$akun['role']; $_SESSION['siswa_id']=$akun['siswa_id']?(int)$akun['siswa_id']:null;
        $_SESSION['nama_lengkap']=$akun['nama_lengkap'];
        header('Location: '.($akun['role']==='admin'?'index.php':'portal_siswa.php')); exit;
    }
    $pesan='Username atau password salah.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login-MutikomKu</title><link rel="stylesheet" href="style.css"><link rel="shortcut icon" href="uploads/logo.png"> <style>body{min-height:100vh;display:grid;place-items:center;background:linear-gradient(135deg,#0f172a,#1d4ed8)}.login-card{width:min(440px,92vw);background:white;border-radius:22px;padding:34px;box-shadow:0 25px 70px #0004}.login-card h1{margin:0 0 6px}.login-card .field{margin:18px 0}.login-card input{width:100%;box-sizing:border-box}.login-logo{text-align:center;font-size:28px;font-weight:800;color:#1d4ed8;margin-bottom:24px}.login-logo small{display:block;font-size:10px;letter-spacing:2px;color:#64748b}.login-hint{font-size:13px;color:#64748b;line-height:1.6;background:#eff6ff;padding:12px;border-radius:10px}.login-card .btn{width:100%;justify-content:center} img{border-radius: 50%; background-color: #23f068;} </style></head><body><section class="login-card"><div class="login-logo"><img src="uploads/logo.png" width="50" height="50"><br>MUTIKOM<span style="color:#0f172a">KU</span><small>SISTEM INFORMASI MUTIKOM</small></div><center>Masuk sebagai administrator atau siswa untuk melanjutkan</center><?php if($pesan):?><div class="alert" style="background:#fee2e2;color:#991b1b"><?=e($pesan)?></div><?php endif;?><form method="post"><div class="field"><label>Username / NIS</label><input name="username" required autofocus autocomplete="username" placeholder="Masukkan username atau NIS"></div><div class="field"><label>Password</label><input type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password"></div><button class="btn">Masuk ke Aplikasi →</button></form><div class="login-hint" style="margin-top:18px"><center><b>Akun admin awal</b><br>Pastikan Username Benar<br>Ingat Password Anda<br><br>Akun siswa dibuat oleh admin melalui menu Akun Siswa.</center></div></section></body></html>
