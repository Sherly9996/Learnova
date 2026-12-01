(() => {
  'use strict';
  const page = document.body.dataset.learnovaPage || location.pathname.split('/').pop() || '';
  const $ = (s, r=document) => r.querySelector(s);
  const $$ = (s, r=document) => [...r.querySelectorAll(s)];
  const safeStore = (key, value) => { try { localStorage.setItem(key, value); } catch (_) {} };

  const activeMap = {
    'index':'beranda','home-high-contrast':'beranda','screen-index':'beranda',
    'learning-hub':'jelajahi-belajar','jelajahi-aktivitas':'jelajahi-belajar',
    'perjalanan-belajarku':'perjalanan-belajar','panduan-belajar':'panduan',
    'panduan-orang-tua-guru':'panduan','pengaturan-aksesibilitas':'panduan',
    'pengaturan-aksesibilitas-kontras-tinggi':'panduan','tentang-learnova':'tentang',
    'profil-belajarku':'profil-anak','pilih-profil-belajar':'beranda',
    'reading-buddy-pengenalan':'jelajahi-belajar','reading-buddy-baca-cerita':'jelajahi-belajar',
    'reading-buddy-yuk-ingat-ceritanya':'jelajahi-belajar','hasil-reading-buddy':'jelajahi-belajar',
    'number-explorer-pengenalan':'jelajahi-belajar','number-explorer-ayo-belajar-penjumlahan':'jelajahi-belajar',
    'number-explorer-belajar-pengurangan':'jelajahi-belajar','hasil-number-explorer':'jelajahi-belajar',
    'writing-studio-ayo-menulis':'jelajahi-belajar','writing-studio-susun-kata-bola':'jelajahi-belajar',
    'writing-studio-menulis-terpandu':'jelajahi-belajar','writing-studio-latihan-menulis-huruf':'jelajahi-belajar',
    'hasil-writing-studio':'jelajahi-belajar','koleksi-pencapaianku':'perjalanan-belajar','status-kosong-pemberitahuan':'perjalanan-belajar'
  };
  const fileKey = page.replace(/\.php$/,'');
  const active = activeMap[fileKey];
  if (active) $$('header nav a[data-path]').forEach(a => {
    const isActive = a.dataset.path === active;
    a.classList.toggle('learnova-nav-active', isActive);
    if (isActive) a.setAttribute('aria-current','page'); else a.removeAttribute('aria-current');
  });


  const crumbInfo = {
    'reading-buddy-pengenalan':['Reading Buddy','reading-buddy-pengenalan.php','Pengenalan'],
    'reading-buddy-baca-cerita':['Reading Buddy','reading-buddy-pengenalan.php','Baca Cerita'],
    'reading-buddy-yuk-ingat-ceritanya':['Reading Buddy','reading-buddy-pengenalan.php','Kuis Cerita'],
    'hasil-reading-buddy':['Reading Buddy','reading-buddy-pengenalan.php','Hasil Belajar'],
    'number-explorer-pengenalan':['Number Explorer','number-explorer-pengenalan.php','Pengenalan'],
    'number-explorer-ayo-belajar-penjumlahan':['Number Explorer','number-explorer-pengenalan.php','Latihan Berhitung'],
    'number-explorer-belajar-pengurangan':['Number Explorer','number-explorer-pengenalan.php','Latihan Pengurangan'],
    'hasil-number-explorer':['Number Explorer','number-explorer-pengenalan.php','Hasil Belajar'],
    'writing-studio-ayo-menulis':['Writing Studio','writing-studio-ayo-menulis.php','Pilih Mode'],
    'writing-studio-susun-kata-bola':['Writing Studio','writing-studio-ayo-menulis.php','Word Building'],
    'writing-studio-menulis-terpandu':['Writing Studio','writing-studio-ayo-menulis.php','Guided Writing'],
    'writing-studio-latihan-menulis-huruf':['Writing Studio','writing-studio-ayo-menulis.php','Letter Tracing'],
    'hasil-writing-studio':['Writing Studio','writing-studio-ayo-menulis.php','Hasil Belajar']
  };
  if (crumbInfo[fileKey] && $('main') && !$('.learnova-page-breadcrumb')) {
    const [group,groupHref,current]=crumbInfo[fileKey];
    const nav=document.createElement('nav');nav.className='learnova-page-breadcrumb';nav.setAttribute('aria-label','Breadcrumb');
    nav.innerHTML=`<a href="index.php">Beranda</a><span aria-hidden="true">›</span><a href="jelajahi-aktivitas.php">Jelajahi Belajar</a><span aria-hidden="true">›</span><a href="${groupHref}">${group}</a><span aria-hidden="true">›</span><strong aria-current="page">${current}</strong>`;
    $('main').prepend(nav);
  }

  const startReading=$('#start-reading-btn');
  if(startReading){startReading.addEventListener('click',e=>{e.preventDefault();e.stopImmediatePropagation();location.href='reading-buddy-baca-cerita.php';},true);}


  if(fileKey==='writing-studio-susun-kata-bola'){
    document.addEventListener('keydown',e=>{
      if(e.ctrlKey||e.metaKey||e.altKey)return;
      const tag=e.target.tagName;if(['INPUT','TEXTAREA','SELECT'].includes(tag))return;
      const letter=e.key.toUpperCase();if(/^[A-Z]$/.test(letter)){const tile=$$('.letter-tile:not(:disabled)').find(b=>b.dataset.letter===letter);if(tile){e.preventDefault();tile.click();}}
      if(e.key==='Backspace'){const del=$('#delete-btn');if(del){e.preventDefault();del.click();}}
      if(e.key==='Enter'){const check=$('#check-btn');if(check){e.preventDefault();check.click();}}
    });
    const tip=$('#type-word-panel') || $('#answer-slots')?.parentElement;
    if(tip&&!$('.learnova-keyboard-tip')){const p=document.createElement('p');p.className='learnova-keyboard-tip';p.textContent='Cara lain: ketik huruf pada keyboard. Backspace untuk menghapus, Enter untuk memeriksa.';tip.appendChild(p);}
  }




  function syncContrastButton(){
    let stored={};try{stored=JSON.parse(localStorage.getItem('learnovaAccessibility')||'{}')}catch(_){}
    const active=!!stored.contrast;
    document.documentElement.classList.toggle('learnova-comfort-contrast',active);
    $$('button').filter(b=>{
      const label=(b.innerText||'').replace(/\s+/g,' ').trim().toLowerCase();
      const aria=(b.getAttribute('aria-label')||'').toLowerCase();
      return label.includes('kontras nyaman')||aria.includes('kontras nyaman')||b.title?.includes('Kontras Nyaman');
    }).forEach(b=>{
      b.classList.toggle('learnova-contrast-on',active);
      b.setAttribute('aria-pressed',String(active));
      b.setAttribute('data-state',active?'on':'off');
      b.title=active?'Kontras Nyaman aktif. Klik untuk menonaktifkan.':'Kontras Nyaman nonaktif. Klik untuk mengaktifkan.';
    });
  }
  syncContrastButton();
  document.addEventListener('click',e=>{
    const b=e.target.closest('button');
    if(!b)return;
    const label=(b.innerText||'').replace(/\s+/g,' ').trim().toLowerCase();
    const aria=(b.getAttribute('aria-label')||'').toLowerCase();
    if(label.includes('kontras nyaman')||aria.includes('kontras nyaman')||b.title?.includes('Kontras Nyaman')){
      window.setTimeout(syncContrastButton,40);
    }
  },true);

  const pageName=location.pathname.split('/').pop()||'index.php';
  const navPage={
    'index.php':'beranda','home-high-contrast.php':'beranda','screen-index.php':'beranda',
    'jelajahi-aktivitas.php':'jelajahi-belajar','learning-hub.php':'jelajahi-belajar',
    'perjalanan-belajarku.php':'perjalanan-belajar','panduan-belajar.php':'panduan',
    'panduan-orang-tua-guru.php':'panduan','tentang-learnova.php':'tentang',
    'pengaturan-aksesibilitas.php':'panduan','pengaturan-aksesibilitas-kontras-tinggi.php':'panduan'
  };
  const exactDest={
    'beranda':'index.php','jelajahi-belajar':'jelajahi-aktivitas.php',
    'perjalanan-belajar':'perjalanan-belajarku.php','panduan':'panduan-belajar.php',
    'tentang':'tentang-learnova.php','profil-anak':'profil-belajarku.php'
  };
  $$('header nav a[data-path]').forEach(a=>{
    const key=a.dataset.path;
    if(exactDest[key])a.setAttribute('href',exactDest[key]);
    const current=navPage[pageName]===key;
    a.classList.toggle('learnova-nav-active',current);
    if(current)a.setAttribute('aria-current','page');else a.removeAttribute('aria-current');
  });

})();
