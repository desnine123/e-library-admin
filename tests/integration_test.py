"""Integration + browser tests. Use a fresh disposable database and a running PHP
server, never a production server. See tests/README.md. No database reset here.
"""
import os,json,pathlib,concurrent.futures,urllib.request,urllib.error
from playwright.sync_api import sync_playwright,expect
BASE=os.environ['BASE_URL'].rstrip('/')
SECRET=os.environ['ELIBRARY_SETUP_TOKEN']
PASSWORD=os.environ['ELIBRARY_TEST_PASSWORD']
EMAIL='admin-test@example.com'
checks=[]
def passed(name):checks.append(name);print('PASS',name,flush=True)
with sync_playwright() as p:
    opts={'headless':True,'args':['--no-sandbox']}
    if os.environ.get('CHROMIUM_PATH'):opts['executable_path']=os.environ['CHROMIUM_PATH']
    browser=p.chromium.launch(**opts)
    context=browser.new_context(viewport={'width':1440,'height':1000},accept_downloads=True)
    page=context.new_page();errors=[]
    page.on('pageerror',lambda e:errors.append(str(e)))
    def goto(path='index.php'):
        page.goto(BASE+'/'+path);page.wait_for_load_state('networkidle')
    def fill(values):
        for key,value in values.items():
            el=page.locator('[name="'+key+'"]')
            if el.evaluate('(el)=>el.tagName')=='SELECT':el.select_option(str(value))
            else:el.fill(str(value))
    def submit(label):
        page.get_by_role('button',name=label,exact=True).click();page.wait_for_load_state('networkidle')
    def snapshot(ctx=context):
        r=ctx.request.get(BASE+'/api/index.php');assert r.status==200,r.text();return r.json()
    def post(action,extra={},ctx=context,status=200,revision=None,token=None):
        before=snapshot(ctx)
        payload={'action':action,'revision':before['data']['revision'] if revision is None else revision,**extra}
        r=ctx.request.post(BASE+'/api/index.php',data=payload,headers={'X-CSRF-Token':before['csrf'] if token is None else token})
        assert r.status==status,(action,r.status,r.text())
        return r.json()
    def login(pg=page,password=PASSWORD):
        pg.goto(BASE+'/login.php');pg.locator('[name="email"]').fill(EMAIL);pg.locator('[name="password"]').fill(password);pg.get_by_role('button',name='Masuk',exact=True).click();pg.wait_for_load_state('networkidle');expect(pg.locator('h1')).to_have_text('Dashboard')
    assert context.request.get(BASE+'/api/index.php').status==401
    goto('pages/data-buku.php');expect(page.locator('h1')).to_have_text('Masuk Admin')
    for path in ['/config/config.php','/database/schema.sql','/app/bootstrap.php']:
        assert context.request.get(BASE+path).status==404
    goto('setup.php');fill({'setup_token':'invalid','name':'Admin Uji','email':EMAIL,'password':PASSWORD,'confirm':PASSWORD});submit('Buat Admin');expect(page.get_by_role('alert')).to_contain_text('Token')
    fill({'setup_token':SECRET,'name':'Admin Uji','email':EMAIL,'password':PASSWORD,'confirm':PASSWORD});submit('Buat Admin');expect(page.locator('.notice')).to_contain_text('berhasil')
    assert context.request.get(BASE+'/setup.php').status==403
    passed('API/halaman terlindungi; konfigurasi di luar public; setup token dan penutupan installer')
    goto('login.php');fill({'email':EMAIL,'password':'password-salah'});submit('Masuk');expect(page.get_by_role('alert')).to_contain_text('salah')
    login()
    cookies=context.cookies();assert any(c['name']=='ELIBRARYSESSID' and c['httpOnly'] and c['sameSite']=='Lax' for c in cookies)
    snap=snapshot();assert 'password_hash' not in json.dumps(snap)
    assert page.locator('.stat-value').all_text_contents()==['106','5','4','1']
    assert page.evaluate('Chart.getChart(document.querySelector("canvas")).data.datasets[0].data.reduce((a,b)=>a+b,0)')==4
    page.get_by_label('Periode grafik').select_option('30');assert page.evaluate('Chart.getChart(document.querySelector("canvas")).data.labels.length')==30
    passed('Login, cookie HttpOnly/SameSite, statistik database dan Chart.js')
    post('save',{'kind':'categories','data':{'name':'Tanpa CSRF'}},status=403,token='wrong')
    post('save',{'kind':'categories','data':{'name':'Fiksi'}},status=422)
    first=snapshot()['data']['books'][0]
    for value in [-1,1.5,0,'']:
        post('save',{'kind':'books','id':first['id'],'data':{**first,'stock':value}},status=422)
    post('borrow',{'data':{'bookId':'BK-0003','memberId':'AGT-0001','borrowed':'2026-01-01','due':'2026-01-02'}},status=422)
    post('borrow',{'data':{'bookId':'BK-0001','memberId':'AGT-0001','borrowed':'2026-01-01','due':'2026-01-02'}},status=422)
    post('borrow',{'data':{'bookId':'BK-0001','memberId':'AGT-0002','borrowed':'2099-01-01','due':'2099-01-02'}},status=422)
    post('borrow',{'data':{'bookId':'BK-0001','memberId':'AGT-0002','borrowed':'2026-02-30','due':'2026-03-01'}},status=422)
    post('return',{'id':'PNJ-0001','returned':'2099-01-01'},status=422)
    assert snapshot()['data']['revision']==snap['data']['revision']
    passed('CSRF dan validasi server: duplikasi, stok negatif/pecahan, stok aktif, tanggal, pinjam ganda')
    goto('pages/data-buku.php');assert page.locator('tbody tr').count()==7
    page.get_by_label('Halaman berikutnya').click();assert page.locator('tbody tr').count()==2
    page.get_by_label('Cari data').fill('Laskar');assert page.locator('tbody tr').count()==1
    page.get_by_label('Cari data').fill('');page.get_by_label('Kategori buku').select_option('KT-0004');assert page.locator('tbody tr').count()==2
    page.get_by_label('Kategori buku').select_option('');page.get_by_role('button',name='Stok Habis',exact=True).click();expect(page.locator('tbody')).to_contain_text('Laut Bercerita')
    page.get_by_role('button',name='Semua Buku',exact=True).click();page.get_by_label('Urutan buku').select_option('asc');expect(page.locator('tbody tr').first).to_contain_text('Atomic Habits')
    passed('Pencarian, kategori/status, pagination, pengurutan tetap berfungsi')
    goto('pages/form.php?type=categories');fill({'name':'Kategori Uji'});submit('Simpan Kategori');page.get_by_label('Edit Kategori Uji',exact=True).click();fill({'name':'Kategori Revisi'});submit('Simpan Kategori');catid=snapshot()['data']['categories'][-1]['id']
    goto('pages/form.php?type=members');fill({'name':'Anggota Uji','email':'uji@example.com','phone':'08123456789'});submit('Simpan Anggota');page.get_by_label('Edit Anggota Uji',exact=True).click();fill({'name':'Anggota Revisi'});submit('Simpan Anggota');mid=snapshot()['data']['members'][-1]['id']
    goto('pages/form.php?type=books');submit('Simpan Buku');expect(page.locator('#form-error')).to_be_visible()
    fill({'title':'Buku Uji','author':'Penulis','publisher':'Penerbit','categoryId':catid,'year':2026,'stock':2});submit('Simpan Buku');page.get_by_label('Cari data').fill('Buku Uji');page.get_by_label('Edit Buku Uji',exact=True).click();fill({'title':'Buku Revisi'});submit('Simpan Buku');bid=snapshot()['data']['books'][-1]['id']
    page.reload();page.get_by_label('Cari data').fill('Buku Revisi');expect(page.locator('tbody')).to_contain_text('Buku Revisi')
    second=browser.new_context(viewport={'width':1280,'height':900});pg2=second.new_page();login(pg2);pg2.goto(BASE+'/pages/data-buku.php');pg2.get_by_label('Cari data').fill('Buku Revisi');expect(pg2.locator('tbody')).to_contain_text('Buku Revisi')
    assert page.evaluate('localStorage.length')==0
    passed('CRUD tambah/edit 3 master; refresh dan browser independen membaca database yang sama')
    stale=snapshot()['data']['revision'];post('save',{'kind':'categories','data':{'name':'Sesi Kedua'}},ctx=second)
    post('save',{'kind':'categories','data':{'name':'Jangan Timpa'}},revision=stale,status=409)
    assert not any(c['name']=='Jangan Timpa' for c in snapshot()['data']['categories'])
    passed('Perubahan versi lama ditolak 409 tanpa menimpa data sesi lain')
    goto('pages/form.php?type=loans');fill({'memberId':mid,'bookId':bid});submit('Simpan Peminjaman');lid=snapshot()['data']['loans'][-1]['id']
    goto('pages/data-buku.php');page.get_by_label('Cari data').fill('Buku Revisi');expect(page.locator('tbody')).to_contain_text('1 / 2');page.get_by_label('Hapus Buku Revisi',exact=True).click();submit('Hapus');expect(page.locator('#dialog-error')).to_contain_text('riwayat');page.get_by_role('button',name='Batal',exact=True).click()
    goto('pages/detail.php?id='+lid);page.get_by_role('button',name='Proses Pengembalian').click();submit('Konfirmasi Pengembalian');expect(page.locator('dd').last).to_have_text('Dikembalikan')
    post('return',{'id':lid,'returned':snapshot()['data']['serverDate']},status=422)
    goto('pages/data-buku.php');page.get_by_label('Cari data').fill('Buku Revisi');expect(page.locator('tbody')).to_contain_text('2 / 2')
    post('delete',{'kind':'members','id':mid},status=422);post('delete',{'kind':'categories','id':catid},status=422)
    passed('Pinjam/kembali tersimpan, stok pulih, pengembalian ganda dan hapus riwayat ditolak')
    for kind,label,data in [('books','Buku',{'title':'Hapus Saya','author':'Penulis','publisher':'Penerbit','categoryId':catid,'year':2026,'stock':1}),('members','Anggota',{'name':'Hapus Anggota','email':'hapus@example.com','phone':'08123456789'}),('categories','Kategori',{'name':'Hapus Kategori'})]:
        goto('pages/form.php?type='+kind);fill(data);submit('Simpan '+label);name=data.get('title')or data['name'];page.get_by_label('Cari data').fill(name);page.get_by_label('Hapus '+name,exact=True).click();page.get_by_role('button',name='Batal',exact=True).click();expect(page.locator('tbody')).to_contain_text(name);page.get_by_label('Hapus '+name,exact=True).click();submit('Hapus');expect(page.locator('tbody')).to_contain_text('Tidak ada data')
    passed('Hapus dan batal pada ketiga master tanpa relasi')
    # Independent requests race for the final copy; global revision lock is atomic.
    post('save',{'kind':'books','data':{'title':'Stok Terakhir','author':'Tes','publisher':'Tes','categoryId':catid,'year':2026,'stock':1}})
    lastid=snapshot()['data']['books'][-1]['id'];a=snapshot();b=snapshot(second);today=a['data']['serverDate']
    def race(ctx,snap,member):
        cookie='; '.join(c['name']+'='+c['value'] for c in ctx.cookies())
        return {'cookie':cookie,'token':snap['csrf'],'body':json.dumps({'action':'borrow','revision':snap['data']['revision'],'data':{'bookId':lastid,'memberId':member,'borrowed':today,'due':today}}).encode()}
    jobs=[race(context,a,'AGT-0001'),race(second,b,'AGT-0002')]
    def send(job):
        req=urllib.request.Request(BASE+'/api/index.php',job['body'],headers={'Cookie':job['cookie'],'X-CSRF-Token':job['token'],'Content-Type':'application/json'})
        try:
            with urllib.request.urlopen(req) as r:return r.status
        except urllib.error.HTTPError as e:return e.code
    with concurrent.futures.ThreadPoolExecutor(2) as pool:codes=list(pool.map(send,jobs))
    assert sorted(codes)==[200,409],codes
    assert len([l for l in snapshot()['data']['loans'] if l['bookId']==lastid and not l['returned']])==1
    post('borrow',{'data':{'bookId':lastid,'memberId':'AGT-0003','borrowed':today,'due':today}},status=422)
    passed('Dua sesi memperebutkan stok terakhir: hanya satu transaksi berhasil, tanpa stok negatif')
    goto('pages/laporan-peminjaman.php');page.get_by_label('Status transaksi').select_option('Dikembalikan');page.locator('#start').fill(today);page.locator('#end').fill(today);assert page.locator('tbody tr').count()==1
    with page.expect_download() as dl:page.get_by_role('button',name='Ekspor CSV').click()
    text=pathlib.Path(dl.value.path()).read_text(encoding='utf-8-sig');assert 'Buku Revisi' in text and 'Laskar Pelangi' not in text
    page.evaluate('window.print=()=>{window.printCalled=true}');page.get_by_role('button',name='Cetak Laporan').click();assert page.evaluate('window.printCalled')
    page.emulate_media(media='print');assert not page.locator('.sidebar').is_visible();page.pdf(path='/tmp/elibrary-php-report.pdf',prefer_css_page_size=True);page.emulate_media(media='screen')
    page.locator('#start').fill('2099-01-01');expect(page.locator('#range-error')).to_contain_text('Tanggal akhir')
    goto('pages/laporan-buku.php');assert page.locator('tbody tr').count()==11
    passed('Laporan terhubung database, filter tanggal/status, CSV dan PDF cetak')
    goto('pages/profil.php');fill({'name':'Admin Revisi'});submit('Simpan Profil');page.reload();expect(page.locator('.profile-info strong')).to_have_text('Admin Revisi')
    with page.expect_download() as dl:page.get_by_role('button',name='Unduh Cadangan JSON').click()
    backup=json.loads(pathlib.Path(dl.value.path()).read_text());assert backup['profile']['name']=='Admin Revisi' and 'password' not in json.dumps(backup)
    fill({'currentPassword':'wrong','newPassword':PASSWORD+'X','confirmPassword':PASSWORD+'X'});submit('Simpan Password');expect(page.locator('#password-error')).to_contain_text('tidak benar')
    fill({'currentPassword':PASSWORD,'newPassword':PASSWORD+'X','confirmPassword':PASSWORD+'X'});submit('Simpan Password');expect(page.locator('#toast')).to_contain_text('berhasil')
    assert second.request.get(BASE+'/api/index.php').status==401
    passed('Profil, backup JSON tanpa hash, ubah password dan pencabutan sesi lain')
    xss='<img src=x onerror=alert(1)>'
    post('save',{'kind':'categories','data':{'name':xss}});goto('pages/kategori.php');page.get_by_label('Cari data').fill(xss);assert page.locator('tbody img').count()==0;expect(page.locator('tbody')).to_contain_text(xss)
    # Query placeholders keep quotes/SQL as ordinary text.
    sql="Tes'); DROP TABLE books; --"
    post('save',{'kind':'categories','data':{'name':sql}});assert len(snapshot()['data']['books'])==11
    passed('HTML tersimpan sebagai teks; string SQL tidak menjadi perintah')
    for path in ['index.php','layout.html','pages/data-buku.php','pages/kategori.php','pages/anggota.php','pages/peminjaman.php','pages/pengembalian.php','pages/laporan-peminjaman.php','pages/laporan-buku.php','pages/profil.php','pages/form.php?type=books','pages/detail.php?id=PNJ-0001']:
        goto(path);assert page.locator('h1').count()==1
        for width in [1440,768,390,320]:
            page.set_viewport_size({'width':width,'height':900});assert page.evaluate('document.documentElement.scrollWidth<=innerWidth'),(path,width)
        page.set_viewport_size({'width':1440,'height':1000})
    goto();page.set_viewport_size({'width':390,'height':844});page.get_by_label('Buka menu',exact=True).click();expect(page.locator('.sidebar')).to_be_visible();page.get_by_role('link',name='Data Buku',exact=True).click();expect(page.locator('h1')).to_have_text('Data Buku')
    passed('12 halaman, 4 lebar layar, navigasi mobile tetap berfungsi')
    goto();page.set_viewport_size({'width':1440,'height':1000});page.get_by_role('button',name='Keluar',exact=True).click();page.wait_for_load_state('networkidle');expect(page.locator('h1')).to_have_text('Masuk Admin');assert context.request.get(BASE+'/api/index.php').status==401
    login(password=PASSWORD+'X');post('logout');assert context.request.get(BASE+'/api/index.php').status==401
    passed('Logout mengakhiri session; password baru dapat login kembali')
    for i in range(9):
        goto('login.php');fill({'email':EMAIL,'password':'password-salah'});submit('Masuk')
    expect(page.get_by_role('alert')).to_contain_text('Terlalu banyak')
    passed('Pembatasan percobaan login setelah delapan kegagalan')
    assert not errors,errors
    passed('Tidak ada uncaught JavaScript error pada seluruh skenario')
    browser.close()
print(json.dumps({'passed':len(checks),'checks':checks},ensure_ascii=False,indent=2))
