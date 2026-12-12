<?php
declare(strict_types=1);
require_once __DIR__.'/bootstrap.php';
function code(string $prefix,mixed $id): string {return $prefix.'-'.str_pad((string)$id,4,'0',STR_PAD_LEFT);}
function id_value(mixed $value,string $prefix): int {
    if(!is_string($value)||!preg_match('/^'.preg_quote($prefix,'/').'-([0-9]{1,10})$/D',$value,$m)||(int)$m[1]<1)throw new DomainException('Kode data tidak valid.');
    return (int)$m[1];
}
function int_value(array $data,string $key,int $min,int $max): int {
    $v=$data[$key]??null;
    if((!is_int($v)&&!is_string($v))||filter_var($v,FILTER_VALIDATE_INT)===false||(int)$v<$min||(int)$v>$max)throw new DomainException('Nilai '.$key.' harus bilangan bulat '.$min.'–'.$max.'.');
    return (int)$v;
}
function date_value(array $data,string $key): string {
    $s=$data[$key]??'';
    if(!is_string($s))throw new DomainException('Tanggal tidak valid.');
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$s);
    if(!$d||$d->format('Y-m-d')!==$s)throw new DomainException('Tanggal tidak valid.');
    return $s;
}
function exists_row(string $table,int $id): void {
    // $table hanya berasal dari daftar konstanta dalam handler, bukan input bebas.
    if(!query("SELECT id FROM $table WHERE id=?",[$id])->fetch())throw new DomainException('Data tidak ditemukan.');
}
function active_count(int $book): int {return (int)query('SELECT COUNT(*) FROM loans WHERE book_id=? AND returned_at IS NULL',[$book])->fetchColumn();}
function snapshot(int $adminId): array {
    $a=query('SELECT name,email FROM admins WHERE id=?',[$adminId])->fetch();
    if(!$a)throw new DomainException('Admin tidak ditemukan.');
    return ['version'=>2,'revision'=>(int)query('SELECT revision FROM app_meta WHERE id=1')->fetchColumn(),'serverDate'=>date('Y-m-d'),'profile'=>$a,
      'categories'=>array_map(fn($c)=>['id'=>code('KT',$c['id']),'name'=>$c['name']],query('SELECT * FROM categories ORDER BY id')->fetchAll()),
      'books'=>array_map(fn($b)=>['id'=>code('BK',$b['id']),'categoryId'=>code('KT',$b['category_id']),'title'=>$b['title'],'author'=>$b['author'],'publisher'=>$b['publisher'],'year'=>(int)$b['publication_year'],'stock'=>(int)$b['stock']],query('SELECT * FROM books ORDER BY id')->fetchAll()),
      'members'=>array_map(fn($m)=>['id'=>code('AGT',$m['id']),'name'=>$m['name'],'email'=>$m['email'],'phone'=>$m['phone']],query('SELECT * FROM members ORDER BY id')->fetchAll()),
      'loans'=>array_map(fn($l)=>['id'=>code('PNJ',$l['id']),'bookId'=>code('BK',$l['book_id']),'memberId'=>code('AGT',$l['member_id']),'borrowed'=>$l['borrowed_at'],'due'=>$l['due_at'],'returned'=>$l['returned_at']],query('SELECT * FROM loans ORDER BY id')->fetchAll())];
}
function save_master(array $request): void {
    $kind=$request['kind']??'';$data=$request['data']??null;
    if(!in_array($kind,['books','members','categories'],true)||!is_array($data))throw new DomainException('Jenis data tidak valid.');
    $prefix=['books'=>'BK','members'=>'AGT','categories'=>'KT'][$kind];
    $id=empty($request['id'])?null:id_value($request['id'],$prefix);
    if($id)exists_row($kind,$id);
    if($kind==='categories')$fields=['name'=>text_value($data,'name','Kategori',80)];
    if($kind==='members') {
        $phone=text_value($data,'phone','Telepon',20);
        if(!preg_match('/^[+\d][\d\s()\-]{7,19}$/D',$phone))throw new DomainException('Nomor telepon tidak valid (8–20 karakter).');
        $fields=['name'=>text_value($data,'name','Nama'),'email'=>email_value($data),'phone'=>$phone];
    }
    if($kind==='books') {
        $cat=id_value($data['categoryId']??null,'KT');exists_row('categories',$cat);
        $stock=int_value($data,'stock',0,100000);
        if($id && $stock<active_count($id))throw new DomainException('Stok total tidak boleh kurang dari jumlah buku yang sedang dipinjam.');
        $fields=['category_id'=>$cat,'title'=>text_value($data,'title','Judul'),'author'=>text_value($data,'author','Penulis'),'publisher'=>text_value($data,'publisher','Penerbit'),'publication_year'=>int_value($data,'year',1000,(int)date('Y')+1),'stock'=>$stock];
    }
    $values=array_values($fields);
    if($id){$assign=implode(',',array_map(fn($k)=>"$k=?",array_keys($fields)));$values[]=$id;query("UPDATE $kind SET $assign WHERE id=?",$values);}
    else{query('INSERT INTO '.$kind.' ('.implode(',',array_keys($fields)).') VALUES ('.implode(',',array_fill(0,count($fields),'?')).')',$values);}
}
function delete_master(array $r): void {
    $kind=$r['kind']??'';
    if(!in_array($kind,['books','categories','members'],true))throw new DomainException('Jenis data tidak valid.');
    $id=id_value($r['id']??null,['books'=>'BK','categories'=>'KT','members'=>'AGT'][$kind]);exists_row($kind,$id);
    if($kind==='categories') {
        if(query('SELECT id FROM books WHERE category_id=? LIMIT 1',[$id])->fetch())throw new DomainException('Kategori masih dipakai oleh buku. Ubah kategori buku terlebih dahulu.');
    }else {
        $column=$kind==='books'?'book_id':'member_id';
        if(query("SELECT id FROM loans WHERE $column=? LIMIT 1",[$id])->fetch())throw new DomainException('Data memiliki riwayat peminjaman sehingga tidak dapat dihapus.');
    }
    query("DELETE FROM $kind WHERE id=?",[$id]);
}
function borrow_book(array $data): void {
    $book=id_value($data['bookId']??null,'BK');$member=id_value($data['memberId']??null,'AGT');exists_row('members',$member);
    $b=query('SELECT stock FROM books WHERE id=? FOR UPDATE',[$book])->fetch();
    if(!$b||(int)$b['stock']<=active_count($book))throw new DomainException('Stok buku tidak tersedia.');
    if(query('SELECT id FROM loans WHERE book_id=? AND member_id=? AND returned_at IS NULL LIMIT 1',[$book,$member])->fetch())throw new DomainException('Anggota masih meminjam buku yang sama.');
    $borrowed=date_value($data,'borrowed');$due=date_value($data,'due');
    if($borrowed>date('Y-m-d')||$due<$borrowed)throw new DomainException('Tanggal pinjam/jatuh tempo tidak valid.');
    query('INSERT INTO loans (book_id,member_id,borrowed_at,due_at) VALUES (?,?,?,?)',[$book,$member,$borrowed,$due]);
}
function return_book(array $r): void {
    $id=id_value($r['id']??null,'PNJ');$date=date_value($r,'returned');
    $l=query('SELECT * FROM loans WHERE id=? FOR UPDATE',[$id])->fetch();
    if(!$l||$l['returned_at']!==null)throw new DomainException('Transaksi tidak ditemukan atau sudah dikembalikan.');
    if($date<$l['borrowed_at']||$date>date('Y-m-d'))throw new DomainException('Tanggal kembali harus antara tanggal pinjam dan hari ini.');
    query('UPDATE loans SET returned_at=? WHERE id=?',[$date,$id]);
}
function update_profile(array $d,int $id): void {query('UPDATE admins SET name=?,email=? WHERE id=?',[text_value($d,'name','Nama admin'),email_value($d),$id]);}
function change_password(array $d,int $id): void {
    $old=$d['currentPassword']??'';
    $hash=query('SELECT password_hash FROM admins WHERE id=?',[$id])->fetchColumn();
    if(!is_string($old)||!password_verify($old,$hash))throw new DomainException('Password saat ini tidak benar.');
    $new=password_value($d,'newPassword');
    if($new!==($d['confirmPassword']??null))throw new DomainException('Konfirmasi password tidak cocok.');
    query('UPDATE admins SET password_hash=?,session_version=session_version+1 WHERE id=?',[password_hash($new,PASSWORD_DEFAULT),$id]);
}
