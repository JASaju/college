<div class="modal fade lightbox" id="lightbox" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="বন্ধ করুন"></button>
            <img id="lbImg" src="" alt="">
            <div class="lb-cap" id="lbCap"></div>
        </div>
    </div>
</div>
@push('scripts')
<script nonce="{{ $cspNonce }}">
(() => {
    const m = document.getElementById('lightbox'); if (!m) return;
    const modal = new bootstrap.Modal(m), img = document.getElementById('lbImg'), cap = document.getElementById('lbCap');
    document.querySelectorAll('[data-lb]').forEach(b => b.addEventListener('click', () => {
        img.src = b.dataset.lb; img.alt = b.dataset.cap || ''; cap.textContent = b.dataset.cap || ''; modal.show();
    }));
    m.addEventListener('hidden.bs.modal', () => { img.src = ''; });
})();
</script>
@endpush
