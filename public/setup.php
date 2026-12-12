<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/app/bootstrap.php';
$error='';$ready=false;$done=false;
try {
    session_boot();
    if(query('SELECT COUNT(*) FROM admins')->fetchColumn()>0){http_response_code(403);$error='Instalasi sudah selesai. Pembuatan admin pertama telah ditutup.';}
    elseif(strlen((string)(config()['setup_token']??''))<32)$error='Pemilik harus mengisi setup_token acak minimal 32 karakter pada konfigurasi sebelum instalasi.';
    else {
        $ready=true;
        if($_SERVER['REQUEST_METHOD']==='POST') {
            verify_csrf($_POST['csrf']??null);
            $token=$_POST['setup_token']??'';
            if(!is_string($token)||!hash_equals(config()['setup_token'],$token))throw new DomainException('Token instalasi tidak sesuai.');
            $name=text_value($_POST,'name','Nama admin');$email=email_value($_POST);$password=password_value($_POST);
            if($password!==($_POST['confirm']??''))throw new DomainException('Konfirmasi password tidak cocok.');
            $p=db();$p->beginTransaction();query('SELECT revision FROM app_meta WHERE id=1 FOR UPDATE');
            if(query('SELECT COUNT(*) FROM admins')->fetchColumn()>0)throw new DomainException('Admin pertama sudah dibuat.');
            query('INSERT INTO admins (name,email,password_hash) VALUES (?,?,?)',[$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
            query('UPDATE app_meta SET revision=revision+1 WHERE id=1');$p->commit();$done=true;$ready=false;
            session_regenerate_id(true);$_SESSION['csrf']=bin2hex(random_bytes(32));
        }
    }
}catch(DomainException $e){if(isset($p)&&$p->inTransaction())$p->rollBack();$error=$e->getMessage();}
catch(Throwable $e){if(isset($p)&&$p->inTransaction())$p->rollBack();error_log($e->getMessage());http_response_code(503);$error='Konfigurasi/database belum siap. Impor schema.sql dan ikuti INSTALL.md.';}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Instalasi | E-Library</title><link rel="stylesheet" href="css/style.css"></head><body class="auth-page"><main class="card auth-card"><h1>Siapkan E-Library</h1><p class="subtitle">Buat akun admin pertama menggunakan token pemilik.</p><p class="form-error" role="alert"><?=h($error)?></p>
<?php if($done): ?><p class="notice">Admin berhasil dibuat. Kosongkan setup_token dan hapus setup.php dari hosting setelah selesai.</p><?php endif; ?>
<?php if($ready): ?><form method="post" action="setup.php"><input type="hidden" name="csrf" value="<?=h(csrf())?>"><label class="form-field">Token instalasi<input name="setup_token" type="password" required autocomplete="off"></label><label class="form-field">Nama admin<input name="name" required maxlength="150" autocomplete="name"></label><label class="form-field">Email<input name="email" type="email" required maxlength="150" autocomplete="username"></label><label class="form-field">Password (12–72 karakter)<input name="password" type="password" required minlength="12" maxlength="72" autocomplete="new-password"></label><label class="form-field">Ulangi password<input name="confirm" type="password" required minlength="12" maxlength="72" autocomplete="new-password"></label><button class="button button-primary">Buat Admin</button></form><?php endif; ?>
<p class="auth-foot"><a href="login.php">Ke halaman masuk →</a></p></main></body></html>
