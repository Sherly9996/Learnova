(() => {
  'use strict';
  const qs = window.LEARNOVA_QUESTIONS || [];
  if (!qs.length) return;
  const $ = id => document.getElementById(id);
  const quiz = $('quiz');
  const activityId = Number(quiz.dataset.activityId);
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const form = $('quiz-form'), question = $('question-text'), options = $('answer-options'), feedback = $('feedback');
  const submit = $('submit-answer'), next = $('next-question'), prev = $('prev-question');
  const result = $('quiz-result'), saveBox = $('quiz-save'), saveMsg = $('quiz-save-message'), retry = $('quiz-retry-save');
  const steps = $('quiz-steps'), hint = $('quiz-nav-hint');
  const answers = new Array(qs.length).fill(null);
  let index = 0, checking = false, saving = false;

  async function api(payload) {
    const response = await fetch('api/quiz.php', {
      method: 'POST', credentials: 'same-origin', cache: 'no-store',
      headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-Token': csrf},
      body: JSON.stringify({activity_id: activityId, ...payload})
    });
    let data = {};
    try { data = await response.json(); } catch (_) { throw new Error('Server tidak mengirim respons yang valid.'); }
    if (!response.ok || data.ok === false) {
      const err = new Error(data.message || 'Permintaan ke server gagal.');
      err.code = data.error; err.status = response.status; throw err;
    }
    return data;
  }

  function optionsFor(q) {
    if (q.question_type === 'true_false') return {A: 'Benar', B: 'Salah'};
    return q.options || {};
  }

  function renderSteps() {
    steps.replaceChildren();
    qs.forEach((_, i) => {
      const li = document.createElement('li');
      li.textContent = String(i + 1);
      li.className = 'quiz-step' + (i === index ? ' is-current' : '') + (answers[i] ? (answers[i].correct ? ' is-correct' : ' is-incorrect') : '');
      if (i === index) li.setAttribute('aria-current', 'step');
      li.setAttribute('aria-label', `Soal ${i + 1}${answers[i] ? ', sudah dijawab' : ', belum dijawab'}`);
      steps.appendChild(li);
    });
  }

  function showFeedback(state) {
    feedback.replaceChildren();
    feedback.className = state.correct ? 'correct' : 'incorrect';
    const status = document.createElement('p');
    status.textContent = state.correct ? 'Benar! Bagus sekali.' : 'Belum tepat. Yuk, pelajari jawabannya.';
    feedback.append(status);
    if (!state.correct && state.correct_answer_label) {
      const ans = document.createElement('p');
      ans.textContent = 'Jawaban yang tepat: ' + state.correct_answer_label;
      feedback.append(ans);
    }
    if (state.explanation) {
      const ex = document.createElement('div');
      ex.className = 'quiz-explanation';
      ex.textContent = 'Pembahasan: ' + state.explanation;
      feedback.append(ex);
    }
  }

  function render() {
    const q = qs[index], done = answers[index];
    feedback.textContent = ''; feedback.className = '';
    $('quiz-progress-label').textContent = `Soal ${index + 1} dari ${qs.length}`;
    const answeredCount = answers.filter(Boolean).length;
    $('quiz-progress-bar').style.width = `${answeredCount / qs.length * 100}%`;
    $('quiz-progressbar').setAttribute('aria-valuenow', String(answeredCount));
    question.textContent = q.question_text;
    options.replaceChildren();
    const shortWrap = $('short-answer-wrap'), shortInput = $('short-answer');
    shortWrap.hidden = true; shortInput.value = ''; shortInput.disabled = !!done;
    if (q.question_type === 'short_answer') {
      shortWrap.hidden = false;
      if (done) shortInput.value = done.answer;
    } else {
      Object.entries(optionsFor(q)).forEach(([key, value]) => {
        const label = document.createElement('label'); label.className = 'quiz-option';
        const input = document.createElement('input');
        input.type = 'radio'; input.name = 'answer'; input.value = key;
        if (done) { input.disabled = true; input.checked = done.answer === key; }
        const span = document.createElement('span'); span.textContent = `${key}. ${value}`;
        label.append(input, span); options.append(label);
      });
    }
    submit.hidden = !!done; submit.disabled = false; submit.textContent = 'Periksa Jawaban';
    if (done) showFeedback(done);
    prev.hidden = index === 0;
    prev.disabled = saving;
    next.hidden = !done;
    next.disabled = saving;
    next.textContent = index === qs.length - 1 ? 'Selesai & Simpan Hasil' : 'Soal Berikutnya →';
    hint.hidden = index === 0 && !done;
    renderSteps();
  }

  form.addEventListener('submit', async e => {
    e.preventDefault();
    if (checking || answers[index]) return;
    const q = qs[index];
    const answer = q.question_type === 'short_answer' ? $('short-answer').value.trim() : form.querySelector('input[name="answer"]:checked')?.value;
    if (!answer) { feedback.className = 'incorrect'; feedback.textContent = 'Pilih atau tulis jawaban terlebih dahulu.'; return; }
    checking = true; submit.disabled = true; submit.textContent = 'Memeriksa…';
    try {
      await ready;
      const data = await api({action: 'check', question_id: q.id, answer});
      answers[index] = {answer: data.answer, correct: !!data.correct, explanation: data.explanation || '', correct_answer_label: data.correct_answer_label || ''};
      render();
      next.focus();
    } catch (err) {
      submit.disabled = false; submit.textContent = 'Periksa Jawaban';
      feedback.className = 'incorrect';
      feedback.textContent = err.status === 401 ? err.message : 'Jawaban belum dapat diperiksa. Periksa koneksi lalu coba lagi.';
    } finally { checking = false; }
  });

  prev.addEventListener('click', () => { if (saving || index === 0) return; index--; render(); question.focus(); });

  next.addEventListener('click', () => {
    if (saving || !answers[index]) return;
    if (index < qs.length - 1) { index++; render(); question.focus(); return; }
    saveResult();
  });

  async function saveResult() {
    if (saving) return;
    const firstMissing = answers.findIndex(a => !a);
    if (firstMissing !== -1) { index = firstMissing; render(); feedback.className = 'incorrect'; feedback.textContent = 'Masih ada soal yang belum dijawab.'; return; }
    saving = true;
    next.disabled = true; prev.disabled = true; retry.hidden = true; retry.disabled = true;
    next.textContent = 'Menyimpan hasil…'; next.setAttribute('aria-busy', 'true');
    saveBox.hidden = false; saveBox.classList.remove('is-error');
    saveMsg.setAttribute('role', 'status'); saveMsg.textContent = 'Menyimpan hasil… mohon tunggu.';
    try {
      const data = await api({action: 'finish'});
      if (!data.saved) throw new Error('Hasil belum tersimpan.');
      form.hidden = true; feedback.hidden = true; next.hidden = true; prev.hidden = true; hint.hidden = true; saveBox.hidden = true;
      $('quiz-progress-label').textContent = 'Selesai';
      $('quiz-progress-bar').style.width = '100%';
      $('score-text').textContent = `Skor kamu ${data.score} poin dari ${data.max_score} poin (${data.correct_count} dari ${data.total_questions} jawaban benar). Hasil sudah tercatat di Perjalanan Belajarmu.`;
      result.hidden = false; result.focus();
    } catch (err) {
      saveBox.classList.add('is-error');
      saveMsg.setAttribute('role', 'alert');
      saveMsg.textContent = (err.status === 401 ? err.message : (err.message || 'Hasil belum tersimpan.')) + ' Skor belum dicatat sampai penyimpanan berhasil.';
      retry.hidden = err.status === 401; retry.disabled = false;
      next.textContent = 'Selesai & Simpan Hasil';
      if (err.status === 401) {
        const link = document.createElement('a'); link.href = 'login.php'; link.textContent = ' Masuk lagi'; saveMsg.append(link);
      }
    } finally {
      saving = false; next.removeAttribute('aria-busy');
      next.disabled = false; prev.disabled = false;
    }
  }
  retry.addEventListener('click', saveResult);

  $('quiz-restart')?.addEventListener('click', async () => {
    try { await api({action: 'start'}); } catch (_) {}
    location.reload();
  });

  const ready = api({action: 'start'}).then(() => true).catch(err => {
    feedback.className = 'incorrect';
    feedback.textContent = err.status === 401 ? err.message : 'Sesi latihan belum dapat dimulai. Muat ulang halaman.';
    return false;
  });
  render();
})();
