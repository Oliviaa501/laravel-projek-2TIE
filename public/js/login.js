// Halaman login penjual: lihat/sembunyikan kata sandi, dan cegah tombol Masuk ditekan dua kali
const sandi = document.getElementById('password');
const lihat = document.getElementById('lihat');
const masuk = document.getElementById('masuk');

lihat.addEventListener('click', () => {
    const tampil = sandi.type === 'password';
    sandi.type = tampil ? 'text' : 'password';
    lihat.textContent = tampil ? 'Sembunyikan' : 'Lihat';
});

sandi.form.addEventListener('submit', () => {
    masuk.disabled = true;
    masuk.textContent = 'Memproses...';
});

// Tombol kembali ke normal bila halaman dibuka lagi lewat tombol Back browser
addEventListener('pageshow', () => {
    masuk.disabled = false;
    masuk.textContent = 'Masuk';
});
