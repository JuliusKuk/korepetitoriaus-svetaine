
<?php

require_once __DIR__ . '/../app/auth.php';

startSession();

// Atsijungti leidžiame tik per POST užklausą
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Neleistinas užklausos metodas.');
}

// Tikriname CSRF tokeną
if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Netinkama užklausa.');
}

// Išvalome sesijos duomenis
$_SESSION = [];

// Pašaliname sesijos slapuką
if (ini_get('session.use_cookies')) {

    $params = session_get_cookie_params();

    setcookie(session_name(), '', time() - 3600,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// Sunaikiname sesiją
session_destroy();

// Grąžiname naudotoją į pradinį puslapį
header('Location: index.php', true, 303);
exit;
