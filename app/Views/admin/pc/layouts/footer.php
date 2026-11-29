<!-- Admin Footer Scripts -->
<script>
  // Dark Mode Logic
  (function(){
    const body = document.body;
    const t = document.getElementById('darkToggle');
    const pref = localStorage.getItem('dark') === '1';
    if (pref) body.classList.add('dark-mode');
    if (t) {
      t.checked = pref;
      t.addEventListener('change', ()=>{
        body.classList.toggle('dark-mode');
        localStorage.setItem('dark', body.classList.contains('dark-mode') ? '1' : '0');
      });
    }
  })();

  // CSRF Helper
  function getCSRF() {
    return {
      name: document.querySelector('meta[name="csrf-name"]')?.content,
      hash: document.querySelector('meta[name="csrf-hash"]')?.content,
      header: document.querySelector('meta[name="csrf-header"]')?.content
    };
  }
  function updateCSRF(hash) {
    const h = document.querySelector('meta[name="csrf-hash"]');
    if (h) h.content = hash;
  }

  // HTTP Helpers
  function post(url, data) {
    const csrf = getCSRF();
    const body = new URLSearchParams(data || {});
    if (csrf.name && csrf.hash) body.append(csrf.name, csrf.hash);
    return fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body
    })
    .then(async r => {
      const ct = r.headers.get('content-type') || '';
      const isJson = ct.includes('application/json');
      const res = isJson ? await r.json() : await r.text();
      if (isJson && res?.csrf?.name && res?.csrf?.hash) updateCSRF(res.csrf.hash);
      return res;
    })
    .catch(e => { console.error(e); showToast('Terjadi kesalahan jaringan', 'danger'); throw e; });
  }

  // Show Toast
  function showToast(text, type){
    const c = document.getElementById('toastContainer');
    if (!c) return;
    const div = document.createElement('div');
    div.className = 'toast align-items-center text-bg-' + (type||'primary') + ' fade show mb-2 shadow';
    div.setAttribute('role','alert');
    div.innerHTML = '<div class="d-flex"><div class="toast-body fw-medium">'+text+'</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>';
    c.appendChild(div);
    setTimeout(()=>{ try{ bootstrap.Toast.getOrCreateInstance(div).hide(); }catch(e){} }, 4000);
  }
</script>
</body>
</html>
