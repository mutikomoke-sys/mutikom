<?php
require_once 'config/auth.php';
wajib_login();

$pesan='';
function ambil_pengaturan(mysqli $conn, int $pid): array {
    $st=$conn->prepare('SELECT jumlah_soal,durasi_menit FROM pengaturan_ujian WHERE pelatihan_id=?');
    $st->bind_param('i',$pid); $st->execute(); $r=$st->get_result()->fetch_assoc();
    return $r ?: ['jumlah_soal'=>20,'durasi_menit'=>60];
}
function simpan_hasil_ujian(mysqli $conn, int $sid, int $pid, array $ids, array $jawaban): int {
    if (!$sid || !$pid || !$ids) throw new RuntimeException('Data ujian tidak valid.');
    $ids=array_values(array_unique(array_map('intval',$ids)));
    $marks=implode(',',array_fill(0,count($ids),'?'));
    $types='i'.str_repeat('i',count($ids));
    $sql="SELECT id,kunci FROM soal_ujian WHERE pelatihan_id=? AND id IN ($marks)";
    $st=$conn->prepare($sql); $params=array_merge([$pid],$ids); $st->bind_param($types,...$params); $st->execute();
    $res=$st->get_result();$keys=[];while($r=$res->fetch_assoc())$keys[(int)$r['id']]=$r['kunci'];
    $total=count($keys);if(!$total)throw new RuntimeException('Soal ujian tidak ditemukan.');
    $benar=0;$salah=0;$kosong=0;
    foreach($ids as $id){$ans=strtoupper($jawaban[$id]??'');if(!isset($keys[$id]))continue;if($ans==='')$kosong++;elseif($ans===$keys[$id])$benar++;else $salah++;}
    $nilai=round(($benar/$total)*100,2);$conn->begin_transaction();
    try{
      $ins=$conn->prepare('INSERT INTO hasil_ujian(siswa_id,pelatihan_id,total_soal,jawaban_benar,jawaban_salah,tidak_dijawab,nilai) VALUES(?,?,?,?,?,?,?)');
      $ins->bind_param('iiiiiid',$sid,$pid,$total,$benar,$salah,$kosong,$nilai);$ins->execute();$hid=$conn->insert_id;
      $det=$conn->prepare('INSERT INTO detail_hasil_ujian(hasil_id,soal_id,jawaban_siswa,benar) VALUES(?,?,?,?)');
      foreach($ids as $id){if(!isset($keys[$id]))continue;$ans=strtoupper($jawaban[$id]??'');$dbAns=$ans===''?null:$ans;$isBenar=($ans!=='' && $ans===$keys[$id])?1:0;$det->bind_param('iisi',$hid,$id,$dbAns,$isBenar);$det->execute();}
      $conn->commit();return $hid;
    }catch(Throwable $e){$conn->rollback();throw $e;}
}

$aktifKey=null;$attempt=null;$examSiswa=is_siswa()?(int)$_SESSION['siswa_id']:(int)($_GET['siswa']??0);$examPel=(int)($_GET['pelatihan']??0);
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['mulai_ujian'])){
    $sid=is_siswa()?(int)$_SESSION['siswa_id']:(int)($_POST['siswa_id']??0);$pid=(int)($_POST['pelatihan_id']??0);
    if(!$sid||!$pid){$pesan='Pilih siswa dan jenis pelatihan.';}
    else{
      $st=$conn->prepare('SELECT COUNT(*) n FROM soal_ujian WHERE pelatihan_id=?');$st->bind_param('i',$pid);$st->execute();$tersedia=(int)$st->get_result()->fetch_assoc()['n'];
      $cfg=ambil_pengaturan($conn,$pid);$jumlah=min($tersedia,(int)$cfg['jumlah_soal']);
      if(!$tersedia){$pesan='Belum ada soal untuk jenis pelatihan ini.';}
      elseif($jumlah<1){$pesan='Pengaturan jumlah soal tidak valid.';}
      else{
        $st=$conn->prepare('SELECT id FROM soal_ujian WHERE pelatihan_id=? ORDER BY RAND() LIMIT '.$jumlah);$st->bind_param('i',$pid);$st->execute();$rs=$st->get_result();$ids=[];while($x=$rs->fetch_assoc())$ids[]=(int)$x['id'];
        $key=$sid.'_'.$pid;$_SESSION['ujian_aktif'][$key]=['siswa_id'=>$sid,'pelatihan_id'=>$pid,'ids'=>$ids,'jawaban'=>[],'mulai'=>time(),'batas'=>time()+((int)$cfg['durasi_menit']*60)];
        header('Location: ujian.php?siswa='.$sid.'&pelatihan='.$pid.'&hal=1');exit;
      }
    }
}

