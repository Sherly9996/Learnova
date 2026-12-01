(() => {
  'use strict';
  const page=(document.body.dataset.learnovaPage||location.pathname.split('/').pop()||'').replace(/\.php$/,'');
  let data=null,kind='';
  try{
    if(page==='hasil-reading-buddy'){data=JSON.parse(sessionStorage.getItem('learnovaReadingResult')||'null');kind='Reading Buddy';}
    else if(page==='hasil-number-explorer'){data=JSON.parse(localStorage.getItem('learnovaMathResult')||'null');kind='Number Explorer';}
    else if(page==='hasil-writing-studio'){data=JSON.parse(localStorage.getItem('learnovaWritingResult')||'null');kind='Writing Studio';}
  }catch(_){data=null;}
  if(!data)return;
  const correct=Number(data.correct??data.score??0),total=Math.max(0,Number(data.total||0)),stars=Math.max(0,Number(data.stars_awarded??(kind==='Number Explorer'?20:2))),percent=total?Math.round(correct/total*100):0;
  const main=document.querySelector('main');if(!main)return;
  const summary=document.createElement('section');summary.className='learnova-result-summary';summary.setAttribute('aria-live','polite');
  const title=document.createElement('h2');title.textContent='Hasil '+kind;
  const score=document.createElement('p');score.className='result-score';score.textContent=`${correct} dari ${total} soal benar`;
  const desc=document.createElement('p');desc.textContent=`Akurasi ${percent}%. Hasil latihan berhasil ditampilkan.`;
  const meta=document.createElement('div');meta.className='result-meta';
  const pct=document.createElement('span');pct.textContent=`Akurasi ${percent}%`;
  const star=document.createElement('span');star.textContent=`${stars} bintang`;
  const q=document.createElement('span');q.textContent=`${total} soal`;
  meta.append(pct,star,q);summary.append(title,score,desc,meta);
  const crumb=main.querySelector('.learnova-page-breadcrumb');if(crumb)crumb.insertAdjacentElement('afterend',summary);else main.prepend(summary);
  main.querySelectorAll('section').forEach(section=>{
    if(section===summary)return;
    const txt=(section.innerText||'').toLowerCase();
    if(txt.includes('ringkasan belajar')||txt.includes('apa yang sudah kamu kuasai'))section.hidden=true;
  });
  const starCounter=document.getElementById('star-counter');if(starCounter)starCounter.textContent='+'+stars+' Bintang';
  const resultPercent=main.querySelector('[data-result-percent]');if(resultPercent)resultPercent.textContent=percent+'%';
  main.querySelectorAll('circle[stroke-dasharray]').forEach(circle=>{
    const circumference=Number(String(circle.getAttribute('stroke-dasharray')||'').split(/[ ,]+/)[0]);
    if(Number.isFinite(circumference)&&circumference>0)circle.setAttribute('stroke-dashoffset',String(circumference*(1-percent/100)));
  });
  main.querySelectorAll('*').forEach(el=>{
    if(el.children.length) return;
    const raw=(el.textContent||'').trim();
    if(/^\d+ dari \d+ soal$/i.test(raw))el.textContent=`${correct} dari ${total} soal`;
    else if(/^\d+ Soal Selesai$/i.test(raw))el.textContent=`${total} Soal Selesai`;
    else if(/^\+?\d+ Bintang$/i.test(raw))el.textContent=`+${stars} Bintang`;
    else if(/^\d+%$/.test(raw))el.textContent=percent+'%';
  });
})();
