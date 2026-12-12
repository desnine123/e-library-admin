<?php
declare(strict_types=1);
require_once dirname(__DIR__,2).'/app/repository.php';
header('Content-Type: application/json; charset=utf-8');
function reply(array $data,int $status=200): never {http_response_code($status);echo json_encode($data,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);exit;}
try {
    $admin=current_admin();
    if(!$admin)reply(['error'=>'Sesi berakhir. Silakan login kembali.'],401);
    $method=$_SERVER['REQUEST_METHOD'];
    if($method==='GET') {
        $p=db();$p->beginTransaction();
        $state=snapshot((int)$admin['id']);$p->commit();
        reply(['data'=>$state,'csrf'=>csrf()]);
    }
    if($method!=='POST') {header('Allow: GET, POST');reply(['error'=>'Metode tidak diizinkan.'],405);}
    if((int)($_SERVER['CONTENT_LENGTH']??0)>65536)reply(['error'=>'Permintaan terlalu besar.'],413);
    $raw=file_get_contents('php://input',false,null,0,65537);
    if(strlen($raw)>65536)reply(['error'=>'Permintaan terlalu besar.'],413);
    try {$r=json_decode($raw,true,32,JSON_THROW_ON_ERROR);}catch(JsonException $e){reply(['error'=>'Format JSON tidak valid.'],400);}
    if(!is_array($r))reply(['error'=>'Format permintaan tidak valid.'],400);
    try {verify_csrf($_SERVER['HTTP_X_CSRF_TOKEN']??null);}catch(DomainException $e){reply(['error'=>$e->getMessage()],403);}
    if(($r['action']??'')==='logout'){logout();reply(['ok'=>true]);}
    if(!isset($r['revision'])||!is_int($r['revision']))reply(['error'=>'Versi data tidak valid.'],422);
    $p=db();$p->beginTransaction();
    // Semua penulisan domain mengunci satu baris versi: pemeriksaan stok dan
    // penyimpanan transaksi menjadi satu operasi atomik antar-admin/perangkat.
    $revision=(int)query('SELECT revision FROM app_meta WHERE id=1 FOR UPDATE')->fetchColumn();
    if($revision!==$r['revision']){$p->rollBack();reply(['error'=>'Data berubah di sesi lain. Muat ulang halaman sebelum menyimpan.'],409);}
    $data=$r['data']??[];if(!is_array($data))throw new DomainException('Data permintaan tidak valid.');
    switch($r['action']??'') {
        case 'save': save_master($r);break;
        case 'delete': delete_master($r);break;
        case 'borrow': borrow_book($data);break;
        case 'return': return_book($r);break;
        case 'profile': update_profile($data,(int)$admin['id']);break;
        case 'password': change_password($data,(int)$admin['id']);break;
        default: throw new DomainException('Aksi tidak dikenal.');
    }
    query('UPDATE app_meta SET revision=revision+1 WHERE id=1');
    $state=snapshot((int)$admin['id']);
    $sessionVersion=(int)query('SELECT session_version FROM admins WHERE id=?',[$admin['id']])->fetchColumn();
    $p->commit();
    if($r['action']==='password'){$_SESSION['session_version']=$sessionVersion;session_regenerate_id(true);}
    reply(['data'=>$state,'csrf'=>csrf()]);
} catch(DomainException $e) {
    if(isset($p)&&$p->inTransaction())$p->rollBack();reply(['error'=>$e->getMessage()],422);
} catch(PDOException $e) {
    if(isset($p)&&$p->inTransaction())$p->rollBack();
    error_log('E-Library DB: '.$e->getMessage());
    if($e->getCode()==='23000')reply(['error'=>'Data duplikat atau masih memiliki relasi. Periksa nama kategori, email, dan riwayat transaksi.'],422);
    reply(['error'=>'Database belum dapat diakses. Periksa konfigurasi dan impor schema.sql.'],503);
} catch(Throwable $e) {
    if(isset($p)&&$p->inTransaction())$p->rollBack();
    error_log('E-Library: '.$e->getMessage());reply(['error'=>'Layanan belum tersedia. Periksa konfigurasi aplikasi di server.'],503);
}
