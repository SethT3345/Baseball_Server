const express = require('express');
const mysql = require('mysql2/promise');
const path = require('path');
const cors = require('cors');

const app = express();
app.use(express.json());
app.use(cors());
app.use(express.static(path.join(__dirname, 'public')));

// ─── MySQL Connection Pool ────────────────────────────────────────────────────
const pool = mysql.createPool({
  host: 'YOUR_DB_HOST',         // e.g. 127.0.0.1 or Cloud SQL IP
  user: 'YOUR_DB_USER',
  password: 'YOUR_DB_PASSWORD',
  database: 'baseball_game',
  waitForConnections: true,
  connectionLimit: 10,
});

// ─── Init DB Tables ───────────────────────────────────────────────────────────
async function initDB() {
  const conn = await pool.getConnection();
  await conn.execute(`
    CREATE TABLE IF NOT EXISTS players (
      id INT AUTO_INCREMENT PRIMARY KEY,
      name VARCHAR(100) NOT NULL UNIQUE,
      games_played INT DEFAULT 0,
      wins INT DEFAULT 0,
      losses INT DEFAULT 0,
      at_bats INT DEFAULT 0,
      hits INT DEFAULT 0,
      home_runs INT DEFAULT 0,
      strikeouts INT DEFAULT 0,
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
  `);
  await conn.execute(`
    CREATE TABLE IF NOT EXISTS game_history (
      id INT AUTO_INCREMENT PRIMARY KEY,
      player_name VARCHAR(100),
      result VARCHAR(10),
      player_score INT,
      cpu_score INT,
      innings_played INT,
      played_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
  `);
  conn.release();
  console.log('✅ Database tables ready.');
}

// ─── API Routes ───────────────────────────────────────────────────────────────

// Register or get player
app.post('/MOO_davis/api/player', async (req, res) => {
  const { name } = req.body;
  if (!name) return res.status(400).json({ error: 'Name required' });
  try {
    await pool.execute(
      'INSERT IGNORE INTO players (name) VALUES (?)',
      [name]
    );
    const [rows] = await pool.execute('SELECT * FROM players WHERE name = ?', [name]);
    res.json(rows[0]);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Save game result
app.post('/MOO_davis/api/game', async (req, res) => {
  const { player_name, result, player_score, cpu_score, innings_played, at_bats, hits, home_runs, strikeouts } = req.body;
  try {
    await pool.execute(
      'INSERT INTO game_history (player_name, result, player_score, cpu_score, innings_played) VALUES (?, ?, ?, ?, ?)',
      [player_name, result, player_score, cpu_score, innings_played]
    );
    const win = result === 'WIN' ? 1 : 0;
    const loss = result === 'LOSS' ? 1 : 0;
    await pool.execute(
      `UPDATE players SET
        games_played = games_played + 1,
        wins = wins + ?,
        losses = losses + ?,
        at_bats = at_bats + ?,
        hits = hits + ?,
        home_runs = home_runs + ?,
        strikeouts = strikeouts + ?
       WHERE name = ?`,
      [win, loss, at_bats, hits, home_runs, strikeouts, player_name]
    );
    const [rows] = await pool.execute('SELECT * FROM players WHERE name = ?', [player_name]);
    res.json(rows[0]);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Leaderboard
app.get('/MOO_davis/api/leaderboard', async (req, res) => {
  try {
    const [rows] = await pool.execute(
      'SELECT name, wins, losses, home_runs, hits, at_bats FROM players ORDER BY wins DESC, home_runs DESC LIMIT 10'
    );
    res.json(rows);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Recent game history for a player
app.get('/MOO_davis/api/history/:name', async (req, res) => {
  try {
    const [rows] = await pool.execute(
      'SELECT * FROM game_history WHERE player_name = ? ORDER BY played_at DESC LIMIT 10',
      [req.params.name]
    );
    res.json(rows);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// ─── Serve frontend ───────────────────────────────────────────────────────────
app.get('*', (req, res) => {
  res.sendFile(path.join(__dirname, 'public', 'index.html'));
});

// ─── Start ────────────────────────────────────────────────────────────────────
const PORT = process.env.PORT || 8080;
initDB().then(() => {
  app.listen(PORT, () => console.log(`⚾ Baseball server running on port ${PORT}`));
});