if($examSiswa&&$examPel){
  $aktifKey=$examSiswa.'_'.$examPel;$attempt=$_SESSION['ujian_aktif'][$aktifKey]??null;
  if($attempt && (int)$attempt['siswa_id']===$examSiswa && (int)$attempt['pelatihan_id']===$examPel){
    $st=$conn->prepare('SELECT nama FROM siswa WHERE id=?');$st->bind_param('i',$examSiswa);$st->execute();$namaSiswa=$st->get_result()->fetch_assoc()['nama']??'';
    $st=$conn->prepare('SELECT nama FROM jenis_pelatihan WHERE id=?');$st->bind_param('i',$examPel);$st->execute();$namaPel=$st->get_result()->fetch_assoc()['nama']??'';
    if(!$namaSiswa||!$namaPel){unset($_SESSION['ujian_aktif'][$aktifKey]);$attempt=null;}
  }else{$attempt=null;}
}

if($attempt && $_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['aksi_ujian'])){
    $page=max(1,min(count($attempt['ids']),(int)($_POST['halaman']??1)));$qid=(int)$attempt['ids'][$page-1];$ans=strtoupper($_POST['jawaban']??'');
    if(in_array($ans,['A','B','C','D'],true))$attempt['jawaban'][$qid]=$ans;else unset($attempt['jawaban'][$qid]);
    $_SESSION['ujian_aktif'][$aktifKey]=$attempt;
    $expired=time()>=(int)$attempt['batas'];$action=$_POST['aksi_ujian'];
    if($action==='selesai'||$expired){
      try{$hid=simpan_hasil_ujian($conn,$examSiswa,$examPel,$attempt['ids'],$attempt['jawaban']);unset($_SESSION['ujian_aktif'][$aktifKey]);header('Location: hasil_ujian.php?baru='.$hid);exit;}
      catch(Throwable $e){$pesan='Gagal menyimpan hasil ujian: '. $e->getMessage();}
    }else{
      $next=max(1,min(count($attempt['ids']),(int)($_POST['tujuan']??$page)));header('Location: ujian.php?siswa='.$examSiswa.'&pelatihan='.$examPel.'&hal='.$next);exit;
    }
}
if($attempt && time()>=(int)$attempt['batas']){
  try{$hid=simpan_hasil_ujian($conn,$examSiswa,$examPel,$attempt['ids'],$attempt['jawaban']);unset($_SESSION['ujian_aktif'][$aktifKey]);header('Location: hasil_ujian.php?baru='.$hid);exit;}
  catch(Throwable $e){$pesan='Waktu ujian habis, tetapi hasil belum dapat disimpan. Hubungi admin.';}
}

