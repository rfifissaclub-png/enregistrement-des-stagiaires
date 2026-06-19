<?php
// logout.php — Destruction de session
require_once __DIR__ . '/config.php';

session_destroy();
redirect('index.php');

