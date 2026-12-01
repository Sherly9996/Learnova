(() => {
  'use strict';
  const $ = (s, r=document) => r.querySelector(s);
  const $$ = (s, r=document) => [...r.querySelectorAll(s)];
  const storeKey = 'learnovaAccessibility';
  const readPrefs = () => { try { return JSON.parse(localStorage.getItem(storeKey) || '{}'); } catch (_) { return {}; } };
  let prefs = Object.assign({ size: 'small', contrast: false, friendlyFont: false, lineSpacing: false }, readPrefs());
  const savePrefs = () => { try { localStorage.setItem(storeKey, JSON.stringify(prefs)); } catch (_) {} };
  const setSize = size => {
    prefs.size = size === 'large' ? 'large' : 'small';
    document.documentElement.dataset.learnovaSize = prefs.size;
    document.documentElement.style.setProperty('--ln-access-font-size', prefs.size === 'large' ? '18px' : '16px');
    document.querySelectorAll('[data-size]').forEach(btn=>{const active=btn.dataset.size===prefs.size;btn.setAttribute('aria-pressed',String(active));btn.classList.toggle('is-selected',active);});
    savePrefs(); syncToolbar();
  };
  const setContrast = value => {
    prefs.contrast = !!value;
    document.documentElement.classList.toggle('learnova-comfort-contrast', prefs.contrast);
    savePrefs(); syncToolbar();
  };
  function syncToolbar() {
    document.querySelectorAll('button').forEach(btn => {
      const text = (btn.innerText || btn.textContent || '').replace(/[−–]/g,'-').replace(/\s+/g,' ').trim().toLowerCase().replace(/\s/g,'');
      const aria = (btn.getAttribute('aria-label') || '').toLowerCase();
      if (text.includes('kontras nyaman') || aria.includes('kontras nyaman') || btn.id === 'reading-contrast') {
        btn.classList.toggle('learnova-contrast-on', !!prefs.contrast);
        btn.setAttribute('aria-pressed', String(!!prefs.contrast));
        btn.dataset.state = prefs.contrast ? 'on' : 'off';
      }
      if (text === 'a+' || aria.includes('perbesar ukuran')) btn.setAttribute('aria-pressed',String(prefs.size==='large'));
      if (text === 'a-' || aria.includes('perkecil ukuran')) btn.setAttribute('aria-pressed',String(prefs.size==='small'));
    });
  }
  function toast(msg) {
    let el=$('.learnova-access-toast');
    if(!el){el=document.createElement('div');el.className='learnova-access-toast';el.setAttribute('role','status');el.setAttribute('aria-live','polite');el.hidden=true;document.body.appendChild(el)}
    el.textContent=msg;el.hidden=false;clearTimeout(el._timer);el._timer=setTimeout(()=>el.hidden=true,3000);
  }
  function buildPanel() {
    if($('#learnova-access-panel')) return;
    const overlay=document.createElement('div');overlay.id='learnova-access-overlay';overlay.className='learnova-access-overlay';overlay.hidden=true;
    const row=(id,title,desc)=>`<label class="la-row" for="${id}"><span class="la-row-text"><span class="la-row-title">${title}</span><span class="la-row-desc">${desc}</span></span><span class="la-switch"><input type="checkbox" role="switch" id="${id}"><span class="la-switch-track" aria-hidden="true"><span class="la-switch-thumb"></span></span></span></label>`;
    overlay.innerHTML=`<div id="learnova-access-panel" class="learnova-access-panel" role="dialog" aria-modal="true" aria-labelledby="learnova-access-title" aria-describedby="learnova-access-desc"><div class="la-head"><div class="la-head-text"><p class="la-eyebrow">Pengaturan</p><h2 id="learnova-access-title">Aksesibilitas</h2><p id="learnova-access-desc" class="la-desc">Sesuaikan tampilan agar belajar terasa nyaman.</p></div><button type="button" class="la-close learnova-access-close" aria-label="Tutup pengaturan"><span class="material-symbols-outlined" aria-hidden="true">close</span></button></div><div class="la-section"><p class="la-section-title"><span class="material-symbols-outlined" aria-hidden="true">format_size</span>Ukuran teks</p><div class="la-choice" role="group" aria-label="Ukuran teks"><button type="button" data-size="small"><span class="la-choice-main">A−</span><span class="la-choice-sub">Normal · 16 px</span></button><button type="button" data-size="large"><span class="la-choice-main">A+</span><span class="la-choice-sub">Besar · 18 px</span></button></div></div><div class="la-section la-section-rows">${row('learnova-panel-contrast','Kontras Nyaman','Latar lembut, teks dan tombol lebih tegas.')}${row('learnova-panel-spacing','Jarak teks lebih lega','Tambahkan jarak antarbaris untuk membaca.')}</div><div class="la-actions"><button type="button" class="la-btn la-btn-ghost learnova-access-reset"><span class="material-symbols-outlined" aria-hidden="true">restart_alt</span>Reset</button><button type="button" class="la-btn la-btn-primary learnova-access-done"><span class="material-symbols-outlined" aria-hidden="true">check</span>Selesai</button></div></div>`;
    document.body.appendChild(overlay);
    let lastFocus=null;
    const close=()=>{if(overlay.hidden)return;overlay.hidden=true;document.body.classList.remove('learnova-access-open');if(lastFocus&&document.contains(lastFocus))lastFocus.focus();};
    overlay.querySelector('.learnova-access-close').addEventListener('click',close);
    overlay.querySelector('.learnova-access-done').addEventListener('click',close);
    overlay.addEventListener('click',e=>{if(e.target===overlay)close()});
    document.addEventListener('keydown',e=>{if(e.key==='Escape'&&!overlay.hidden){e.preventDefault();close();}});
    overlay.querySelectorAll('[data-size]').forEach(b=>b.addEventListener('click',()=>setSize(b.dataset.size)));
    overlay.querySelector('#learnova-panel-contrast').addEventListener('change',e=>setContrast(e.target.checked));
    overlay.querySelector('#learnova-panel-spacing').addEventListener('change',e=>{prefs.lineSpacing=e.target.checked;document.documentElement.classList.toggle('learnova-extra-spacing',prefs.lineSpacing);savePrefs()});
    overlay.querySelector('.learnova-access-reset').addEventListener('click',()=>{prefs={size:'small',contrast:false,friendlyFont:false,lineSpacing:false};setSize('small');setContrast(false);document.documentElement.classList.remove('learnova-friendly-font','learnova-extra-spacing');overlay.querySelector('#learnova-panel-contrast').checked=false;overlay.querySelector('#learnova-panel-spacing').checked=false;savePrefs();toast('Pengaturan aksesibilitas dikembalikan ke awal.')});
    window.LEARNOVA_ACCESSIBILITY={open:()=>{lastFocus=document.activeElement;overlay.hidden=false;document.body.classList.add('learnova-access-open');overlay.querySelector('#learnova-panel-contrast').checked=!!prefs.contrast;overlay.querySelector('#learnova-panel-spacing').checked=!!prefs.lineSpacing;overlay.querySelector('.learnova-access-close').focus();},close};
  }
  buildPanel();
  setSize(prefs.size);setContrast(prefs.contrast);
  document.documentElement.classList.toggle('learnova-friendly-font',!!prefs.friendlyFont);
  document.documentElement.classList.toggle('learnova-extra-spacing',!!prefs.lineSpacing);

  document.addEventListener('click',e=>{
    const b=e.target.closest('button');if(!b)return;
    const txt=(b.innerText||b.textContent||'').replace(/[−–]/g,'-').replace(/\s+/g,' ').trim().toLowerCase().replace(/\s/g,'');
    const aria=(b.getAttribute('aria-label')||'').toLowerCase();
    if(txt==='a+'||aria.includes('perbesar ukuran')){setSize('large');toast('Ukuran teks 18 px.');}
    else if(txt==='a-'||aria.includes('perkecil ukuran')){setSize('small');toast('Ukuran teks 16 px.');}
    else if(txt.includes('kontras nyaman')||aria.includes('kontras nyaman')||b.id==='reading-contrast'){
      setTimeout(()=>{prefs=Object.assign(prefs,readPrefs());setContrast(!!prefs.contrast);},0);
    }
  });

  const readButton=[...document.querySelectorAll('button')].find(b=>/baca nyaring/i.test((b.innerText||b.textContent||'')));
  const syncReadButton=active=>{
    if(!readButton)return;
    readButton.classList.toggle('learnova-read-aloud-active',!!active);
    readButton.setAttribute('aria-pressed',String(!!active));
    readButton.dataset.state=active?'on':'off';
    readButton.title=active?'Baca Nyaring aktif. Klik untuk menghentikan.':'Pilih teks, lalu klik untuk membacakan. Klik lagi untuk menghentikan.';
  };
  if(readButton){
    syncReadButton(false);
    const speechStateObserver=new MutationObserver(()=>{
      const active=document.body.classList.contains('learnova-tts-playing');
      if(!active && 'speechSynthesis'in window && !speechSynthesis.speaking && !speechSynthesis.pending)syncReadButton(false);
    });
    speechStateObserver.observe(document.body,{attributes:true,attributeFilter:['class']});
  }
  if(window.LEARNOVA && typeof window.LEARNOVA.speak==='function'){
    const original=window.LEARNOVA.speak;
    window.LEARNOVA.speak=function(text){
      if(!text||!String(text).trim()){toast('Pilih teks terlebih dahulu, lalu tekan Baca Nyaring.');return false}
      const result=original(text);
      if(result && readButton)syncReadButton(true);
      return result;
    };
  }


  const routes={
    'reading-buddy':'reading-buddy-pengenalan.php',
    'number-explorer':'number-explorer-pengenalan.php',
    'writing-studio':'writing-studio-ayo-menulis.php'
  };
  document.querySelectorAll('a[data-path]').forEach(a=>{
    const key=a.dataset.path;
    if(routes[key]) a.setAttribute('href',routes[key]);
  });
  const file=location.pathname.split('/').pop()||'index.php';
  if(file==='number-explorer-pengenalan.php'){
    const start=[...document.querySelectorAll('a,button')].find(el=>/mulai berhitung/i.test(el.textContent||''));
    if(start&&start.tagName==='A')start.href='number-explorer-ayo-belajar-penjumlahan.php';
  }
  if(file==='writing-studio-ayo-menulis.php'){
    const start=document.querySelector('#start-writing-cta');
    if(start&&start.tagName==='A')start.href='writing-studio-latihan-menulis-huruf.php';
  }
  if(file==='perjalanan-belajarku.php'){
    const resume={
      'reading-buddy':'reading-buddy-baca-cerita.php',
      'number-explorer':'number-explorer-ayo-belajar-penjumlahan.php',
      'writing-studio':'writing-studio-ayo-menulis.php'
    };
    document.querySelectorAll('a[data-path]').forEach(a=>{if(resume[a.dataset.path] && /lanjutkan/i.test(a.textContent))a.href=resume[a.dataset.path]});
  }

  if(file==='panduan-belajar.php'){
    const main=$('main');
    if(main&&!$('#learnova-guide-audience-note')){
      const note=document.createElement('div');note.id='learnova-guide-audience-note';note.className='learnova-guide-audience-note';note.setAttribute('aria-live','polite');
      const roleButtons=$('#btn-role-anak')?.parentElement;
      if(roleButtons)roleButtons.insertAdjacentElement('afterend',note);else main.prepend(note);
      window.setGuideAudience=function(role){
        const buttons={semua:$('#btn-role-semua'),anak:$('#btn-role-anak'),pendamping:$('#btn-role-pendamping')};
        Object.entries(buttons).forEach(([key,btn])=>{if(!btn)return;btn.classList.toggle('learnova-guide-selected',key===role);btn.setAttribute('aria-pressed',String(key===role));});
        $$('[data-audience="pendamping"]').forEach(el=>el.hidden=role==='anak');
        note.textContent=role==='anak'?'Panduan untuk anak: pilih aktivitas, ikuti langkahnya, dan istirahat kapan pun kamu mau. Kamu tidak harus menyelesaikan semuanya sekaligus.':role==='pendamping'?'Panduan untuk orang tua dan guru: dampingi anak dengan instruksi singkat, pilihan yang jelas, dan jeda sesuai kebutuhan.':'Panduan bersama: anak dapat mengikuti langkah sederhana, sementara orang tua dan guru melihat tips pendamping di setiap bagian.';
        note.dataset.role=role;
      };
      window.setGuideAudience('semua');
    }
  }
})();

