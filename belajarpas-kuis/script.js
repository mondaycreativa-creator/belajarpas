(() => {
  'use strict';

  const STORAGE_KEY = 'belajarpas_quiz_state_v1';
  const LETTERS = ['A', 'B', 'C'];

  // 3 Learning Style Categories (Priority order for tie-breaker: Visual > Auditori > Kinestetik)
  const CATEGORIES = [
    {
      key: 'visual',
      name: 'Visual',
      barClass: 'bar-visual',
      iconPath:
        'M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Zm13 0a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z',
      description:
        'Kamu lebih mudah menangkap dan mengingat informasi melalui gambar, warna, tata letak, dan visualisasi.',
      tips: [
        'Gunakan mind map, bagan, atau diagram alur untuk merangkum bab yang panjang.',
        'Pakai stabilo dengan kode warna berbeda (misal: kuning untuk definisi, biru untuk rumus).',
        'Ubah catatan teks panjang menjadi flashcard bergambar atau tabel perbandingan.',
        'Pilih video pembelajaran yang menampilkan animasi atau ilustrasi jelas.',
      ],
    },
    {
      key: 'auditori',
      name: 'Auditori',
      barClass: 'bar-auditori',
      iconPath:
        'M3 10v4h4l5 4V6l-5 4H3Zm13-1a4 4 0 0 1 0 6m3-9a8 8 0 0 1 0 12',
      description:
        'Kamu belajar paling efektif lewat pendengaran, diskusi verbal, dan penjelasan yang diucapkan dengan ritme jelas.',
      tips: [
        'Rekam penjelasan guru/dosen atau baca rangkumanmu sendiri dengan suara keras, lalu dengarkan ulang.',
        'Gunakan metode Feynman: jelaskan ulang materi yang baru dipelajari seolah sedang mengajar teman.',
        'Buat jembatan keledai atau irama singkat untuk menghafal urutan dan konsep penting.',
        'Belajar kelompok dengan format diskusi dan tanya jawab lisan.',
      ],
    },
    {
      key: 'kinestetik',
      name: 'Kinestetik',
      barClass: 'bar-kinestetik',
      iconPath:
        'M8 13V6a1.5 1.5 0 0 1 3 0v5-7a1.5 1.5 0 0 1 3 0v7-5a1.5 1.5 0 0 1 3 0v6-3a1.5 1.5 0 0 1 3 0v6a6 6 0 0 1-6 6h-2c-2 0-3-1-4-2.5L4 13a1.5 1.5 0 0 1 2-2l2 2Z',
      description:
        'Kamu paling cepat paham lewat pengalaman langsung, gerakan, simulasi, dan praktik nyata.',
      tips: [
        'Terapkan teknik belajar Pomodoro (25–30 menit belajar, 5 menit gerak/stretching).',
        'Perbanyak latihan soal, studi kasus, atau proyek mini daripada hanya membaca teori.',
        'Tulis ulang poin-poin penting dengan tangan sendiri agar memori otot ikut bekerja.',
        'Sesekali belajar sambil berjalan pelan saat menghafal konsep kunci.',
      ],
    },
  ];

  // 8 Questions from PROJECT_SPEC.md (Index 0 = A/Visual, 1 = B/Auditori, 2 = C/Kinestetik)
  const QUESTIONS = [
    {
      title:
        'Saat sedang mencoba memahami materi pelajaran baru, cara apa yang paling cepat membuatmu paham?',
      options: [
        'Melihat diagram, mind map, atau catatan warna-warni.',
        'Mendengarkan penjelasan guru, dosen, atau podcast/audio.',
        'Langsung mencoba latihan soal atau mempraktikkannya sendiri.',
      ],
    },
    {
      title:
        'Ketika kamu harus mengingat nomor telepon atau rumus baru, apa yang biasanya kamu lakukan?',
      options: [
        'Membayangkan bentuk tulisan atau letaknya di halaman buku.',
        'Mengulanginya keras-keras atau menggumamkannya dalam hati.',
        'Menuliskannya berulang kali di kertas atau udara dengan jari.',
      ],
    },
    {
      title:
        'Saat guru/dosen menjelaskan di kelas, hal apa yang paling sering mengganggu konsentrasimu?',
      options: [
        'Tampilan slide yang berantakan atau suasana visual yang ramai.',
        'Suara bising, orang mengobrol, atau bunyi notifikasi di sekitar.',
        'Harus duduk diam terlalu lama tanpa melakukan aktivitas fisik.',
      ],
    },
    {
      title:
        'Jika kamu membeli gadget atau barang baru yang perlu dirakit, apa langkah pertamamu?',
      options: [
        'Melihat gambar/ilustrasi atau skema di buku panduan.',
        'Meminta seseorang menjelaskan cara pakainya atau menonton video penjelasan suara.',
        'Langsung membongkar dan mencoba merakitnya sendiri.',
      ],
    },
    {
      title:
        'Saat waktu istirahat atau luang, aktivitas mana yang paling kamu nikmati?',
      options: [
        'Membaca komik/artikel, melihat foto, atau menonton film.',
        'Mendengarkan musik, podcast, atau ngobrol santai dengan teman.',
        'Berolahraga, jalan-jalan, atau mengerjakan proyek tangan/hobi fisik.',
      ],
    },
    {
      title: 'Bagaimana ciri khas catatan belajarmu?',
      options: [
        'Rapi, banyak stabilo/warna, panah, dan coretan visual.',
        'Tidak terlalu lengkap karena lebih fokus mendengarkan daripada mencatat.',
        'Banyak coretan percobaan, contoh soal yang dikerjakan ulang, atau catatan singkat di pinggir.',
      ],
    },
    {
      title:
        'Saat mempersiapkan ujian bersama teman (belajar kelompok), peran apa yang paling cocok untukmu?',
      options: [
        'Membuat rangkuman visual, tabel perbandingan, atau slide materi.',
        'Berdiskusi, tanya jawab lisan, atau menjelaskan materi dengan bicara.',
        'Membahas studi kasus nyata atau bergantian mengerjakan soal langsung.',
      ],
    },
    {
      title:
        'Hal apa yang paling membantumu tetap fokus saat belajar sendirian?',
      options: [
        'Meja belajar yang rapi dengan pencahayaan bagus dan materi terlihat jelas.',
        'Suasana hening atau ditemani musik instrumental tanpa lirik.',
        'Sambil mengetuk pulpen, menggoyang kaki, atau diselingi jalan singkat tiap 30 menit.',
      ],
    },
  ];

  // Application State
  const state = {
    view: 'landing', // 'landing' | 'quiz' | 'lead' | 'result'
    currentIndex: 0,
    answers: new Array(QUESTIONS.length).fill(null),
    name: '',
    email: '',
  };

  // DOM References
  const el = {
    brandHomeBtn: document.getElementById('brand-home-btn'),
    headerStartBtn: document.getElementById('header-start-btn'),
    heroStartBtn: document.getElementById('hero-start-btn'),
    bottomStartBtn: document.getElementById('bottom-start-btn'),
    heroTitle: document.getElementById('hero-title'),

    viewLanding: document.getElementById('view-landing'),
    viewQuizApp: document.getElementById('view-quiz-app'),
    backHomeBtn: document.getElementById('back-home-btn'),

    progressWrap: document.getElementById('quiz-progress-wrap'),
    progressStepLabel: document.getElementById('progress-step-label'),
    progressAnsweredLabel: document.getElementById('progress-answered-label'),
    progressBar: document.getElementById('progress-bar'),
    progressFill: document.getElementById('progress-fill'),

    stageQuestion: document.getElementById('stage-question'),
    questionTitle: document.getElementById('question-title'),
    optionsList: document.getElementById('options-list'),
    btnPrev: document.getElementById('btn-prev'),
    btnNext: document.getElementById('btn-next'),
    btnNextLabel: document.getElementById('btn-next-label'),

    stageLead: document.getElementById('stage-lead'),
    leadHeading: document.getElementById('lead-heading'),
    leadForm: document.getElementById('lead-form'),
    inputName: document.getElementById('input-name'),
    inputEmail: document.getElementById('input-email'),
    errorName: document.getElementById('error-name'),
    errorEmail: document.getElementById('error-email'),
    btnLeadBack: document.getElementById('btn-lead-back'),

    stageResult: document.getElementById('stage-result'),
    resultHeading: document.getElementById('result-heading'),
    resultDesc: document.getElementById('result-desc'),
    resultTieNote: document.getElementById('result-tie-note'),
    scoresList: document.getElementById('scores-list'),
    tipsHeading: document.getElementById('tips-heading'),
    tipsList: document.getElementById('tips-list'),
    btnRestart: document.getElementById('btn-restart'),
    btnShare: document.getElementById('btn-share'),
    btnResultHome: document.getElementById('btn-result-home'),
    shareFeedback: document.getElementById('share-feedback'),
  };

  // Optional GTM / Meta Pixel / Custom Event Hook
  function trackEvent(eventName, payload = {}) {
    try {
      if (Array.isArray(window.dataLayer)) {
        window.dataLayer.push({ event: eventName, ...payload });
      }
      if (typeof window.fbq === 'function' && eventName === 'Lead') {
        window.fbq('track', 'Lead', payload);
      }
      window.dispatchEvent(
        new CustomEvent('belajarpas:track', { detail: { event: eventName, ...payload } })
      );
    } catch (_) {
      // Ignore tracking errors
    }
  }

  // Persist temporary state in localStorage (safe fallback if disabled)
  function saveState() {
    try {
      const payload = {
        view: state.view,
        currentIndex: state.currentIndex,
        answers: state.answers,
        name: state.name,
      };
      localStorage.setItem(STORAGE_KEY, JSON.stringify(payload));
    } catch (_) {
      // Ignore storage quota or private mode errors
    }
  }

  function clearSavedState() {
    try {
      localStorage.removeItem(STORAGE_KEY);
    } catch (_) {
      // Ignore
    }
  }

  function restoreState() {
    try {
      const raw = localStorage.getItem(STORAGE_KEY);
      if (!raw) return;
      const saved = JSON.parse(raw);
      if (
        saved &&
        Array.isArray(saved.answers) &&
        saved.answers.length === QUESTIONS.length
      ) {
        state.answers = saved.answers.map((v) =>
          v === 0 || v === 1 || v === 2 ? v : null
        );
        state.currentIndex = Math.min(
          Math.max(0, Number(saved.currentIndex) || 0),
          QUESTIONS.length - 1
        );
        state.name = typeof saved.name === 'string' ? saved.name : '';
        if (['landing', 'quiz', 'lead', 'result'].includes(saved.view)) {
          // Only restore result if all answered and name exists
          const allAnswered = state.answers.every((v) => v !== null);
          if (saved.view === 'result' && allAnswered && state.name.trim().length >= 2) {
            state.view = 'result';
          } else if (saved.view === 'lead' && allAnswered) {
            state.view = 'lead';
          } else if (saved.view === 'quiz') {
            state.view = 'quiz';
          }
        }
      }
    } catch (_) {
      // Ignore malformed state
    }
  }

  function getAnsweredCount() {
    return state.answers.filter((v) => v !== null).length;
  }

  function calculateResults() {
    const total = QUESTIONS.length;
    const counts = [0, 0, 0];
    state.answers.forEach((ans) => {
      if (ans === 0 || ans === 1 || ans === 2) {
        counts[ans] += 1;
      }
    });

    const maxScore = Math.max(...counts);
    // Priority tie-breaker: Visual (0) > Auditori (1) > Kinestetik (2)
    const winnerIndex = counts.findIndex((c) => c === maxScore);
    const tiedCategories = CATEGORIES.filter((_, i) => counts[i] === maxScore);

    const breakdown = CATEGORIES.map((cat, i) => ({
      ...cat,
      score: counts[i],
      percentage: (counts[i] / total) * 100,
    }));

    return {
      winner: CATEGORIES[winnerIndex],
      tiedCategories,
      breakdown,
    };
  }

  function createSvg(pathData, className) {
    const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    svg.setAttribute('aria-hidden', 'true');
    svg.setAttribute('viewBox', '0 0 24 24');
    svg.setAttribute('fill', 'none');
    svg.setAttribute('stroke', 'currentColor');
    svg.setAttribute('stroke-width', '1.8');
    svg.setAttribute('stroke-linecap', 'round');
    svg.setAttribute('stroke-linejoin', 'round');
    if (className) svg.setAttribute('class', className);

    const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
    path.setAttribute('d', pathData);
    svg.appendChild(path);
    return svg;
  }

  function focusElement(node) {
    if (!node) return;
    node.focus({ preventScroll: true });
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  function updateProgress() {
    const answered = getAnsweredCount();
    const total = QUESTIONS.length;

    if (state.view === 'quiz') {
      el.progressStepLabel.textContent = `Pertanyaan ${state.currentIndex + 1} dari ${total}`;
    } else if (state.view === 'lead') {
      el.progressStepLabel.textContent = 'Semua soal selesai';
    }

    el.progressAnsweredLabel.textContent = `${answered} / ${total} dijawab`;
    el.progressBar.setAttribute('aria-valuenow', String(answered));
    el.progressFill.style.width = `${(answered / total) * 100}%`;
  }

  function renderQuestion() {
    const q = QUESTIONS[state.currentIndex];
    const selected = state.answers[state.currentIndex];

    el.questionTitle.textContent = q.title;
    el.optionsList.innerHTML = '';

    q.options.forEach((optionText, idx) => {
      const isSelected = selected === idx;

      const label = document.createElement('label');
      label.className = isSelected ? 'option-label is-selected' : 'option-label';

      const input = document.createElement('input');
      input.type = 'radio';
      input.name = `question-${state.currentIndex}`;
      input.value = String(idx);
      input.checked = isSelected;
      input.className = 'sr-only';

      input.addEventListener('change', () => {
        state.answers[state.currentIndex] = idx;
        saveState();
        renderQuestion();
        updateProgress();
      });

      const badge = document.createElement('span');
      badge.className = 'option-badge';
      badge.setAttribute('aria-hidden', 'true');
      badge.textContent = LETTERS[idx];

      const textSpan = document.createElement('span');
      textSpan.className = 'option-text';
      textSpan.textContent = optionText;

      label.appendChild(input);
      label.appendChild(badge);
      label.appendChild(textSpan);

      if (isSelected) {
        const checkIcon = createSvg('m5 12 4 4L19 6', 'icon icon-sm option-check');
        label.appendChild(checkIcon);
      }

      el.optionsList.appendChild(label);
    });

    el.btnPrev.hidden = state.currentIndex === 0;
    el.btnNext.disabled = selected === null;
    el.btnNextLabel.textContent =
      state.currentIndex === QUESTIONS.length - 1 ? 'Lanjut ke Form' : 'Lanjut';

    updateProgress();
  }

  function renderResult() {
    const { winner, tiedCategories, breakdown } = calculateResults();
    const safeName = state.name.trim();

    // Greeting with user's name & dominant style
    el.resultHeading.textContent = '';
    el.resultHeading.append(
      document.createTextNode(`Halo, ${safeName}! Gaya belajar dominanmu adalah `)
    );
    const brandSpan = document.createElement('span');
    brandSpan.className = 'text-brand';
    brandSpan.textContent = winner.name;
    el.resultHeading.appendChild(brandSpan);

    el.resultDesc.textContent = winner.description;

    if (tiedCategories.length > 1) {
      const names = tiedCategories.map((c) => c.name).join(' & ');
      el.resultTieNote.textContent = `Catatan: Skormu seimbang antara ${names}. Kami menampilkan ${winner.name} sebagai panduan utama, dan kamu bisa memadukan tipsnya sesuai kebutuhan.`;
      el.resultTieNote.hidden = false;
    } else {
      el.resultTieNote.hidden = true;
    }

    // Percentage breakdown bars
    el.scoresList.innerHTML = '';
    breakdown.forEach((item) => {
      const row = document.createElement('div');

      const head = document.createElement('div');
      head.className = 'score-row-head';

      const nameWrap = document.createElement('span');
      nameWrap.className = 'score-name';
      nameWrap.appendChild(createSvg(item.iconPath, 'icon icon-sm text-brand'));
      nameWrap.appendChild(document.createTextNode(item.name));

      const pctText = document.createElement('span');
      const formattedPct = Number.isInteger(item.percentage)
        ? `${item.percentage}%`
        : `${item.percentage.toLocaleString('id-ID', { maximumFractionDigits: 1 })}%`;
      pctText.textContent = `${formattedPct} (${item.score}/8)`;

      head.appendChild(nameWrap);
      head.appendChild(pctText);

      const track = document.createElement('div');
      track.className = 'score-bar-track';
      track.setAttribute('aria-hidden', 'true');

      const fill = document.createElement('div');
      fill.className = `score-bar-fill ${item.barClass}`;
      fill.style.width = `${item.percentage}%`;

      track.appendChild(fill);
      row.appendChild(head);
      row.appendChild(track);
      el.scoresList.appendChild(row);
    });

    // 4 Practical Tips
    el.tipsHeading.textContent = `4 Tips Belajar Praktis untuk Tipe ${winner.name}`;
    el.tipsList.innerHTML = '';
    winner.tips.forEach((tip) => {
      const li = document.createElement('li');
      li.className = 'tip-item';
      li.appendChild(createSvg('m5 12 4 4L19 6', 'icon icon-sm shrink-0'));
      const span = document.createElement('span');
      span.textContent = tip;
      li.appendChild(span);
      el.tipsList.appendChild(li);
    });

    el.shareFeedback.hidden = true;
    el.shareFeedback.textContent = '';
  }

  function renderView(shouldFocus = true) {
    const isLanding = state.view === 'landing';

    el.viewLanding.hidden = !isLanding;
    el.viewQuizApp.hidden = isLanding;
    el.headerStartBtn.hidden = !isLanding;

    if (isLanding) {
      if (shouldFocus) focusElement(el.heroTitle);
      return;
    }

    el.progressWrap.hidden = state.view === 'result';
    el.stageQuestion.hidden = state.view !== 'quiz';
    el.stageLead.hidden = state.view !== 'lead';
    el.stageResult.hidden = state.view !== 'result';

    if (state.view === 'quiz') {
      renderQuestion();
      if (shouldFocus) focusElement(el.questionTitle);
    } else if (state.view === 'lead') {
      updateProgress();
      el.inputName.value = state.name;
      el.inputEmail.value = state.email;
      clearFormErrors();
      if (shouldFocus) focusElement(el.leadHeading);
    } else if (state.view === 'result') {
      renderResult();
      if (shouldFocus) focusElement(el.resultHeading);
    }
  }

  function clearFormErrors() {
    el.errorName.hidden = true;
    el.errorName.textContent = '';
    el.inputName.classList.remove('is-invalid');
    el.inputName.removeAttribute('aria-invalid');

    el.errorEmail.hidden = true;
    el.errorEmail.textContent = '';
    el.inputEmail.classList.remove('is-invalid');
    el.inputEmail.removeAttribute('aria-invalid');
  }

  function validateLeadForm() {
    clearFormErrors();
    let valid = true;

    const nameVal = el.inputName.value.trim();
    const emailVal = el.inputEmail.value.trim();
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

    if (nameVal.length < 2) {
      el.errorName.textContent = 'Nama lengkap wajib diisi (minimal 2 karakter).';
      el.errorName.hidden = false;
      el.inputName.classList.add('is-invalid');
      el.inputName.setAttribute('aria-invalid', 'true');
      valid = false;
    }

    if (!emailRegex.test(emailVal)) {
      el.errorEmail.textContent = 'Masukkan format email yang valid (contoh: nama@email.com).';
      el.errorEmail.hidden = false;
      el.inputEmail.classList.add('is-invalid');
      el.inputEmail.setAttribute('aria-invalid', 'true');
      valid = false;
    }

    if (!valid) {
      if (nameVal.length < 2) {
        el.inputName.focus();
      } else {
        el.inputEmail.focus();
      }
    }

    return valid;
  }

  function startQuiz(source) {
    state.view = 'quiz';
    saveState();
    trackEvent('start_quiz', { source });
    renderView(true);
  }

  function goHome() {
    if (state.view === 'landing') {
      window.scrollTo({ top: 0, behavior: 'smooth' });
      return;
    }
    state.view = 'landing';
    saveState();
    renderView(true);
  }

  function resetQuiz() {
    state.currentIndex = 0;
    state.answers = new Array(QUESTIONS.length).fill(null);
    state.name = '';
    state.email = '';
    state.view = 'quiz';
    clearSavedState();
    trackEvent('restart_quiz');
    renderView(true);
  }

  async function shareResult() {
    const { winner, breakdown } = calculateResults();
    const summary = breakdown
      .map((b) => `${b.name} ${Math.round(b.percentage)}%`)
      .join(', ');
    const shareText = `Gaya belajar dominanku di BelajarPas adalah ${winner.name} (${summary})! Yuk cek gaya belajarmu juga.`;
    const shareUrl = window.location.href;

    if (navigator.share) {
      try {
        await navigator.share({
          title: 'BelajarPas — Kuis Gaya Belajar',
          text: shareText,
          url: shareUrl,
        });
        trackEvent('share_result', { method: 'web_share', winner: winner.key });
        return;
      } catch (_) {
        // User cancelled or share failed; fall back to clipboard
      }
    }

    try {
      await navigator.clipboard.writeText(`${shareText} ${shareUrl}`);
      el.shareFeedback.textContent = 'Hasil kuis berhasil disalin ke clipboard!';
      el.shareFeedback.hidden = false;
      trackEvent('share_result', { method: 'clipboard', winner: winner.key });
    } catch (_) {
      el.shareFeedback.textContent = shareText;
      el.shareFeedback.hidden = false;
    }
  }

  // Event Listeners
  el.brandHomeBtn.addEventListener('click', goHome);
  el.backHomeBtn.addEventListener('click', goHome);
  el.btnResultHome.addEventListener('click', goHome);

  el.headerStartBtn.addEventListener('click', () => startQuiz('header'));
  el.heroStartBtn.addEventListener('click', () => startQuiz('hero'));
  el.bottomStartBtn.addEventListener('click', () => startQuiz('bottom_cta'));

  el.btnPrev.addEventListener('click', () => {
    if (state.currentIndex > 0) {
      state.currentIndex -= 1;
      saveState();
      renderQuestion();
      focusElement(el.questionTitle);
    }
  });

  el.btnNext.addEventListener('click', () => {
    if (state.answers[state.currentIndex] === null) return;
    if (state.currentIndex < QUESTIONS.length - 1) {
      state.currentIndex += 1;
      saveState();
      renderQuestion();
      focusElement(el.questionTitle);
    } else {
      state.view = 'lead';
      saveState();
      renderView(true);
    }
  });

  el.btnLeadBack.addEventListener('click', () => {
    state.view = 'quiz';
    state.currentIndex = QUESTIONS.length - 1;
    saveState();
    renderView(true);
  });

  el.inputName.addEventListener('input', () => {
    if (el.inputName.classList.contains('is-invalid') && el.inputName.value.trim().length >= 2) {
      el.errorName.hidden = true;
      el.inputName.classList.remove('is-invalid');
      el.inputName.removeAttribute('aria-invalid');
    }
  });

  el.inputEmail.addEventListener('input', () => {
    if (
      el.inputEmail.classList.contains('is-invalid') &&
      /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(el.inputEmail.value.trim())
    ) {
      el.errorEmail.hidden = true;
      el.inputEmail.classList.remove('is-invalid');
      el.inputEmail.removeAttribute('aria-invalid');
    }
  });

  el.leadForm.addEventListener('submit', (e) => {
    e.preventDefault();
    if (!validateLeadForm()) return;

    state.name = el.inputName.value.trim();
    // Dummy gate: email is validated only and not persisted
    state.email = '';
    state.view = 'result';
    saveState();

    const { winner } = calculateResults();
    trackEvent('Lead', {
      dominant_style: winner.key,
    });

    renderView(true);
  });

  el.btnRestart.addEventListener('click', resetQuiz);
  el.btnShare.addEventListener('click', shareResult);

  // Initialize
  restoreState();
  renderView(false);
})();
