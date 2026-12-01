(() => {
  'use strict';
  const routes = {
    reading: 'reading-buddy-pengenalan.php',
    readingStory: 'reading-buddy-baca-cerita.php',
    number: 'number-explorer-pengenalan.php',
    numberAdd: 'number-explorer-ayo-belajar-penjumlahan.php',
    writing: 'writing-studio-ayo-menulis.php',
    writingWords: 'writing-studio-susun-kata-bola.php',
    parentGuide: 'panduan-orang-tua-guru.php',
    accessibility: 'pengaturan-aksesibilitas.php',
    profile: 'profil-belajarku.php'
  };
  const page = location.pathname.split('/').pop() || 'index.php';
  const isJourney = page === 'perjalanan-belajarku.php';
  const isExplore = page === 'jelajahi-aktivitas.php';
  const text = el => (el?.innerText || el?.textContent || '').replace(/\s+/g, ' ').trim().toLowerCase();
  const destinationFor = (key, link) => {
    const label = text(link);
    if (key === 'reading-buddy') {
      if (isJourney && (label.includes('lanjutkan') || label.includes('baca ulang'))) return routes.readingStory;
      if (isExplore && label.includes('mulai aktivitas')) return routes.readingStory;
      return routes.reading;
    }
    if (key === 'number-explorer') {
      if (isJourney && (label.includes('lanjutkan') || label.includes('mulai aktivitas'))) return routes.numberAdd;
      if (isExplore && label.includes('mulai aktivitas')) return routes.numberAdd;
      return routes.number;
    }
    if (key === 'writing-studio') {
      if (isJourney && label.includes('lanjutkan')) return routes.writingWords;
      if (isExplore && label.includes('mulai aktivitas')) return routes.writingWords;
      return routes.writing;
    }
    return null;
  };

  document.querySelectorAll('a[data-path]').forEach(link => {
    const destination = destinationFor(link.dataset.path, link);
    if (destination) link.href = destination;
  });
  document.querySelectorAll('a[href="#"]').forEach(link => {
    const label = text(link);
    const destination = destinationFor(link.dataset.path, link) ||
      (label.includes('coba reading buddy') ? routes.reading :
       label.includes('coba number explorer') ? routes.number :
       label.includes('coba writing studio') ? routes.writing :
       label.includes('baca panduan orang tua') ? routes.parentGuide :
       label.includes('ubah profil') ? routes.profile :
       label.includes('aksesibilitas') ? routes.accessibility : null);
    if (destination) link.href = destination;
  });

  document.querySelectorAll('.activity-start-btn').forEach((button, index) => {
    let card = button.closest('.group, article');
    if (!card) {
      card = button.parentElement;
      for (let i = 0; i < 7 && card && !/petualangan|taman angka|menyusun kata|writing studio|reading buddy/i.test(text(card)); i++) card = card.parentElement;
    }
    const cardText = text(card);
    let destination = routes.readingStory;
    if (/number explorer|taman angka|penjumlahan|berhitung|angka/.test(cardText)) destination = routes.numberAdd;
    else if (/writing studio|menyusun kata|menulis|bola/.test(cardText)) destination = routes.writingWords;
    else if (index === 1) destination = routes.numberAdd;
    else if (index >= 2) destination = routes.writingWords;
    button.dataset.learnovaDestination = destination;
    button.addEventListener('click', event => {
      event.preventDefault();
      event.stopImmediatePropagation();
      location.href = destination;
    }, true);
  });

  const activeMap = {
    'index.php': 'beranda', 'home-high-contrast.php': 'beranda', 'learning-hub.php': 'beranda',
    'jelajahi-aktivitas.php': 'jelajahi-belajar', 'perjalanan-belajarku.php': 'perjalanan-belajar',
    'panduan-belajar.php': 'panduan', 'panduan-orang-tua-guru.php': 'panduan',
    'tentang-learnova.php': 'tentang', 'profil-belajarku.php': 'profil-anak',
    'pilih-profil-belajar.php': 'beranda', 'pengaturan-aksesibilitas.php': 'panduan',
    'pengaturan-aksesibilitas-kontras-tinggi.php': 'panduan'
  };
  const active = activeMap[page] || (/^(reading-buddy|number-explorer|writing-studio|hasil-)/.test(page) ? 'jelajahi-belajar' : null);
  document.querySelectorAll('header nav a[data-path]').forEach(link => {
    const current = link.dataset.path === active;
    link.classList.toggle('learnova-nav-active', current);
    if (current) link.setAttribute('aria-current', 'page'); else link.removeAttribute('aria-current');
  });

  const contrastButton = [...document.querySelectorAll('button')].find(button => /kontras nyaman/i.test(text(button)) || /kontras nyaman/i.test(button.getAttribute('aria-label') || ''));
  const readButton = [...document.querySelectorAll('button')].find(button => /baca nyaring/i.test(text(button)));
  function syncContrast() {
    let prefs = {};
    try { prefs = JSON.parse(localStorage.getItem('learnovaAccessibility') || '{}'); } catch (_) {}
    const enabled = !!prefs.contrast;
    document.documentElement.classList.toggle('learnova-comfort-contrast', enabled);
    if (contrastButton) {
      contrastButton.classList.toggle('learnova-contrast-on', enabled);
      contrastButton.setAttribute('aria-pressed', String(enabled));
      contrastButton.dataset.state = enabled ? 'on' : 'off';
    }
  }
  syncContrast();
  if (contrastButton) contrastButton.addEventListener('click', () => window.setTimeout(syncContrast, 60));

})();
