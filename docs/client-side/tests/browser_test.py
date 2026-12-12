"""Server statis sementara dibuat otomatis, atau gunakan BASE_URL untuk server sendiri.
Dependensi pengujian: pip install playwright; playwright install chromium.
CHROMIUM_PATH opsional untuk browser yang sudah terpasang.
"""
import os, json, pathlib, threading, functools
from http.server import ThreadingHTTPServer, SimpleHTTPRequestHandler
from playwright.sync_api import sync_playwright, expect
BASE=os.environ.get('BASE_URL')
if not BASE:
    class QuietHandler(SimpleHTTPRequestHandler):
        def log_message(self,*args):pass
    handler=functools.partial(QuietHandler,directory=str(pathlib.Path(__file__).resolve().parents[1]))
    server=ThreadingHTTPServer(('127.0.0.1',0),handler)
    threading.Thread(target=server.serve_forever,daemon=True).start()
    BASE=f'http://127.0.0.1:{server.server_port}'
results=[]
def passed(name):
    results.append(name)
    print('PASS',name,flush=True)
with sync_playwright() as p:
    opts={'headless':True,'args':['--no-sandbox']}
    if os.environ.get('CHROMIUM_PATH'):opts['executable_path']=os.environ['CHROMIUM_PATH']
    browser=p.chromium.launch(**opts)
    context=browser.new_context(viewport={'width':1440,'height':1000},accept_downloads=True)
    page=context.new_page();errors=[];bad=[]
    page.on('pageerror',lambda e:errors.append(str(e)))
    page.on('response',lambda r:bad.append(r.url) if r.status>=400 else None)
    def goto(path=''):
        page.goto(BASE+'/'+path);page.wait_for_load_state('networkidle')
    def fill(values):
        for key,value in values.items():
            el=page.locator('[name="'+key+'"]')
            if el.evaluate('(el)=>el.tagName')=='SELECT':el.select_option(value)
            else:el.fill(str(value))
    def submit(label):
        page.get_by_role('button',name=label,exact=True).click()
        page.wait_for_load_state('networkidle')
    goto()
    assert page.locator('.stat-value').all_text_contents()==['106','5','4','1']
    assert page.evaluate('Chart.getChart(document.querySelector("canvas")).data.datasets[0].data.reduce((a,b)=>a+b,0)')==4
    page.get_by_label('Periode grafik').select_option('30')
    assert page.evaluate('Chart.getChart(document.querySelector("canvas")).data.labels.length')==30
    passed('Dashboard: statistik dan Chart.js 7/30 hari sesuai data')
    goto('pages/data-buku.html')
    assert page.locator('tbody tr').count()==7
    page.get_by_label('Halaman berikutnya').click();assert page.locator('tbody tr').count()==2
    page.get_by_label('Cari data').fill('Laskar');assert page.locator('tbody tr').count()==1
    expect(page.locator('tbody')).to_contain_text('Laskar Pelangi')
    page.get_by_label('Cari data').fill('')
    page.get_by_label('Kategori buku').select_option('KT-004');assert page.locator('tbody tr').count()==2
    page.get_by_label('Kategori buku').select_option('')
    page.get_by_role('button',name='Stok Habis',exact=True).click();expect(page.locator('tbody')).to_contain_text('Laut Bercerita')
    assert page.locator('tbody tr').count()==1
    page.get_by_role('button',name='Semua Buku',exact=True).click()
    page.get_by_label('Urutan buku').select_option('asc');expect(page.locator('tbody tr').first).to_contain_text('Atomic Habits')
    passed('Pencarian, filter kategori/status, pagination, pengurutan')
    goto('pages/form.html?type=categories');fill({'name':'Kategori Uji'});submit('Simpan Kategori')
    expect(page.locator('tbody')).to_contain_text('Kategori Uji')
    page.get_by_label('Edit Kategori Uji',exact=True).click();fill({'name':'Kategori Revisi'});submit('Simpan Kategori')
    catid=page.evaluate('JSON.parse(localStorage.getItem(LibraryStore.KEY)).categories.at(-1).id')
    goto('pages/form.html?type=members');fill({'name':'Anggota Uji','email':'uji@example.com','phone':'08123456789'});submit('Simpan Anggota')
    page.get_by_label('Edit Anggota Uji',exact=True).click();fill({'name':'Anggota Revisi'});submit('Simpan Anggota')
    mid=page.evaluate('JSON.parse(localStorage.getItem(LibraryStore.KEY)).members.at(-1).id')
    goto('pages/form.html?type=books');submit('Simpan Buku');expect(page.locator('#form-error')).to_be_visible()
    fill({'title':'Buku Uji','author':'Penulis','publisher':'Penerbit','categoryId':catid,'year':2026,'stock':2});submit('Simpan Buku')
    page.get_by_label('Cari data').fill('Buku Uji');page.get_by_label('Edit Buku Uji',exact=True).click();fill({'title':'Buku Revisi'});submit('Simpan Buku')
    bid=page.evaluate('JSON.parse(localStorage.getItem(LibraryStore.KEY)).books.at(-1).id')
    page.reload();page.get_by_label('Cari data').fill('Buku Revisi');expect(page.locator('tbody')).to_contain_text('Buku Revisi')
    passed('Tambah/edit tiga master, validasi wajib, persistence setelah refresh')
    goto('pages/form.html?type=loans');fill({'memberId':mid,'bookId':bid});submit('Simpan Peminjaman')
    lid=page.evaluate('JSON.parse(localStorage.getItem(LibraryStore.KEY)).loans.at(-1).id')
    assert page.evaluate('(id)=>{let d=LibraryStore.read(localStorage);return LibraryStore.available(d,d.books.find(b=>b.id===id))}',bid)==1
    goto('pages/form.html?type=loans');fill({'memberId':mid,'bookId':bid});submit('Simpan Peminjaman');expect(page.locator('#form-error')).to_contain_text('sama')
    goto('pages/data-buku.html');page.get_by_label('Cari data').fill('Buku Revisi');page.get_by_label('Hapus Buku Revisi',exact=True).click();submit('Hapus');expect(page.locator('#dialog-error')).to_contain_text('riwayat');page.get_by_role('button',name='Batal',exact=True).click()
    goto('pages/detail.html?id='+lid);page.get_by_role('button',name='Proses Pengembalian').click();submit('Konfirmasi Pengembalian');expect(page.locator('dd').last).to_have_text('Dikembalikan')
    assert page.evaluate('(id)=>{let d=LibraryStore.read(localStorage);return LibraryStore.available(d,d.books.find(b=>b.id===id))}',bid)==2
    assert page.get_by_role('button',name='Proses Pengembalian').count()==0
    passed('Pinjam/kembali, stok otomatis, pinjaman ganda dan hapus riwayat dilindungi')
    goto('pages/kategori.html');page.get_by_label('Hapus Kategori Revisi',exact=True).click();submit('Hapus');expect(page.locator('#dialog-error')).to_contain_text('masih dipakai');page.get_by_role('button',name='Batal',exact=True).click()
    goto('pages/form.html?type=books');fill({'title':'Hapus Saya','author':'Penulis','publisher':'Penerbit','categoryId':catid,'year':2026,'stock':1});submit('Simpan Buku');page.get_by_label('Cari data').fill('Hapus Saya');page.get_by_label('Hapus Hapus Saya',exact=True).click();page.get_by_role('button',name='Batal',exact=True).click();expect(page.locator('tbody')).to_contain_text('Hapus Saya');page.get_by_label('Hapus Hapus Saya',exact=True).click();submit('Hapus');expect(page.locator('tbody')).to_contain_text('Tidak ada data')
    for kind,label,values in [('categories','Kategori',{'name':'Hapus Kategori'}),('members','Anggota',{'name':'Hapus Anggota','email':'hapus@example.com','phone':'08123456789'})]:
        goto('pages/form.html?type='+kind);fill(values);submit('Simpan '+label);page.get_by_label('Hapus '+values['name'],exact=True).click();submit('Hapus');expect(page.locator('tbody')).not_to_contain_text(values['name'])
    passed('Hapus master tanpa relasi, pembatalan dialog, proteksi kategori')
    goto('pages/laporan-peminjaman.html');page.get_by_label('Status transaksi').select_option('Dikembalikan');assert page.locator('tbody tr').count()==2
    today=page.evaluate('LibraryStore.today()');page.locator('#start').fill(today);page.locator('#end').fill(today);assert page.locator('tbody tr').count()==1
    with page.expect_download() as dl:page.get_by_role('button',name='Ekspor CSV').click()
    text=pathlib.Path(dl.value.path()).read_text(encoding='utf-8-sig');assert 'Buku Revisi' in text and 'Laskar Pelangi' not in text
    page.evaluate('window.print=()=>{window.printCalled=true}');page.get_by_role('button',name='Cetak Laporan').click();assert page.evaluate('window.printCalled')
    page.emulate_media(media='print');assert not page.locator('.sidebar').is_visible();assert page.locator('#print-context').is_visible();page.pdf(path='/tmp/elibrary-report-test.pdf',prefer_css_page_size=True);page.emulate_media(media='screen')
    page.locator('#start').fill('2099-01-01');expect(page.locator('#range-error')).to_contain_text('Tanggal akhir')
    goto('pages/laporan-buku.html');assert page.locator('tbody tr').count()==10
    passed('Laporan tanggal/status, ekspor hasil filter, tombol cetak dan rendering PDF')
    goto('pages/profil.html');fill({'name':'Admin Uji','email':'adminuji@example.com'});submit('Simpan Profil');page.reload();expect(page.locator('.profile-info strong')).to_have_text('Admin Uji')
    with page.expect_download() as dl:page.get_by_role('button',name='Unduh Cadangan JSON').click()
    assert json.loads(pathlib.Path(dl.value.path()).read_text())['profile']['name']=='Admin Uji'
    passed('Profil dan cadangan JSON')
    # Safe rendering of user-entered HTML.
    goto('pages/form.html?type=categories');fill({'name':'<img src=x onerror=alert(1)>'});submit('Simpan Kategori');assert page.locator('tbody img').count()==0;expect(page.locator('tbody')).to_contain_text('<img src=x onerror=alert(1)>')
    passed('Input HTML ditampilkan sebagai teks, tidak dieksekusi')
    other=context.new_page();other.goto(BASE+'/pages/form.html?type=categories');other.locator('[name="name"]').fill('Tab lain');other.get_by_role('button',name='Simpan Kategori').click();expect(page.locator('#storage-notice')).to_contain_text('tab lain');other.close()
    passed('Notifikasi perubahan antar-tab')
    for path in ['index.html','layout.html','pages/data-buku.html','pages/kategori.html','pages/anggota.html','pages/peminjaman.html','pages/pengembalian.html','pages/laporan-peminjaman.html','pages/laporan-buku.html','pages/profil.html','pages/form.html?type=books','pages/detail.html?id=PNJ-0001']:
        goto(path);assert page.locator('h1').count()==1
        for width in [1440,768,390,320]:
            page.set_viewport_size({'width':width,'height':900})
            assert page.evaluate('document.documentElement.scrollWidth<=innerWidth'),(path,width)
        page.set_viewport_size({'width':1440,'height':1000})
    goto();page.set_viewport_size({'width':390,'height':844});assert not page.locator('.sidebar').is_visible();page.get_by_label('Buka menu',exact=True).click();expect(page.locator('.sidebar')).to_be_visible();page.get_by_role('link',name='Data Buku',exact=True).click();expect(page.locator('h1')).to_have_text('Data Buku')
    passed('12 halaman, 4 lebar layar, menu ponsel dan navigasi')
    # A clean context intercepts every request outside the local origin.
    offline=browser.new_context();offline.route('**/*',lambda route:route.continue_() if route.request.url.startswith(BASE) else route.abort());op=offline.new_page();op.goto(BASE);op.wait_for_load_state('networkidle');assert op.evaluate('!!Chart.getChart(document.querySelector("canvas"))');assert op.evaluate('document.fonts.check("20px Inter")');offline.close()
    passed('Chart dan font lokal tanpa permintaan CDN')
    # A corrupt state must remain byte-for-byte unchanged.
    page.evaluate('localStorage.setItem(LibraryStore.KEY,"{broken")');page.reload();expect(page.locator('h1')).to_have_text('Data belum dapat dimuat');assert page.evaluate('localStorage.getItem(LibraryStore.KEY)')=='{broken'
    passed('Data rusak tidak ditimpa; pesan pemulihan tampil')
    assert not errors,errors
    assert not bad,bad
    passed('Tidak ada uncaught JavaScript error atau HTTP 4xx/5xx')
    browser.close()
print(json.dumps({'passed':len(results),'checks':results},ensure_ascii=False,indent=2))
