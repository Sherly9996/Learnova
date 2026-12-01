<?php require_once __DIR__ . '/includes/site-ui.php'; require_once __DIR__ . '/includes/student-auth.php'; require_student(); ?>
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Reading Buddy — Baca Cerita | LEARNOVA</title>
<link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible+Next:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet"><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "background": "#fef7ff", "surface-container-lowest": "#ffffff", "tertiary-fixed-dim": "#ebc164", "surface": "#fef7ff", "tertiary": "#6d5100", "on-surface": "#201731", "on-primary": "#ffffff", "primary-container": "#7556d8", "error-container": "#ffdad6", "on-tertiary-container": "#ffefd3", "error": "#ba1a1a", "surface-bright": "#fef7ff", "inverse-primary": "#cdbdff", "on-secondary-container": "#513f84", "secondary-fixed": "#e8ddff", "on-surface-variant": "#494553", "surface-container-high": "#f0e3ff", "secondary-fixed-dim": "#cebdff", "on-secondary": "#ffffff", "surface-variant": "#ebdcff", "on-error-container": "#93000a", "tertiary-container": "#8a6811", "inverse-on-surface": "#f7edff", "on-primary-fixed-variant": "#4d29af", "on-error": "#ffffff", "secondary": "#655399", "primary": "#5c3bbe", "tertiary-fixed": "#ffdf9e", "surface-container": "#f4eaff", "surface-container-low": "#f9f1ff", "on-secondary-fixed": "#200a52", "outline": "#7a7585", "on-primary-container": "#f5eeff", "outline-variant": "#cac4d6", "primary-fixed": "#e7deff", "on-primary-fixed": "#1f005f", "on-tertiary": "#ffffff", "on-tertiary-fixed": "#261a00", "surface-container-highest": "#ebdcff", "on-secondary-fixed-variant": "#4d3b7f", "surface-tint": "#6645c8", "primary-fixed-dim": "#cdbdff", "on-tertiary-fixed-variant": "#5b4300", "surface-dim": "#e2d4f7", "inverse-surface": "#352c47", "secondary-container": "#c4b0fe", "on-background": "#201731" }, "borderRadius": { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" }, "spacing": { "gutter": "1.5rem", "gutter-mobile": "1rem", "space-sm": "0.75rem", "space-xs": "0.375rem", "space-md": "1.25rem", "space-xl": "3rem", "margin": "2.5rem", "margin-mobile": "1rem", "space-lg": "2rem" }, "fontFamily": { "body-xl": ["Atkinson Hyperlegible Next"], "label-sm": ["Plus Jakarta Sans"], "headline-lg-mobile": ["Plus Jakarta Sans"], "display-lg-mobile": ["Plus Jakarta Sans"], "headline-lg": ["Plus Jakarta Sans"], "body-md": ["Atkinson Hyperlegible Next"], "headline-md": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"], "body-lg": ["Atkinson Hyperlegible Next"], "label-lg": ["Plus Jakarta Sans"], "label-md": ["Plus Jakarta Sans"], "display-lg": ["Plus Jakarta Sans"] }, "fontSize": { "body-xl": ["20px", { "lineHeight": "36px", "letterSpacing": "0.025em", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "18px", "letterSpacing": "0.03em", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "letterSpacing": "0em", "fontWeight": "700" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "44px", "letterSpacing": "0em", "fontWeight": "700" }], "body-md": ["16px", { "lineHeight": "28px", "letterSpacing": "0.015em", "fontWeight": "400" }], "headline-md": ["24px", { "lineHeight": "36px", "letterSpacing": "0.01em", "fontWeight": "600" }], "headline-sm": ["20px", { "lineHeight": "32px", "letterSpacing": "0.01em", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "32px", "letterSpacing": "0.02em", "fontWeight": "400" }], "label-lg": ["16px", { "lineHeight": "24px", "letterSpacing": "0.02em", "fontWeight": "600" }], "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.025em", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "letterSpacing": "-0.01em", "fontWeight": "700" }] } } } }</script>
<link href="assets/css/learnova.css" rel="stylesheet">
<style>
.reading-page{max-width:1100px;margin:0 auto;padding:164px 22px 72px}.reading-card{background:#fffdf8;border:1px solid #d8e0d9;border-radius:28px;padding:clamp(22px,4vw,44px);box-shadow:0 5px 18px rgba(52,58,54,.06)}.story-label{display:inline-flex;background:#eaf2f6;color:#344b58;border-radius:999px;padding:8px 15px;font-weight:700;font-size:14px}.story-heading{font:800 clamp(28px,4vw,42px)/1.2 'Plus Jakarta Sans',sans-serif;color:#343a36;margin:18px 0}.story-passage{font:400 clamp(19px,2vw,23px)/1.9 'Atkinson Hyperlegible Next',sans-serif;letter-spacing:.025em;color:#343a36;background:#fff9ef;border:1px solid #e2d8c7;border-radius:20px;padding:clamp(20px,3vw,32px);margin:24px 0}.reading-actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:24px}.reading-actions button{min-height:52px;border-radius:999px;padding:12px 22px;font-weight:700;border:1px solid #c5d2c8}.btn-main{background:#526e62;color:#fff;border-color:#526e62!important}.btn-soft{background:#eaf2f6;color:#344b58}.btn-butter{background:#f7edc9;color:#514a35}.reading-note{color:#505a54;font-size:16px;line-height:1.7}.story-progress{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:20px}

.story-syllable{display:inline-block;border-radius:.16em;padding:0 .015em}
.story-syllable.syllable-tone-1{color:#315f9d}
.story-syllable.syllable-tone-2{color:#a34d32}
.syllable-divider{color:#8b8298;font-weight:700;margin:0 .025em}
.story-word.is-speaking .story-syllable{border-radius:.2em}
.story-word.is-speaking .story-syllable.is-syllable-speaking{background:#ffe59a;color:#30264b;box-shadow:0 1px 0 #d6ad45;border-radius:.2em}
@media(max-width:768px){.reading-page{padding-top:150px;padding-left:14px;padding-right:14px}}\n</style><link href="assets/css/reading-page-fix.css" rel="stylesheet"><link href="assets/css/learnova-audit-fixes.css" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/pages/reading-buddy-baca-cerita.css">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/></head><body data-page="reading-buddy-baca-cerita" class="bg-surface font-body-md text-body-md text-on-surface antialiased" data-learnova-page="reading-buddy-baca-cerita"><header class="fixed top-0 left-0 w-full z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 w-full px-gutter-mobile lg:px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><a aria-label="LEARNOVA Beranda" class="flex items-center gap-space-xs shrink-0 focus:outline-none focus:ring-2 focus:ring-primary rounded-DEFAULT" data-path="beranda" href="index.php"><img alt="LEARNOVA Logo" class="learnova-brand-logo h-11 w-auto max-w-[190px] object-contain" src="assets/images/logo/logo%20learnova.png"/></a></div><nav class="hidden xl:flex items-center gap-space-xs bg-surface-container-low px-space-sm py-space-xs rounded-full" data-active-classes="bg-primary-container text-on-primary font-bold rounded-full shadow-sm"><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="beranda" href="index.php">Beranda</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">Jelajahi Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">Perjalanan Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="panduan" href="panduan-belajar.php">Panduan</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="tentang" href="tentang-learnova.php">Tentang</a><?php if (empty($_SESSION['learner_id']) && empty($_SESSION['admin_id'])): ?><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" href="login.php">Masuk / Daftar</a><?php endif; ?></nav><div class="flex items-center gap-space-sm"><button aria-label="Buka Panel Aksesibilitas" class="flex items-center gap-space-xs px-space-md py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full border-b-2 border-secondary hover:bg-secondary-container transition-all cursor-pointer" type="button"><span class="material-symbols-outlined text-lg leading-none">tune</span><span class="hidden md:inline">Aksesibilitas</span></button><div class="flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md px-space-sm py-space-xs rounded-full border-b-2 border-tertiary-container shadow-sm" title="Total Bintang Belajar"><span class="text-base leading-none"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span><span class="font-bold" data-learner-stars>0</span></div><a aria-label="Profil Siswa" class="flex items-center focus:outline-none focus:ring-2 focus:ring-primary rounded-full transition-transform active:scale-95" data-path="profil-anak" href="profil-belajarku.php"><img alt="Avatar profil" class="w-8 h-8 rounded-full object-cover ring-2 ring-primary-fixed" data-learnova-header-avatar src="<?= learnova_header_avatar() ?>"/></a><button aria-controls="learnova-mobile-menu" aria-expanded="false" aria-label="Buka Menu Utama" id="learnova-menu-toggle" class="xl:hidden flex items-center justify-center p-space-xs text-on-surface-variant hover:text-on-surface rounded-DEFAULT focus:outline-none" type="button"><span class="material-symbols-outlined text-2xl">menu</span></button></div></div><div class="bg-surface-container border-t border-outline-variant/30 px-gutter-mobile lg:px-margin py-space-xs flex items-center justify-between gap-space-sm overflow-x-auto"><div class="flex items-center gap-space-xs shrink-0"><span class="material-symbols-outlined text-primary text-base">accessibility_new</span><span class="font-label-sm text-label-sm text-on-surface-variant font-bold hidden sm:inline">Bantuan Membaca:</span></div><div class="flex items-center gap-space-xs"><button aria-label="Perkecil Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A -</button><button aria-label="Perbesar Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A +</button><button aria-label="Kontras Nyaman: latar pastel lembut dan teks gelap" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Kontras Nyaman: latar krem/lilac lembut dan teks gelap. Klik untuk mengaktifkan atau menonaktifkan." type="button"><span class="material-symbols-outlined text-sm leading-none">contrast</span><span class="hidden md:inline">Kontras Nyaman</span></button><button aria-label="Baca Nyaring: bacakan teks yang kamu sorot" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Sorot teks dengan mouse, lalu klik Baca Nyaring. Teks yang dipilih saja akan dibacakan." type="button"><span class="material-symbols-outlined text-sm leading-none">volume_up</span><span class="hidden md:inline">Baca Nyaring</span></button></div><div class="shrink-0 hidden lg:block"><span class="font-label-sm text-label-sm text-secondary">Ruang Tenang Aktif</span></div></div></header><?php learnova_mobile_nav(); ?>
<main class="reading-page"><div class="story-progress"><span class="story-label">READING BUDDY · TAHAP 1</span><span class="reading-note">Baca cerita terlebih dahulu, baru kerjakan kuis.</span></div><section class="reading-card"><div class="story-label">Cerita pilihan untukmu</div><div class="story-cover-wrap"><img id="story-cover" src="assets/images/generated/AZ.png" alt="Cover cerita" loading="lazy"></div><h1 class="story-heading" id="story-title">Memuat cerita…</h1><p class="reading-note">Baca perlahan. Kamu boleh mendengarkan cerita atau mengganti cerita jika ingin mencoba yang lain.</p><article class="story-passage" id="story-text" tabindex="0">Cerita akan muncul di sini.</article><div class="reading-actions"><button class="btn-main" id="read-aloud" type="button"><span class="material-symbols-outlined lnv-ico" aria-hidden="true">volume_up</span> Dengarkan Cerita</button><button class="btn-soft" id="new-story" type="button"><span class="material-symbols-outlined lnv-ico" aria-hidden="true">refresh</span> Cerita Lain</button><button class="btn-butter" id="start-quiz" type="button">Sudah Membaca — Mulai Kuis →</button></div><p class="reading-note" id="story-status" role="status" aria-live="polite" style="margin-top:16px"></p></section></main>
<script>
function setPauseLabel(paused){const b=document.getElementById('story-pause');if(!b)return;const ic=document.createElement('span');ic.className='material-symbols-outlined lnv-ico';ic.setAttribute('aria-hidden','true');ic.textContent=paused?'play_arrow':'pause';b.replaceChildren(ic,document.createTextNode(paused?' Lanjutkan':' Jeda'));}

let STORIES=[];
let current=-1, activeWord=-1, utterance=null, sessionToken=0, fallbackTimer=null, boundarySeen=false, lastBoundaryAt=0, fallbackCursor=0, playbackOffset=0;
const passage=document.getElementById('story-text');
const storyCover=document.getElementById('story-cover');
const statusEl=document.getElementById('story-status');
const pauseButton=document.getElementById('story-pause');
const seekControl=document.getElementById('story-seek');
const seekLabel=document.getElementById('story-time-label');
const wordMap=()=>passage._wordMap||[];
function clearFallback(){if(fallbackTimer){clearTimeout(fallbackTimer);fallbackTimer=null;}}
let syllableTimer=null;
function clearSyllableTimer(){if(syllableTimer){clearInterval(syllableTimer);syllableTimer=null;}}
function clearHighlight(){clearSyllableTimer();passage.querySelectorAll('.story-word.is-speaking').forEach(el=>{el.classList.remove('is-speaking');el.querySelectorAll('.is-syllable-speaking').forEach(x=>x.classList.remove('is-syllable-speaking'));});activeWord=-1;}
function setStatus(message){statusEl.textContent=message;}
function animateSyllables(wordEl){
  clearSyllableTimer();
  const syllables=[...wordEl.querySelectorAll('.story-syllable')];
  if(!syllables.length)return;
  let pos=0;syllables.forEach((el,i)=>el.classList.toggle('is-syllable-speaking',i===0));
  const rate=(localStorage.getItem('learnovaSpeechSlow')==='1' ? .68 : .82);
  const interval=Math.max(250,Math.round(285/rate));
  if(syllables.length>1)syllableTimer=setInterval(()=>{
    pos=Math.min(pos+1,syllables.length-1);
    syllables.forEach((el,i)=>el.classList.toggle('is-syllable-speaking',i===pos));
    if(pos>=syllables.length-1)clearSyllableTimer();
  },interval);
}
function highlightAt(charIndex){
  const words=wordMap(); if(!words.length)return;
  const index=Math.max(0,Number(charIndex)||0);
  let found=words.find(w=>index>=w.start&&index<w.end);
  if(!found)found=words.find(w=>w.start>=index);
  if(!found)return;
  if(activeWord===found.index)return;
  clearHighlight();found.el.classList.add('is-speaking');activeWord=found.index;playbackOffset=found.start;animateSyllables(found.el);
  found.el.scrollIntoView({block:'nearest',inline:'nearest',behavior:'auto'});
  if(seekControl){const words=wordMap();seekControl.value=String(Math.round((found.index/Math.max(1,words.length-1))*100));if(seekLabel)seekLabel.textContent=seekControl.value+'%';}
}
function splitSyllables(word){
  const clean=word.replace(/[^A-Za-zÀ-ÿ]/g,'');
  if(clean.length<4)return [word];
  const match=[...clean.matchAll(/[aiueoAIUEO]+/g)];
  if(match.length<2)return [word];
  const cuts=[]; 
  for(let i=0;i<match.length-1;i++){
    const left=match[i], right=match[i+1];
    const between=clean.slice(left.index+left[0].length,right.index);
    let cut=left.index+left[0].length;
    if(between.length>=1) cut=right.index-1;
    if(between.length>=2) cut=left.index+left[0].length+1;
    if(cut>0&&cut<clean.length)cuts.push(cut);
  }
  const chunks=[];let last=0;for(const cut of cuts){if(cut>last){chunks.push(clean.slice(last,cut));last=cut;}}chunks.push(clean.slice(last));
  if(!chunks.length)return [word];
  const prefix=word.match(/^[^A-Za-zÀ-ÿ]*/)?.[0]||'';
  const suffix=word.slice(prefix.length+clean.length);
  chunks[0]=prefix+chunks[0];chunks[chunks.length-1]+=suffix;
  return chunks;
}
function renderWords(text){
  passage.replaceChildren();const parts=text.split(/(\s+)/);let offset=0,index=0;const words=[];
  for(const part of parts){if(!part)continue;if(/^\s+$/.test(part)){passage.appendChild(document.createTextNode(part));offset+=part.length;continue;}
    const span=document.createElement('span');span.className='story-word';span.dataset.wordIndex=String(index);span.dataset.start=String(offset);span.dataset.end=String(offset+part.length);
    const syllables=splitSyllables(part);
    syllables.forEach((syllable,si)=>{const piece=document.createElement('span');piece.className='story-syllable syllable-tone-'+(si%2+1);piece.textContent=syllable;span.appendChild(piece);if(si<syllables.length-1){const dash=document.createElement('span');dash.className='syllable-divider';dash.setAttribute('aria-hidden','true');dash.textContent='·';span.appendChild(dash);}});
    passage.appendChild(span);
    words.push({start:offset,end:offset+part.length,el:span,index});offset+=part.length;index++;
  }passage._wordMap=words;
}
function stopReading(message='Pembacaan dihentikan.'){
  sessionToken++;clearFallback();
  if('speechSynthesis'in window){speechSynthesis.cancel();speechSynthesis.pause();}
  utterance=null;document.body.classList.remove('learnova-tts-playing');clearHighlight();
  if(pauseButton){setPauseLabel(false);pauseButton.setAttribute('aria-pressed','false');}
  if(message)setStatus(message);
}
function chooseStory(){
  if(!STORIES.length){setStatus('Cerita belum tersedia di database.');return;}
  stopReading('');let choices=STORIES.map((_,i)=>i).filter(i=>i!==current);if(!choices.length)choices=STORIES.map((_,i)=>i);
  current=choices[Math.floor(Math.random()*choices.length)];playbackOffset=0;if(seekControl){seekControl.value='0';if(seekLabel)seekLabel.textContent='0%';}const story=STORIES[current];
  document.getElementById('story-title').textContent=story.title;renderWords(story.text);if(storyCover){storyCover.src=story.cover_image||'assets/images/generated/AZ.png';storyCover.alt=story.alt||story.title;}const quizBtn=document.getElementById('start-quiz');if(quizBtn){quizBtn.disabled=!(Array.isArray(story.questions)&&story.questions.length);quizBtn.textContent=quizBtn.disabled?'Kuis belum tersedia':'Sudah Membaca — Mulai Kuis →';}
  setStatus('Cerita baru siap dibaca. Kamu bisa membaca sendiri atau tekan “Dengarkan Cerita”.');
  try{sessionStorage.setItem('learnovaSelectedStory',String(current));}catch(_){}
}
function startFallback(text,token,baseOffset=0){
  clearFallback();
  const words=wordMap().filter(w=>w.end>baseOffset&&w.start<baseOffset+text.length);
  if(!words.length)return;
  fallbackCursor=0;
  const advance=()=>{
    if(token!==sessionToken||!utterance){clearFallback();return;}
    if(boundarySeen && Date.now()-lastBoundaryAt<900){fallbackTimer=setTimeout(advance,180);return;}
    if(fallbackCursor>=words.length){clearFallback();return;}
    const word=words[fallbackCursor++];
    highlightAt(word.start);
    const syllableCount=Math.max(1,word.el.querySelectorAll('.story-syllable').length);
    const rate=Math.max(.65,Math.min(1.25,Number(utterance?.rate)||.82));
    const duration=Math.max(420,Math.round((syllableCount*285+90)/rate));
    fallbackTimer=setTimeout(advance,duration);
  };
  advance();
}
function speakText(text,baseOffset=0){
  if(!('speechSynthesis'in window)){setStatus('Browser ini tidak mendukung Baca Nyaring. Silakan baca teks di layar.');return;}
  const clean=String(text||'');if(!clean.trim()){setStatus('Pilih teks cerita terlebih dahulu.');return;}
  stopReading('');const token=sessionToken;boundarySeen=false;lastBoundaryAt=0;
  const u=new SpeechSynthesisUtterance(clean);u.lang='id-ID';u.rate=(localStorage.getItem('learnovaSpeechSlow')==='1' ? .68 : .82);u.pitch=1;
  const chooseIndonesianVoice=()=>{const voices=speechSynthesis.getVoices();const voice=voices.find(v=>/^id(-|_)?id$/i.test(v.lang))||voices.find(v=>/^id/i.test(v.lang));if(voice)u.voice=voice;};chooseIndonesianVoice();if(!u.voice){speechSynthesis.onvoiceschanged=chooseIndonesianVoice;}utterance=u;
  u.onstart=()=>{
    if(token!==sessionToken)return;
    document.body.classList.add('learnova-tts-playing');
    setStatus('Cerita sedang dibacakan. Kata yang terdengar akan disorot.');
    startFallback(clean,token,baseOffset);
  };
  u.onboundary=event=>{
    if(token!==sessionToken)return;
    if(Number.isFinite(event.charIndex)){
      boundarySeen=true;lastBoundaryAt=Date.now();
      highlightAt(baseOffset+event.charIndex);
      const words=wordMap().filter(w=>w.end>baseOffset&&w.start<baseOffset+clean.length);
      const current=words.findIndex(w=>baseOffset+event.charIndex>=w.start&&baseOffset+event.charIndex<w.end);
      if(current>=0&&fallbackTimer){fallbackCursor=current+1;}
    }
  };
  u.onend=()=>{if(token!==sessionToken)return;clearFallback();utterance=null;document.body.classList.remove('learnova-tts-playing');clearHighlight();if(pauseButton){setPauseLabel(false);pauseButton.setAttribute('aria-pressed','false');}if(seekControl){seekControl.value='100';if(seekLabel)seekLabel.textContent='100%';}setStatus('Cerita selesai dibacakan. Kamu bisa mendengarkan lagi atau mulai kuis.');};
  u.onerror=event=>{if(token!==sessionToken||event.error==='canceled'||event.error==='interrupted')return;clearFallback();utterance=null;document.body.classList.remove('learnova-tts-playing');clearHighlight();setStatus('Suara tidak dapat dilanjutkan. Tekan Dengarkan Cerita untuk mencoba lagi.');};
  speechSynthesis.cancel();speechSynthesis.resume();speechSynthesis.speak(u);setStatus('Menyiapkan pembacaan…');
}
function selectedStoryText(){
  const selection=window.getSelection();if(!selection||selection.isCollapsed||!selection.rangeCount)return null;
  const range=selection.getRangeAt(0);if(!passage.contains(range.commonAncestorContainer))return null;
  const raw=range.toString();const leading=raw.length-raw.trimStart().length;const text=raw.trim();if(!text)return null;
  const pre=document.createRange();pre.selectNodeContents(passage);pre.setEnd(range.startContainer,range.startOffset);
  return {text,start:pre.toString().length+leading};
}
document.addEventListener('click',event=>{
  const stop=event.target.closest('#learnova-stop-reading,.learnova-voice-stop');
  if(stop){event.preventDefault();event.stopImmediatePropagation();stopReading('Baca Nyaring berhenti.');return;}
  const speak=event.target.closest('#reading-speak-selection');
  if(speak){event.preventDefault();event.stopImmediatePropagation();const selected=selectedStoryText();
    if(!selected){setStatus('Silakan sorot atau blok teks yang ingin dibacakan terlebih dahulu, lalu tekan Baca Nyaring.');return;}
    speakText(selected.text,selected.start);return;
  }
},true);
window.LEARNOVA_STORY_SPEAK=(text)=>{if(!STORIES.length)return false;speakText(text||STORIES[current].text,0);return true;};
document.getElementById('read-aloud').addEventListener('click',()=>speakText(STORIES[current].text.slice(playbackOffset),playbackOffset));
pauseButton?.addEventListener('click',()=>{if(!('speechSynthesis'in window)||!utterance)return;if(speechSynthesis.paused){speechSynthesis.resume();setPauseLabel(false);pauseButton.setAttribute('aria-pressed','false');setStatus('Pembacaan dilanjutkan.');}else{speechSynthesis.pause();setPauseLabel(true);pauseButton.setAttribute('aria-pressed','true');setStatus('Pembacaan dijeda.');}});
seekControl?.addEventListener('change',()=>{const words=wordMap();if(!words.length)return;const idx=Math.round((Number(seekControl.value)/100)*Math.max(0,words.length-1));const start=words[idx].start;playbackOffset=start;if(utterance||speechSynthesis.speaking||speechSynthesis.paused)speakText(STORIES[current].text.slice(start),start);else{highlightAt(start);setStatus('Posisi bacaan dipindahkan. Tekan Dengarkan Cerita untuk mulai dari sini.');}});
document.getElementById('new-story').addEventListener('click',()=>{stopReading('');chooseStory();});
document.getElementById('start-quiz').addEventListener('click',()=>{stopReading('');try{sessionStorage.setItem('learnovaSelectedStory',String(current));}catch(_){}location.href='reading-buddy-yuk-ingat-ceritanya.php';});
let fontSize=16;passage.style.fontSize='16px';
document.getElementById('reading-accessibility')?.addEventListener('click',()=>window.LEARNOVA_ACCESSIBILITY?.open());
document.getElementById('reading-font-smaller')?.addEventListener('click',()=>{fontSize=16;passage.style.fontSize='16px';});
document.getElementById('reading-font-larger')?.addEventListener('click',()=>{fontSize=18;passage.style.fontSize='18px';});
fetch('api/stories.php',{credentials:'same-origin',headers:{'Accept':'application/json'}})
 .then(r=>{if(!r.ok)throw new Error('stories unavailable');return r.json();})
 .then(data=>{if(!data.ok||!Array.isArray(data.stories)||!data.stories.length)throw new Error('no stories');STORIES=data.stories;chooseStory();})
 .catch(()=>{setStatus('Cerita belum dapat dimuat. Periksa koneksi database dan tabel stories.');});

</script>
<script src="assets/js/learnova.js"></script><script src="assets/js/learnova-account-progress.js"></script><script src="assets/js/learnova-repair.js"></script><script src="assets/js/learnova-final-fixes.js"></script><script src="assets/js/learnova-audit-fixes.js"></script><link rel="stylesheet" href="assets/css/learnova-voice.css"><script src="assets/js/learnova-voice.js"></script><script src="assets/js/learnova-v6-patch.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css"></body></html>