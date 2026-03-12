# ⚾ Mini Baseball Game

A full-stack mini baseball game with a MySQL database backend, deployable to Google Cloud App Engine.

---

## 📁 File Structure

```
project/
├── server.js          ← Express backend + MySQL API
├── package.json       ← Node.js dependencies
├── app.yaml           ← Google Cloud App Engine config
├── .gcloudignore      ← Files to skip when deploying
├── public/
│   └── index.html     ← Full game frontend (HTML/CSS/JS)
└── README.md
```

---

## ⚙️ Setup

### 1. Fill in your MySQL credentials in `server.js`

Open `server.js` and update this section near the top:

```js
const pool = mysql.createPool({
  host: 'YOUR_DB_HOST',         // e.g. 127.0.0.1 or your Cloud SQL public IP
  user: 'YOUR_DB_USER',
  password: 'YOUR_DB_PASSWORD',
  database: 'baseball_game',    // make sure this DB exists in MySQL
  ...
});
```

### 2. Create the MySQL database

Run this in your MySQL shell before starting the server:

```sql
CREATE DATABASE baseball_game;
```

The tables (`players`, `game_history`) are created automatically when the server starts.

### 3. Install dependencies

```bash
npm install
```

### 4. Run locally

```bash
npm start
```

Then open http://localhost:8080 in your browser.

---

## ☁️ Deploy to Google Cloud App Engine

### Prerequisites
- [Google Cloud SDK](https://cloud.google.com/sdk/docs/install) installed
- A Google Cloud project created
- Cloud SQL (MySQL) instance set up, OR an external MySQL host accessible from App Engine

### Steps

```bash
# Authenticate
gcloud auth login

# Set your project
gcloud config set project YOUR_PROJECT_ID

# Deploy
gcloud app deploy
```

After deploy, run:

```bash
gcloud app browse
```

---

## 🎮 How to Play

1. Enter your name on the login screen.
2. Click **New Game** to start a 9-inning game.
3. **You bat in the Top half** of each inning, **CPU bats in the Bottom half**.
4. Choose your swing each at-bat:
   - 💪 **Power Swing** — high chance of extra-base hits or home runs, more strikeouts
   - 🎯 **Contact Hit** — better consistency, fewer big hits
   - 🏃 **Bunt** — high single rate, low power
   - 👀 **Take Pitch** — risk a ball or called strike
5. Get 3 outs to end your half-inning.
6. Most runs after 9 innings wins!

### Features
- 🏆 **Leaderboard** — top 10 players ranked by wins
- 📊 **Career Stats** — batting average, home runs, win%, and more
- 🕒 **Game History** — last 10 games saved to MySQL

---

## 🗄️ MySQL Tables

| Table | Purpose |
|-------|---------|
| `players` | Stores each player's career stats |
| `game_history` | Stores result of every game played |
