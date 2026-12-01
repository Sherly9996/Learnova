var lnvIcon=(name,fill)=>{const i=document.createElement('span');i.className='material-symbols-outlined lnv-ico'+(fill?' lnv-fill':'');i.setAttribute('aria-hidden','true');i.textContent=name;return i};
(() => {
  'use strict';
  const file=location.pathname.split('/').pop()||'';
  const setText=(el,value)=>{if(el)el.textContent=String(value);};
  const emptyNode=(message)=>{
    const p=document.createElement('p');
    p.className='last-learned-empty bg-surface-container-lowest rounded-DEFAULT p-space-md text-on-surface-variant';
    p.setAttribute('role','status');p.textContent=message;return p;
  };
  const renderRecentStarted=(items)=>{
    const list=document.getElementById('last-learned-list');if(!list)return;
    list.replaceChildren();
    if(!items||!items.length){list.append(emptyNode('Belum ada aktivitas. Aktivitas yang kamu mulai akan muncul di sini.'));return;}
    items.slice(0,2).forEach(item=>{
      const a=document.createElement('a');a.className='last-learned-card bg-surface-container-lowest p-space-md rounded-DEFAULT shadow-sm flex items-center justify-between gap-space-md hover:shadow-md transition-shadow group';a.href=item.url||'#';
      const left=document.createElement('div');left.className='flex items-center gap-space-md min-w-0';
      const icon=document.createElement('div');icon.className='w-14 h-14 rounded-DEFAULT bg-surface-container flex items-center justify-center shrink-0';icon.replaceChildren(lnvIcon(item.category==='reading-buddy'?'menu_book':item.category==='number-explorer'?'calculate':'edit_note'));
      const text=document.createElement('div');text.className='flex flex-col min-w-0';
      const meta=document.createElement('span');meta.className='font-label-sm text-label-sm text-primary';meta.textContent=(item.category==='reading-buddy'?'Membaca':item.category==='number-explorer'?'Berhitung':'Menulis')+' • '+Number(item.progress_percent||0)+'%';
      const title=document.createElement('span');title.className='font-headline-sm text-headline-sm text-on-surface truncate';title.textContent=item.name;
      text.append(meta,title);left.append(icon,text);
      const arrow=document.createElement('span');arrow.className='w-12 h-12 rounded-full bg-surface-container text-primary flex items-center justify-center shrink-0';arrow.textContent='→';
      a.append(left,arrow);list.append(a);
    });
  };
  fetch('api/progress.php',{credentials:'same-origin',headers:{'Accept':'application/json'}})
    .then(r=>{if(!r.ok)throw new Error('progress unavailable');return r.json();})
    .then(data=>{
      if(!data||!data.ok||!data.progress)throw new Error('no progress payload');
      const p=data.progress;
      document.querySelectorAll('[data-learner-stars],header [title="Total Bintang Belajar"] .font-bold').forEach(el=>setText(el,p.stars??0));
      if(file==='learning-hub.php'){
        const heading=[...document.querySelectorAll('h4,h3,h2')].find(el=>/jejak prestasi terakhirmu/i.test(el.textContent));
        const grid=heading?.closest('section')?.querySelector('.grid');
        if(grid){
          grid.replaceChildren();
          const recent=p.recent||[];
          if(!recent.length)grid.append(emptyNode('Belum ada aktivitas yang tercatat. Aktivitas yang kamu selesaikan akan muncul di sini.'));
          else recent.slice(0,3).forEach(item=>{
            const card=document.createElement('div');card.className='bg-surface-container-low p-space-sm rounded-lg flex items-center gap-space-sm';
            const icon=document.createElement('div');icon.className='w-10 h-10 rounded-full bg-surface-container-lowest flex items-center justify-center text-lg shrink-0';icon.replaceChildren(lnvIcon(item.category==='reading-buddy'?'menu_book':item.category==='number-explorer'?'calculate':'edit_note'));
            const content=document.createElement('div');content.className='flex flex-col min-w-0 flex-1';
            const name=document.createElement('span');name.className='font-label-md text-label-md text-on-surface font-bold';name.textContent=item.name;
            const meta=document.createElement('span');meta.className='font-label-sm text-label-sm text-on-surface-variant';meta.textContent=`${item.correct_count}/${item.total_questions} jawaban benar • ${new Date(String(item.created_at).replace(' ','T')).toLocaleDateString('id-ID')}`;
            content.append(name,meta);card.append(icon,content);grid.append(card);
          });
        }
      }
      if(file==='profil-belajarku.php'){
        const heading=[...document.querySelectorAll('h3')].find(el=>/setiap langkah kecil itu berarti/i.test(el.textContent));
        const panel=heading?.parentElement;
        const message=panel?.querySelector('p');
        const hasStarted=Object.keys(p.activity_progress||{}).length>0;
        setText(message,hasStarted?'Perjalanan belajarmu sudah tercatat. Lanjutkan dengan ritme yang paling nyaman untukmu.':'Mulai dari satu aktivitas kecil. Perjalanan belajarmu akan tercatat di sini setelah kamu mulai belajar.');
      }
      if(file==='jelajahi-aktivitas.php'){
        const streakLabel=[...document.querySelectorAll('span')].find(el=>el.textContent.trim()==='Semangat Belajar');
        if(streakLabel)setText(streakLabel.parentElement.querySelector('.font-headline-sm'),`${p.streak||0} Hari Berturut-turut`);
        document.querySelectorAll('[data-activity-card]').forEach(card=>{
          const slug=card.dataset.activitySlug||card.querySelector('a[href]')?.getAttribute('href')||'';
          const stat=p.activity_progress?.[slug]||{progress_percent:0,completed_count:0};
          const percent=Math.max(0,Math.min(100,Number(stat.progress_percent)||0));
          const spans=[...card.querySelectorAll('span')];
          const pct=spans.find(el=>/^\d+%$/.test(el.textContent.trim()));
          setText(pct,percent+'%');
          const bars=[...card.querySelectorAll('[style*="width:"]')];
          const bar=bars[bars.length-1];if(bar)bar.style.width=percent+'%';
          card.dataset.learnerProgress=String(percent);
          const link=card.querySelector('a[href]');
          if(link&&percent>0){
            const label=[...link.querySelectorAll('span')].find(el=>/Mulai Aktivitas|Lanjutkan Aktivitas/i.test(el.textContent));
            if(label)label.textContent='Lanjutkan Aktivitas';
          }
        });
        renderRecentStarted(p.recent_started||[]);
        fetch('api/stories.php',{credentials:'same-origin',headers:{'Accept':'application/json'}})
          .then(r=>r.ok?r.json():null).then(storyData=>{
            const first=storyData?.stories?.[0];if(!first?.cover_image)return;
            document.querySelectorAll('[data-activity-card="reading-buddy"] img').forEach(img=>{img.src=first.cover_image;img.alt=first.alt||first.title;});
          }).catch(()=>{});
      }
    })
    .catch(()=>{
      document.querySelectorAll('[data-learner-stars],header [title="Total Bintang Belajar"] .font-bold').forEach(el=>setText(el,0));
      if(file==='jelajahi-aktivitas.php'){
        document.querySelectorAll('[data-activity-card]').forEach(card=>{
          const pct=[...card.querySelectorAll('span')].find(el=>/^\d+%$/.test(el.textContent.trim()));setText(pct,'0%');
          const bars=[...card.querySelectorAll('[style*="width:"]')];if(bars.length)bars[bars.length-1].style.width='0%';
        });
        renderRecentStarted([]);
      }
    });
})();
