<<<<<<< HEAD
</div>
        <footer class="app-footer">
            <span>© <?= date('Y') ?> PT Wangsa Jatra Lestari (WAJATRI) — Mini CRM Packaging</span>
            <span><i>Data simulasi untuk rancangan akademis</i></span>
        </footer>
    </main>
</div>

<!-- Toast Notifikasi Melayang -->
<div id="wjlToast" style="position:fixed;bottom:22px;right:22px;background:#0f172a;color:#fff;padding:10px 16px;border-radius:10px;font-size:12.5px;font-weight:700;box-shadow:0 10px 25px rgba(0,0,0,0.22);opacity:0;pointer-events:none;transform:translateY(10px);transition:all 0.2s ease;z-index:9999"></div>

<script>
// 1. Toast Helper & Copy-to-Clipboard
function showToast(msg) {
    const t = document.getElementById('wjlToast');
    t.textContent = msg;
    t.style.opacity = '1';
    t.style.transform = 'translateY(0)';
    clearTimeout(window._toastTimer);
    window._toastTimer = setTimeout(() => {
        t.style.opacity = '0';
        t.style.transform = 'translateY(10px)';
=======
</div> <!-- /div.content dari header.php -->
        <footer class="app-footer">
            <span>© <?= date('Y') ?> PT Wangsa Jatra Lestari (WAJATRI) — Mini CRM Packaging</span>
        </footer>
    </main> <!-- /main.main dari header.php -->
</div> <!-- /div.layout dari header.php -->

<!-- Toast Notifikasi Melayang -->
<div id="wjlToast" class="wjl-toast"></div>

<script>
// 1. Toast Helper & Copy-to-Clipboard (aman untuk http:// maupun https://)
function showToast(msg) {
    const t = document.getElementById('wjlToast');
    t.textContent = msg;
    t.classList.add('show');
    clearTimeout(window._toastTimer);
    window._toastTimer = setTimeout(() => {
        t.classList.remove('show');
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
    }, 2200);
}

function copyText(text, label = 'Teks') {
<<<<<<< HEAD
    navigator.clipboard.writeText(text).then(() => showToast('📋 ' + label + ' tersalin: ' + text));
}

// 2. Deteksi Nomor HP di Tabel (Termasuk yang ada ikon 📱 atau teks lain di satu kolom)
=======
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(() => showToast('📋 ' + label + ' tersalin: ' + text));
    } else {
        const tmp = document.createElement('textarea');
        tmp.value = text;
        tmp.style.position = 'fixed';
        tmp.style.opacity = '0';
        document.body.appendChild(tmp);
        tmp.select();
        document.execCommand('copy');
        document.body.removeChild(tmp);
        showToast('📋 ' + label + ' tersalin: ' + text);
    }
}

// 2. Deteksi Nomor HP di Tabel
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
document.querySelectorAll('table td').forEach(td => {
    if (td.querySelector('a[href*="wa.me"]')) return;
    const rawText = td.textContent;
    const match = rawText.match(/(\+62|62|0)8[1-9][0-9\-\s]{6,13}/);
    if (match) {
        const phoneStr = match[0].trim();
        const clean = phoneStr.replace(/[^0-9]/g, '');
        const waNum = clean.startsWith('0') ? '62' + clean.slice(1) : clean;
        const msg = encodeURIComponent('Halo, kami dari tim Sales PT Wangsa Jatra Lestari (WAJATRI Packaging) ingin menindaklanjuti kebutuhan kemasan Anda.');

        const wrap = document.createElement('div');
<<<<<<< HEAD
        wrap.style.cssText = 'display:inline-flex;align-items:center;gap:5px;margin-top:4px';
        wrap.innerHTML = `
            <a href="https://wa.me/${waNum}?text=${msg}" target="_blank" title="Chat WhatsApp ke ${phoneStr}"
               style="background:#dcfce7;color:#15803d;padding:2px 8px;border-radius:6px;font-size:11px;font-weight:700;text-decoration:none;border:1px solid #bbf7d0">💬 WA</a>
            <button type="button" onclick="copyText('${phoneStr}', 'Nomor')" title="Salin Nomor"
               style="background:var(--surface-alt);border:1px solid var(--border-color);color:var(--text-sub);padding:2px 6px;border-radius:6px;font-size:11px;cursor:pointer">📋</button>
=======
        wrap.className = 'td-action-wrap';
        wrap.innerHTML = `
            <a href="https://wa.me/${waNum}?text=${msg}" target="_blank" title="Chat WhatsApp ke ${phoneStr}" class="btn-wa-mini">💬 WA</a>
            <button type="button" onclick="copyText('${phoneStr}', 'Nomor')" title="Salin Nomor" class="btn-copy-mini">📋</button>
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
        `;
        td.appendChild(wrap);
    }
});

<<<<<<< HEAD
// 3. Otomatis Tambah Tombol Salin pada Kode (LEAD-xxxx / CUST-xxxx) & Email
document.querySelectorAll('table td').forEach(td => {
    if (td.querySelector('a, button, input')) return;
    const txt = td.textContent.trim();
    if (/^(LEAD|CUST)-\d+$/i.test(txt) || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(txt)) {
        const lbl = txt.includes('@') ? 'Email' : 'Kode';
        td.innerHTML = `
            <div style="display:inline-flex;align-items:center;gap:6px">
                <span>${txt}</span>
                <button type="button" onclick="copyText('${txt}', '${lbl}')" title="Salin ${lbl}"
                   style="background:var(--surface-alt);border:1px solid var(--border-color);color:var(--text-muted);padding:1px 6px;border-radius:5px;font-size:10.5px;cursor:pointer">📋</button>
=======
// 3. Otomatis Tambah Tombol Salin pada Kode & Email
document.querySelectorAll('table td').forEach(td => {
    if (td.querySelector('a, button, input')) return;
    const txt = td.textContent.trim();
    if (/^(LEAD|CUST|CNT)-\d+$/i.test(txt) || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(txt)) {
        const lbl = txt.includes('@') ? 'Email' : 'Kode';
        td.innerHTML = `
            <div class="td-copy-wrap">
                <span>${txt}</span>
                <button type="button" onclick="copyText('${txt}', '${lbl}')" title="Salin ${lbl}" class="btn-copy-mini">📋</button>
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
            </div>`;
    }
});

<<<<<<< HEAD
// 4. Pratinjau Format Rupiah Otomatis pada Input Nominal / Estimated Value
document.querySelectorAll('input[name="estimated_value"]').forEach(inp => {
    const hint = document.createElement('small');
    hint.style.cssText = 'display:block;margin-top:4px;font-size:11.5px;font-weight:700;color:var(--emerald-600)';
=======
// 4. Pratinjau Format Rupiah Otomatis
document.querySelectorAll('input[name="estimated_value"]').forEach(inp => {
    const hint = document.createElement('small');
    hint.className = 'rupiah-hint';
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
    inp.parentNode.appendChild(hint);

    const updateRp = () => {
        const val = parseFloat(inp.value || 0);
        hint.textContent = val > 0 ? '💰 Terbaca: Rp ' + val.toLocaleString('id-ID') : '';
    };
    inp.addEventListener('input', updateRp);
    updateRp();
});

// 5. Pintasan Keyboard '/' atau 'Ctrl+K' untuk Fokus Pencarian
document.addEventListener('keydown', (e) => {
    const isInput = ['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName);
    if ((e.key === '/' && !isInput) || ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k')) {
        const searchInp = document.querySelector('.search-bar input');
        if (searchInp) {
            e.preventDefault();
            searchInp.focus();
            searchInp.select();
        }
    }
});

// 6. Peringatan Jika Keluar Halaman Saat Form Sedang Diisi
let formDirty = false;
document.querySelectorAll('form input, form textarea, form select').forEach(el => {
    if (el.closest('.search-bar') || el.closest('#periodWrap')) return;
    el.addEventListener('change', () => formDirty = true);
    el.addEventListener('input', () => formDirty = true);
});
document.querySelectorAll('form').forEach(f => f.addEventListener('submit', () => formDirty = false));
window.addEventListener('beforeunload', (e) => {
    if (formDirty) {
        e.preventDefault();
        e.returnValue = '';
    }
});
</script>
</body>
</html>