(async()=>{
 try{
  const response=await fetch('api/profile.php',{credentials:'same-origin',headers:{'Accept':'application/json'}});
  if(!response.ok)return;
  const data=await response.json();if(!data.success||!data.preferences)return;
  const p=data.preferences;window.LEARNOVA_CSRF_TOKEN=data.csrf_token||'';
  let local={};try{local=JSON.parse(localStorage.getItem('learnovaAccessibility')||'{}')}catch(_){}
  local={...local,friendlyFont:!!p.friendlyFont,contrast:!!p.warmBackground,lineSpacing:!!p.lineGuide};
  try{localStorage.setItem('learnovaAccessibility',JSON.stringify(local));localStorage.setItem('learnovaReadAloudEnabled',p.readAloud?'1':'0')}catch(_){}
  window.LEARNOVA_SYNC_ACCESSIBILITY?.(local);
  document.documentElement.classList.toggle('learnova-friendly-font',!!p.friendlyFont);
  document.documentElement.classList.toggle('learnova-comfort-contrast',!!p.warmBackground);
  document.documentElement.classList.toggle('learnova-extra-spacing',!!p.lineGuide);
  document.documentElement.classList.toggle('learnova-line-guide',!!p.lineGuide);
  let ruler=document.getElementById('learnova-reading-ruler');
  if(p.lineGuide&&!ruler){ruler=document.createElement('div');ruler.id='learnova-reading-ruler';ruler.setAttribute('aria-hidden','true');document.body.appendChild(ruler);}
  if(ruler)ruler.hidden=!p.lineGuide;
  const speech=[...document.querySelectorAll('button')].filter(b=>{
   const text=(b.textContent||'').toLowerCase(),aria=(b.getAttribute('aria-label')||'').toLowerCase();
   return b.id==='read-aloud'||b.id==='reading-speak-selection'||text.includes('baca nyaring')||aria.includes('baca nyaring')||text.includes('dengarkan cerita');
  });
  speech.forEach(b=>{b.disabled=!p.readAloud;b.setAttribute('aria-disabled',String(!p.readAloud));});
  const move=e=>{const r=document.getElementById('learnova-reading-ruler');if(r&&p.lineGuide)r.style.top=Math.max(0,Math.min(innerHeight-54,e.clientY-26))+'px';};
  document.addEventListener('pointermove',move,{passive:true});
  const persistAccessibility=()=>{
   if(!window.LEARNOVA_CSRF_TOKEN)return;
   let current={};try{current=JSON.parse(localStorage.getItem('learnovaAccessibility')||'{}')}catch(_){}
   const prefs={friendlyFont:!!current.friendlyFont,warmBackground:!!current.contrast,lineGuide:!!current.lineSpacing,readAloud:localStorage.getItem('learnovaReadAloudEnabled')!=='0'};
   fetch('api/profile.php',{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','X-CSRF-Token':window.LEARNOVA_CSRF_TOKEN},body:JSON.stringify({preferences:prefs})}).catch(()=>{});
  };
  document.addEventListener('click',e=>{
   const b=e.target.closest('button');if(!b)return;
   const label=(b.textContent||'').toLowerCase(),aria=(b.getAttribute('aria-label')||'').toLowerCase();
   if(label.includes('kontras nyaman')||aria.includes('kontras nyaman'))setTimeout(persistAccessibility,90);
  });
  document.addEventListener('change',e=>{
   if(['learnova-panel-font','learnova-panel-spacing','learnova-panel-contrast'].includes(e.target.id))setTimeout(persistAccessibility,30);
  });
 }catch(_){}
})();
