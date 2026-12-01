(() => {
  'use strict';
  const root = document.querySelector('[data-ne-root]');
  if (!root) return;
  const isAdd = root.dataset.mode !== 'sub';
  const page = root.dataset.page;
  const TOTAL = 10;
  const $ = id => document.getElementById(id);
  const el = {
    question: $('ne-question'), groups: $('ne-groups'), a: $('ne-eq-a'), b: $('ne-eq-b'), result: $('ne-eq-result'),
    line: $('ne-line'), lineHint: $('ne-line-hint'), steps: $('ne-steps'), options: $('ne-options'),
    feedback: $('ne-feedback'), fbIcon: $('ne-feedback-icon'), fbTitle: $('ne-feedback-title'), fbText: $('ne-feedback-text'),
    prev: $('ne-prev'), next: $('ne-next'), nextLabel: $('ne-next-label'), reset: $('ne-reset'), read: $('ne-read'),
    progress: $('ne-progress-label'), dots: $('ne-dots'), save: $('ne-save')
  };

  const shuffle = list => { const x = [...list]; for (let i = x.length - 1; i > 0; i--) { const j = Math.floor(Math.random() * (i + 1)); [x[i], x[j]] = [x[j], x[i]]; } return x; };

  function buildBank() {
    const bank = [];
    if (isAdd) { for (let a = 1; a <= 7; a++) for (let b = 1; b <= 4; b++) if (a + b <= 10) bank.push({a, b, answer: a + b}); }
    else { for (let a = 3; a <= 10; a++) for (let b = 1; b <= 4; b++) if (b < a) bank.push({a, b, answer: a - b}); }
    return shuffle(bank).slice(0, TOTAL).map(q => ({...q, options: makeOptions(q.answer), tries: 0, picked: [], solved: false, firstTry: false}));
  }

  function makeOptions(answer) {
    const pool = shuffle([-2, -1, 1, 2].map(d => answer + d).filter(n => n >= 0 && n <= 10 && n !== answer));
    return [answer, pool[0], pool[1]].sort((x, y) => x - y);
  }

  let session = buildBank();
  let index = 0;
  let saving = false;

  function block(n, cls, removed) {
    const d = document.createElement('span');
    d.className = 'ne-block ' + cls + (removed ? ' is-removed' : '');
    d.textContent = n;
    return d;
  }

  function group(title, count, cls, start, removedFrom) {
    const wrap = document.createElement('div');
    wrap.className = 'ne-group';
    const row = document.createElement('div');
    row.className = 'ne-group-blocks';
    for (let i = 1; i <= count; i++) row.appendChild(block(start + i - 1, cls, removedFrom !== undefined && i > removedFrom));
    const label = document.createElement('span');
    label.className = 'ne-group-label';
    label.textContent = title;
    wrap.append(row, label);
    return wrap;
  }

  function renderGroups(q) {
    el.groups.replaceChildren();
    if (isAdd) {
      const plus = document.createElement('span');
      plus.className = 'ne-op-badge';
      plus.setAttribute('aria-hidden', 'true');
      plus.textContent = '+';
      el.groups.append(group(`${q.a} balok biru`, q.a, 'is-blue', 1), plus, group(`${q.b} balok kuning`, q.b, 'is-yellow', 1));
    } else {
      el.groups.append(group(`${q.a} balok, ${q.b} dipindahkan`, q.a, 'is-green', 1, q.a - q.b));
    }
  }

  function renderLine(q) {
    el.line.replaceChildren();
    const start = q.a;
    const end = q.answer;
    const lo = Math.min(start, end), hi = Math.max(start, end);
    for (let n = 0; n <= 10; n++) {
      const li = document.createElement('li');
      li.className = 'ne-node';
      li.textContent = n;
      if (n === start) li.classList.add('is-start');
      else if (q.solved && n === end) li.classList.add('is-end');
      else if (q.solved && n > lo && n < hi) li.classList.add('is-step');
      el.line.appendChild(li);
    }
    el.lineHint.textContent = isAdd
      ? `Mulai di angka ${q.a}, lalu maju ${q.b} langkah.`
      : `Mulai di angka ${q.a}, lalu mundur ${q.b} langkah.`;
  }

  function renderSteps(q) {
    const items = isAdd
      ? [`Hitung <strong>${q.a} balok biru</strong>.`, `Tambahkan <strong>${q.b} balok kuning</strong> dengan maju ${q.b} langkah.`, 'Pilih angka tempat kamu berhenti.']
      : [`Mulai dengan <strong>${q.a} balok</strong>.`, `Pindahkan <strong>${q.b} balok</strong> (mundur ${q.b} langkah).`, 'Hitung balok yang masih tersisa.'];
    el.steps.innerHTML = items.map((t, i) => `<li><span class="ne-step-num">${i + 1}</span><span>${t}</span></li>`).join('');
  }

  function renderOptions(q) {
    el.options.replaceChildren();
    q.options.forEach(n => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'ne-option';
      b.textContent = n;
      b.dataset.value = String(n);
      const wrong = q.picked.includes(n) && n !== q.answer;
      const right = q.solved && n === q.answer;
      if (wrong) b.classList.add('is-wrong');
      if (right) b.classList.add('is-right');
      b.setAttribute('aria-pressed', String(right));
      b.disabled = q.solved || wrong || saving;
      b.setAttribute('aria-label', `Jawaban ${n}${right ? ', benar' : wrong ? ', belum tepat' : ''}`);
      b.addEventListener('click', () => choose(n));
      el.options.appendChild(b);
    });
  }

  function showFeedback(kind, title, text) {
    el.feedback.hidden = false;
    el.feedback.className = 'ne-feedback is-' + kind;
    el.fbIcon.textContent = kind === 'right' ? 'check_circle' : kind === 'reveal' ? 'info' : 'lightbulb';
    el.fbTitle.textContent = title;
    el.fbText.textContent = text;
  }

  function feedbackFor(q) {
    if (q.solved && q.firstTry) return showFeedback('right', 'Hebat, jawabanmu benar!', `${q.a} ${isAdd ? '+' : '−'} ${q.b} = ${q.answer}.`);
    if (q.solved && q.tries >= 2 && !q.picked.includes(q.answer)) return showFeedback('reveal', 'Tidak apa-apa, ayo lihat bersama.', `Jawaban yang tepat adalah ${q.answer}. ${isAdd ? `Dari ${q.a} maju ${q.b} langkah` : `Dari ${q.a} mundur ${q.b} langkah`} menjadi ${q.answer}.`);
    if (q.solved) return showFeedback('right', 'Bagus, kamu menemukannya!', `${q.a} ${isAdd ? '+' : '−'} ${q.b} = ${q.answer}.`);
    if (q.tries > 0) return showFeedback('try', 'Belum tepat, coba sekali lagi.', isAdd ? `Hitung semua balok biru dan kuning bersama-sama.` : `Hitung balok yang tidak dicoret.`);
    el.feedback.hidden = true;
  }

  function choose(n) {
    const q = session[index];
    if (q.solved || saving) return;
    q.tries++;
    q.picked.push(n);
    if (n === q.answer) { q.solved = true; q.correct = true; q.firstTry = q.tries === 1; }
    else if (q.tries >= 2) { q.solved = true; q.correct = false; }
    render();
    if (q.solved) el.next.focus();
  }

  function render() {
    const q = session[index];
    el.progress.textContent = `Soal ${index + 1} dari ${TOTAL}`;
    el.dots.innerHTML = session.map((s, i) => `<span class="${i === index ? 'is-current' : s.solved ? 'is-done' : ''}"></span>`).join('');
    el.question.textContent = `Berapa hasil dari ${q.a} ${isAdd ? '+' : '−'} ${q.b}?`;
    el.a.textContent = q.a;
    el.b.textContent = q.b;
    el.result.textContent = q.solved ? q.answer : '?';
    el.result.classList.toggle('is-solved', q.solved);
    renderGroups(q);
    renderLine(q);
    renderSteps(q);
    renderOptions(q);
    feedbackFor(q);
    el.prev.disabled = index === 0 || saving;
    el.reset.disabled = saving;
    el.next.disabled = !q.solved || saving;
    el.nextLabel.textContent = index === TOTAL - 1 ? 'Selesai & Simpan Hasil' : 'Soal Berikutnya';
  }

  function speak(text) {
    if (window.LEARNOVA && typeof window.LEARNOVA.speak === 'function') { window.LEARNOVA.speak(text); return; }
    if (!('speechSynthesis' in window)) return;
    speechSynthesis.cancel();
    const u = new SpeechSynthesisUtterance(text);
    u.lang = 'id-ID';
    u.rate = localStorage.getItem('learnovaSpeechSlow') === '1' ? 0.78 : 0.9;
    speechSynthesis.speak(u);
  }

  async function finish() {
    if (saving) return;
    saving = true;
    render();
    el.nextLabel.textContent = 'Menyimpan hasil…';
    el.next.setAttribute('aria-busy', 'true');
    el.save.hidden = false;
    el.save.className = 'ne-save';
    el.save.textContent = 'Menyimpan hasil… mohon tunggu.';
    const correct = session.filter(q => q.correct === true).length;
    try {
      const r = await fetch('api/attempt.php', {
        method: 'POST', credentials: 'same-origin', headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({activity_slug: 'number-explorer', total_questions: TOTAL, correct_count: correct, score: Math.round(correct / TOTAL * 100), stars_awarded: 20, activity_page: page})
      });
      const data = await r.json().catch(() => ({}));
      if (!r.ok || !data.saved) throw new Error('save_failed');
      try { localStorage.setItem('learnovaMathResult', JSON.stringify({type: isAdd ? 'penjumlahan' : 'pengurangan', score: correct, correct: correct, total: TOTAL, stars_awarded: 20, date: new Date().toISOString()})); } catch (_) {}
      window.LEARNOVA_AWARD_STARS?.('Number Explorer', 20);
      location.href = 'hasil-number-explorer.php';
    } catch (_) {
      saving = false;
      render();
      el.next.removeAttribute('aria-busy');
      el.nextLabel.textContent = 'Coba simpan lagi';
      el.save.className = 'ne-save is-error';
      el.save.setAttribute('role', 'alert');
      el.save.textContent = 'Latihan selesai, tetapi hasil belum tersimpan. Periksa koneksi, lalu tekan “Coba simpan lagi”.';
    }
  }

  el.next.addEventListener('click', () => {
    if (saving || !session[index].solved) return;
    if (index < TOTAL - 1) { index++; render(); el.question.focus(); return; }
    finish();
  });
  el.prev.addEventListener('click', () => { if (saving || index === 0) return; index--; render(); el.question.focus(); });
  el.reset.addEventListener('click', () => { if (saving) return; session = buildBank(); index = 0; el.save.hidden = true; render(); el.question.focus(); });
  el.read.addEventListener('click', () => {
    const q = session[index];
    speak(isAdd ? `Berapa hasil dari ${q.a} ditambah ${q.b}?` : `Berapa hasil dari ${q.a} dikurangi ${q.b}?`);
  });

  render();
})();
