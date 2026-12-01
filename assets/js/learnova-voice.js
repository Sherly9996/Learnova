var lnvSlowIcon=()=>{const i=document.createElement('span');i.className='material-symbols-outlined lnv-ico';i.setAttribute('aria-hidden','true');i.textContent='slow_motion_video';return i};
(() => {
  'use strict';
  if (window.__LEARNOVA_VOICE_READY) return;
  window.__LEARNOVA_VOICE_READY = true;
  const KEY = 'learnovaSpeechSlow';
  let slow = false;
  try { slow = localStorage.getItem(KEY) === '1'; } catch (_) {}
  let activeUtterance = null;
  const hasSpeech = () => ('speechSynthesis' in window) && ('SpeechSynthesisUtterance' in window);
  const rate = () => slow ? 0.62 : 0.92;
  const status = (message, target) => {
    let el = target || document.querySelector('[aria-live="polite"]');
    if (!el) { el = document.createElement('p'); el.className = 'learnova-voice-status'; el.setAttribute('role','status'); el.setAttribute('aria-live','polite'); document.body.appendChild(el); }
    el.textContent = message;
  };
  let lastSpokenText = '';
  let lastSpokenTarget = null;
  function speak(text, target) {
    const clean = String(text || '').replace(/\s+/g,' ').trim();
    if (!clean) { status('Teks yang akan dibacakan belum ditemukan.', target); return; }
    lastSpokenText = clean; lastSpokenTarget = target || null;
    if (!hasSpeech()) { status('Browser ini belum mendukung suara otomatis. Gunakan Chrome atau Edge terbaru.', target); return; }
    try {
      window.speechSynthesis.cancel();
      const u = new SpeechSynthesisUtterance(clean.slice(0, 12000));
      activeUtterance = u;
      u.lang = 'id-ID'; u.rate = rate(); u.pitch = 1;
      u.onstart = () => { document.body.classList.add('learnova-tts-playing'); status('Sedang membacakan…', target); };
      u.onend = () => { document.body.classList.remove('learnova-tts-playing'); activeUtterance = null; status('Selesai dibacakan.', target); };
      u.onerror = (e) => { document.body.classList.remove('learnova-tts-playing'); activeUtterance = null; if (e.error !== 'canceled' && e.error !== 'interrupted') status('Suara gagal diputar. Coba tekan tombol baca sekali lagi.', target); };
      window.speechSynthesis.resume();
      window.speechSynthesis.speak(u);
    } catch (_) { status('Suara tidak dapat dimulai. Coba muat ulang halaman.', target); }
  }
  function selectedText() { return window.getSelection ? window.getSelection().toString().trim() : ''; }
  function pageSummary(button) {
    const page = location.pathname.split('/').pop();
    if (page === 'perjalanan-belajarku.php') {
      const nums=[...document.querySelectorAll('main .font-display-lg')].slice(0,3).map(x=>x.textContent.trim());
      const overall=[...document.querySelectorAll('main span')].find(x=>/^\d+%$/.test(x.textContent.trim()))?.textContent.trim()||'0%';
      return `Ringkasan perjalanan belajarmu. Kamu memiliki ${nums[0]||0} bintang, telah menyelesaikan ${nums[1]||0} aktivitas, dan belajar selama ${nums[2]||'0 Hari'}. Progres keseluruhanmu ${overall}. Terus belajar sesuai ritmemu sendiri.`;
    }
    const section = button.closest('section');
    if (section) return section.innerText;
    const main = document.querySelector('main');
    return main ? main.innerText : document.body.innerText;
  }
  function addSlowerControl() {
    const readButton = document.querySelector('#reading-speak-selection, button[aria-label*="Baca Nyaring" i], button[title*="Baca Nyaring" i]');
    const host = readButton?.parentElement || document.querySelector('.reading-access-toolbar, header nav, header');
    if (!host || document.getElementById('learnova-slower-toggle')) return;
    const btn = document.createElement('button');
    btn.type = 'button'; btn.id = 'learnova-slower-toggle'; btn.className = 'learnova-slower-toggle';
    btn.setAttribute('aria-pressed', String(slow));
    btn.setAttribute('aria-label', 'Aktifkan atau nonaktifkan kecepatan baca lebih pelan');
    btn.title = 'Klik untuk mengaktifkan kecepatan baca lebih pelan';
    btn.style.display = 'inline-flex'; btn.style.alignItems = 'center'; btn.style.gap = '6px';
    const paintToggle = () => {
      btn.setAttribute('aria-pressed', String(slow));
      btn.replaceChildren(lnvSlowIcon(), document.createTextNode(slow ? 'Lebih pelan: Aktif' : 'Baca lebih pelan'));
      btn.title = slow ? 'Kecepatan baca pelan aktif. Klik untuk kembali normal.' : 'Klik untuk mengaktifkan kecepatan baca lebih pelan';
    };
    paintToggle();
    btn.addEventListener('click', () => {
      slow = !slow;
      try { localStorage.setItem(KEY, slow ? '1' : '0'); } catch (_) {}
      paintToggle();
      window.LEARNOVA_SPEECH_SLOW = slow;
      status(slow ? 'Baca lebih pelan aktif. Pembacaan berikutnya menggunakan kecepatan 0,62.' : 'Kecepatan baca normal aktif.');
      if (hasSpeech() && speechSynthesis.speaking && lastSpokenText) speak(lastSpokenText, lastSpokenTarget);
    });
    host.appendChild(btn);
  }
  addSlowerControl();
  window.LEARNOVA_SPEECH_SLOW = slow;

  document.addEventListener('click', event => {
    const button = event.target.closest('button, a, [role="button"]');
    if (!button) return;
    if (button.id === 'learnova-slower-toggle') return;
    const label = (button.innerText || button.textContent || '').replace(/\s+/g,' ').trim().toLowerCase();
    const currentPage = location.pathname.split('/').pop();
    const storyRead = button.id === 'read-aloud' || label.includes('dengarkan cerita') || (currentPage === 'reading-buddy-baca-cerita.php' && label.includes('mulai membaca'));
    const guideRead = label.includes('dengarkan ringkasan');
    const toolbarRead = button.id === 'reading-speak-selection' || label.includes('baca nyaring') || (button.getAttribute('aria-label') || '').toLowerCase().includes('baca nyaring');
    if (storyRead) {
      event.preventDefault(); event.stopImmediatePropagation();
      if (typeof window.LEARNOVA_STORY_SPEAK === 'function') {
        const passage = document.querySelector('#story-text');
        window.LEARNOVA_STORY_SPEAK(passage ? passage.innerText : '');
      } else {
        const text = document.querySelector('#story-text')?.innerText || pageSummary(button);
        speak(text, document.querySelector('#story-status'));
      }
      return;
    }
    if (guideRead) {
      event.preventDefault(); event.stopImmediatePropagation();
      speak(pageSummary(button), document.querySelector('#audio-feedback') || document.querySelector('#story-status'));
      return;
    }
    if (toolbarRead) {
      event.preventDefault(); event.stopImmediatePropagation();
      if (window.speechSynthesis && (window.speechSynthesis.speaking || window.speechSynthesis.pending || document.body.classList.contains('learnova-tts-playing'))) {
        window.speechSynthesis.cancel(); document.body.classList.remove('learnova-tts-playing'); activeUtterance = null; status('Pembacaan dihentikan.'); return;
      }
      const selected = selectedText();
      if (selected) {
        if (typeof window.LEARNOVA_STORY_SPEAK === 'function' && document.querySelector('#story-text')?.contains(window.getSelection()?.anchorNode)) window.LEARNOVA_STORY_SPEAK(selected);
        else speak(selected);
      } else if (typeof window.LEARNOVA_STORY_SPEAK === 'function' && document.querySelector('#story-text')) {
        status('Sorot teks cerita terlebih dahulu, lalu tekan Baca Nyaring.', document.querySelector('#story-status'));
      } else speak('');
    }
  }, true);
  window.LEARNOVA_VOICE = { speak, stop: () => { if (hasSpeech()) speechSynthesis.cancel(); document.body.classList.remove('learnova-tts-playing'); } };
})();