$siswa=$conn->query('SELECT id,nis,nama FROM siswa ORDER BY nama');$pelatihan=$conn->query('SELECT id,nama FROM jenis_pelatihan ORDER BY nama');
$namaSiswa=$namaSiswa??'';$namaPel=$namaPel??'';$q=null;$page=1;$totalHal=0;$jawabanTersimpan='';$sisa=0;
if($attempt){$totalHal=count($attempt['ids']);$page=max(1,min($totalHal,(int)($_GET['hal']??1)));$qid=(int)$attempt['ids'][$page-1];$st=$conn->prepare('SELECT * FROM soal_ujian WHERE id=? AND pelatihan_id=?');$st->bind_param('ii',$qid,$examPel);$st->execute();$q=$st->get_result()->fetch_assoc();$jawabanTersimpan=$attempt['jawaban'][$qid]??'';$sisa=max(0,(int)$attempt['batas']-time());}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Ujian Online</title><link rel="stylesheet" href="style.css"><style>
.timer-box{position:sticky;top:10px;z-index:5;background:#0f2d5c;color:#fff;padding:13px 18px;border-radius:14px;display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:16px;box-shadow:0 8px 22px #0f2d5c25}.timer-value{font-size:25px;font-weight:800;font-variant-numeric:tabular-nums}.progress-track{height:8px;background:#e8eef8;border-radius:20px;overflow:hidden;margin:12px 0}.progress-fill{height:100%;background:#2563eb}.page-nav{display:flex;gap:7px;flex-wrap:wrap;margin:16px 0}.page-nav a{padding:7px 11px;border:1px solid #d8e1ef;border-radius:8px;text-decoration:none;color:#24436d}.page-nav a.current{background:#1d4ed8;color:#fff;border-color:#1d4ed8}.page-nav a.answered{background:#dcfce7;border-color:#86efac}.option-label{display:flex;gap:10px;align-items:flex-start;padding:12px;border:1px solid #e2e8f0;border-radius:10px;margin:9px 0;cursor:pointer}.option-label:has(input:checked){border-color:#2563eb;background:#eff6ff}
</style></head><body><div class="layout"><aside class="sidebar"><div class="brand">✦ SISWA<span style="color:#60a5fa">KU</span><small>SISTEM INFORMASI SEKOLAH</small></div><div class="nav-title">MENU UTAMA</div><nav class="nav"><?php if(is_admin()):?><a href="index.php">▦ Dashboard</a><a href="absensi.php">▣ Absensi</a><a href="pelatihan.php">▤ Jenis Pelatihan</a><a href="soal_ujian.php">✎ Bank Soal</a><?php else:?><a href="portal_siswa.php">▦ Dashboard Saya</a><?php endif;?><a class="active" href="ujian.php">☑ Kerjakan Ujian</a><a href="hasil_ujian.php">★ Hasil & Skor</a></nav></aside><main class="main"><div class="topbar"><div><h1>Ujian Siswa</h1><div class="sub">Soal diacak untuk setiap peserta dan ditampilkan satu per halaman.</div></div><div class="admin"><?=e($_SESSION['nama_lengkap']??'Ujian Online')?> · <a href="logout.php">Keluar</a></div></div>
<?php if($pesan):?><div class="alert"><?=e($pesan)?></div><?php endif;?>
<?php if(!$attempt):?><section class="panel"><div class="panel-head"><h2><?=is_siswa()?'Pilih Ujian':'Identitas Peserta Ujian'?></h2></div><form method="post"><?php if(is_admin()):?><div class="field"><label>Nama Siswa</label><select name="siswa_id" required><option value="">-- Pilih Siswa --</option><?php while($s=$siswa->fetch_assoc()):?><option value="<?=$s['id']?>"><?=e($s['nis'].' - '.$s['nama'])?></option><?php endwhile;?></select></div><?php endif;?><div class="field"><label>Jenis Pelatihan</label><select name="pelatihan_id" required><option value="">-- Pilih Pelatihan --</option><?php while($p=$pelatihan->fetch_assoc()):?><option value="<?=$p['id']?>"><?=e($p['nama'])?></option><?php endwhile;?></select></div><button class="btn" name="mulai_ujian" value="1">Mulai Ujian →</button></form></section>
<?php elseif($q):?><section class="panel"><div class="timer-box"><div><b>Sisa Waktu</b><div style="font-size:12px;opacity:.8">Waktu berjalan sejak ujian dimulai</div></div><div id="timer" class="timer-value">--:--</div></div><div class="panel-head"><div><h2><?=e($namaPel)?></h2><div class="sub">Peserta: <?=e($namaSiswa)?> · <?=count($attempt['ids'])?> soal acak</div></div><span class="badge">Halaman <?=$page?> / <?=$totalHal?></span></div><div class="progress-track"><div class="progress-fill" style="width:<?=round(($page/$totalHal)*100)?>%"></div></div>
<form method="post" id="examForm"><input type="hidden" name="halaman" value="<?=$page?>"><input type="hidden" name="tujuan" id="tujuan" value="<?=$page?>"><div class="question" style="padding:20px 0;border-bottom:1px solid #edf1f7"><p style="font-size:18px"><b>Soal <?=$page?>. <?=e($q['pertanyaan'])?></b></p><?php foreach(['A'=>'opsi_a','B'=>'opsi_b','C'=>'opsi_c','D'=>'opsi_d'] as $letter=>$col):?><label class="option-label"><input style="width:auto;margin:2px 0 0" type="radio" name="jawaban" value="<?=$letter?>" <?=$jawabanTersimpan===$letter?'checked':''?>><span><b><?=$letter?>.</b> <?=e($q[$col])?></span></label><?php endforeach;?></div><p class="note">Jawaban tersimpan ketika Anda menekan tombol navigasi. Jawaban disimpan saat menekan tombol Sebelumnya atau Simpan & Lanjut. Jika waktu habis, jawaban yang sudah tersimpan akan dikumpulkan.</p><div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-top:18px"><?php if($page>1):?><button class="btn secondary" name="aksi_ujian" value="pindah" onclick="document.getElementById('tujuan').value='<?=$page-1?>'">← Sebelumnya</button><?php else:?><span></span><?php endif;?><?php if($page<$totalHal):?><button class="btn" name="aksi_ujian" value="pindah" onclick="document.getElementById('tujuan').value='<?=$page+1?>'">Simpan & Lanjut →</button><?php else:?><button class="btn" id="finishBtn" name="aksi_ujian" value="selesai" onclick="return confirm('Akhiri ujian dan kirim jawaban?')">Selesai & Kirim Jawaban</button><?php endif;?></div></form></section>
<script>
(function(){let left=<?= (int)$sisa ?>;const el=document.getElementById('timer');const form=document.getElementById('examForm');function tick(){if(left<=0){el.textContent='00:00';alert('Waktu ujian telah habis. Jawaban tersimpan akan dikirim.');let b=document.createElement('input');b.type='hidden';b.name='aksi_ujian';b.value='selesai';form.appendChild(b);form.submit();return;}let m=Math.floor(left/60),s=left%60;el.textContent=String(m).padStart(2,'0')+':'+String(s).padStart(2,'0');if(left<=300)el.style.color='#fecaca';left--;setTimeout(tick,1000);}tick();})();
</script>
<?php else:?><div class="alert">Soal ujian tidak ditemukan. Silakan mulai kembali atau hubungi admin.</div><a class="btn" href="ujian.php">Kembali</a><?php endif;?></main></div></body></html>
