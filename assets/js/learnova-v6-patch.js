(()=>{
 const file=location.pathname.split('/').pop();
 document.addEventListener('click',e=>{const b=e.target.closest('button');if(!b)return;const label=(b.textContent||'').trim().toLowerCase();if(!label.includes('baca nyaring'))return;setTimeout(()=>{if(!window.speechSynthesis?.speaking){const sel=window.getSelection()?.toString().trim();if(!sel){let msg=document.querySelector('.learnova-voice-status');if(!msg){msg=document.createElement('div');msg.className='learnova-voice-status';msg.setAttribute('role','status');document.body.append(msg);}msg.textContent='Sorot atau pilih teks yang ingin dibacakan terlebih dahulu.';} }},80);},true);
 const slower=document.getElementById('learnova-slower-toggle'); if(slower){const ic=document.createElement('span');ic.className='material-symbols-outlined lnv-ico';ic.setAttribute('aria-hidden','true');ic.textContent='slow_motion_video';slower.replaceChildren(ic,document.createTextNode(localStorage.getItem('learnovaSpeechSlow')==='1'?'Baca lebih pelan: Aktif':'Baca lebih pelan'));}
 fetch('api/progress.php',{credentials:'same-origin'}).then(r=>r.json()).then(d=>{if(d?.ok)document.querySelectorAll('header nav a').forEach(a=>{if(/masuk\s*\/\s*daftar/i.test(a.textContent))a.remove();});}).catch(()=>{});
 if(file==='profil-belajarku.php'){
   fetch('api/progress.php',{credentials:'same-origin'}).then(r=>r.json()).then(d=>{if(!d?.ok||!d.progress)return;const p=d.progress;const labels=[...document.querySelectorAll('span')].filter(x=>/hari belajar/i.test(x.textContent));const card=labels.find(x=>x.textContent.trim()==='Hari Belajar')?.parentElement;const val=card?.querySelector('.font-display-lg');if(val)val.textContent=p.streak||0;const desc=card?.querySelector('span:last-child');if(desc)desc.textContent=(p.streak||0)?`${p.streak} hari aktivitas belajar tercatat`:'Hari belajar akan tercatat setelah kamu mulai beraktivitas';document.querySelectorAll('[data-learner-stars]').forEach(x=>x.textContent=p.stars||0);}).catch(()=>{});
   document.querySelectorAll('.avatar-option img').forEach(img=>{img.style.objectFit='contain';img.style.width='100%';img.style.height='100%';});
 }
 if(file==='reading-buddy-baca-cerita.php'){
   document.getElementById('story-pause')?.remove();document.querySelector('.story-playback')?.remove();
 }
 if(file==='number-explorer-ayo-belajar-penjumlahan.php'){
   const check=document.getElementById('mathCheck');if(check){check.addEventListener('click',()=>{setTimeout(()=>{if(check.textContent.trim()==='Lanjut →')check.textContent='Pertanyaan berikutnya →';},0);});check.addEventListener('click',()=>{if(check.textContent.includes('Pertanyaan berikutnya'))check.textContent='Lanjut →';},true);}
 }
 const trackedActivityPages={
  'reading-buddy-pengenalan.php':'reading-buddy-pengenalan.php',
  'reading-buddy-baca-cerita.php':'reading-buddy-baca-cerita.php',
  'reading-buddy-yuk-ingat-ceritanya.php':'reading-buddy-yuk-ingat-ceritanya.php',
  'hasil-reading-buddy.php':'hasil-reading-buddy.php',
  'number-explorer-pengenalan.php':'number-explorer-pengenalan.php',
  'number-explorer-ayo-belajar-penjumlahan.php':'number-explorer-ayo-belajar-penjumlahan.php',
  'number-explorer-belajar-pengurangan.php':'number-explorer-belajar-pengurangan.php',
  'hasil-number-explorer.php':'hasil-number-explorer.php',
  'writing-studio-ayo-menulis.php':'writing-studio-ayo-menulis.php',
  'writing-studio-susun-kata-bola.php':'writing-studio-susun-kata-bola.php',
  'writing-studio-menulis-terpandu.php':'writing-studio-menulis-terpandu.php',
  'writing-studio-latihan-menulis-huruf.php':'writing-studio-latihan-menulis-huruf.php',
  'hasil-writing-studio.php':'hasil-writing-studio.php'
 };
 const activitySlug=trackedActivityPages[file];
 if(activitySlug){
   fetch('api/progress.php',{credentials:'same-origin',headers:{'Accept':'application/json'}})
    .then(r=>r.json()).then(d=>{
      if(!d?.ok)return;
      return fetch('api/activity-progress.php',{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','Accept':'application/json'},body:JSON.stringify({activity_slug:activitySlug})});
    }).catch(()=>{});
 }
})();
