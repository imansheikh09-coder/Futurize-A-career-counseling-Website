<?php
// Only logged-in users can take the quiz
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: loginpage.html?next=quiz");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Career quiz | Futurize</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    /* ===== Futurize – "Sunrise path" theme ===== */
    :root {
      --cream: #FFF8F0;
      --peach: #FDE6D8;
      --indigo: #2B2D6E;
      --indigo-soft: #6B6E9E;
      --coral: #FF6B4A;
      --coral-dark: #E8553A;
      --amber: #FFB347;
      --white: #FFFFFF;
      --line: #F3E3D3;
      --radius: 18px;
      --shadow: 0 10px 30px rgba(43, 45, 110, 0.08);
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: 'Poppins', 'Segoe UI', sans-serif;
      background: var(--cream);
      color: var(--indigo);
      line-height: 1.6;
    }

    /* Navbar */
    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 6%;
    }
    .logo {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--indigo);
      text-decoration: none;
    }
    .nav-links { list-style: none; display: flex; align-items: center; gap: 1.5rem; margin: 0; padding: 0; }
    .nav-links a { text-decoration: none; font-weight: 500; color: var(--indigo-soft); transition: color 0.2s ease; }
    .nav-links a:hover { color: var(--coral); }
    .nav-links .logout-btn {
      padding: 0.45rem 1.2rem;
      border-radius: 999px;
      background: var(--indigo);
      color: var(--white);
    }
    .nav-links .logout-btn:hover { background: var(--coral); color: var(--white); }

    /* Layout */
    .page { display: flex; justify-content: center; padding: 1.5rem 5% 4rem; }
    .quiz-wrapper {
      width: min(100%, 1000px);
      display: grid;
      grid-template-columns: 1fr 300px;
      gap: 1.5rem;
      align-items: start;
    }

    /* Quiz card */
    .quiz-card {
      background: var(--white);
      border-radius: 24px;
      padding: 2rem;
      box-shadow: var(--shadow);
      min-height: 460px;
    }
    .quiz-header { margin-bottom: 1.5rem; }
    .quiz-top {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 0.7rem;
    }
    .tag {
      display: inline-block;
      background: var(--peach);
      color: var(--coral-dark);
      font-size: 0.8rem;
      font-weight: 600;
      padding: 0.3rem 0.9rem;
      border-radius: 999px;
    }
    .q-count { color: var(--indigo-soft); font-size: 0.9rem; font-weight: 500; }

    .progress { height: 10px; background: var(--peach); border-radius: 999px; overflow: hidden; }
    .progress > span {
      display: block;
      height: 100%;
      width: 0%;
      background: var(--coral);
      border-radius: 999px;
      transition: width 0.4s ease;
    }

    .question-title {
      font-size: 1.35rem;
      font-weight: 600;
      line-height: 1.4;
      margin: 0 0 1.4rem;
    }

    /* Answer cards */
    .options { display: grid; grid-template-columns: 1fr 1fr; gap: 0.9rem; }
    .option {
      display: flex;
      align-items: center;
      gap: 0.9rem;
      padding: 1rem 1.1rem;
      border-radius: 16px;
      background: var(--cream);
      border: 2px solid var(--line);
      cursor: pointer;
      font-weight: 500;
      user-select: none;
      transition: transform 0.15s ease, border-color 0.15s ease, background 0.15s ease;
    }
    .option:hover { transform: translateY(-3px); border-color: var(--amber); }
    .option input { position: absolute; opacity: 0; pointer-events: none; }
    .option:focus-within { outline: 3px solid var(--amber); outline-offset: 2px; }
    .letter {
      flex-shrink: 0;
      display: grid;
      place-items: center;
      width: 36px;
      height: 36px;
      border-radius: 10px;
      background: var(--white);
      color: var(--indigo);
      font-weight: 700;
      border: 2px solid var(--line);
      transition: all 0.15s ease;
    }
    .option.selected { background: #FFF1EA; border-color: var(--coral); }
    .option.selected .letter { background: var(--coral); border-color: var(--coral); color: var(--white); }

    /* Question slides in */
    .slide-in { animation: slideIn 0.35s ease; }
    @keyframes slideIn { from { opacity: 0; transform: translateX(20px); } to { opacity: 1; transform: none; } }

    /* Buttons */
    .controls {
      display: flex;
      justify-content: space-between;
      gap: 0.8rem;
      margin-top: 1.8rem;
    }
    .btn {
      font-family: inherit;
      font-size: 0.95rem;
      font-weight: 600;
      padding: 0.75rem 1.4rem;
      border-radius: 999px;
      border: 2px solid transparent;
      cursor: pointer;
      white-space: nowrap;
      transition: transform 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
    }
    .btn:hover:not(:disabled) { transform: translateY(-2px); }
    .btn:disabled { opacity: 0.4; cursor: not-allowed; }
    .btn.ghost { background: transparent; border-color: var(--line); color: var(--indigo); }
    .btn.ghost:hover:not(:disabled) { border-color: var(--indigo); }
    .btn.primary { background: var(--coral); color: var(--white); box-shadow: 0 8px 20px rgba(255, 107, 74, 0.3); }
    .btn.primary:hover:not(:disabled) { background: var(--coral-dark); }

    .hint { margin-top: 1rem; font-size: 0.8rem; color: var(--indigo-soft); text-align: center; }

    /* Sidebar */
    .sidebar {
      background: var(--white);
      border-radius: 24px;
      padding: 1.6rem;
      box-shadow: var(--shadow);
    }
    .sidebar h3 { margin: 0 0 0.5rem; font-size: 1.05rem; }
    .sidebar p { margin: 0; color: var(--indigo-soft); font-size: 0.92rem; }
    .sidebar .block + .block { margin-top: 1.4rem; padding-top: 1.4rem; border-top: 1px solid var(--line); }

    .dots { display: grid; grid-template-columns: repeat(7, 1fr); gap: 6px; margin-top: 0.8rem; }
    .dot {
      aspect-ratio: 1;
      border-radius: 8px;
      background: var(--cream);
      border: 2px solid var(--line);
      display: grid;
      place-items: center;
      font-size: 0.7rem;
      font-weight: 600;
      color: var(--indigo-soft);
      cursor: pointer;
    }
    .dot.done { background: var(--amber); border-color: var(--amber); color: var(--white); }
    .dot.now { border-color: var(--coral); color: var(--coral); }

    .result-card {
      margin-top: 0.8rem;
      padding: 1rem;
      border-radius: 14px;
      background: var(--cream);
      border: 1px dashed var(--amber);
    }
    .result-card strong { display: block; margin-bottom: 0.3rem; }
    .result-card div { font-size: 0.88rem; color: var(--indigo-soft); }

    /* Final result */
    .final-result { text-align: center; }
    .final-result h2 { margin: 0 0 0.3rem; font-size: 1.6rem; }
    .final-result .sub { color: var(--indigo-soft); margin: 0 0 1.5rem; }
    .top-card {
      background: var(--indigo);
      color: var(--white);
      border-radius: 16px;
      padding: 1.5rem;
      margin-bottom: 1rem;
      text-align: left;
      animation: pop 0.6s ease;
    }
    .top-card .name { font-size: 1.3rem; font-weight: 700; }
    .top-card .text { margin-top: 0.4rem; opacity: 0.95; }
    .top-card .score { margin-top: 0.8rem; font-size: 0.85rem; font-weight: 600; background: var(--coral); display: inline-block; padding: 0.2rem 0.8rem; border-radius: 999px; }

    .bars { text-align: left; margin: 1.5rem 0; }
    .bars h3 { font-size: 1rem; margin: 0 0 0.8rem; }
    .bar-row { margin-bottom: 0.8rem; }
    .bar-label { display: flex; justify-content: space-between; font-size: 0.9rem; font-weight: 500; margin-bottom: 0.25rem; }
    .bar-label span:last-child { color: var(--indigo-soft); }
    .bar-track { height: 12px; background: var(--peach); border-radius: 999px; overflow: hidden; }
    .bar-fill { height: 100%; width: 0; border-radius: 999px; background: var(--indigo-soft); transition: width 1s ease; }
    .bar-row.top .bar-fill { background: var(--coral); }

    @keyframes pop { from { opacity: 0; transform: scale(0.9); } to { opacity: 1; transform: scale(1); } }

    /* Tablet and mobile */
    @media (max-width: 900px) {
      .quiz-wrapper { grid-template-columns: 1fr; }
      .sidebar { order: 2; }
    }
    @media (max-width: 600px) {
      .options { grid-template-columns: 1fr; }
      .quiz-card { padding: 1.4rem; }
      .btn { padding: 0.7rem 1rem; font-size: 0.9rem; }
      .hint { display: none; }
      .nav-links { gap: 1rem; font-size: 0.9rem; }
      .logo span { display: none; }
    }
    @media (prefers-reduced-motion: reduce) {
      * { animation: none !important; transition: none !important; }
    }
  </style>
</head>
<body>

  <nav class="navbar" role="navigation">
    <a href="index.html" class="logo">
      <svg width="28" height="28" viewBox="0 0 32 32" aria-hidden="true">
        <circle cx="16" cy="16" r="15" fill="#FF6B4A"/>
        <path d="M9 21 L15 13 L19 17 L24 10" stroke="#fff" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <span>Futurize</span>
    </a>
    <ul class="nav-links">
      <li><a href="index.html">Home</a></li>
      <li><a href="dashboard.php">Dashboard</a></li>
      <li><a href="logout.php" class="logout-btn">Logout</a></li>
    </ul>
  </nav>

  <div class="page">
    <div class="quiz-wrapper">

      <section class="quiz-card" id="quizCard" aria-live="polite">
        <div class="quiz-header" id="quizHeader">
          <div class="quiz-top">
            <span class="tag">Career quiz</span>
            <span class="q-count" id="qCount">Question 1 of 14</span>
          </div>
          <div class="progress" aria-hidden="true"><span id="progressBar"></span></div>
        </div>

        <div id="questionArea" aria-describedby="qCount"></div>

        <div class="controls" id="controls">
          <button class="btn ghost" id="backBtn" onclick="prevQuestion()" disabled>← Back</button>
          <div style="display:flex;gap:0.6rem;">
            <button class="btn ghost" id="skipBtn" onclick="skipQuestion()">Skip</button>
            <button class="btn primary" id="nextBtn" onclick="nextQuestion()">Next →</button>
          </div>
        </div>
        <p class="hint" id="hint">Tip: press 1–4 to choose an answer, and the arrow keys to move</p>
      </section>

      <aside class="sidebar" id="sidebar">
        <div class="block">
          <h3>How it works</h3>
          <p>Answer 14 quick questions. Each answer gives points to a career field. At the end you'll see the field that fits you best.</p>
        </div>
        <div class="block">
          <h3>Your progress</h3>
          <p id="sidebarProgress">0 of 14 answered</p>
          <div class="dots" id="dots"></div>
        </div>
        <div class="block" id="previewBlock">
          <h3>Leading so far</h3>
          <div id="resultPreview"><p>Answer 3 questions to see a preview.</p></div>
        </div>
      </aside>

    </div>
  </div>

  <script>

    const questions = [
      { q: "1. Do you enjoy solving complex problems, coding, or working with machines?",
        opts: [{t:"A. Yes, always!", group:"tech", w:3},
        {t:"B. Sometimes",group:"tech",w:2},
        {t:"C. Not sure",group:"none",w:1},
        {t:"D. Not really",group:"none",w:0}] },

      { q: "2. Would you like a career that involves innovation, programming, or building systems?",
        opts: [{t:"A. Definitely",group:"tech",w:3},
        {t:"B. Maybe",group:"tech",w:2},
        {t:"C. Not really",group:"none",w:1},
        {t:"D. No",group:"none",w:0}] },

      { q: "3. Do you enjoy leading teams, planning events, or making strategies?",
        opts: [{t:"A. Yes, that’s me",group:"business",w:3},
        {t:"B. Sometimes",group:"business",w:2},
        {t:"C. Rarely",group:"none",w:1},
        {t:"D. Never",group:"none",w:0}] },

      { q: "4. Would you like to run your own business or manage projects?",
        opts: [{t:"A. Absolutely",group:"business",w:3},
        {t:"B. Maybe in the future",group:"business",w:2},
        {t:"C. Not much",group:"none",w:1},
        {t:"D. No",group:"none",w:0}] },

      { q: "5. Do you enjoy designing, drawing, writing, or creating digital content?",
        opts: [{t:"A. Yes, I love it",group:"creative",w:3},
        {t:"B. A little",group:"creative",w:2},
        {t:"C. Not much",group:"none",w:1},
        {t:"D. No",group:"none",w:0}] },
      { q: "6. Do you often come up with new and imaginative ideas?",
        opts: [{t:"A. All the time",group:"creative",w:3},
        {t:"B. Sometimes",group:"creative",w:2},
        {t:"C. Rarely",group:"none",w:1},
        {t:"D. Never",group:"none",w:0}] },

      { q: "7. Are you curious about how the body, medicine, or scientific discoveries work?",
        opts: [{t:"A. Very curious",group:"science",w:3},
        {t:"B. Somewhat",group:"science",w:2},
        {t:"C. Not really",group:"none",w:1},
        {t:"D. No",group:"none",w:0}] },

      { q: "8. Would you like a career where you help people stay healthy or solve medical problems?",
        opts: [{t:"A. Definitely",group:"science",w:3},
        {t:"B. Maybe",group:"science",w:2},
        {t:"C. Not sure",group:"none",w:1},
        {t:"D. Not really",group:"none",w:0}] },

      { q: "9. Do you enjoy explaining topics or helping others learn?",
        opts: [{t:"A. Yes, a lot",group:"education",w:3},
        {t:"B. Sometimes",group:"education",w:2},
        {t:"C. Not much",group:"none",w:1},
        {t:"D. No",group:"none",w:0}] },

      { q: "10. Do you like supporting or motivating people who are struggling?",
        opts: [{t:"A. Always",group:"education",w:3},
        {t:"B. Often",group:"education",w:2},
        {t:"C. Rarely",group:"none",w:1},
        {t:"D. Never",group:"none",w:0}] },

      { q: "11. Do you like topics related to justice, rules, or protecting others’ rights?",
        opts: [{t:"A. Yes, very much",group:"law",w:3},
        {t:"B. A bit",group:"law",w:2},
        {t:"C. Not really",group:"none",w:1},
        {t:"D. No",group:"none",w:0}] },

      { q: "12. Would you like to work in law, police, or public service?",
        opts: [{t:"A. Yes, I’d love to",group:"law",w:3},
        {t:"B. Maybe",group:"law",w:2},
        {t:"C. Not sure",group:"none",w:1},
        {t:"D. No",group:"none",w:0}] },

      { q: "13. Do you enjoy working with tools, fixing things, or doing hands-on jobs?",
        opts: [{t:"A. Yes, absolutely",group:"trades",w:3},
        {t:"B. Sometimes",group:"trades",w:2},
        {t:"C. Not really",group:"none",w:1},
        {t:"D. No",group:"none",w:0}] },

      { q: "14. Would you rather work practically than sit at a computer all day?",
        opts: [{t:"A. Yes",group:"trades",w:3},
        {t:"B. Maybe",group:"trades",w:2},
        {t:"C. Not sure",group:"none",w:1},
        {t:"D. No",group:"none",w:0}] }
    ];

    const careerNames = {
      tech: "Technology & Engineering",
      business: "Business & Management",
      creative: "Creative & Media",
      science: "Healthcare & Science",
      education: "Education & Social Work",
      law: "Law & Government",
      trades: "Trades & Practical Careers"
    };
    const suggestions = {
      tech: "Try roles like Software Developer, Web Designer, or Data Analyst.",
      business: "You might fit Management, Marketing, or Entrepreneurship.",
      creative: "You could shine as a Graphic Designer, Writer, or Video Editor.",
      science: "Careers like Doctor, Lab Technician, or Pharmacist may suit you.",
      education: "Consider becoming a Teacher, Counselor, or Social Worker.",
      law: "You might do well as a Lawyer, PSI, or Civil Service Officer.",
      trades: "Explore fields like Mechanic, Chef, or Electrician."
    };

    let current = 0;
    let answers = new Array(questions.length).fill(null);
    let scores = { tech:0, business:0, creative:0, science:0, education:0, law:0, trades:0 };
    let autoNextTimer = null;
    let finished = false;

    // Highest score each field can reach (used for the % bars on the result)
    const maxScores = {};
    Object.keys(scores).forEach(g => maxScores[g] = 0);
    questions.forEach(item => {
      const best = {};
      item.opts.forEach(o => { if (o.group in maxScores) best[o.group] = Math.max(best[o.group] || 0, o.w); });
      Object.keys(best).forEach(g => maxScores[g] += best[g]);
    });

    const questionArea = document.getElementById('questionArea');
    const qCount = document.getElementById('qCount');
    const progressBar = document.getElementById('progressBar');
    const sidebarProgress = document.getElementById('sidebarProgress');
    const resultPreview = document.getElementById('resultPreview');
    const dots = document.getElementById('dots');
    const controls = document.getElementById('controls');
    const hint = document.getElementById('hint');
    const backBtn = document.getElementById('backBtn');
    const nextBtn = document.getElementById('nextBtn');
    const skipBtn = document.getElementById('skipBtn');

    // One small numbered box per question in the sidebar; click to jump
    questions.forEach((_, i) => {
      const d = document.createElement('div');
      d.className = 'dot';
      d.textContent = i + 1;
      d.title = `Go to question ${i + 1}`;
      d.addEventListener('click', () => { if (!finished) { current = i; renderQuestion(); } });
      dots.appendChild(d);
    });

    renderQuestion();

    function renderQuestion(){
      clearTimeout(autoNextTimer);
      const item = questions[current];
      const answered = answers[current] !== null;
      qCount.textContent = `Question ${current+1} of ${questions.length}`;
      progressBar.style.width = `${Math.round(answers.filter(a => a !== null).length / questions.length * 100)}%`;

      // Question text without its "1." number, answers without their "A." letter
      const questionText = item.q.replace(/^\d+\.\s*/, '');
      let html = `<div class="slide-in">
                    <h2 class="question-title">${questionText}</h2>
                    <div class="options" role="radiogroup">`;
      item.opts.forEach((opt, i) => {
        const id = `q${current}_o${i}`;
        const isSelected = answered && answers[current].index === i;
        const letter = String.fromCharCode(65 + i);
        html += `
          <label class="option ${isSelected ? 'selected' : ''}" for="${id}" data-index="${i}">
            <input type="radio" id="${id}" name="opt_${current}" ${isSelected ? 'checked' : ''} />
            <span class="letter">${letter}</span>
            <span>${opt.t.replace(/^[A-D]\.\s*/, '')}</span>
          </label>`;
      });
      html += `</div></div>`;
      questionArea.innerHTML = html;

      document.querySelectorAll('.option').forEach(lbl => {
        lbl.addEventListener('click', (e) => {
          e.preventDefault();
          selectOption(parseInt(lbl.getAttribute('data-index'), 10));
        });
      });

      backBtn.disabled = current === 0;
      skipBtn.disabled = current === questions.length - 1;
      nextBtn.textContent = current === questions.length - 1 ? "See my result" : "Next →";
      updateSidebar();
    }

    function selectOption(index){
      const optData = questions[current].opts[index];
      answers[current] = { group: optData.group, w: optData.w, index };

      document.querySelectorAll('.option').forEach((el, i) => {
        el.classList.toggle('selected', i === index);
        el.querySelector('input').checked = i === index;
      });
      progressBar.style.width = `${Math.round(answers.filter(a => a !== null).length / questions.length * 100)}%`;
      updateSidebar();

      // Move to the next question by itself after a short pause (not on the last one)
      clearTimeout(autoNextTimer);
      if (current < questions.length - 1) {
        autoNextTimer = setTimeout(() => { current++; renderQuestion(); }, 450);
      }
    }

    function nextQuestion(){
      if (finished) return;
      if(current === questions.length - 1){
        const answeredCount = answers.filter(a => a!==null).length;
        if(answeredCount < questions.length){
          if(!confirm(`You answered ${answeredCount} of ${questions.length} questions. See your result anyway?`)) return;
        }
        calculateResult();
        return;
      }
      current++;
      renderQuestion();
    }

    function prevQuestion(){
      if(finished || current === 0) return;
      current--;
      renderQuestion();
    }

    function skipQuestion(){
      if(current < questions.length - 1){
        current++;
        renderQuestion();
      }
    }

    function tally(){
      const s = { tech:0, business:0, creative:0, science:0, education:0, law:0, trades:0 };
      answers.forEach(a => {
        if(a && a.group && a.group !== 'none' && s.hasOwnProperty(a.group)) s[a.group] += a.w;
      });
      return s;
    }

    function updateSidebar(){
      const answeredCount = answers.filter(a => a!==null).length;
      sidebarProgress.textContent = `${answeredCount} of ${questions.length} answered`;

      [...dots.children].forEach((d, i) => {
        d.classList.toggle('done', answers[i] !== null);
        d.classList.toggle('now', i === current && !finished);
      });

      const temp = tally();
      const top = Object.keys(temp).reduce((x, y) => temp[x] >= temp[y] ? x : y);
      if(answeredCount >= 3 && temp[top] > 0){
        resultPreview.innerHTML = `<div class="result-card"><strong>${careerNames[top]}</strong><div>${suggestions[top]}</div></div>`;
      } else {
        resultPreview.innerHTML = `<p>Answer 3 questions to see a preview.</p>`;
      }
    }

    function calculateResult(){
      scores = tally();

      const any = Object.values(scores).some(v => v > 0);
      if(!any){
        alert("No scored answers yet. Answer a few questions to get your result.");
        return;
      }

      finished = true;
      clearTimeout(autoNextTimer);
      const max = Math.max(...Object.values(scores));
      const topGroups = Object.keys(scores).filter(g => scores[g] === max);
      const percent = g => Math.round(scores[g] / maxScores[g] * 100);

      let resultHtml = `<div class="final-result">
          <h2>Your best-fit field${topGroups.length > 1 ? 's' : ''}</h2>
          <p class="sub">Based on your ${answers.filter(a => a !== null).length} answers</p>`;

      topGroups.forEach(g => {
        resultHtml += `<div class="top-card">
            <div class="name">${careerNames[g]}</div>
            <div class="text">${suggestions[g]}</div>
            <span class="score">${percent(g)}% match</span>
          </div>`;
      });

      // Every field as a bar, highest first
      const order = Object.keys(scores).sort((a, b) => scores[b] - scores[a]);
      resultHtml += `<div class="bars"><h3>How you scored in every field</h3>`;
      order.forEach(g => {
        resultHtml += `<div class="bar-row ${topGroups.includes(g) ? 'top' : ''}">
            <div class="bar-label"><span>${careerNames[g]}</span><span>${percent(g)}%</span></div>
            <div class="bar-track"><div class="bar-fill" data-width="${percent(g)}"></div></div>
          </div>`;
      });
      resultHtml += `</div>
          <div style="display:flex;gap:0.8rem;justify-content:center;flex-wrap:wrap;">
            <button class="btn primary" onclick="retakeQuiz()">Retake quiz</button>
            <a class="btn ghost" href="dashboard.php" style="text-decoration:none;">Go to dashboard</a>
          </div>
        </div>`;

      questionArea.innerHTML = resultHtml;
      controls.style.display = 'none';
      hint.style.display = 'none';
      progressBar.style.width = "100%";
      qCount.textContent = `Completed`;
      updateSidebar();

      // Let the bars grow from 0 to their value
      requestAnimationFrame(() => requestAnimationFrame(() => {
        document.querySelectorAll('.bar-fill').forEach(b => b.style.width = b.dataset.width + '%');
      }));
    }

    function retakeQuiz(){
      finished = false;
      current = 0;
      answers = new Array(questions.length).fill(null);
      scores = { tech:0, business:0, creative:0, science:0, education:0, law:0, trades:0 };
      controls.style.display = '';
      hint.style.display = '';
      renderQuestion();
    }

    // Keyboard: arrows move, 1–4 or A–D choose an answer
    document.addEventListener('keydown', (e) => {
      if (finished) return;
      if (e.key === 'ArrowRight') nextQuestion();
      if (e.key === 'ArrowLeft') prevQuestion();
      const keyIndex = '1234'.indexOf(e.key) >= 0 ? '1234'.indexOf(e.key) : 'abcd'.indexOf(e.key.toLowerCase());
      if (keyIndex >= 0 && e.key.length === 1 && keyIndex < questions[current].opts.length) selectOption(keyIndex);
    });
  </script>
</body>
</html>
