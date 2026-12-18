<?php
require_once __DIR__ . '/common.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
verifyPost(); $_SESSION=[]; session_destroy(); go('../view/home.php');
