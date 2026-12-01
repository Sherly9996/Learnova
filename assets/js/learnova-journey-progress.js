var lnvIcon=(name,fill)=>{const i=document.createElement('span');i.className='material-symbols-outlined lnv-ico'+(fill?' lnv-fill':'');i.setAttribute('aria-hidden','true');i.textContent=name;return i};
(async()=>{
 'use strict';
 const page=location.pathname.split('/').pop()||'';
 if(page!=='perjalanan-belajarku.php')return;
 const $=(s,r=document)=>r.querySelector(s);
 const $$=(s,r=document)=>[...r.querySelectorAll(s)];
 const setText=(el,v)=>{if(el)el.textContent=String(v);};
 const categoryNames={'reading-buddy':'Reading Buddy','number-explorer':'Number Explorer','writing-studio':'Writing Studio'};
 const targets={'reading-buddy':8,'number-explorer':8,'writing-studio':5};
 const badgeRules=[
  {name:'Pembaca Tenang',condition:p=>p.studios['reading-buddy'].attempts>=5,remaining:p=>Math.max(0,5-p.studios['reading-buddy'].attempts)+' cerita lagi'},
  {name:'Ritme Hangat',condition:p=>p.streak>=5,remaining:p=>Math.max(0,5-p.streak)+' hari lagi'},
  {name:'Penjelajah Angka',condition:p=>p.studios['number-explorer'].attempts>=10,remaining:p=>Math.max(0,10-p.studios['number-explorer'].attempts)+' latihan lagi'},
  {name:'Penulis Rapi',condition:p=>p.studios['writing-studio'].attempts>=3,remaining:p=>Math.max(0,3-p.studios['writing-studio'].attempts)+' latihan lagi'},
  {name:'Bintang 150',condition:p=>p.stars>=150,remaining:p=>Math.max(0,150-p.stars)+' bintang lagi'},
  {name:'Sahabat Kata',condition:p=>p.studios['reading-buddy'].attempts>=10&&p.studios['writing-studio'].attempts>=5,remaining:p=>`${Math.max(0,10-p.studios['reading-buddy'].attempts)} cerita + ${Math.max(0,5-p.studios['writing-studio'].attempts)} latihan menulis lagi`}
 ];
 const clearRecent=()=>{
  const section=$$('h2').find(h=>h.textContent.trim()==='Aktivitas Terakhir Selesai')?.closest('section');
  if(section){const card=section.querySelector('.bg-surface-container-lowest');if(card){const title=card.querySelector('h3');const desc=card.querySelector('h3 + p');setText(title,'Belum ada aktivitas');setText(desc,'Aktivitas yang kamu selesaikan akan muncul di sini.');card.querySelectorAll('img,a,.bg-primary-fixed,.text-tertiary,.flex.items-center.justify-between.bg-surface-container-low').forEach(el=>el.hidden=true);}}
  const historyHeading=$$('h2').find(h=>h.textContent.trim()==='Riwayat Belajar');
  const section2=historyHeading?.closest('section');
  const wrap=section2&&$$('div',section2).find(el=>el.classList.contains('flex')&&el.classList.contains('flex-col')&&el.classList.contains('gap-space-sm')&&!el.querySelector('h2'));
  if(wrap)wrap.replaceChildren(Object.assign(document.createElement('p'),{className:'bg-surface-container-lowest rounded-lg p-space-md text-on-surface-variant',textContent:'Belum ada riwayat belajar.'}));
 };
 const renderBadges=p=>{
  const grid=$('#learnova-achievement-grid');if(!grid)return;
  const cards=[...grid.children];let unlocked=0;
  cards.forEach((card,i)=>{
   const rule=badgeRules[i];if(!rule)return;
   const yes=!!rule.condition(p);if(yes)unlocked++;
   card.classList.toggle('opacity-60',!yes);
   card.classList.toggle('bg-surface-container-lowest',yes);
   card.classList.toggle('bg-surface-container',!yes);
   const icon=card.querySelector('.material-symbols-outlined');
   if(icon){icon.textContent=yes?['emoji_events','wb_sunny','extension','draw','star','auto_awesome'][i]:'lock';icon.style.fontVariationSettings=yes?"'FILL' 1":"'FILL' 0";}
   const spans=[...card.querySelectorAll('span')].filter(s=>!s.classList.contains('material-symbols-outlined'));
   if(spans[0]){spans[0].textContent=rule.name;spans[0].classList.add('learnova-badge-name');}
   if(spans[1]){spans[1].textContent=yes?'Terbuka':rule.remaining(p);spans[1].classList.add('learnova-badge-detail');}
   card.setAttribute('aria-label',rule.name+(yes?' — lencana terbuka':' — '+rule.remaining(p)));
  });
  const summary=$$('span').find(s=>/dari 6 lencana telah terbuka/i.test(s.textContent));
  setText(summary,`${unlocked} dari 6 lencana telah terbuka`);
 };
 const renderRecent=p=>{
  const section=$$('h2').find(h=>h.textContent.trim()==='Aktivitas Terakhir Selesai')?.closest('section');
  const recent=p.recent||[];
  if(!section)return;
  const card=section.querySelector('.bg-surface-container-lowest');if(!card)return;
  const title=card.querySelector('h3'),desc=card.querySelector('h3 + p');
  const chip=card.querySelector('.bg-primary-fixed');
  const reward=card.querySelector('.text-tertiary');
  const date=card.querySelector('.bg-surface-container-low');
  const link=card.querySelector('a');
  [card.querySelector('img'),chip,reward,date,link].forEach(el=>{if(el)el.hidden=true;});
  if(!recent.length){clearRecent();return;}
  const r=recent[0];
  [card.querySelector('img'),chip,reward,date,link].forEach(el=>{if(el)el.hidden=false;});
  setText(title,r.name);
  setText(desc,`Kamu menyelesaikan ${r.name} dengan ${r.correct_count} dari ${r.total_questions} jawaban benar.`);
  setText(chip,categoryNames[r.category]||r.category);
  if(reward){reward.textContent='+'+(r.stars_awarded||0)+' Bintang ';reward.append(lnvIcon('star',1));}
  setText(date,'Selesai '+new Date(String(r.created_at).replace(' ','T')).toLocaleString('id-ID',{dateStyle:'medium',timeStyle:'short'})+' WIB');
  if(link){link.hidden=false;link.href=r.category==='reading-buddy'?'reading-buddy-baca-cerita.php':r.category==='number-explorer'?'number-explorer-ayo-belajar-penjumlahan.php':'writing-studio-susun-kata-bola.php';link.textContent='Ulangi';}
  card.querySelector('img')?.removeAttribute('hidden');
 };
 const renderHistory=p=>{
  const heading=$$('h2').find(h=>h.textContent.trim()==='Riwayat Belajar');const section=heading?.closest('section');if(!section)return;
  const wrap=$$('div',section).find(el=>el.classList.contains('flex')&&el.classList.contains('flex-col')&&el.classList.contains('gap-space-sm')&&!el.querySelector('h2'));if(!wrap)return;
  wrap.replaceChildren();
  const recent=p.recent||[];
  if(!recent.length){wrap.append(Object.assign(document.createElement('p'),{className:'bg-surface-container-lowest rounded-lg p-space-md text-on-surface-variant',textContent:'Belum ada riwayat belajar. Mulai aktivitas pertamamu untuk mengisi perjalanan belajar ini.'}));return;}
  recent.forEach(r=>{
   const row=document.createElement('div');row.className='bg-surface-container-lowest rounded-lg p-space-md shadow-sm flex items-center justify-between gap-space-md';
   const left=document.createElement('div');left.className='flex items-center gap-space-md min-w-0';
   const icon=document.createElement('div');icon.className='w-12 h-12 rounded-DEFAULT bg-primary-fixed text-primary flex items-center justify-center shrink-0';icon.replaceChildren(lnvIcon(r.category==='reading-buddy'?'menu_book':r.category==='number-explorer'?'calculate':'edit_note'));
   const content=document.createElement('div');content.className='flex flex-col min-w-0';
   const name=document.createElement('span');name.className='font-headline-sm text-headline-sm text-on-surface truncate';name.textContent=r.name;
   const meta=document.createElement('span');meta.className='font-body-md text-body-md text-on-surface-variant truncate';meta.textContent=(categoryNames[r.category]||r.category)+' • '+new Date(String(r.created_at).replace(' ','T')).toLocaleDateString('id-ID');
   content.append(name,meta);left.append(icon,content);
   const score=document.createElement('span');score.className='px-space-sm py-space-xs bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm rounded-full shrink-0';score.textContent='+'+(r.stars_awarded||0)+' ';score.append(lnvIcon('star',1));
   row.append(left,score);wrap.append(row);
  });
 };
 try{
  const response=await fetch('api/progress.php',{credentials:'same-origin',headers:{'Accept':'application/json'}});
  if(!response.ok)throw new Error('progress unavailable');
  const data=await response.json();if(!data.ok||!data.progress)throw new Error('progress missing');
  const p=data.progress;
  const star=$('header [title="Total Bintang Belajar"] .font-bold');setText(star,p.stars||0);
  const labels=$$('main span');
  const setStat=(label,value)=>{const el=labels.find(x=>x.textContent.trim()===label);if(el){const card=el.parentElement.parentElement;setText(card.querySelector('.font-display-lg'),value);}};
  setStat('Total Bintang',p.stars||0);setStat('Aktivitas Selesai',p.activities||0);setStat('Ritme Belajar',(p.streak||0)+' Hari');
  const overall=labels.find(x=>/^\d+%$/.test(x.textContent.trim())&&x.closest('main'));if(overall){setText(overall,(p.progress||0)+'%');const bar=overall.parentElement.parentElement.querySelector('[style*="width:"]');if(bar)bar.style.width=(p.progress||0)+'%';}
  for(const [key,target] of Object.entries(targets)){
   const h=$$('h3').find(x=>x.textContent.trim()===categoryNames[key]);if(!h)continue;
   let card=h;for(let i=0;i<7&&card&&!card.querySelector('[style*="width:"]');i++)card=card.parentElement;
   const stats=p.studios[key]||{attempts:0};const done=Math.min(target,Number(stats.attempts||0));const percent=Math.round(done/target*100);
   if(card){const spans=$$('span',card);const count=spans.find(x=>/dari \d+ Selesai/.test(x.textContent));setText(count,`${done} dari ${target} Selesai`);const pct=spans.find(x=>/^\d+%$/.test(x.textContent.trim()));setText(pct,percent+'%');const bar=card.querySelector('[style*="width:"]');if(bar)bar.style.width=percent+'%';const last=spans.find(x=>x.textContent.trim().startsWith('Terakhir:'));setText(last,stats.attempts?'Terakhir: '+stats.attempts+' sesi tercatat':'Belum ada aktivitas');}
  }
  renderBadges(p);renderRecent(p);renderHistory(p);
  const note=$$('main span').find(x=>x.textContent.trim()==='Langkahmu sangat mantap!');if(note&&p.activities===0)setText(note,'Progres akan dimulai setelah aktivitas pertamamu.');
  const focus=$$('main span').find(x=>x.textContent.trim().startsWith('Fokus Minggu Ini:'));if(focus&&p.activities===0)setText(focus,'Mulai dari aktivitas pilihanmu');
  const name=$('[data-learner-name]');if(name)setText(name,data.name||'Sahabat Learnova');
 }catch(e){
  setText($('header [title="Total Bintang Belajar"] .font-bold'),0);
  renderBadges({stars:0,streak:0,studios:{'reading-buddy':{attempts:0},'number-explorer':{attempts:0},'writing-studio':{attempts:0}}});
  clearRecent();console.warn('LEARNOVA journey progress unavailable',e);
 }
})();
