<?php
function postString($key)
{
    return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
}

function isValidName($name)
{
    return !empty($name) && strlen($name) <= 50 && preg_match('/^[A-Za-z][A-Za-z ]{2,49}$/', $name) === 1;
}

function isValidEmailAddress($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function isAllowedSelection($key, $allowedValues)
{
    return in_array(postString($key), $allowedValues, true);
}

function requirePost($formUrl)
{
    if (!isset($_SERVER['REQUEST_METHOD']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . $formUrl);
        exit;
    }
}

function renderValidationErrors($title, $errors, $backUrl)
{
    http_response_code(422);
    $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $safeBackUrl = htmlspecialchars($backUrl, ENT_QUOTES, 'UTF-8');

    echo '<!doctype html><html lang="en"><head><meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . $safeTitle . ' | LandHub</title>';
    echo '<link rel="stylesheet" href="../commonui/css/style.css"></head><body>';
    echo '<main class="auth-shell"><section class="auth-panel">';
    echo '<a class="brand" href="../commonui/index.html"><span class="brand-mark">LH</span><span>LandHub</span></a>';
    echo '<h1>' . $safeTitle . '</h1><div role="alert"><ul>';

    foreach ($errors as $error) {
        echo '<li>' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</li>';
    }

    echo '</ul></div><p><a class="btn" href="' . $safeBackUrl . '">Return to form</a></p>';
    echo '</section></main></body></html>';
    exit;
}
