{{-- Floating AI assistant (Laravel AI SDK -> POST /chat) --}}
<style nonce="{{ $cspNonce }}">
    #cw-btn { position: fixed; right: 20px; bottom: 20px; z-index: 1050; width: 58px; height: 58px; border-radius: 50%; }
    #cw-box { position: fixed; right: 20px; bottom: 90px; z-index: 1050; width: 340px; max-width: calc(100vw - 40px);
              display: none; flex-direction: column; height: 460px; max-height: 70vh; }
    #cw-msgs { flex: 1; overflow-y: auto; background: #f8f9fa; }
    .cw-m { max-width: 88%; padding: 7px 11px; border-radius: 12px; margin-bottom: 8px; white-space: pre-wrap; word-wrap: break-word; font-size: .92rem; }
    .cw-u { background: #0d6efd; color: #fff; margin-left: auto; }
    .cw-a { background: #fff; border: 1px solid #dee2e6; }
</style>
<button id="cw-btn" class="btn btn-success shadow" aria-label="AI সহকারী"><i class="bi bi-chat-dots-fill fs-4"></i></button>
<div id="cw-box" class="card shadow">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center py-2">
        <span><i class="bi bi-robot"></i> কলেজ সহকারী (AI)</span>
        <span>
            <button id="cw-reset" class="btn btn-sm text-white" title="নতুন কথোপকথন"><i class="bi bi-arrow-repeat"></i></button>
            <button id="cw-close" class="btn btn-sm text-white" aria-label="বন্ধ"><i class="bi bi-x-lg"></i></button>
        </span>
    </div>
    <div id="cw-msgs" class="p-2">
        <div class="cw-m cw-a">আসসালামু আলাইকুম! ভর্তি, নোটিশ, শিক্ষক বা ফলাফল সম্পর্কে জানতে প্রশ্ন করুন। (You can also ask in English.)</div>
        <p class="small text-muted mb-0">প্রশ্ন AI সেবাদাতার কাছে পাঠানো হয় এবং সাময়িকভাবে সংরক্ষিত হতে পারে। ব্যক্তিগত বা শিক্ষার্থীর গোপন তথ্য লিখবেন না।</p>
    </div>
    <form id="cw-form" class="card-footer d-flex gap-2 p-2">
        <input id="cw-input" class="form-control" maxlength="500" placeholder="আপনার প্রশ্ন লিখুন..." autocomplete="off" required>
        <button class="btn btn-success" type="submit"><i class="bi bi-send"></i></button>
    </form>
</div>
<script nonce="{{ $cspNonce }}">
(() => {
    const $ = id => document.getElementById(id);
    const box = $('cw-box'), msgs = $('cw-msgs'), form = $('cw-form'), input = $('cw-input');
    const token = document.querySelector('meta[name="csrf-token"]').content;
    const url = @json(route('chat.send'));

    $('cw-btn').onclick = () => { box.style.display = box.style.display === 'flex' ? 'none' : 'flex'; input.focus(); };
    $('cw-close').onclick = () => box.style.display = 'none';
    $('cw-reset').onclick = async () => {
        try {
            const response = await fetch(url, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' } });
            if (!response.ok) throw new Error('Could not clear this conversation.');
            msgs.replaceChildren();
            add('নতুন কথোপকথন শুরু হয়েছে। কীভাবে সাহায্য করতে পারি?', 'cw-a');
        } catch (error) {
            add('কথোপকথন মুছতে সমস্যা হয়েছে। আবার চেষ্টা করুন।', 'cw-a');
        }
    };

    const add = (text, cls) => {
        const d = document.createElement('div');
        d.className = 'cw-m ' + cls;
        const links = /https?:\/\/[^\s<)]+/g;
        let last = 0;
        for (const match of text.matchAll(links)) {
            d.append(document.createTextNode(text.slice(last, match.index)));
            const link = document.createElement('a');
            link.href = match[0];
            link.textContent = match[0];
            link.target = '_blank';
            link.rel = 'noopener noreferrer';
            d.append(link);
            last = match.index + match[0].length;
        }
        d.append(document.createTextNode(text.slice(last)));
        msgs.appendChild(d);
        msgs.scrollTop = msgs.scrollHeight;
        return d;
    };

    form.onsubmit = async e => {
        e.preventDefault();
        const text = input.value.trim();
        if (!text) return;
        add(text, 'cw-u');
        input.value = '';
        input.disabled = true;
        const wait = add('...', 'cw-a');
        try {
            const r = await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
                body: JSON.stringify({ message: text }),
            });
            const j = await r.json().catch(() => ({}));
            wait.remove();
            add(j.reply || (r.status === 429 ? 'অনেক বেশি অনুরোধ, একটু অপেক্ষা করুন।' : 'কিছু একটা সমস্যা হয়েছে।'), 'cw-a');
        } catch (err) {
            wait.remove();
            add('নেটওয়ার্ক সমস্যা। আবার চেষ্টা করুন।', 'cw-a');
        } finally {
            input.disabled = false;
            input.focus();
        }
    };
})();
</script>
