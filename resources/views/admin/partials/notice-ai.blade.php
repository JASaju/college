{{-- AI notice assistant: POST admin/notices/generate (Laravel AI SDK structured output) --}}
<div class="card shadow-sm border-success"><div class="card-body">
    <h2 class="h5"><i class="bi bi-stars text-success"></i> AI নোটিশ সহকারী</h2>
    <p class="small text-muted">সংক্ষেপে মূল তথ্য লিখুন (যেমন: "আগামী রবিবার একাদশ শ্রেণির ভর্তি ফরম বিতরণ শুরু, সকাল ১০টা থেকে অফিস কক্ষে")। AI বাংলা ও ইংরেজি খসড়া দেবে, আপনি যাচাই করে নেবেন।</p>
    <textarea id="ai-notes" class="form-control mb-2" rows="3" maxlength="1000"></textarea>
    <button type="button" id="ai-go" class="btn btn-success btn-sm"><i class="bi bi-magic"></i> খসড়া তৈরি করুন</button>
    <div id="ai-err" class="text-danger small mt-2"></div>

    <div id="ai-out" class="mt-3 d-none">
        <div class="border rounded p-2 mb-2">
            <div class="small text-muted">বাংলা</div>
            <div id="o-title-bn" class="fw-bold"></div>
            <div id="o-body-bn" class="small" style="white-space:pre-line"></div>
            <button type="button" class="btn btn-outline-primary btn-sm mt-2" data-use="bn">ফর্মে বসান</button>
        </div>
        <div class="border rounded p-2">
            <div class="small text-muted">English</div>
            <div id="o-title-en" class="fw-bold"></div>
            <div id="o-body-en" class="small" style="white-space:pre-line"></div>
            <button type="button" class="btn btn-outline-primary btn-sm mt-2" data-use="en">Use in form</button>
        </div>
    </div>
</div></div>

@push('scripts')
<script nonce="{{ $cspNonce }}">
(() => {
    const $ = id => document.getElementById(id);
    let out = {};
    $('ai-go').onclick = async function () {
        const notes = $('ai-notes').value.trim();
        $('ai-err').textContent = '';
        if (notes.length < 5) { $('ai-err').textContent = 'অন্তত কয়েকটি শব্দ লিখুন।'; return; }
        this.disabled = true; this.textContent = 'তৈরি হচ্ছে...';
        try {
            const r = await fetch(@json(route('admin.notices.generate')), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json',
                           'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                body: JSON.stringify({ notes }),
            });
            const j = await r.json();
            if (!r.ok) throw new Error(j.error || j.message || 'ব্যর্থ');
            out = j;
            for (const k of ['title-bn', 'body-bn', 'title-en', 'body-en']) $('o-' + k).textContent = j[k.replace('-', '_')];
            $('ai-out').classList.remove('d-none');
        } catch (e) { $('ai-err').textContent = e.message; }
        this.disabled = false; this.innerHTML = '<i class="bi bi-magic"></i> খসড়া তৈরি করুন';
    };
    document.querySelectorAll('[data-use]').forEach(b => b.onclick = () => {
        const l = b.dataset.use;
        $('f_title').value = out['title_' + l];
        $('f_body').value = out['body_' + l];
    });
})();
</script>
@endpush
