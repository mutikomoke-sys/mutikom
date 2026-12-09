<?php
require_once 'config/auth.php';
wajib_admin();
$id=(int)($_GET['id']??0);
$stmt=$conn->prepare("SELECT foto FROM siswa WHERE id=?");$stmt->bind_param("i",$id);$stmt->execute();$row=$stmt->get_result()->fetch_assoc();
if($row){$del=$conn->prepare("DELETE FROM siswa WHERE id=?");$del->bind_param("i",$id);$del->execute();if($row['foto']&&is_file(__DIR__.'/uploads/'.$row['foto']))unlink(__DIR__.'/uploads/'.$row['foto']);}
header('Location: index.php');exit;
?>
