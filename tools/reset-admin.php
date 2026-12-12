<?php
declare(strict_types=1);
// Pemulihan oleh pemilik server: php tools/reset-admin.php email-admin
// Tidak tersedia melalui web; tempatkan seluruh tools/ di luar document root.
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require_once dirname(__DIR__).'/app/bootstrap.php';
try {
    $email=email_value(['email'=>$argv[1]??'']);
    $admin=query('SELECT id FROM admins WHERE email=?',[$email])->fetch();
    if(!$admin)throw new DomainException('Email admin tidak ditemukan.');
    fwrite(STDOUT,"Password baru (12–72 karakter): ");
    $hidden=false;
    if(PHP_OS_FAMILY!=='Windows' && function_exists('shell_exec') && function_exists('stream_isatty') && stream_isatty(STDIN)){
        shell_exec('stty -echo');$hidden=true;
    }else fwrite(STDOUT,"\nPerhatian: terminal ini tidak menyembunyikan ketikan. Jalankan di tempat privat.\n");
    try {$password=password_value(['password'=>rtrim((string)fgets(STDIN),"\r\n")]);}
    finally {if($hidden)shell_exec('stty echo');fwrite(STDOUT,"\n");}
    $p=db();$p->beginTransaction();query('SELECT revision FROM app_meta WHERE id=1 FOR UPDATE');
    query('UPDATE admins SET password_hash=?,session_version=session_version+1 WHERE id=?',[password_hash($password,PASSWORD_DEFAULT),$admin['id']]);
    query('UPDATE app_meta SET revision=revision+1 WHERE id=1');$p->commit();
    fwrite(STDOUT,"Password berhasil direset. Semua sesi lama telah berakhir.\n");
}catch(Throwable $e){if(isset($p)&&$p->inTransaction())$p->rollBack();fwrite(STDERR,"Pemulihan gagal. Periksa email, password, konfigurasi dan log server.\n");error_log($e->getMessage());exit(1);}
