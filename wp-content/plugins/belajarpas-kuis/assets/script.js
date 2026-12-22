(() => {
  'use strict';

  const LETTERS = ['A', 'B', 'C'];

  const CATEGORIES = [
    {
      key: 'visual',
      name: 'Visual',
      barClass: 'bp-bar-visual',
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
      barClass: 'bp-bar-auditori',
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
      barClass: 'bp-bar-kinestetik',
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
      // Ignore
    }
  }

  function initInstance(root, instanceIndex) {
    const mode = root.dataset.bpMode === 'quiz' ? 'quiz' : 'full';
    const q = (sel) => root.querySelector(sel);
    const byEl = (name) => root.querySelector(`[data-bp-el="${name}"]`);

    const state = {
      view: mode === 'quiz' ? 'quiz' : 'landing',
      currentIndex: 0,
      answers: new Array(QUESTIONS.length).fill(null),
      name: '',
      email: '',
    };

    const el = {
      viewLanding: q('.bp-view-landing'),
      viewQuiz: q('.bp-view-quiz'),
      progressWrap: byEl('progressWrap'),
      progressStepLabel: byEl('progressStepLabel'),
      progressAnsweredLabel: byEl('progressAnsweredLabel'),
      progressBar: byEl('progressBar'),
      progressFill: byEl('progressFill'),
      stageQuestion: byEl('stageQuestion'),
      questionTitle: byEl('questionTitle'),
      optionsList: byEl('optionsList'),
      btnPrev: byEl('btnPrev'),
      btnNext: byEl('btnNext'),
      btnNextLabel: byEl('btnNextLabel'),
      stageLead: byEl('stageLead'),
      leadHeading: byEl('leadHeading'),
      leadForm: byEl('leadForm'),
      inputName: byEl('inputName'),
      inputEmail: byEl('inputEmail'),
      honeypot: byEl('honeypot'),
      errorName: byEl('errorName'),
      errorEmail: byEl('errorEmail'),
      btnLeadBack: byEl('btnLeadBack'),
      stageResult: byEl('stageResult'),
      resultHeading: byEl('resultHeading'),
      resultDesc: byEl('resultDesc'),
      resultTieNote: byEl('resultTieNote'),
      scoresList: byEl('scoresList'),
      tipsHeading: byEl('tipsHeading'),
      tipsList: byEl('tipsList'),
      btnRestart: byEl('btnRestart'),
      btnShare: byEl('btnShare'),
      shareFeedback: byEl('shareFeedback'),
    };

    function answeredCount() {
      return state.answers.filter((v) => v !== null).length;
    }

    function calculateResults() {
      const total = QUESTIONS.length;
      const counts = [0, 0, 0];
      state.answers.forEach((ans) => {
        if (ans === 0 || ans === 1 || ans === 2) counts[ans] += 1;
      });
      const maxScore = Math.max(...counts);
      const winnerIndex = counts.findIndex((c) => c === maxScore);
      const tiedCategories = CATEGORIES.filter((_, i) => counts[i] === maxScore);
      const breakdown = CATEGORIES.map((cat, i) => ({
        ...cat,
        score: counts[i],
        percentage: (counts[i] / total) * 100,
      }));
      return { winner: CATEGORIES[winnerIndex], tiedCategories, breakdown };
    }

    function scrollToRoot(focusNode) {
      if (focusNode) focusNode.focus({ preventScroll: true });
      root.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function updateProgress() {
      const answered = answeredCount();
      const total = QUESTIONS.length;
      el.progressStepLabel.textContent =
        state.view === 'quiz'
          ? `Pertanyaan ${state.currentIndex + 1} dari ${total}`
          : 'Semua soal selesai';
      el.progressAnsweredLabel.textContent = `${answered} / ${total} dijawab`;
      el.progressBar.setAttribute('aria-valuenow', String(answered));
      el.progressFill.style.width = `${(answered / total) * 100}%`;
    }

    function renderQuestion() {
      const item = QUESTIONS[state.currentIndex];
      const selected = state.answers[state.currentIndex];
      el.questionTitle.textContent = item.title;
      el.optionsList.innerHTML = '';

      item.options.forEach((text, idx) => {
        const isSelected = selected === idx;
        const label = document.createElement('label');
        label.className = isSelected ? 'bp-option-label is-selected' : 'bp-option-label';

        const input = document.createElement('input');
        input.type = 'radio';
        input.name = `bp-q-${instanceIndex}-${state.currentIndex}`;
        input.value = String(idx);
        input.checked = isSelected;
        input.className = 'bp-sr-only';
        input.addEventListener('change', () => {
          state.answers[state.currentIndex] = idx;
          renderQuestion();
          updateProgress();
        });

        const badge = document.createElement('span');
        badge.className = 'bp-option-badge';
        badge.setAttribute('aria-hidden', 'true');
        badge.textContent = LETTERS[idx];

        const textSpan = document.createElement('span');
        textSpan.className = 'bp-option-text';
        textSpan.textContent = text;

        label.appendChild(input);
        label.appendChild(badge);
        label.appendChild(textSpan);
        if (isSelected) {
          label.appendChild(createSvg('m5 12 4 4L19 6', 'bp-icon bp-icon-sm bp-option-check'));
        }
        el.optionsList.appendChild(label);
      });

      el.btnPrev.hidden = state.currentIndex === 0;
      el.btnNext.disabled = selected === null;
      el.btnNextLabel.textContent =
        state.currentIndex === QUESTIONS.length - 1 ? 'Lanjut ke Form' : 'Lanjut';
      updateProgress();
    }

    function clearFormErrors() {
      el.errorName.hidden = true;
      el.errorName.textContent = '';
      el.inputName.classList.remove('is-invalid');
      el.errorEmail.hidden = true;
      el.errorEmail.textContent = '';
      el.inputEmail.classList.remove('is-invalid');
    }

    function validateLeadForm() {
      clearFormErrors();
      let ok = true;
      const nameVal = el.inputName.value.trim();
      const emailVal = el.inputEmail.value.trim();
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

      if (nameVal.length < 2) {
        el.errorName.textContent = 'Nama lengkap wajib diisi (minimal 2 karakter).';
        el.errorName.hidden = false;
        el.inputName.classList.add('is-invalid');
        ok = false;
      }
      if (!emailRegex.test(emailVal)) {
        el.errorEmail.textContent = 'Masukkan format email yang valid (contoh: nama@email.com).';
        el.errorEmail.hidden = false;
        el.inputEmail.classList.add('is-invalid');
        ok = false;
      }
      if (!ok) {
        (nameVal.length < 2 ? el.inputName : el.inputEmail).focus();
      }
      return ok;
    }

    function renderResult() {
      const { winner, tiedCategories, breakdown } = calculateResults();
      const safeName = state.name.trim();

      el.resultHeading.textContent = '';
      el.resultHeading.append(
        document.createTextNode(`Halo, ${safeName}! Gaya belajar dominanmu adalah `)
      );
      const span = document.createElement('span');
      span.className = 'bp-text-brand';
      span.textContent = winner.name;
      el.resultHeading.appendChild(span);

      el.resultDesc.textContent = winner.description;

      if (tiedCategories.length > 1) {
        const names = tiedCategories.map((c) => c.name).join(' & ');
        el.resultTieNote.textContent = `Catatan: Skormu seimbang antara ${names}. Kami menampilkan ${winner.name} sebagai panduan utama.`;
        el.resultTieNote.hidden = false;
      } else {
        el.resultTieNote.hidden = true;
      }

      el.scoresList.innerHTML = '';
      breakdown.forEach((item) => {
        const row = document.createElement('div');
        const head = document.createElement('div');
        head.className = 'bp-score-row-head';

        const nameWrap = document.createElement('span');
        nameWrap.className = 'bp-score-name';
        nameWrap.appendChild(createSvg(item.iconPath, 'bp-icon bp-icon-sm bp-text-brand'));
        nameWrap.appendChild(document.createTextNode(item.name));

        const pctText = document.createElement('span');
        const formatted = Number.isInteger(item.percentage)
          ? `${item.percentage}%`
          : `${item.percentage.toLocaleString('id-ID', { maximumFractionDigits: 1 })}%`;
        pctText.textContent = `${formatted} (${item.score}/8)`;

        head.appendChild(nameWrap);
        head.appendChild(pctText);

        const track = document.createElement('div');
        track.className = 'bp-score-bar-track';
        track.setAttribute('aria-hidden', 'true');
        const fill = document.createElement('div');
        fill.className = `bp-score-bar-fill ${item.barClass}`;
        fill.style.width = `${item.percentage}%`;
        track.appendChild(fill);

        row.appendChild(head);
        row.appendChild(track);
        el.scoresList.appendChild(row);
      });

      el.tipsHeading.textContent = `4 Tips Belajar Praktis untuk Tipe ${winner.name}`;
      el.tipsList.innerHTML = '';
      winner.tips.forEach((tip) => {
        const li = document.createElement('li');
        li.className = 'bp-tip-item';
        li.appendChild(createSvg('m5 12 4 4L19 6', 'bp-icon bp-icon-sm bp-shrink-0'));
        const textSpan = document.createElement('span');
        textSpan.textContent = tip;
        li.appendChild(textSpan);
        el.tipsList.appendChild(li);
      });

      el.shareFeedback.hidden = true;
    }

    function renderView(shouldScroll = false) {
      const isLanding = state.view === 'landing';
      el.viewLanding.hidden = !isLanding;
      el.viewQuiz.hidden = isLanding;

      if (isLanding) {
        if (shouldScroll) scrollToRoot(q('#bp-hero-title'));
        return;
      }

      el.progressWrap.hidden = state.view === 'result';
      el.stageQuestion.hidden = state.view !== 'quiz';
      el.stageLead.hidden = state.view !== 'lead';
      el.stageResult.hidden = state.view !== 'result';

      if (state.view === 'quiz') {
        renderQuestion();
        if (shouldScroll) scrollToRoot(el.questionTitle);
      } else if (state.view === 'lead') {
        updateProgress();
        el.inputName.value = state.name;
        el.inputEmail.value = state.email;
        state.leadOpenedAt = Date.now();
        state.submitting = false;
        clearFormErrors();
        if (shouldScroll) scrollToRoot(el.leadHeading);
      } else if (state.view === 'result') {
        renderResult();
        if (shouldScroll) scrollToRoot(el.resultHeading);
      }
    }

    root.querySelectorAll('[data-bp-action="start"]').forEach((btn) => {
      btn.addEventListener('click', () => {
        state.view = 'quiz';
        trackEvent('start_quiz', { source: btn.dataset.bpSource || 'wp' });
        renderView(true);
      });
    });

    root.querySelectorAll('[data-bp-action="home"]').forEach((btn) => {
      btn.addEventListener('click', () => {
        if (mode === 'quiz') return;
        state.view = 'landing';
        renderView(true);
      });
    });

    el.btnPrev.addEventListener('click', () => {
      if (state.currentIndex > 0) {
        state.currentIndex -= 1;
        renderQuestion();
        scrollToRoot(el.questionTitle);
      }
    });

    el.btnNext.addEventListener('click', () => {
      if (state.answers[state.currentIndex] === null) return;
      if (state.currentIndex < QUESTIONS.length - 1) {
        state.currentIndex += 1;
        renderQuestion();
        scrollToRoot(el.questionTitle);
      } else {
        state.view = 'lead';
        renderView(true);
      }
    });

    el.btnLeadBack.addEventListener('click', () => {
      state.view = 'quiz';
      state.currentIndex = QUESTIONS.length - 1;
      renderView(true);
    });

    el.leadForm.addEventListener('submit', (e) => {
      e.preventDefault();
      if (state.submitting) return;
      if (!validateLeadForm()) return;

      state.submitting = true;
      const submittedName = el.inputName.value.trim();
      const submittedEmail = el.inputEmail.value.trim();
      const honeypotVal = el.honeypot ? el.honeypot.value : '';
      const elapsedMs = state.leadOpenedAt ? Date.now() - state.leadOpenedAt : 3000;

      state.name = submittedName;
      state.email = '';

      const { winner, breakdown } = calculateResults();
      const scoreMap = { visual: 0, auditori: 0, kinestetik: 0 };
      breakdown.forEach((b) => {
        scoreMap[b.key] = b.score;
      });

      // Save lead to WordPress backend (non-blocking so results show immediately)
      if (window.belajarpasKuisConfig && window.belajarpasKuisConfig.restUrl) {
        fetch(window.belajarpasKuisConfig.restUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-WP-Nonce': window.belajarpasKuisConfig.nonce || '',
          },
          body: JSON.stringify({
            full_name: submittedName,
            email: submittedEmail,
            website_url: honeypotVal,
            elapsed_ms: elapsedMs,
            score_visual: scoreMap.visual,
            score_auditori: scoreMap.auditori,
            score_kinestetik: scoreMap.kinestetik,
            answers: state.answers,
          }),
          keepalive: true,
        }).catch(() => {
          // Do not block quiz result display on network error
        });
      }

      state.view = 'result';
      trackEvent('Lead', { dominant_style: winner.key });
      renderView(true);
    });

    el.btnRestart.addEventListener('click', () => {
      state.currentIndex = 0;
      state.answers = new Array(QUESTIONS.length).fill(null);
      state.name = '';
      state.email = '';
      state.view = 'quiz';
      trackEvent('restart_quiz');
      renderView(true);
    });

    el.btnShare.addEventListener('click', async () => {
      const { winner, breakdown } = calculateResults();
      const summary = breakdown.map((b) => `${b.name} ${Math.round(b.percentage)}%`).join(', ');
      const text = `Gaya belajar dominanku di BelajarPas adalah ${winner.name} (${summary})!`;
      try {
        await navigator.clipboard.writeText(`${text} ${window.location.href}`);
        el.shareFeedback.textContent = 'Hasil kuis berhasil disalin ke clipboard!';
      } catch (_) {
        el.shareFeedback.textContent = text;
      }
      el.shareFeedback.hidden = false;
    });

    renderView(false);
  }

  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.bp-kuis-root').forEach((root, idx) => initInstance(root, idx));
  });
})();
