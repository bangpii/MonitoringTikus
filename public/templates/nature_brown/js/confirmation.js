// Confirmation form handler (minimal, standalone)
(function(){
    function log(...args){
        if (window.console) console.log('[CONFIRM]', ...args);
    }

    function getMeta(name){
        const m = document.querySelector('meta[name="' + name + '"]');
        return m ? m.content : null;
    }

    async function submitHandler(e){
        e.preventDefault();
        const form = e.currentTarget;
        const kehadiran = document.getElementById('kehadiran');
        const ucapan = document.getElementById('ucapan');
        const submitBtn = document.getElementById('submit-btn');
        const messageDiv = document.getElementById('form-message');

        if (!kehadiran || !submitBtn) return;

        if (!kehadiran.value){
            kehadiran.classList.add('is-invalid');
            document.getElementById('kehadiran-error').textContent = 'Silakan pilih kehadiran';
            return;
        }

        submitBtn.disabled = true;
        const original = submitBtn.innerHTML;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mengirim...';

        const apiUrl = getMeta('confirmation-api');
        const csrfToken = getMeta('csrf-token');

        const payload = { hadir: kehadiran.value === '1' ? true : false, ucapan: ucapan ? ucapan.value : '' };

        try {
            const res = await fetch(apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken || ''
                },
                body: JSON.stringify(payload)
            });

            const data = await res.json();
            if (data && data.success){
                messageDiv.innerHTML = '<div class="alert alert-success">'+(data.message||'Berhasil')+'</div>';
                messageDiv.style.display = 'block';
                // try confetti
                if (typeof confetti === 'function'){
                    try{ confetti(); }catch(e){/*ignore*/}
                }
                // refresh page to reflect new messages
                setTimeout(()=> location.reload(), 1200);
            } else {
                messageDiv.innerHTML = '<div class="alert alert-danger">'+(data.message||'Terjadi kesalahan')+'</div>';
                messageDiv.style.display = 'block';
            }
        } catch (err){
            log('submit error', err);
            messageDiv.innerHTML = '<div class="alert alert-danger">Koneksi bermasalah</div>';
            messageDiv.style.display = 'block';
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = original;
        }
    }

    function init(){
        log('Initializing confirmation.js');
        const form = document.getElementById('confirmation-form');
        if (!form) { log('No confirmation form found'); return; }
        form.removeEventListener('submit', submitHandler);
        form.addEventListener('submit', submitHandler);
        log('Submit handler attached');
    }

    if (document.readyState === 'loading'){
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();
