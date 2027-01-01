@extends($layout)
@section('title', 'Chat')
@section('content')
<div class="chat card">
  <aside class="chat-list" id="threads" @if ($config['developer']) hidden @endif></aside>
  <section class="chat-main">
    <div class="chat-head"><b id="title">Grup</b><small id="hint">Terlihat oleh seluruh anggota kelompok. Pengelola sistem Patunganku juga dapat membacanya.</small></div>
    <div class="chat-pin" id="pin" hidden></div>
    <div class="chat-body" id="body" aria-live="polite"></div>
    <div class="chat-tools" id="tools" hidden>
      <select class="form-select form-select-sm" id="bill"></select>
      <button type="button" class="btn btn-sm btn-primary text-nowrap" id="attach"></button>
    </div>
    <form class="chat-form" id="form">
      <textarea class="form-control" id="text" rows="1" maxlength="1000" placeholder="Tulis pesan..." required></textarea>
      <button class="btn btn-primary" aria-label="Kirim"><i data-lucide="send"></i></button>
    </form>
  </section>
</div>
@endsection
@push('scripts')
<script>
(() => {
    const cfg = {{ Js::from($config) }}, token = {{ Js::from(csrf_token()) }}, $ = id => document.getElementById(id);
    let thread = 0, shown = '', busy = false;
    const el = (tag, cls, text) => {
        const node = document.createElement(tag);
        if (cls) node.className = cls;
        if (text !== undefined) node.textContent = text;
        return node;
    };
    async function call(url, method, data) {
        const res = await fetch(url, {method, headers: {'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token}, body: data ? JSON.stringify(data) : undefined});
        if (!res.ok) throw new Error(res.status);
        return res.json();
    }
    function action(label, run) {
        const b = el('button', 'chat-link', label);
        b.type = 'button';
        b.onclick = () => run().then(load).catch(() => {});
        return b;
    }
    function bubble(m) {
        const mine = cfg.developer ? m.role === 'developer' : m.user === cfg.me;
        const box = el('div', `chat-msg ${mine ? 'mine' : ''} ${m.role || ''} ${m.type}`);
        const who = el('div', 'chat-who');
        who.append(el('span', 'chat-name', m.name || 'Pengguna'));
        if (m.role === 'admin') who.append(el('span', 'chat-tag', 'Bendahara'));
        box.append(who, el('div', 'chat-text', m.body));
        if (m.bill) {
            const card = el('div', 'chat-bill');
            card.append(el('small', '', m.type === 'reminder' ? 'Tagihan' : 'Permintaan konfirmasi'), el('b', '', m.bill.title), el('span', '', `${m.bill.amount} · ${m.bill.status}`));
            if (m.bill.link) {
                const a = el('a', 'btn btn-sm btn-primary mt-2', m.bill.link[1]);
                a.href = m.bill.link[0];
                card.append(a);
            }
            box.append(card);
        }
        const foot = el('div', 'chat-foot', m.time);
        if (!cfg.developer && cfg.admin && thread === 0) foot.append(action(m.pinned ? 'Lepas sematan' : 'Sematkan', () => call(`${cfg.base}/${m.id}/pin`, 'POST')));
        if (!cfg.developer && (mine || (cfg.admin && thread === 0))) foot.append(action('Hapus', () => confirm('Hapus pesan ini?') ? call(`${cfg.base}/${m.id}`, 'DELETE') : Promise.resolve()));
        box.append(foot);
        return box;
    }
    function render(data) {
        const list = $('threads');
        list.replaceChildren(...data.threads.map(t => {
            const b = el('button', t.id === thread ? 'on' : '');
            b.type = 'button';
            b.append(el('span', 'chat-dot', t.id === 0 ? '#' : t.name.charAt(0).toUpperCase()), el('span', 'chat-label', t.name));
            if (t.new && t.id !== thread) b.append(el('span', 'chat-new'));
            b.onclick = () => {
                thread = t.id;
                shown = '';
                $('title').textContent = t.name;
                $('hint').textContent = t.id ? 'Chat pribadi antara anggota dan bendahara.' : 'Terlihat oleh seluruh anggota kelompok. Pengelola sistem Patunganku juga dapat membacanya.';
                $('body').replaceChildren();
                load();
            };
            return b;
        }));
        const select = $('bill'), chosen = select.value;
        select.replaceChildren(...data.bills.map(b => new Option(b.label + (b.status === 'pending' ? ' (menunggu)' : ''), b.id)));
        if (data.bills.some(b => String(b.id) === chosen)) select.value = chosen;
        $('tools').hidden = !thread || !data.bills.length;
        $('attach').textContent = cfg.admin ? 'Kirim tagihan' : 'Minta konfirmasi';
        const signature = JSON.stringify(data.messages);
        if (signature === shown) return;
        const body = $('body'), bottom = !shown || body.scrollHeight - body.scrollTop - body.clientHeight < 80;
        shown = signature;
        const pinned = data.messages.find(m => m.pinned);
        $('pin').hidden = !pinned;
        $('pin').textContent = pinned ? `📌 ${pinned.name}: ${pinned.body}` : '';
        body.replaceChildren(...(data.messages.length ? data.messages.map(bubble) : [el('p', 'text-center text-secondary my-5', 'Belum ada pesan. Mulai percakapan.')]));
        if (bottom) body.scrollTop = body.scrollHeight;
    }
    async function load() {
        const asked = thread;
        try {
            const data = await call(`${cfg.url}?thread=${asked}`, 'GET');
            if (asked === thread) render(data);
        } catch (e) {}
    }
    async function send(data) {
        if (busy) return;
        busy = true;
        try {
            await call(cfg.send, 'POST', {thread, ...data});
            $('text').value = '';
            await load();
        } catch (e) {
            alert('Pesan gagal dikirim. Coba lagi.');
        }
        busy = false;
    }
    $('form').onsubmit = e => { e.preventDefault(); const body = $('text').value.trim(); if (body) send({body}); };
    $('text').onkeydown = e => { if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); $('form').requestSubmit(); } };
    $('attach').onclick = () => send({bill_id: Number($('bill').value), body: $('text').value.trim()});
    load();
    setInterval(() => { if (!document.hidden) load(); }, 5000);
})();
</script>
@endpush
