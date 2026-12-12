<?php
declare(strict_types=1);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self'; connect-src 'self'; frame-ancestors 'none'; base-uri 'self'; form-action 'self'");
function config(): array {
    static $config;
    if ($config !== null) return $config;
    $file = dirname(__DIR__) . '/config/config.php';
    if (!is_file($file)) throw new RuntimeException('Konfigurasi belum tersedia. Ikuti INSTALL.md sebelum membuka aplikasi.');
    $config = require $file;
    if (!is_array($config)) throw new RuntimeException('Konfigurasi tidak valid.');
    date_default_timezone_set($config['timezone'] ?? 'Asia/Jakarta');
    return $config;
}
function db(): PDO {
    static $pdo;
    if ($pdo) return $pdo;
    $c = config();
    $dsn = !empty($c['db_socket']) ? 'mysql:unix_socket='.$c['db_socket'] : 'mysql:host='.$c['db_host'].';port='.(int)$c['db_port'];
    $pdo = new PDO($dsn.';dbname='.$c['db_name'].';charset=utf8mb4', $c['db_user'], $c['db_password'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES=>false, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
    $pdo->exec("SET time_zone = '+07:00'");
    return $pdo;
}
function query(string $sql, array $args=[]): PDOStatement { $s=db()->prepare($sql); $s->execute($args); return $s; }
function app_url(string $path=''): string {
    $base = str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    $base = preg_replace('~/(pages|api)$~','',$base);
    return rtrim($base,'/.').'/'.$path;
}
function session_boot(): void {
    if (session_status()===PHP_SESSION_ACTIVE) return;
    $c=config();
    ini_set('session.use_strict_mode','1');
    ini_set('session.use_only_cookies','1');
    session_name('ELIBRARYSESSID');
    session_set_cookie_params(['lifetime'=>0,'path'=>app_url(),'secure'=>(bool)($c['cookie_secure']??false)||(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off'),'httponly'=>true,'samesite'=>'Lax']);
    session_start();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32));
}
function h(mixed $value): string {return htmlspecialchars((string)$value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function csrf(): string {session_boot();return $_SESSION['csrf'];}
function verify_csrf(?string $token): void {if (!$token || !hash_equals(csrf(),$token)) throw new DomainException('Sesi form tidak valid. Muat ulang halaman.');}
function current_admin(): ?array {
    session_boot();
    if (empty($_SESSION['admin_id'])) return null;
    if (time()-($_SESSION['last_seen']??0)>1800 || time()-($_SESSION['started']??0)>28800) {unset($_SESSION['admin_id']);return null;}
    $a=query('SELECT id,name,email,session_version FROM admins WHERE id=?',[$_SESSION['admin_id']])->fetch();
    if (!$a || (int)$a['session_version']!==($_SESSION['session_version']??0)) {unset($_SESSION['admin_id']);return null;}
    $_SESSION['last_seen']=time();return $a;
}
function require_login(): array {
    try {$admin=current_admin();}
    catch (Throwable $e) {error_log($e->getMessage());http_response_code(503);exit('Aplikasi belum terhubung ke database. Ikuti INSTALL.md dan periksa konfigurasi server.');}
    if (!$admin) {header('Location: '.app_url('login.php'));exit;}
    return $admin;
}
function logout(): void {
    session_boot();$_SESSION=[];
    $p=session_get_cookie_params();
    setcookie(session_name(),'', ['expires'=>time()-3600,'path'=>$p['path'],'secure'=>$p['secure'],'httponly'=>true,'samesite'=>'Lax']);
    session_destroy();
}
function text_value(array $data,string $key,string $label,int $max=150): string {
    $v=$data[$key]??'';
    if (!is_string($v)) throw new DomainException($label.' tidak valid.');
    $v=trim($v);
    $length=preg_match_all('/./us',$v);
    if ($v==='' || $length===false || $length>$max) throw new DomainException($label.' wajib diisi (maks. '.$max.' karakter).');
    return $v;
}
function email_value(array $data): string {
    $email=strtolower(text_value($data,'email','Email'));
    if (!filter_var($email,FILTER_VALIDATE_EMAIL)) throw new DomainException('Format email tidak valid.');
    return $email;
}
function password_value(array $data,string $key='password'): string {
    $v=$data[$key]??null;
    if (!is_string($v)||strlen($v)<12||strlen($v)>72) throw new DomainException('Password harus 12–72 byte/karakter ASCII. Gunakan frasa sandi yang unik.');
    return $v;
}
function login_attempt(string $email,string $password): bool {
    // Database-backed throttle tetap berlaku walau cookie dihapus.
    $key=hash('sha256',($_SERVER['REMOTE_ADDR']??'unknown'));
    $p=db();$p->beginTransaction();
    try {
        query('INSERT IGNORE INTO auth_attempts (key_hash,attempts,window_start) VALUES (?,0,?)',[$key,time()]);
        $rate=query('SELECT * FROM auth_attempts WHERE key_hash=? FOR UPDATE',[$key])->fetch();
        if (time()-(int)$rate['window_start']>=900) {query('UPDATE auth_attempts SET attempts=0,window_start=? WHERE key_hash=?',[time(),$key]);$rate['attempts']=0;}
        if ((int)$rate['attempts']>=8) { $p->commit();throw new DomainException('Terlalu banyak percobaan. Tunggu 15 menit lalu coba lagi.'); }
        $a=query('SELECT * FROM admins WHERE email=?',[$email])->fetch();
        $hash=$a['password_hash']??'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.';
        $ok=password_verify($password,$hash)&&$a;
        if (!$ok) {query('UPDATE auth_attempts SET attempts=attempts+1 WHERE key_hash=?',[$key]);$p->commit();return false;}
        query('DELETE FROM auth_attempts WHERE key_hash=?',[$key]);
        if (password_needs_rehash($hash,PASSWORD_DEFAULT)) query('UPDATE admins SET password_hash=? WHERE id=?',[password_hash($password,PASSWORD_DEFAULT),$a['id']]);
        $p->commit();
        session_regenerate_id(true);
        $_SESSION=['admin_id'=>(int)$a['id'],'session_version'=>(int)$a['session_version'],'started'=>time(),'last_seen'=>time(),'csrf'=>bin2hex(random_bytes(32))];
        return true;
    } catch (Throwable $e) {if($p->inTransaction())$p->rollBack();throw $e;}
}
