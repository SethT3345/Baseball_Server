<?php
// index.php — served directly by Apache2
// All game logic is JavaScript; PHP just delivers the page
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>⚾ Mini Baseball</title>
  <style>
    /* ── Reset ───────────────────────────────────────────────── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Segoe UI', Tahoma, sans-serif;
      background: #0a1628;
      color: #e8e8e8;
      min-height: 100vh;
    }

    /* ── Header ──────────────────────────────────────────────── */
    header {
      background: linear-gradient(135deg, #1a3a5c, #0d2137);
      border-bottom: 3px solid #e8b900;
      padding: 14px 24px;
      display: flex;
      align-items: center;
      gap: 12px;
    }
    header h1 { font-size: 1.7rem; color: #e8b900; letter-spacing: 1px; }

    /* ── Layout ──────────────────────────────────────────────── */
    .wrap   { max-width: 980px; margin: 0 auto; padding: 24px 16px; }
    .row    { display: flex; gap: 18px; flex-wrap: wrap; }
    .col    { flex: 1; min-width: 280px; }

    /* ── Card ────────────────────────────────────────────────── */
    .card {
      background: #112240;
      border: 1px solid #1e3a5f;
      border-radius: 12px;
      padding: 20px;
      margin-bottom: 18px;
    }
    .card h2 {
      color: #e8b900;
      font-size: 1rem;
      text-transform: uppercase;
      letter-spacing: 1px;
      border-bottom: 1px solid #1e3a5f;
      padding-bottom: 8px;
      margin-bottom: 14px;
    }

    /* ── Form elements ───────────────────────────────────────── */
    input[type="text"], select {
      width: 100%;
      padding: 10px 12px;
      background: #0d1f3c;
      border: 1px solid #2a4a6e;
      border-radius: 8px;
      color: #e8e8e8;
      font-size: 0.95rem;
      margin-bottom: 10px;
      outline: none;
    }
    input[type="text"]:focus, select:focus { border-color: #e8b900; }

    /* ── Buttons ─────────────────────────────────────────────── */
    .btn {
      display: inline-block;
      padding: 10px 22px;
      border: none;
      border-radius: 8px;
      font-size: 0.9rem;
      font-weight: 700;
      cursor: pointer;
      letter-spacing: 0.5px;
      transition: filter .15s;
    }
    .btn:hover { filter: brightness(1.15); }
    .btn-gold  { background: #e8b900; color: #0a1628; }
    .btn-blue  { background: #1e5fa8; color: #fff; }
    .btn-red   { background: #c0392b; color: #fff; }
    .btn-green { background: #27ae60; color: #fff; }
    .btn-sm    { padding: 6px 14px; font-size: 0.8rem; }

    /* ── Field / Diamond ─────────────────────────────────────── */
    #field {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 6px;
      margin-bottom: 14px;
    }
    .diamond-row { display: flex; gap: 6px; justify-content: center; }
    .base {
      width: 36px; height: 36px;
      border: 2px solid #8ab4d4;
      border-radius: 4px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.1rem;
      background: #0d1f3c;
      transition: background .2s;
    }
    .base.on { background: #e8b900; border-color: #e8b900; }

    /* ── Scoreboard ──────────────────────────────────────────── */
    #scoreboard {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 10px;
      text-align: center;
      margin-bottom: 14px;
    }
    .score-box { background: #0d1f3c; border-radius: 8px; padding: 10px 6px; }
    .score-box .label { font-size: 0.7rem; color: #8ab4d4; text-transform: uppercase; }
    .score-box .val   { font-size: 1.8rem; font-weight: 700; color: #e8b900; }

    /* ── Count display ───────────────────────────────────────── */
    #count-bar {
      display: flex;
      gap: 10px;
      justify-content: center;
      margin-bottom: 14px;
    }
    .count-box {
      background: #0d1f3c;
      border: 1px solid #2a4a6e;
      border-radius: 6px;
      padding: 6px 14px;
      text-align: center;
      min-width: 64px;
    }
    .count-box .clabel { font-size: 0.65rem; color: #8ab4d4; text-transform: uppercase; }
    .count-box .cval   { font-size: 1.2rem; font-weight: 700; }

    /* ── Pitch result banner ─────────────────────────────────── */
    #pitch-result {
      text-align: center;
      font-size: 1.5rem;
      font-weight: 700;
      min-height: 2rem;
      margin-bottom: 10px;
      transition: color .2s;
    }

    /* ── Pitch buttons ───────────────────────────────────────── */
    #pitch-area { display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; margin-bottom: 10px; }

    /* ── Log ─────────────────────────────────────────────────── */
    #game-log {
      background: #0d1f3c;
      border-radius: 8px;
      padding: 10px 14px;
      max-height: 140px;
      overflow-y: auto;
      font-size: 0.82rem;
      color: #b0c4d8;
    }
    #game-log p { margin-bottom: 4px; border-bottom: 1px solid #1a2f4a; padding-bottom: 4px; }

    /* ── Tables ──────────────────────────────────────────────── */
    table { width: 100%; border-collapse: collapse; font-size: 0.83rem; }
    th { background: #0d1f3c; color: #e8b900; padding: 7px 10px; text-align: left; font-size: 0.75rem; text-transform: uppercase; }
    td { padding: 7px 10px; border-bottom: 1px solid #1a2f4a; }
    tr:hover td { background: #172d4f; }

    /* ── Tabs ────────────────────────────────────────────────── */
    .tabs { display: flex; gap: 8px; margin-bottom: 14px; }
    .tab  { padding: 8px 18px; border-radius: 8px 8px 0 0; border: 1px solid #1e3a5f; background: #0d1f3c; cursor: pointer; font-size: 0.85rem; }
    .tab.active { background: #e8b900; color: #0a1628; font-weight: 700; border-color: #e8b900; }
    .tab-panel  { display: none; }
    .tab-panel.active { display: block; }

    /* ── Toast ───────────────────────────────────────────────── */
    #toast {
      position: fixed; bottom: 24px; left: 50%; transform: translateX(-50%);
      background: #e8b900; color: #0a1628; padding: 10px 24px;
      border-radius: 30px; font-weight: 700; font-size: 0.9rem;
      opacity: 0; pointer-events: none; transition: opacity .3s;
      z-index: 999;
    }
    #toast.show { opacity: 1; }

    /* ── Section hidden ──────────────────────────────────────── */
    .hidden { display: none !important; }

    /* ── Responsive ──────────────────────────────────────────── */
    @media (max-width: 600px) {
      .row { flex-direction: column; }
    }
  </style>
</head>
<body>

<header>
  <span>⚾</span>
  <h1>Mini Baseball</h1>
  <span style="margin-left:auto;font-size:.85rem;color:#8ab4d4;" id="welcome-msg"></span>
</header>

<div class="wrap">

  <!-- ── REGISTER SECTION ───────────────────────────────────── -->
  <section id="register-section" class="card" style="max-width:420px;margin:40px auto;">
    <h2>🏟️ Enter Your Name to Play</h2>
    <form id="register-form">
      <input type="text" id="player-name-input" placeholder="Your name..." maxlength="50" required/>
      <button type="submit" class="btn btn-gold" style="width:100%">▶ Start Playing</button>
    </form>
    <p id="register-error" style="color:#e74c3c;margin-top:8px;font-size:.85rem;"></p>
  </section>

  <!-- ── GAME SECTION ───────────────────────────────────────── -->
  <section id="game-section" class="hidden">

    <!-- Tabs -->
    <div class="tabs">
      <div class="tab active" onclick="switchTab('play')">⚾ Play</div>
      <div class="tab" onclick="switchTab('stats')">📊 Stats</div>
      <div class="tab" onclick="switchTab('history')">📋 History</div>
      <div class="tab" onclick="switchTab('leaderboard')">🏆 Leaderboard</div>
    </div>

    <!-- ── PLAY TAB ──────────────────────────────────────────── -->
    <div id="tab-play" class="tab-panel active">
      <div class="row">

        <!-- Left: Field + score -->
        <div class="col">
          <div class="card">
            <h2>🏟️ Field</h2>

            <!-- Scoreboard -->
            <div id="scoreboard">
              <div class="score-box">
                <div class="label">You</div>
                <div class="val" id="score-you">0</div>
              </div>
              <div class="score-box">
                <div class="label">Inning</div>
                <div class="val" id="score-inn">1</div>
              </div>
              <div class="score-box">
                <div class="label">CPU</div>
                <div class="val" id="score-cpu">0</div>
              </div>
            </div>

            <!-- Diamond -->
            <div id="field">
              <div class="diamond-row"><div class="base" id="base-2">2B</div></div>
              <div class="diamond-row">
                <div class="base" id="base-3">3B</div>
                <div style="width:36px"></div>
                <div class="base" id="base-1">1B</div>
              </div>
              <div class="diamond-row"><div class="base" id="base-h">🏠</div></div>
            </div>

            <!-- Count -->
            <div id="count-bar">
              <div class="count-box">
                <div class="clabel">Balls</div>
                <div class="cval" id="c-balls">0</div>
              </div>
              <div class="count-box">
                <div class="clabel">Strikes</div>
                <div class="cval" id="c-strikes">0</div>
              </div>
              <div class="count-box">
                <div class="clabel">Outs</div>
                <div id="c-outs" style="display:flex;gap:5px;justify-content:center;padding:4px 0;">
                  <span class="out-dot" id="out-0">⚪</span>
                  <span class="out-dot" id="out-1">⚪</span>
                  <span class="out-dot" id="out-2">⚪</span>
                </div>
              </div>
            </div>

            <div id="pitch-result">⚾ Pick your swing!</div>

            <!-- New game / half inning label -->
            <p id="half-label" style="text-align:center;color:#8ab4d4;font-size:.82rem;margin-bottom:10px;"></p>

            <!-- Swing buttons (you are batting) -->
            <div id="pitch-area">
              <p style="color:#8ab4d4;margin-bottom:8px;font-size:.85rem;">Choose your swing:</p>
              <button class="btn btn-red"   onclick="swing('power')">� Power Swing</button>
              <button class="btn btn-blue"  onclick="swing('contact')">� Contact Swing</button>
              <button class="btn btn-green" onclick="swing('bunt')">🐌 Bunt</button>
            </div>
            <!-- Pitch button (you are pitching to CPU) -->
            <div id="pitch-area-cpu" class="hidden" style="text-align:center;">
              <p style="color:#8ab4d4;margin-bottom:8px;font-size:.85rem;">CPU is batting — choose a pitch:</p>
              <button class="btn btn-blue"  onclick="cpuBatting('fastball')">🔥 Fastball</button>
              <button class="btn btn-green" onclick="cpuBatting('curveball')">🌀 Curveball</button>
              <button class="btn btn-gold"  onclick="cpuBatting('changeup')">🎭 Change-up</button>
            </div>

            <button id="new-game-btn" class="btn btn-gold hidden" style="width:100%;margin-top:8px;" onclick="newGame()">🔄 New Game</button>
          </div>
        </div>

        <!-- Right: Log -->
        <div class="col">
          <div class="card">
            <h2>📣 Play-by-Play</h2>
            <div id="game-log"><p style="color:#4a6a8a;">Game not started yet…</p></div>
          </div>
          <div class="card">
            <h2>📈 This Game</h2>
            <table>
              <tr><th>Stat</th><th>You</th><th>CPU</th></tr>
              <tr><td>At Bats</td><td id="g-ab">0</td><td>–</td></tr>
              <tr><td>Hits</td><td id="g-h">0</td><td>–</td></tr>
              <tr><td>Home Runs</td><td id="g-hr">0</td><td>–</td></tr>
              <tr><td>Strikeouts</td><td id="g-so">0</td><td>–</td></tr>
            </table>
          </div>
        </div>

      </div>
    </div><!-- /tab-play -->

    <!-- ── STATS TAB ─────────────────────────────────────────── -->
    <div id="tab-stats" class="tab-panel">
      <div class="card">
        <h2>📊 Career Stats</h2>
        <div id="stats-content"><p style="color:#4a6a8a;">Loading…</p></div>
      </div>
    </div>

    <!-- ── HISTORY TAB ───────────────────────────────────────── -->
    <div id="tab-history" class="tab-panel">
      <div class="card">
        <h2>📋 Last 10 Games</h2>
        <div id="history-content"><p style="color:#4a6a8a;">Loading…</p></div>
      </div>
    </div>

    <!-- ── LEADERBOARD TAB ───────────────────────────────────── -->
    <div id="tab-leaderboard" class="tab-panel">
      <div class="card">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
          <h2 style="margin:0;border:none;padding:0;">🏆 Top Players</h2>
          <button class="btn btn-blue btn-sm" onclick="loadLeaderboard()">🔄 Refresh</button>
        </div>
        <div id="lb-content"><p style="color:#4a6a8a;">Loading…</p></div>
      </div>
    </div>

  </section><!-- /game-section -->

</div><!-- /wrap -->

<div id="toast"></div>

<!-- ═══════════════════════════════════════════════════════════ -->
<!--  JavaScript — SPA Game Engine                              -->
<!-- ═══════════════════════════════════════════════════════════ -->
<script>
'use strict';

// ── Config ──────────────────────────────────────────────────────
const API = 'api.php';   // relative — same directory on Apache

// ── State ───────────────────────────────────────────────────────
let player = null;   // object from DB

// Game state
let state = {};

function freshState() {
  return {
    inning:       1,
    maxInnings:   3,
    half:         'top',   // top = player bats, bottom = cpu bats
    outs:         0,
    balls:        0,
    strikes:      0,
    bases:        [false, false, false],  // 1B 2B 3B
    youScore:     0,
    cpuScore:     0,
    gameOver:     false,
    // stats this game
    ab:  0,
    h:   0,
    hr:  0,
    so:  0,
  };
}

// ── DOM helpers ─────────────────────────────────────────────────
const $  = id => document.getElementById(id);
const el = id => $(id);

function toast(msg) {
  const t = $('toast');
  t.textContent = msg;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 2500);
}

function log(msg) {
  const box = $('game-log');
  const p   = document.createElement('p');
  p.innerHTML = msg;
  box.prepend(p);
}

// ── API calls ───────────────────────────────────────────────────
async function apiFetch(path, method = 'GET', body = null) {
  const opts = { method, headers: { 'Content-Type': 'application/json' } };
  if (body) opts.body = JSON.stringify(body);
  const r = await fetch(`${API}?${path}`, opts);
  return r.json();
}

// ── Register ────────────────────────────────────────────────────
$('register-form').addEventListener('submit', async e => {
  e.preventDefault();
  const name = $('player-name-input').value.trim();
  if (!name) return;
  $('register-error').textContent = '';
  try {
    const data = await apiFetch('action=register', 'POST', { name });
    if (data.error) { $('register-error').textContent = data.error; return; }
    player = data;
    $('register-section').classList.add('hidden');
    $('game-section').classList.remove('hidden');
    $('welcome-msg').textContent = `👤 ${player.name}`;
    newGame();
    loadStats();
  } catch (err) {
    $('register-error').textContent = 'Server error. Check Apache & PHP.';
  }
});

// ── New Game ────────────────────────────────────────────────────
function newGame() {
  state = freshState();
  $('game-log').innerHTML = '';
  $('new-game-btn').classList.add('hidden');
  updateUI();
  log(`⚾ Game started — <b>${state.maxInnings} innings</b> — You bat first! Pick your swing.`);
  showBattingControls();
}

// ── Render UI ───────────────────────────────────────────────────
function updateUI() {
  $('score-you').textContent  = state.youScore;
  $('score-cpu').textContent  = state.cpuScore;
  $('score-inn').textContent  = state.inning;
  $('c-balls').textContent    = state.balls;
  $('c-strikes').textContent  = state.strikes;
  // Outs — fill dots red for each out recorded
  for (let i = 0; i < 3; i++) {
    $(`out-${i}`).textContent = i < state.outs ? '🔴' : '⚪';
  }

  // Bases
  const ids = ['base-1','base-2','base-3'];
  ids.forEach((id, i) => {
    $( id ).classList.toggle('on', state.bases[i]);
  });

  // Game stats
  $('g-ab').textContent = state.ab;
  $('g-h').textContent  = state.h;
  $('g-hr').textContent = state.hr;
  $('g-so').textContent = state.so;

  // Half label
  const hLabel = state.half === 'top'
    ? `🔼 Top of Inning ${state.inning} — You are batting`
    : `🔽 Bottom of Inning ${state.inning} — CPU is batting`;
  $('half-label').textContent = hLabel;
}

function showBattingControls() {
  $('pitch-area').classList.remove('hidden');
  $('pitch-area-cpu').classList.add('hidden');
}
function showCpuControls() {
  $('pitch-area').classList.add('hidden');
  $('pitch-area-cpu').classList.remove('hidden');
}

// ── Outcome tables ──────────────────────────────────────────────
// Rows = your swing type, Cols = CPU pitch type
// Values: probability of each result
const MATCHUP = {
  //             fastball                          curveball                         changeup
  power:   { fastball:  { out:0.45, single:0.18, double:0.07, triple:0.02, hr:0.12, ball:0.16 },
             curveball: { out:0.50, single:0.14, double:0.05, triple:0.01, hr:0.06, ball:0.24 },
             changeup:  { out:0.30, single:0.22, double:0.10, triple:0.03, hr:0.18, ball:0.17 } },
  contact: { fastball:  { out:0.30, single:0.30, double:0.08, triple:0.03, hr:0.04, ball:0.25 },
             curveball: { out:0.28, single:0.28, double:0.10, triple:0.04, hr:0.03, ball:0.27 },
             changeup:  { out:0.35, single:0.26, double:0.09, triple:0.03, hr:0.05, ball:0.22 } },
  bunt:    { fastball:  { out:0.40, single:0.38, double:0.01, triple:0.00, hr:0.00, ball:0.21 },
             curveball: { out:0.35, single:0.40, double:0.01, triple:0.00, hr:0.00, ball:0.24 },
             changeup:  { out:0.45, single:0.32, double:0.01, triple:0.00, hr:0.00, ball:0.22 } },
};

// CPU pitching outcomes (used when CPU is batting and you pick a pitch)
const CPU_PITCH = {
  fastball:  { out:0.38, single:0.22, double:0.08, triple:0.03, hr:0.07, ball:0.22 },
  curveball: { out:0.42, single:0.18, double:0.07, triple:0.02, hr:0.04, ball:0.27 },
  changeup:  { out:0.33, single:0.24, double:0.10, triple:0.03, hr:0.08, ball:0.22 },
};

const CPU_PITCHES = ['fastball', 'curveball', 'changeup'];
const PITCH_NAMES = { fastball: '🔥 Fastball', curveball: '🌀 Curveball', changeup: '🎭 Change-up' };

function rollOutcome(table) {
  const r = Math.random();
  let cum = 0;
  for (const [k, v] of Object.entries(table)) {
    cum += v;
    if (r < cum) return k;
  }
  return 'ball';
}

// ── You are BATTING — pick a swing ─────────────────────────────
function swing(swingType) {
  if (state.gameOver || state.half !== 'top') return;

  // CPU secretly picks a pitch
  const cpuPitch = CPU_PITCHES[Math.floor(Math.random() * 3)];
  const table    = MATCHUP[swingType][cpuPitch];
  const outcome  = rollOutcome(table);

  const swingNames = { power: '💪 Power', contact: '🎯 Contact', bunt: '🐌 Bunt' };
  let msg = '';

  if (outcome === 'ball') {
    state.balls++;
    msg = `🟡 Ball! CPU threw ${PITCH_NAMES[cpuPitch]} — (${state.balls}-${state.strikes})`;
    if (state.balls >= 4) {
      advanceRunners(1, false, 'walk');
      msg += ' — <b>Walk! Take your base!</b>';
      resetCount();
      state.ab++;
    }
  } else if (outcome === 'out') {
    msg = `❌ <b>Out!</b> CPU threw ${PITCH_NAMES[cpuPitch]} — ${swingNames[swingType]} swing missed!`;
    state.so++;
    state.ab++;
    resetCount();
    state.outs++;
    if (state.outs >= 3) {
      log(`🔼 You (${swingNames[swingType]}): ${msg}`);
      updateUI();
      endHalf();
      return;
    }
  } else {
    state.ab++;
    const bases = { single:1, double:2, triple:3, hr:4 };
    const advance = bases[outcome] ?? 1;
    if (outcome === 'hr') {
      state.hr++;
      state.h++;
      const runs = countRunnersAndScore(4);
      state.youScore += runs + 1;
      state.bases = [false, false, false];
      msg = `🏠 <b>HOME RUN!</b> ${swingNames[swingType]} crushed ${PITCH_NAMES[cpuPitch]}! +${runs + 1} run(s)! 🎉`;
    } else {
      state.h++;
      advanceRunners(advance, true, outcome);
      msg = `✅ <b>${outcome.toUpperCase()}!</b> ${swingNames[swingType]} on ${PITCH_NAMES[cpuPitch]}. Runners advance ${advance} base(s).`;
    }
    resetCount();
  }

  $('pitch-result').textContent = msg.replace(/<[^>]+>/g, '');
  log(`🔼 You (${swingNames[swingType]}): ${msg}`);
  updateUI();
}

function countRunnersAndScore(advance) {
  // Count runners who score (bases 1,2,3 + batter advances `advance`)
  let scored = 0;
  const newBases = [false, false, false];
  // Runners at 1B, 2B, 3B advance `advance` bases
  for (let b = 2; b >= 0; b--) {
    if (state.bases[b]) {
      const newPos = b + 1 + advance; // 1-indexed new base
      if (newPos >= 4) scored++;
      else newBases[newPos - 1] = true;
    }
  }
  state.bases = newBases;
  return scored;
}

function advanceRunners(advance, batterOnBase, outcome) {
  let scored = 0;
  const newBases = [false, false, false];

  // Move existing runners
  for (let b = 2; b >= 0; b--) {
    if (state.bases[b]) {
      const newPos = (b + 1) + advance;
      if (newPos >= 4) scored++;
      else newBases[newPos - 1] = true;
    }
  }

  // Place batter
  if (batterOnBase) {
    const bPos = advance;
    if (bPos >= 4) scored++;
    else if (bPos >= 1) newBases[bPos - 1] = true;
  }

  state.bases = newBases;
  state.youScore += scored;
  if (scored > 0) log(`🏠 <b>${scored} run(s) scored!</b>`);
}

function resetCount() {
  state.balls   = 0;
  state.strikes = 0;
}

// ── You are PITCHING — CPU bats ────────────────────────────────
function cpuBatting(pitchType) {
  if (state.gameOver || state.half !== 'bottom') return;

  const outcome  = rollOutcome(CPU_PITCH[pitchType]);
  let msg = '';
  state.cpuBases = state.cpuBases || [false,false,false];

  if (outcome === 'ball') {
    state.balls++;
    msg = `🟡 Ball — CPU lays off your ${PITCH_NAMES[pitchType]} (${state.balls}-${state.strikes})`;
    if (state.balls >= 4) {
      cpuAdvanceRunners(1, true);
      msg += ' — <b>CPU walks!</b>';
      resetCount();
    }
  } else if (outcome === 'out') {
    msg = `✅ <b>CPU Out!</b> Your ${PITCH_NAMES[pitchType]} fooled them!`;
    resetCount();
    state.outs++;
    if (state.outs >= 3) {
      state.cpuBases = [false,false,false];
      log(`🔽 You pitched ${PITCH_NAMES[pitchType]}: ${msg}`);
      updateUI();
      endHalf();
      return;
    }
  } else {
    const bases = { single:1, double:2, triple:3, hr:4 };
    const advance = bases[outcome] ?? 1;
    if (outcome === 'hr') {
      const runs = cpuCountRunners(4);
      state.cpuScore += runs + 1;
      state.cpuBases = [false,false,false];
      msg = `💥 CPU <b>HOME RUN</b> off your ${PITCH_NAMES[pitchType]}! +${runs + 1} run(s)!`;
    } else {
      cpuAdvanceRunners(advance, true);
      msg = `⚠️ CPU <b>${outcome.toUpperCase()}</b> off your ${PITCH_NAMES[pitchType]}!`;
    }
    resetCount();
  }

  $('pitch-result').textContent = msg.replace(/<[^>]+>/g,'');
  log(`🔽 You pitched ${PITCH_NAMES[pitchType]}: ${msg}`);
  updateUI();
}

function cpuAdvanceRunners(advance, batterOn) {
  let scored = 0;
  const nb = [false,false,false];
  const cb = state.cpuBases || [false,false,false];
  for (let b = 2; b >= 0; b--) {
    if (cb[b]) {
      const np = (b+1) + advance;
      if (np >= 4) scored++;
      else nb[np-1] = true;
    }
  }
  if (batterOn) {
    if (advance >= 4) scored++;
    else nb[advance-1] = true;
  }
  state.cpuBases = nb;
  state.cpuScore += scored;
  if (scored > 0) log(`💀 CPU scores <b>${scored} run(s)!</b>`);
}

function cpuCountRunners(advance) {
  let scored = 0;
  const cb = state.cpuBases || [false,false,false];
  for (let b = 2; b >= 0; b--) {
    if (cb[b]) { const np = (b+1)+advance; if (np>=4) scored++; }
  }
  return scored;
}

// ── Half-inning transitions ─────────────────────────────────────
function endHalf() {
  state.outs   = 0;
  state.balls  = 0;
  state.strikes = 0;

  if (state.half === 'top') {
    // Switch to CPU batting (bottom)
    state.half     = 'bottom';
    state.bases    = [false,false,false];
    state.cpuBases = [false,false,false];
    log(`🔽 <b>Bottom of Inning ${state.inning}</b> — CPU bats now.`);
    updateUI();
    showCpuControls();
  } else {
    // End of full inning
    state.half = 'top';
    state.inning++;
    state.bases    = [false,false,false];
    state.cpuBases = [false,false,false];

    if (state.inning > state.maxInnings) {
      endGame();
    } else {
      log(`🔼 <b>Inning ${state.inning} begins</b> — You bat!`);
      updateUI();
      showBattingControls();
    }
  }
}

// ── Game Over ───────────────────────────────────────────────────
async function endGame() {
  state.gameOver = true;
  updateUI();
  $('new-game-btn').classList.remove('hidden');
  $('pitch-area').classList.add('hidden');
  $('pitch-area-cpu').classList.add('hidden');

  let result = 'TIE';
  if (state.youScore > state.cpuScore) result = 'WIN';
  if (state.youScore < state.cpuScore) result = 'LOSS';

  const emoji = { WIN:'🏆', LOSS:'😢', TIE:'🤝' };
  const msg   = `${emoji[result]} Game Over! You: ${state.youScore}  CPU: ${state.cpuScore} — <b>${result}</b>`;
  log(msg);
  $('pitch-result').textContent = `${emoji[result]} ${result}! You: ${state.youScore} — CPU: ${state.cpuScore}`;
  toast(`${emoji[result]} ${result}!`);

  // Save to session
  try {
    const saved = await apiFetch('action=save_game', 'POST', {
      player_name:  player.name,
      result,
      player_score: state.youScore,
      cpu_score:    state.cpuScore,
      innings:      state.maxInnings,
      at_bats:      state.ab,
      hits:         state.h,
      home_runs:    state.hr,
      strikeouts:   state.so,
    });
    if (saved.player) player = saved.player;
    loadStats();
  } catch(e) { console.error('Save failed', e); }
}

// ── Tabs ────────────────────────────────────────────────────────
function switchTab(name) {
  document.querySelectorAll('.tab').forEach((t,i) => {
    const names = ['play','stats','history','leaderboard'];
    t.classList.toggle('active', names[i] === name);
  });
  ['play','stats','history','leaderboard'].forEach(n => {
    $(`tab-${n}`).classList.toggle('active', n === name);
  });
  if (name === 'stats')       loadStats();
  if (name === 'history')     loadHistory();
  if (name === 'leaderboard') loadLeaderboard();
}

// ── Load Stats ──────────────────────────────────────────────────
async function loadStats() {
  if (!player) return;
  try {
    const data = await apiFetch('action=stats');
    if (!data || data.error) return;
    player = data;
    const avg = data.at_bats > 0 ? (data.hits / data.at_bats).toFixed(3) : '.000';
    $('stats-content').innerHTML = `
      <table>
        <tr><th>Stat</th><th>Value</th></tr>
        <tr><td>Games Played</td><td>${data.games_played}</td></tr>
        <tr><td>Wins</td><td>${data.wins}</td></tr>
        <tr><td>Losses</td><td>${data.losses}</td></tr>
        <tr><td>At Bats</td><td>${data.at_bats}</td></tr>
        <tr><td>Hits</td><td>${data.hits}</td></tr>
        <tr><td>Home Runs</td><td>${data.home_runs}</td></tr>
        <tr><td>Strikeouts</td><td>${data.strikeouts}</td></tr>
        <tr><td>Batting Avg</td><td>${avg}</td></tr>
      </table>`;
  } catch(e) { $('stats-content').innerHTML = '<p style="color:#e74c3c">Error loading stats.</p>'; }
}

// ── Load History ────────────────────────────────────────────────
async function loadHistory() {
  if (!player) return;
  try {
    const data = await apiFetch('action=history');
    if (!Array.isArray(data) || data.length === 0) {
      $('history-content').innerHTML = '<p style="color:#4a6a8a;">No games yet!</p>';
      return;
    }
    const rows = data.map(g => {
      const icon = g.result === 'WIN' ? '🏆' : g.result === 'LOSS' ? '😢' : '🤝';
      return `<tr>
        <td>${icon} ${g.result}</td>
        <td>${g.player_score} – ${g.cpu_score}</td>
        <td>${g.innings} inn.</td>
        <td style="font-size:.75rem;color:#8ab4d4;">${new Date(g.played_at).toLocaleDateString()}</td>
      </tr>`;
    }).join('');
    $('history-content').innerHTML = `
      <table>
        <tr><th>Result</th><th>Score</th><th>Innings</th><th>Date</th></tr>
        ${rows}
      </table>`;
  } catch(e) { $('history-content').innerHTML = '<p style="color:#e74c3c">Error.</p>'; }
}

// ── Load Leaderboard ────────────────────────────────────────────
async function loadLeaderboard() {
  try {
    const data = await apiFetch('action=leaderboard');
    if (!Array.isArray(data) || data.length === 0) {
      $('lb-content').innerHTML = '<p style="color:#4a6a8a;">No players yet!</p>';
      return;
    }
    const rows = data.map((p, i) => `
      <tr>
        <td>${i+1}</td>
        <td>${p.name}</td>
        <td>${p.wins}</td>
        <td>${p.losses}</td>
        <td>${p.home_runs}</td>
        <td>${parseFloat(p.avg).toFixed(3)}</td>
      </tr>`).join('');
    $('lb-content').innerHTML = `
      <table>
        <tr><th>#</th><th>Name</th><th>W</th><th>L</th><th>HR</th><th>AVG</th></tr>
        ${rows}
      </table>`;
  } catch(e) { $('lb-content').innerHTML = '<p style="color:#e74c3c">Error.</p>'; }
}
</script>
</body>
</html>
