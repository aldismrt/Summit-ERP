// ─── Confirm Delete ──────────────────────────────────
function confirmDelete(name) {
  return confirm(`Hapus "${name}"?\n\nTindakan ini tidak dapat dibatalkan.`);
}
// ─── Format Rupiah ────────────────────────────────────
function formatRp(n) {
  return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
}
// ─── Auto-dismiss alerts ─────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.alert').forEach(el => {
    setTimeout(() => { el.style.transition='opacity .4s'; el.style.opacity='0'; setTimeout(()=>el.remove(),400); }, 4000);
  });
  // Pay method button toggle styles
  document.querySelectorAll('.pay-method-radio')?.forEach(r => {
    if (r.checked) r.closest('label')?.querySelector('.pay-method-btn')?.classList.add('active');
    r.addEventListener('change', () => {
      document.querySelectorAll('.pay-method-btn').forEach(b => b.classList.remove('active'));
      r.closest('label')?.querySelector('.pay-method-btn')?.classList.add('active');
    });
  });
});
