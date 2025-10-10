/* FETCH DATA */
async function fetchLeaderboard() {
  const response = await fetch('home_db.php?type=leaderboard');
  return response.json();
}

async function fetchQuestionLog() {
  const response = await fetch('home_db.php?type=question_log');
  return response.json();
}



/* RENDER FUNCTIONS */
function getVisibleCount(container, sampleItemHTML) {
  const titleHeight = container.querySelector('h2').offsetHeight;
  const testItem = document.createElement('div');
  testItem.innerHTML = sampleItemHTML;
  testItem.style.visibility = 'hidden';
  container.appendChild(testItem);
  const itemHeight = testItem.offsetHeight + 4;
  testItem.remove();
  const availableHeight = container.clientHeight - titleHeight;
  return Math.floor(availableHeight / itemHeight);
}

async function renderLeaderboard() {
  const list = document.getElementById('leaderboard-list');
  const box = document.getElementById('leaderboard-box');
  list.innerHTML = '';

  const sampleHTML = `<div class="leaderboard-item"><span>#1</span><span>Name</span><span>100</span></div>`;
  const maxVisible = getVisibleCount(box, sampleHTML);

  const leaderboardData = await fetchLeaderboard();
  const visibleCount = Math.min(leaderboardData.length, maxVisible);

  leaderboardData.slice(0, visibleCount).forEach((p, i) => {
    const item = document.createElement('div');
    item.classList.add('leaderboard-item');
    item.innerHTML = `
      <span class="rank">#${i + 1}</span>
      <span class="name">${p.name}</span>
      <span class="score">${p.score}</span>
    `;
    list.appendChild(item);
  });
}

async function renderQuestionLog() {
  const list = document.getElementById('question-log-list');
  const questionLogData = await fetchQuestionLog();
  list.innerHTML = '';

  questionLogData.slice(0, 20).forEach((q) => {
    const item = document.createElement('div');
    item.classList.add('question-item');
    item.innerHTML = `
      <div class="question-text">Q: ${q.question}</div>
      <div class="answer">
        A: ${q.answer} — 
        <span class="${q.correct ? 'correct' : 'incorrect'}">
          ${q.correct ? 'Correct' : 'Incorrect'}
        </span>
      </div>
    `;
    list.appendChild(item);
  });
}


async function renderAll() {
  await renderLeaderboard();
  await renderQuestionLog();
}

window.addEventListener('resize', renderAll);
renderAll();
