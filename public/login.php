<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/app/bootstrap.php';
$error='';$ready=false;
try {
    session_boot();
    if(current_admin()){header('Location: '.app_url('index.php'));exit;}
    $ready=(bool)query('SELECT COUNT(*) FROM admins')->fetchColumn();
    if(!$ready)$error='Akun admin belum dibuat. Pemilik aplikasi perlu menjalankan setup.php.';
    if($_SERVER['REQUEST_METHOD']==='POST'&&$ready){
        verify_csrf($_POST['csrf']??null);
        $email=email_value($_POST);$pass=$_POST['password']??'';
        if(!is_string($pass)||strlen($pass)>72||!login_attempt($email,$pass))$error='Email atau password salah.';
        else{header('Location: '.app_url('index.php'));exit;}
    }
}catch(DomainException $e){$error=$e->getMessage();}catch(Throwable $e){error_log($e->getMessage());http_response_code(503);$error='Aplikasi belum siap. Periksa konfigurasi database dan ikuti INSTALL.md.';}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Masuk Admin | E-Library</title><link rel="stylesheet" href="css/style.css"></head><body class="auth-page"><main class="card auth-card"><a class="brand" href="login.php"><span class="brand-icon"><span class="material-symbols-outlined" aria-hidden="true">local_library</span></span><span>E-Library<small>Admin Panel Perpustakaan</small></span></a><h1>Masuk Admin</h1><p class="subtitle">Kelola koleksi dan transaksi perpustakaan.</p><p class="form-error" role="alert"><?=h($error)?></p>
<?php if($ready): ?><form method="post" action="login.php"><input type="hidden" name="csrf" value="<?=h(csrf())?>"><label class="form-field">Email<input type="email" name="email" required maxlength="150" autocomplete="username" value="<?=h(is_string($_POST['email']??null)?$_POST['email']:'')?>"></label><label class="form-field">Password<input type="password" name="password" required maxlength="72" autocomplete="current-password"></label><button class="button button-primary" type="submit">Masuk</button></form><?php endif; ?>
<p class="subtitle auth-foot">Pemrograman Web 2 • Presensi 11</p></main></body></html>
