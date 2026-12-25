// Skrip halaman pembeli.
// Isi: (1) hitung ongkir dan total di form pesanan
//      (2) tombol keranjang (tambah, kurang, hapus) tanpa pindah halaman


// ---------- 1. Form pesanan: ongkir dan total ----------

function formatRupiah(angka) {
    return 'Rp' + angka.toLocaleString('id-ID');
}

// Dipanggil setiap kali pilihan "Ambil di warung" / "Diantar" berubah
function ubahMode() {
    var form = document.getElementById('formPesan');
    if (form == null) {
        return;   // bukan halaman keranjang
    }

    var antar = form.querySelector('input[name=mode]:checked').value == 'antar';

    var ongkir = 0;
    if (antar) {
        ongkir = Number(form.dataset.ongkir);
    }
    var total = Number(form.dataset.subtotal) + ongkir;

    // Ambil di warung: tampilkan jam ambil. Diantar: tampilkan alamat.
    document.getElementById('bAmbil').classList.toggle('hidden', antar);
    document.getElementById('bAntar').classList.toggle('hidden', !antar);

    document.getElementById('ongkir').textContent = formatRupiah(ongkir);
    document.getElementById('total').textContent = formatRupiah(total);
}

document.addEventListener('change', function (e) {
    if (e.target.name == 'mode') {
        ubahMode();
    }
});

ubahMode();


// ---------- 2. Tombol keranjang tanpa pindah halaman ----------

var sedangProses = false;

// Simpan isian form pesanan supaya tidak hilang waktu halaman diperbarui
function simpanIsian() {
    var isian = [];
    var kolom = document.querySelectorAll('#formPesan input, #formPesan textarea, #catatan');

    kolom.forEach(function (el) {
        if (el.type == 'hidden') {
            return;
        }
        isian.push({ name: el.name, value: el.value, checked: el.checked, type: el.type });
    });

    return isian;
}

// Kembalikan isian form yang tadi disimpan
function kembalikanIsian(isian) {
    isian.forEach(function (d) {
        if (d.type == 'radio') {
            var radio = document.querySelector('[name="' + d.name + '"][value="' + d.value + '"]');
            if (radio) {
                radio.checked = d.checked;
            }
        } else {
            var kolom = document.querySelector('[name="' + d.name + '"]');
            if (kolom) {
                kolom.value = d.value;
            }
        }
    });
}

document.addEventListener('submit', function (e) {
    var form = e.target;

    // Hanya form keranjang (tambah, kurang, hapus). Form lain berjalan seperti biasa.
    var alamat = new URL(form.action).pathname;
    if (!alamat.includes('/keranjang/')) {
        return;
    }

    e.preventDefault();

    if (sedangProses) {
        return;
    }
    sedangProses = true;

    var isian = simpanIsian();        // simpan isian form pesanan
    var posisi = window.scrollY;      // simpan posisi scroll

    // Kirim form lewat fetch, lalu ganti isi halaman dengan hasil terbaru dari server
    fetch(form.action, { method: 'POST', body: new FormData(form) })
        .then(function (respon) {
            if (!respon.ok) {
                throw new Error('gagal');
            }
            return respon.text();
        })
        .then(function (html) {
            var halamanBaru = new DOMParser().parseFromString(html, 'text/html');

            document.querySelector('main').innerHTML = halamanBaru.querySelector('main').innerHTML;
            document.querySelector('nav').innerHTML = halamanBaru.querySelector('nav').innerHTML;

            kembalikanIsian(isian);
            window.scrollTo({ top: posisi, behavior: 'instant' });
            ubahMode();

            sedangProses = false;
        })
        .catch(function () {
            // Cadangan: kalau fetch gagal, kirim form dengan cara biasa
            sedangProses = false;
            form.submit();
        });
});
