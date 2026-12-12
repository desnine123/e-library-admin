/* Presentasi dan event DOM. Semua teks pengguna di-escape sebelum dirender. */
(async () => {
'use strict';
const S=window.LibraryStore, page=document.body.dataset.page, root=page==='index'||page==='layout'?'':'../';
const main=document.querySelector('main'), params=new URLSearchParams(location.search);
const esc=x=>String(x??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const url=(file)=>root+file, $=s=>document.querySelector(s), fmt=d=>d?new Date(d+'T12:00:00').toLocaleDateString('id-ID',{day:'numeric',month:'short',year:'numeric'}):'—';
const icon=name=>`<span class="material-symbols-outlined" aria-hidden="true">${name}</span>`;
let db,chart,viewRows=[],state={q:'',filter:'',status:params.get('status')||'',page:1,size:7,sort:'',start:'',end:''};
let toastTimer;
function toast(message){const el=$('#toast');el.textContent=message;el.classList.add('visible');clearTimeout(toastTimer);toastTimer=setTimeout(()=>el.classList.remove('visible'),5000);}
let saving=false;
async function commit(action,payload={}){
 if(saving)throw new Error('Penyimpanan masih diproses.');
 saving=true;document.querySelectorAll('button[type="submit"]').forEach(b=>b.disabled=true);
 try {db=await LibraryAPI.write({action,revision:db.revision,...payload});S.setToday(db.serverDate);}
 finally {saving=false;document.querySelectorAll('button[type="submit"]').forEach(b=>b.disabled=false);}
}
function heading(title,sub,action=''){return `<div class="page-heading"><div><h1>${title}</h1><p class="subtitle">${sub}</p></div>${action}</div>`;}
const btn=(label,action,primary=false)=>`<button type="button" class="button ${primary?'button-primary':''}" data-action="${action}">${label}</button>`;
const link=(label,path,primary=false)=>`<a class="button ${primary?'button-primary':''}" href="${url(path)}">${label}</a>`;
const chip=s=>`<span class="chip ${['Tersedia','Dikembalikan'].includes(s)?'chip-success':['Terlambat','Stok Habis'].includes(s)?'chip-danger':''}">${s}</span>`;
const cat=id=>db.categories.find(c=>c.id===id)?.name||'—', book=id=>db.books.find(b=>b.id===id), member=id=>db.members.find(m=>m.id===id);
function table(headers,rows){return `<div class="table-scroll" role="region" aria-label="Tabel data" tabindex="0"><table class="books-table"><thead><tr>${headers.map(h=>`<th scope="col">${h}</th>`).join('')}</tr></thead><tbody>${rows.length?rows.map(r=>`<tr>${r.map(c=>`<td>${c}</td>`).join('')}</tr>`).join(''):`<tr><td colspan="${headers.length}" class="empty">Tidak ada data yang sesuai.</td></tr>`}</tbody></table></div>`;}
function loanCells(l,action=true){return [`<a href="${url('pages/detail.php?id='+encodeURIComponent(l.id))}">${esc(l.id)}</a>`,`${esc(member(l.memberId)?.name)}<small>${esc(l.memberId)}</small>`,esc(book(l.bookId)?.title),fmt(l.borrowed),fmt(l.due),chip(S.status(l)),...(action?[l.returned?fmt(l.returned):`<button class="action" data-return="${esc(l.id)}">Kembalikan</button>`]:[])];}
const loanHeads=['ID Transaksi','Anggota','Judul Buku','Tgl. Pinjam','Jatuh Tempo','Status','Pengembalian'];
function dashboard(){
 const total=db.books.reduce((n,b)=>n+b.stock,0), outstanding=db.loans.filter(l=>!l.returned),late=outstanding.filter(l=>S.status(l)==='Terlambat');
 main.innerHTML=heading('Dashboard',`Selamat datang kembali, ${esc(db.profile.name)}. Berikut ringkasan perpustakaan Anda.`,`<span class="button">${icon('calendar_month')}${fmt(S.today())}</span>`)+
 `<section class="statistics" aria-label="Statistik perpustakaan">${[['Total Buku',total,db.books.length+' judul dalam koleksi','menu_book'],['Total Anggota',db.members.length,'Anggota perpustakaan','group'],['Sedang Dipinjam',outstanding.length,'Termasuk '+late.length+' buku terlambat','outbox'],['Terlambat',late.length,'Melewati jatuh tempo','history']].map((x,i)=>`<article class="card stat-card"><div class="stat-label">${x[0]}<span class="stat-icon ${i===3?'danger':''}">${icon(x[3])}</span></div><p class="stat-value" data-stat="${i}">${x[1]}</p><p class="stat-detail">${x[2]}</p></article>`).join('')}</section>
 <div class="dashboard-middle"><section class="card chart-card"><div class="section-heading"><div><h2>Aktivitas Peminjaman</h2><p class="subtitle" id="chart-summary"></p></div><select class="button" id="chart-period" aria-label="Periode grafik"><option value="7">7 hari terakhir</option><option value="30">30 hari terakhir</option></select></div><div class="chart-container"><canvas id="activity-chart" role="img" aria-label="Grafik jumlah peminjaman harian"></canvas></div><details><summary>Data grafik dalam tabel</summary><div id="chart-data"></div></details></section>
 <section class="card daily-card"><h2>Ringkasan Hari Ini</h2><p class="daily-date">${fmt(S.today())}</p><div class="daily-totals"><div><strong>${db.loans.filter(l=>l.borrowed===S.today()).length}</strong><span>Peminjaman</span></div><div><strong>${db.loans.filter(l=>l.returned===S.today()).length}</strong><span>Pengembalian</span></div></div><div class="notice"><strong>${late.length} buku melewati jatuh tempo</strong><p>Pantau dan proses pengembalian melalui menu transaksi.</p><a href="${url('pages/pengembalian.php?status=Terlambat')}">Lihat peminjaman →</a></div></section></div>
 <section class="card"><div class="section-heading table-heading"><div><h2>Peminjaman Terbaru</h2><p class="subtitle">Pantau transaksi dan status pengembalian buku.</p></div>${link('Lihat semua →','pages/peminjaman.php')}</div>${table(loanHeads.slice(0,6),[...db.loans].sort((a,b)=>b.borrowed.localeCompare(a.borrowed)||b.id.localeCompare(a.id)).slice(0,5).map(l=>loanCells(l,false)))}<div class="table-footer">${Math.min(5,db.loans.length)} transaksi terbaru • Data demo dapat diubah</div></section>`;
 drawChart(7);$('#chart-period').onchange=e=>drawChart(Number(e.target.value));
}
function drawChart(days){
 const dates=Array.from({length:days},(_,i)=>S.shift(i-days+1)),counts=dates.map(d=>db.loans.filter(l=>l.borrowed===d).length);
 $('#chart-summary').textContent=counts.reduce((a,b)=>a+b,0)+` peminjaman dalam ${days} hari terakhir`;
 $('#chart-data').innerHTML=table(['Tanggal','Peminjaman'],dates.map((d,i)=>[fmt(d),counts[i]]));
 if(chart)chart.destroy();
 if(!window.Chart){$('#activity-chart').replaceWith(Object.assign(document.createElement('p'),{textContent:'Grafik gagal dimuat. Data tetap tersedia pada tabel.'}));return;}
 chart=new Chart($('#activity-chart'),{type:'bar',data:{labels:dates.map(d=>new Date(d+'T12:00:00').toLocaleDateString('id-ID',{day:'numeric',month:'short'})),datasets:[{label:'Jumlah peminjaman',data:counts,backgroundColor:dates.map((_,i)=>i===days-1?'#245bc1':'#aac4f5'),borderRadius:6,maxBarThickness:44}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{precision:0},grid:{color:'#dfe6f2'}},x:{grid:{display:false}}}}});
}
const pageKind={'data-buku':'books','kategori':'categories','anggota':'members'}, names={books:'Buku',categories:'Kategori',members:'Anggota'};
function listPage(){
 const kind=pageKind[page],isBook=kind==='books',report=page.startsWith('laporan-'),bookReport=page==='laporan-buku';
 const title=kind?{books:'Data Buku',categories:'Kategori Buku',members:'Data Anggota'}[kind]:{'peminjaman':'Peminjaman','pengembalian':'Pengembalian','laporan-buku':'Laporan Buku','laporan-peminjaman':'Laporan Peminjaman'}[page];
 const action=kind?link(icon('add')+'Tambah '+names[kind],'pages/form.php?type='+kind,true):page==='peminjaman'?link(icon('add')+'Peminjaman Baru','pages/form.php?type=loans',true):report?btn(icon('print')+'Cetak Laporan','print',true):'';
 main.innerHTML=heading(title,kind?'Kelola data dan informasi perpustakaan.':report?'Rangkuman berdasarkan data dan filter yang dipilih.':'Satu transaksi untuk satu eksemplar buku.',action)+
 `<div class="collection-summary" id="collection-summary"></div><section class="card">${isBook?'<div class="tabs" aria-label="Filter status buku">'+['Semua Buku','Tersedia','Stok Habis'].map((t,i)=>`<button class="tab ${!i?'active':''}" aria-pressed="${!i}" data-status="${i?t:''}">${t}</button>`).join('')+'</div>':''}
 <div class="toolbar no-print"><label class="field search-field">${icon('search')}<input id="search" type="search" aria-label="Cari data" placeholder="Cari judul, nama, atau kode…"></label>
 ${isBook||bookReport?`<label class="field filter-field"><select id="filter" aria-label="Kategori buku"><option value="">Semua kategori</option>${db.categories.map(c=>`<option value="${esc(c.id)}">${esc(c.name)}</option>`).join('')}</select></label>`:!kind?`<label class="field filter-field"><select id="status" aria-label="Status transaksi"><option value="">Semua status</option>${['Dipinjam','Terlambat','Dikembalikan'].map(s=>`<option ${state.status===s?'selected':''}>${s}</option>`).join('')}</select></label>`:''}
 ${report&&!bookReport?'<label class="date-filter">Mulai pinjam<input id="start" type="date"></label><label class="date-filter">Akhir pinjam<input id="end" type="date"></label>':''}
 ${isBook||bookReport?'<select id="sort" class="button" aria-label="Urutan buku"><option value="">Urutan kode</option><option value="asc">Judul A–Z</option><option value="desc">Judul Z–A</option></select>':''}
 ${btn(icon('download')+'Ekspor CSV','export')}</div><p id="range-error" class="form-error" role="alert"></p><div class="print-context" id="print-context"></div><div id="table-content"></div><div id="pagination" class="table-footer pagination-footer no-print"></div></section>`;
 for(const id of ['search','filter','status','start','end','sort']){const el=$('#'+id);if(el){el.value=state[id==='search'?'q':id];el.addEventListener(id==='search'?'input':'change',e=>{state[id==='search'?'q':id]=e.target.value;state.page=1;renderTable();});}}
 document.querySelectorAll('[data-status]').forEach(b=>{b.classList.toggle('active',state.status===b.dataset.status);b.setAttribute('aria-pressed',String(state.status===b.dataset.status));b.onclick=()=>{state.status=b.dataset.status;state.page=1;document.querySelectorAll('[data-status]').forEach(x=>{x.classList.toggle('active',x===b);x.setAttribute('aria-pressed',String(x===b));});renderTable();};});
 renderTable();
}
function filtered(){
 const kind=pageKind[page],books=kind==='books'||page==='laporan-buku';
 let rows=[...(books?db.books:kind?db[kind]:db.loans)];
 const q=state.q.trim().toLocaleLowerCase('id');
 rows=rows.filter(r=>{
  let text=books?[r.id,r.title,r.author,r.publisher,cat(r.categoryId)]:kind?[r.id,r.name,r.email,r.phone]:[r.id,member(r.memberId)?.name,book(r.bookId)?.title];
  if(q&&!text.join(' ').toLocaleLowerCase('id').includes(q))return false;
  if(books){if(state.filter&&r.categoryId!==state.filter)return false;if(state.status==='Tersedia'&&S.available(db,r)<=0)return false;if(state.status==='Stok Habis'&&S.available(db,r)>0)return false;}
  if(!kind&&!books){if(state.status&&S.status(r)!==state.status)return false;if(state.start&&r.borrowed<state.start)return false;if(state.end&&r.borrowed>state.end)return false;}
  return true;
 });
 if(books&&state.sort)rows.sort((a,b)=>(state.sort==='asc'?1:-1)*a.title.localeCompare(b.title,'id'));else if(!kind&&!books)rows.sort((a,b)=>b.borrowed.localeCompare(a.borrowed)||b.id.localeCompare(a.id));
 return rows;
}
function renderTable(){
 const badRange=state.start&&state.end&&state.start>state.end;$('#range-error').textContent=badRange?'Tanggal akhir harus sama atau setelah tanggal mulai.':'';
 viewRows=badRange?[]:filtered();
 const kind=pageKind[page],books=kind==='books'||page==='laporan-buku',report=page.startsWith('laporan-');
 const pages=Math.max(1,Math.ceil(viewRows.length/state.size));state.page=Math.min(state.page,pages);
 const rows=report?viewRows:viewRows.slice((state.page-1)*state.size,state.page*state.size);
 let heads,cells;
 const actions=r=>`<div class="row-actions"><a class="action" aria-label="Edit ${esc(r.title||r.name)}" href="${url('pages/form.php?type='+kind+'&id='+encodeURIComponent(r.id))}">${icon('edit')}Edit</a><button class="action delete" aria-label="Hapus ${esc(r.title||r.name)}" data-delete="${esc(r.id)}" data-kind="${kind}">${icon('delete')}Hapus</button></div>`;
 if(books){
  heads=['Sampul','Judul Buku','Kategori','Penulis','Stok','Status',...(report?[]:['Aksi'])];
  cells=rows.map((b,i)=>[`<span class="book-cover ${['','cover-orange','cover-blue','cover-green','cover-gold','cover-gray','cover-brown'][db.books.indexOf(b)%7]}" aria-hidden="true">${esc(b.title)}</span>`,`<span class="book-title">${esc(b.title)}</span><small>${esc(b.id)} • ${b.year}</small>`,esc(cat(b.categoryId)),esc(b.author),`<strong>${S.available(db,b)}</strong><span class="muted"> / ${b.stock}</span><small>eksemplar</small>`,chip(S.available(db,b)>0?'Tersedia':'Stok Habis'),...(report?[]:[actions(b)])]);
  const total=viewRows.reduce((n,b)=>n+b.stock,0),av=viewRows.reduce((n,b)=>n+S.available(db,b),0);
  $('#collection-summary').innerHTML=`<div><strong>${viewRows.length} judul buku</strong> • ${total} eksemplar</div><span>${av} tersedia • ${total-av} dipinjam</span>`;
 }else if(kind){heads=kind==='categories'?['Kode','Nama Kategori','Jumlah Judul','Aksi']:['Kode','Nama Anggota','Email','Telepon','Aksi'];cells=rows.map(r=>kind==='categories'?[esc(r.id),esc(r.name),db.books.filter(b=>b.categoryId===r.id).length,actions(r)]:[esc(r.id),esc(r.name),esc(r.email),esc(r.phone),actions(r)]);$('#collection-summary').textContent=`${viewRows.length} data ${names[kind].toLowerCase()} sesuai filter`;
 }else{heads=loanHeads;cells=rows.map(l=>report?[...loanCells(l,false),fmt(l.returned)]:loanCells(l));$('#collection-summary').textContent=`${viewRows.length} transaksi • ${viewRows.filter(l=>!l.returned).length} belum kembali • ${viewRows.filter(l=>S.status(l)==='Terlambat').length} terlambat • ${viewRows.filter(l=>l.returned).length} dikembalikan`;}
 $('#table-content').innerHTML=table(heads,cells);
 $('#print-context').textContent=`Dicetak: ${fmt(S.today())} • Pencarian: ${state.q||'semua'} • ${books?'Kategori: '+(state.filter?cat(state.filter):'semua'):'Status: '+(state.status||'semua')} • Tanggal pinjam: ${state.start?fmt(state.start):'awal'} – ${state.end?fmt(state.end):'akhir'}`;
 $('#pagination').innerHTML=report?`<span>${viewRows.length} baris ditampilkan. Cetak dan ekspor mencakup seluruh hasil filter.</span>`:`<span>Menampilkan ${viewRows.length?(state.page-1)*state.size+1:0}–${Math.min(state.page*state.size,viewRows.length)} dari ${viewRows.length} data</span><nav class="pagination" aria-label="Halaman tabel"><select id="page-size" aria-label="Jumlah data per halaman">${[7,14,28].map(n=>`<option value="${n}" ${n===state.size?'selected':''}>${n} per halaman</option>`).join('')}</select><button data-page-step="-1" aria-label="Halaman sebelumnya" ${state.page===1?'disabled':''}>‹</button><span>Halaman ${state.page} / ${pages}</span><button data-page-step="1" aria-label="Halaman berikutnya" ${state.page===pages?'disabled':''}>›</button></nav>`;
 if($('#page-size'))$('#page-size').onchange=e=>{state.size=+e.target.value;state.page=1;renderTable();};
 document.querySelectorAll('[data-page-step]').forEach(b=>b.onclick=()=>{state.page+=+b.dataset.pageStep;renderTable();});
}
function input(name,label,value='',type='text',attrs=''){return `<label class="form-field" for="${name}"><span>${label} <span aria-hidden="true">*</span></span><input id="${name}" name="${name}" type="${type}" value="${esc(value)}" required ${attrs}></label>`;}
function select(name,label,options,value){return `<label class="form-field" for="${name}"><span>${label} *</span><select id="${name}" name="${name}" required><option value="">Pilih ${label.toLowerCase()}</option>${options.map(o=>`<option value="${esc(o.id)}" ${o.id===value?'selected':''}>${esc(o.label||o.name)}</option>`).join('')}</select></label>`;}
const listPath=kind=>({books:'data-buku',members:'anggota',categories:'kategori',loans:'peminjaman'}[kind]);
function formPage(){
 const kind=params.get('type')||'books',id=params.get('id');
 if(!['books','categories','members','loans'].includes(kind))return notFound();
 const row=id?db[kind].find(r=>r.id===id):{};if(!row||kind==='loans'&&id)return notFound();
 const label=kind==='loans'?'Peminjaman':names[kind];let fields='';
 if(kind==='books')fields=input('title','Judul buku',row.title,'text','maxlength="150"')+input('author','Penulis',row.author,'text','maxlength="150"')+select('categoryId','Kategori',db.categories,row.categoryId)+input('publisher','Penerbit',row.publisher,'text','maxlength="150"')+input('year','Tahun terbit',row.year||new Date().getFullYear(),'number',`min="1000" max="${new Date().getFullYear()+1}" step="1"`)+input('stock','Total eksemplar',row.stock??1,'number',`min="${id?S.active(db,id):0}" max="100000" step="1"`);
 if(kind==='categories')fields=input('name','Nama kategori',row.name,'text','maxlength="80"');
 if(kind==='members')fields=input('name','Nama anggota',row.name,'text','maxlength="150"')+input('email','Email',row.email,'email','maxlength="150"')+input('phone','Telepon',row.phone,'tel','maxlength="20"');
 if(kind==='loans')fields=select('memberId','Anggota',db.members.map(m=>({...m,label:m.name+' • '+m.id})))+select('bookId','Buku',db.books.filter(b=>S.available(db,b)>0).map(b=>({id:b.id,label:b.title+' • '+S.available(db,b)+' tersedia'})))+input('borrowed','Tanggal pinjam',S.today(),'date',`max="${S.today()}"`)+input('due','Jatuh tempo',S.shift(7),'date');
 main.innerHTML=heading((id?'Edit ':'Tambah ')+label,'Kolom bertanda * wajib diisi. Data disimpan setelah validasi berhasil.',link('← Kembali','pages/'+listPath(kind)+'.php'))+`<section class="card form-card"><form id="edit-form" novalidate><div class="form-grid">${fields}</div>${kind==='books'?'<p class="subtitle">Stok tersedia dihitung dari total eksemplar dikurangi peminjaman aktif.</p>':''}${kind==='loans'?'<p class="subtitle">Buku tanpa stok tersedia tidak ditampilkan. Tambahkan buku dan anggota terlebih dahulu bila pilihan kosong.</p>':''}<p id="form-error" class="form-error" role="alert" tabindex="-1"></p><div class="form-actions"><button class="button button-primary" type="submit">Simpan ${label}</button>${link('Batal','pages/'+listPath(kind)+'.php')}</div></form></section>`;
 $('#edit-form').onsubmit=async e=>{e.preventDefault();const form=e.target,err=$('#form-error');if(!form.checkValidity()){err.textContent='Lengkapi kolom wajib dan periksa format nilai.';form.reportValidity();return;}
  try{const data=Object.fromEntries(new FormData(form));await commit(kind==='loans'?'borrow':'save',{kind,id,data});location.href=url('pages/'+listPath(kind)+'.php?saved=1');}catch(e){err.textContent=e.message;err.focus();}
 };
}
function notFound(){main.innerHTML=heading('Data tidak ditemukan','Tautan tidak valid atau data sudah dihapus.',link('Ke Dashboard','index.php'));}
function detail(){const l=db.loans.find(l=>l.id===params.get('id'));if(!l)return notFound();const b=book(l.bookId),m=member(l.memberId);main.innerHTML=heading('Detail Peminjaman',esc(l.id),btn(icon('print')+'Cetak','print'))+`<section class="card form-card"><h2>${esc(b.title)}</h2><dl class="detail-grid">${[['Kode transaksi',l.id],['Anggota',m.name+' ('+m.id+')'],['Email',m.email],['Buku',b.title+' ('+b.id+')'],['Tanggal pinjam',fmt(l.borrowed)],['Jatuh tempo',fmt(l.due)],['Tanggal kembali',fmt(l.returned)],['Status',S.status(l)]].map(([k,v])=>`<dt>${k}</dt><dd>${esc(v)}</dd>`).join('')}</dl><div class="form-actions no-print">${link('Kembali','pages/peminjaman.php')}${l.returned?'':`<button class="button button-primary" data-return="${esc(l.id)}">Proses Pengembalian</button>`}</div></section>`;}
function profile(){main.innerHTML=heading('Profil Admin','Atur identitas admin yang ditampilkan pada aplikasi.')+`<section class="card form-card"><form id="profile-form"><div class="form-grid">${input('name','Nama admin',db.profile.name,'text','maxlength="150"')}${input('email','Email',db.profile.email,'email','maxlength="150"')}</div><p class="form-error" id="profile-error" role="alert"></p><div class="form-actions"><button class="button button-primary">Simpan Profil</button></div></form></section><section class="card form-card spaced"><h2>Cadangan Data</h2><p class="subtitle">Data tersimpan terpusat di database. Unduh JSON untuk salinan data koleksi dan transaksi.</p><div class="form-actions">${btn('Unduh Cadangan JSON','backup')}</div><p class="subtitle">Cadangan JSON tidak berisi password. Gunakan ekspor SQL dari hosting untuk cadangan database lengkap.</p></section>`;$('#profile-form').onsubmit=async e=>{e.preventDefault();try{const data=Object.fromEntries(new FormData(e.target));await commit('profile',{data});updateProfile();toast('Profil berhasil disimpan.');}catch(e){$('#profile-error').textContent=e.message;}};}
function passwordForm(){
 const card=document.createElement('section');card.className='card form-card spaced';
 card.innerHTML=`<h2>Ubah Password</h2><p class="subtitle">Gunakan 12–72 karakter. Sesi login lain akan berakhir setelah perubahan.</p><form id="password-form"><div class="form-grid">${input('currentPassword','Password saat ini','','password','autocomplete="current-password" maxlength="72"')}${input('newPassword','Password baru','','password','autocomplete="new-password" minlength="12" maxlength="72"')}${input('confirmPassword','Konfirmasi password baru','','password','autocomplete="new-password" minlength="12" maxlength="72"')}</div><p id="password-error" class="form-error" role="alert"></p><button class="button button-primary" type="submit">Simpan Password</button></form>`;
 main.append(card);
 $('#password-form').onsubmit=async e=>{e.preventDefault();try{await commit('password',{data:Object.fromEntries(new FormData(e.target))});e.target.reset();$('#password-error').textContent='';toast('Password berhasil diubah.');}catch(err){$('#password-error').textContent=err.message;}};
}
function updateProfile(){const p=$('.profile-info strong');if(p)p.textContent=db.profile.name;$('.avatar').textContent=db.profile.name.split(/\s+/).slice(0,2).map(s=>s[0]).join('').toUpperCase();}
function dialog(title,body,submitLabel,onSubmit){
 const d=$('#confirm-dialog');d.innerHTML=`<form id="dialog-form"><h2 id="dialog-title">${esc(title)}</h2><div class="dialog-body">${body}</div><p class="form-error" id="dialog-error" role="alert"></p><div class="form-actions"><button type="button" class="button" id="cancel-dialog">Batal</button><button class="button button-primary" type="submit">${submitLabel}</button></div></form>`;
 d.showModal();$('#cancel-dialog').onclick=()=>d.close();$('#dialog-form').onsubmit=async e=>{e.preventDefault();try{await onSubmit(Object.fromEntries(new FormData(e.target)));d.close();render();toast('Perubahan berhasil disimpan.');}catch(e){$('#dialog-error').textContent=e.message;}};
}
function download(name,text,type){const a=document.createElement('a'),u=URL.createObjectURL(new Blob([text],{type}));a.href=u;a.download=name;a.click();setTimeout(()=>URL.revokeObjectURL(u),1000);}
function exportCSV(){
 const kind=pageKind[page],books=kind==='books'||page==='laporan-buku';let headers,rows;
 if(books){headers=['Kode','Judul','Kategori','Penulis','Penerbit','Tahun','Total','Tersedia'];rows=viewRows.map(b=>[b.id,b.title,cat(b.categoryId),b.author,b.publisher,b.year,b.stock,S.available(db,b)]);}
 else if(kind==='categories'){headers=['Kode','Kategori'];rows=viewRows.map(c=>[c.id,c.name]);}
 else if(kind==='members'){headers=['Kode','Nama','Email','Telepon'];rows=viewRows.map(m=>[m.id,m.name,m.email,m.phone]);}
 else {headers=['Transaksi','Anggota','Buku','Tanggal Pinjam','Jatuh Tempo','Tanggal Kembali','Status'];rows=viewRows.map(l=>[l.id,member(l.memberId)?.name,book(l.bookId)?.title,l.borrowed,l.due,l.returned||'',S.status(l)]);}
 const cell=v=>{let x=String(v??'');if(/^[\s]*[=+\-@]/.test(x))x="'"+x;return '"'+x.replace(/"/g,'""')+'"';};
 download(`E-Library-${page}-${S.today()}.csv`,'\ufeff'+[headers,...rows].map(r=>r.map(cell).join(',')).join('\r\n'),'text/csv;charset=utf-8');toast(`${rows.length} baris diekspor sesuai filter.`);
}
function render(){if(chart){chart.destroy();chart=null;}if(page==='index')dashboard();else if(pageKind[page]||['peminjaman','pengembalian','laporan-buku','laporan-peminjaman'].includes(page))listPage();else if(page==='form')formPage();else if(page==='detail')detail();else if(page==='profil'){profile();passwordForm();}}
// Event delegation membuat tombol dalam tabel tetap aktif setelah pencarian/paginasi.
document.addEventListener('click',async e=>{
 const del=e.target.closest('[data-delete]'),ret=e.target.closest('[data-return]'),action=e.target.closest('[data-action]');
 if(del){const kind=del.dataset.kind,id=del.dataset.delete,r=db[kind].find(x=>x.id===id);dialog('Hapus '+names[kind],`<p>Hapus <strong>${esc(r.title||r.name)}</strong>? Tindakan ini tidak dapat dibatalkan.</p>`,'Hapus',()=>commit('delete',{kind,id}));}
 if(ret){const l=db.loans.find(l=>l.id===ret.dataset.return);dialog('Pengembalian Buku',`<p>${esc(book(l.bookId)?.title)} • ${esc(member(l.memberId)?.name)}</p>${input('returned','Tanggal kembali',S.today(),'date',`min="${l.borrowed}" max="${S.today()}"`)}`,'Konfirmasi Pengembalian',data=>commit('return',{id:l.id,returned:data.returned}));}
 if(action){if(action.dataset.action==='logout'){try{await LibraryAPI.write({action:'logout'});location.href=url('login.php');}catch(e){toast(e.message);}return;}if(action.dataset.action==='print')window.print();if(action.dataset.action==='export')exportCSV();if(action.dataset.action==='backup'){try{download('E-Library-backup-'+S.today()+'.json',JSON.stringify(await LibraryAPI.read(),null,2),'application/json');}catch(e){toast('Cadangan gagal: '+e.message);}}}
});
$('.menu-toggle').onclick=()=>{const open=document.body.classList.toggle('menu-open');$('.menu-toggle').setAttribute('aria-expanded',String(open));$('.menu-toggle').setAttribute('aria-label',open?'Tutup menu':'Buka menu');};
document.addEventListener('keydown',e=>{if(e.key==='Escape'){document.body.classList.remove('menu-open');$('.menu-toggle').setAttribute('aria-expanded','false');}});
$('.notification').onclick=()=>{location.href=url('pages/pengembalian.php?status=Terlambat');};
try{db=await LibraryAPI.read();S.setToday(db.serverDate);updateProfile();render();if(params.has('saved'))toast('Data berhasil disimpan ke database.');}
catch(e){main.innerHTML=heading('Data belum dapat dimuat','Periksa koneksi ke server, kemudian muat ulang halaman.')+`<section class="card form-card"><p class="form-error" role="alert">${esc(e.message)}</p><a class="button" href="${esc(location.pathname+location.search)}">Muat ulang</a></section>`;}
})();
