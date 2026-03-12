<?php
// No database needed — all data stored in PHP sessions
session_start();

// Init session data if first visit
if (!isset($_SESSION['player'])) {
    $_SESSION['player'] = null;
}
if (!isset($_SESSION['history'])) {
    $_SESSION['history'] = [];
}
