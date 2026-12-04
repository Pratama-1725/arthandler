</main>
</div>
<script>
// Tabel dibungkus wadah geser sendiri supaya di HP hanya tabel yang digeser,
// sedangkan judul panel, form cari, dan tombol tetap di tempat.
document.querySelectorAll('.panel table').forEach(function (t) {
  if (t.closest('.inv-head') || t.parentElement.classList.contains('tabel-geser')) return;
  var w = document.createElement('div');
  w.className = 'tabel-geser';
  var kolom = t.querySelectorAll('thead th').length || (t.rows[0] ? t.rows[0].cells.length : 0);
  if (kolom <= 4) w.classList.add('kecil');
  t.parentNode.insertBefore(w, t);
  w.appendChild(t);
});
function tandaiGeser() {
  document.querySelectorAll('.tabel-geser').forEach(function (w) {
    w.classList.toggle('bisa-geser', w.scrollWidth > w.clientWidth + 2);
  });
}
tandaiGeser();
window.addEventListener('resize', tandaiGeser);

// Ikon ⓘ di samping judul halaman: klik untuk membuka atau menutup bubble info menu.
(function () {
  var bubble = document.getElementById('info-bubble'), h1 = document.querySelector('.main h1');
  if (!bubble || !h1) return;
  var wrap = document.createElement('span'), btn = document.createElement('button');
  wrap.className = 'info-wrap no-print';
  btn.type = 'button';
  btn.className = 'info-btn';
  btn.textContent = 'i';
  btn.title = 'Informasi menu';
  btn.setAttribute('aria-label', 'Informasi menu');
  btn.setAttribute('aria-expanded', 'false');
  btn.setAttribute('aria-controls', 'info-bubble');
  wrap.appendChild(btn);
  wrap.appendChild(bubble);
  h1.appendChild(wrap);
  function atur(buka) {
    bubble.hidden = !buka;
    btn.setAttribute('aria-expanded', buka ? 'true' : 'false');
    if (!buka) return;
    // Bila bubble terpotong di kanan layar, geser ke kiri; panah tetap menunjuk ikon.
    bubble.style.left = '';
    bubble.style.removeProperty('--panah');
    var geser = bubble.getBoundingClientRect().right - (window.innerWidth - 12);
    if (geser > 0) {
      bubble.style.left = (bubble.offsetLeft - geser) + 'px';
      bubble.style.setProperty('--panah', (14 + geser) + 'px');
    }
  }
  btn.addEventListener('click', function (ev) { ev.stopPropagation(); atur(bubble.hidden); });
  document.addEventListener('click', function (ev) { if (!bubble.hidden && !bubble.contains(ev.target)) atur(false); });
  document.addEventListener('keydown', function (ev) { if (ev.key === 'Escape' && !bubble.hidden) { atur(false); btn.focus(); } });
})();
</script>
</body>
</html>
