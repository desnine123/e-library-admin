/* Client HTTP: data utama disimpan oleh server, bukan browser. */
(() => {
'use strict';
const endpoint=new URL('../api/index.php',document.currentScript.src);
const loginURL=new URL('../login.php',document.currentScript.src);
let token='';
async function request(payload) {
    let response;
    try {
        response=await fetch(endpoint,{method:payload?'POST':'GET',credentials:'same-origin',cache:'no-store',headers:payload?{'Content-Type':'application/json','X-CSRF-Token':token}:{},...(payload?{body:JSON.stringify(payload)}:{})});
    }catch(e){throw new Error(payload?'Koneksi terputus. Status penyimpanan belum dapat dipastikan; muat ulang dan periksa data sebelum mencoba lagi.':'Tidak dapat terhubung ke server. Periksa koneksi, lalu muat ulang halaman.');}
    if(response.status===401){location.assign(loginURL);throw new Error('Sesi berakhir. Silakan login kembali.');}
    let result;
    try{result=await response.json();}catch(e){throw new Error('Respons server tidak valid. Muat ulang dan periksa konfigurasi PHP sebelum mencoba lagi.');}
    if(!response.ok)throw new Error(result.error||'Permintaan gagal. Muat ulang halaman.');
    if(result.csrf)token=result.csrf;
    return result.data||result;
}
window.LibraryAPI={read:()=>request(),write:request};
})();
