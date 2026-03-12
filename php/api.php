<?php
// api.php — session-based, no database required
session_start();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

// Init session if needed
if (!isset($_SESSION['player'])) $_SESSION['player'] = null;
if (!isset($_SESSION['history'])) $_SESSION['history'] = [];

$action = $_GET['action'] ?? '';

function send(mixed $data, int $code = 200): never {
    http_response_code($code);
    echo json_encode($data);
    exit;
}

function body(): array {
    return json_decode(file_get_contents('php://input'), true) ?? [];
}

function freshPlayer(string $name): array {
    return [
        'name'         => $name,
        'games_played' => 0,
        'wins'         => 0,
        'losses'       => 0,
        'at_bats'      => 0,
        'hits'         => 0,
        'home_runs'    => 0,
        'strikeouts'   => 0,
    ];
}

// POST ?action=register
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'register') {
    $name = trim(body()['name'] ?? '');
    if ($name === '') send(['error' => 'Name required'], 400);

    // Keep existing stats if same name, otherwise fresh
    if (!$_SESSION['player'] || $_SESSION['player']['name'] !== $name) {
        $_SESSION['player'] = freshPlayer($name);
    }
    send($_SESSION['player']);
}

// POST ?action=save_game
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'save_game') {
    $b      = body();
    $result = strtoupper(trim($b['result'] ?? 'LOSS'));
    $pscore = (int)($b['player_score'] ?? 0);
    $cscore = (int)($b['cpu_score']    ?? 0);
    $inn    = (int)($b['innings']      ?? 3);
    $ab     = (int)($b['at_bats']      ?? 0);
    $h      = (int)($b['hits']         ?? 0);
    $hr     = (int)($b['home_runs']    ?? 0);
    $so     = (int)($b['strikeouts']   ?? 0);

    if (!$_SESSION['player']) send(['error' => 'No player registered'], 400);

    // Update career stats
    $_SESSION['player']['games_played']++;
    $_SESSION['player']['at_bats']    += $ab;
    $_SESSION['player']['hits']       += $h;
    $_SESSION['player']['home_runs']  += $hr;
    $_SESSION['player']['strikeouts'] += $so;
    if ($result === 'WIN')  $_SESSION['player']['wins']++;
    if ($result === 'LOSS') $_SESSION['player']['losses']++;

    // Save to history (keep last 10)
    array_unshift($_SESSION['history'], [
        'result'       => $result,
        'player_score' => $pscore,
        'cpu_score'    => $cscore,
        'innings'      => $inn,
        'played_at'    => date('Y-m-d H:i:s'),
    ]);
    $_SESSION['history'] = array_slice($_SESSION['history'], 0, 10);

    send(['saved' => true, 'player' => $_SESSION['player']]);
}

// GET ?action=stats
if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'stats') {
    send($_SESSION['player'] ?? freshPlayer(''));
}

// GET ?action=history
if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'history') {
    send($_SESSION['history'] ?? []);
}

// GET ?action=leaderboard  (session only — just current player)
if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'leaderboard') {
    $p = $_SESSION['player'];
    if (!$p) send([]);
    $avg = $p['at_bats'] > 0 ? round($p['hits'] / $p['at_bats'], 3) : 0;
    send([array_merge($p, ['avg' => $avg])]);
}

send(['error' => 'Unknown action'], 404);
