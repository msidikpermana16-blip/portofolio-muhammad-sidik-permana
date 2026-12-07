// ===== Filter galeri =====
const tombol = document.querySelectorAll('.filter-btn');
const items  = Array.from(document.querySelectorAll('.galeri-item'));

tombol.forEach(function (btn) {
    btn.addEventListener('click', function () {
        tombol.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');

        const filter = btn.dataset.filter;
        items.forEach(function (item) {
            const sembunyi = filter !== 'semua' && item.dataset.kategori !== filter;
            item.classList.toggle('hide', sembunyi);
        });
    });
});

// ===== Lightbox =====
const lightbox = document.getElementById('lightbox');
const lbImg    = document.getElementById('lb-img');
const lbCap    = document.getElementById('lb-cap');
let daftar = [];
let index  = 0;

function fotoTampil() {
    return items.filter(function (i) {
        return !i.classList.contains('hide') && i.querySelector('img');
    });
}

function tampilkan() {
    const item = daftar[index];
    lbImg.src = item.querySelector('img').src;
    lbCap.textContent = item.dataset.judul + ' — ' + item.dataset.ket;
}

function buka(item) {
    daftar = fotoTampil();
    index  = daftar.indexOf(item);
    tampilkan();
    lightbox.classList.add('aktif');
}

function tutup() { lightbox.classList.remove('aktif'); }
function berikut() { index = (index + 1) % daftar.length; tampilkan(); }
function sebelum() { index = (index - 1 + daftar.length) % daftar.length; tampilkan(); }

items.forEach(function (item) {
    if (item.querySelector('img')) {
        item.addEventListener('click', function () { buka(item); });
    }
});

document.querySelector('.lb-tutup').addEventListener('click', tutup);
document.querySelector('.lb-next').addEventListener('click', berikut);
document.querySelector('.lb-prev').addEventListener('click', sebelum);

lightbox.addEventListener('click', function (e) {
    if (e.target === lightbox) tutup();
});

document.addEventListener('keydown', function (e) {
    if (!lightbox.classList.contains('aktif')) return;
    if (e.key === 'Escape') tutup();
    if (e.key === 'ArrowRight') berikut();
    if (e.key === 'ArrowLeft') sebelum();
});

// ===== Menu navbar (3 garis) untuk HP =====
const menuToggle = document.getElementById('menuToggle');
const menu       = document.getElementById('menu');

function tutupMenu() {
    menu.classList.remove('buka');
    menuToggle.classList.remove('aktif');
    menuToggle.setAttribute('aria-expanded', 'false');
}

menuToggle.addEventListener('click', function () {
    const terbuka = menu.classList.toggle('buka');
    menuToggle.classList.toggle('aktif', terbuka);
    menuToggle.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
});

// Tutup menu otomatis setelah salah satu link diklik
menu.querySelectorAll('a').forEach(function (link) {
    link.addEventListener('click', tutupMenu);
});

// Tutup menu jika layar diperbesar kembali ke ukuran desktop
window.addEventListener('resize', function () {
    if (window.innerWidth > 768) tutupMenu();
});

// ===== Lagu favorit (klik lencana berputar) =====
const lencana = document.getElementById('lencana');
const lagu    = document.getElementById('lagu');

if (lencana && lagu) {
    const ikonLagu = lencana.querySelector('.lencana-ikon i');

    lencana.addEventListener('click', function () {
        if (lagu.paused) {
            lagu.play().catch(function () { /* diblokir browser / file tidak ditemukan */ });
        } else {
            lagu.pause();
        }
    });

    lagu.addEventListener('play', function () {
        lencana.classList.add('main');
        ikonLagu.className = 'fa-solid fa-pause';
    });

    lagu.addEventListener('pause', function () {
        lencana.classList.remove('main');
        ikonLagu.className = 'fa-solid fa-play';
    });
}