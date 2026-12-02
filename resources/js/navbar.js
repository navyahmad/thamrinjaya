// Navbar: beri kelas is-scrolled saat halaman digulir agar pil mengecil dan lebih tegas.
const header = document.querySelector('.cms-header');
if (header) {
    const update = () => header.classList.toggle('is-scrolled', scrollY > 12);
    addEventListener('scroll', update, { passive: true });
    update();
}
