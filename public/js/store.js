/* Helper tampilan. Sumber data: API PHP/MySQL, bukan localStorage. */
(() => {
'use strict';
let currentDate='';
const today=()=>currentDate||new Date().toLocaleDateString('en-CA',{timeZone:'Asia/Jakarta'});
const shift=n=>{const d=new Date(today()+'T12:00:00Z');d.setUTCDate(d.getUTCDate()+n);return d.toISOString().slice(0,10);};
const active=(s,id)=>s.loans.filter(l=>l.bookId===id&&!l.returned).length;
const available=(s,b)=>b.stock-active(s,b.id);
const status=l=>l.returned?'Dikembalikan':l.due<today()?'Terlambat':'Dipinjam';
window.LibraryStore={today,shift,active,available,status,setToday:date=>{currentDate=date;}};
})();
