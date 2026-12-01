(async()=>{
 'use strict';
 const defaults={friendlyFont:false,warmBackground:false,lineGuide:false,readAloud:true};
 const csrf=document.querySelector('meta[name="csrf-token"]')?.content||'';
 const buttons=[...document.querySelectorAll('.pref-toggle[data-preference]')];
 let prefs={...defaults};
 const readLocal=()=>{try{return JSON.parse(localStorage.getItem('learnovaAccessibility')||'{}')}catch(_){return {}}};
 const writeLocal=()=>{try{const a={...readLocal(),friendlyFont:!!prefs.friendlyFont,contrast:!!prefs.warmBackground,lineSpacing:!!prefs.lineGuide};localStorage.setItem('learnovaAccessibility',JSON.stringify(a));localStorage.setItem('learnovaReadAloudEnabled',prefs.readAloud?'1':'0');}catch(_){}};
 function renderButton(button){
  const key=button.dataset.preference,active=!!prefs[key];
  button.dataset.active=String(active);button.setAttribute('aria-pressed',String(active));
  const status=button.querySelector('.pref-status'),icon=button.querySelector('.pref-icon');
  if(status){status.textContent=active?'Aktif':'Nonaktif';status.classList.toggle('text-primary',active);status.classList.toggle('text-on-surface-variant',!active);}
  if(icon){icon.textContent=active?'check_circle':'radio_button_unchecked';icon.classList.toggle('text-primary',active);icon.classList.toggle('text-outline',!active);icon.style.fontVariationSettings=active?"'FILL' 1":"'FILL' 0";}
  button.classList.toggle('is-active',active);
 }
 function apply(){
  document.documentElement.classList.toggle('learnova-friendly-font',!!prefs.friendlyFont);
  document.documentElement.classList.toggle('learnova-comfort-contrast',!!prefs.warmBackground);
  document.documentElement.classList.toggle('learnova-line-guide',!!prefs.lineGuide);
  writeLocal();
  let ruler=document.getElementById('learnova-reading-ruler');
  if(prefs.lineGuide&&!ruler){ruler=document.createElement('div');ruler.id='learnova-reading-ruler';ruler.setAttribute('aria-hidden','true');document.body.appendChild(ruler);}
  if(ruler)ruler.hidden=!prefs.lineGuide;
  const speechButtons=[...document.querySelectorAll('button')].filter(b=>{
    const t=(b.textContent||'').toLowerCase(),a=(b.getAttribute('aria-label')||'').toLowerCase();
    return b.id==='read-aloud'||b.id==='reading-speak-selection'||t.includes('baca nyaring')||a.includes('baca nyaring')||t.includes('dengarkan cerita');
  });
  speechButtons.forEach(b=>{b.disabled=!prefs.readAloud;b.setAttribute('aria-disabled',String(!prefs.readAloud));if(!prefs.readAloud)b.title='Baca Nyaring dinonaktifkan dari Preferensi Profil.';else if(b.title==='Baca Nyaring dinonaktifkan dari Preferensi Profil.')b.removeAttribute('title');});
  buttons.forEach(renderButton);
 }
 const showStatus=(message,error=false)=>{
  let el=document.getElementById('profile-preference-status');
  if(!el){el=document.createElement('p');el.id='profile-preference-status';el.setAttribute('role',error?'alert':'status');el.className='profile-preference-status';document.querySelector('.pref-toggle')?.parentElement?.insertAdjacentElement('afterend',el);}
  el.textContent=message;el.classList.toggle('is-error',error);
 };
 try{
  const response=await fetch('api/profile.php',{credentials:'same-origin',headers:{'Accept':'application/json'}});
  const data=await response.json();if(!response.ok||!data.success)throw new Error(data.message||'Preferensi belum dapat dimuat.');
  prefs={...defaults,...data.preferences};apply();
 }catch(e){
  prefs={...defaults,...readLocal(),warmBackground:!!readLocal().contrast,lineGuide:!!readLocal().lineSpacing};
  apply();showStatus('Preferensi lokal ditampilkan. Perubahan akan tersimpan ke akun saat koneksi database tersedia.',true);
 }
 buttons.forEach(button=>button.addEventListener('click',async()=>{
  const key=button.dataset.preference;if(!(key in prefs))return;
  const old={...prefs};prefs[key]=!prefs[key];apply();button.disabled=true;
  try{
   const response=await fetch('api/profile.php',{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','X-CSRF-Token':csrf,'Accept':'application/json'},body:JSON.stringify({preferences:prefs})});
   const result=await response.json();if(!response.ok||!result.success)throw new Error(result.message||'Preferensi gagal disimpan.');
   prefs={...defaults,...result.preferences};apply();showStatus('Preferensi berhasil disimpan ke akun.');
  }catch(e){prefs=old;apply();showStatus(e.message||'Preferensi gagal disimpan. Coba lagi.',true);}
  finally{button.disabled=false;}
 }));
 const moveRuler=e=>{const ruler=document.getElementById('learnova-reading-ruler');if(ruler&&prefs.lineGuide)ruler.style.top=Math.max(0,Math.min(window.innerHeight-54,e.clientY-26))+'px';};
 document.addEventListener('pointermove',moveRuler,{passive:true});
 document.addEventListener('focusin',e=>{const ruler=document.getElementById('learnova-reading-ruler');if(ruler&&prefs.lineGuide){const r=e.target.getBoundingClientRect();ruler.style.top=Math.max(0,Math.min(window.innerHeight-54,r.top+r.height/2-26))+'px';}});
})();
