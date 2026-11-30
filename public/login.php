
<?php

require_once __DIR__ . '/../app/database.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/auth.php';

startSession();

if (isLoggedIn()) {
    header('Location: account.php');
    exit;
}

$pageTitle = 'Prisijungimas';
$activePage = 'login';

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'] ?? '';
    $email = is_string($email) ? trim($email) : '';

    $password = $_POST['password'] ?? '';

    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $error = 'Netinkama užklausa.';
    } elseif (
        !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($email) > 255
        || !is_string($password)
        || $password === ''
        || strlen($password) > 72
        || strpos($password, "\0") !== false
    ) {
        $error = 'Įveskite tinkamus prisijungimo duomenis.';
    } else {
        try {
            $db = database();

            // Ieškome naudotojo pagal el. paštą
            $stmt = $db->prepare(
                'SELECT id, name, email, password_hash, role
                 FROM users WHERE email = ?'
            );

            $stmt->execute([$email]);

            $user = $stmt->fetch();

            // Tikriname slaptažodį
            if ($user && password_verify(
                $password,
                $user['password_hash']
            )) {

                // Atnaujiname sesijos identifikatorių
                session_regenerate_id(true);

                // Išsaugome naudotojo duomenis sesijoje
                $_SESSION = [
                    'user' => [
                        'id' => (int) $user['id'],
                        'name' => $user['name'],
                        'email' => $user['email'],
                        'role' => $user['role']
                    ]
                ];

                header('Location: account.php', true, 303);
                exit;

            } else {
                $error = 'Neteisingas el. paštas arba slaptažodis.';
            }

        } catch (Throwable $exception) {
            error_log('Prisijungimo operacija nepavyko.');
            $error = 'Prisijungimas laikinai nepasiekiamas.';
        }
    }
}

require __DIR__ . '/../app/views/header.php';
?>

<section class="container section">

    <div class="card auth-card">

        <h1>Prisijungimas</h1>
        <p>Prisijunk prie savo paskyros.</p>

        <?php if ($error): ?>
            <div class="notice" role="alert">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php"
              class="auth-form">

            <input type="hidden" name="csrf_token"
                   value="<?= e(csrfToken()) ?>">

            <div>
                <label for="email">El. paštas</label>
                <input type="email" id="email"
                       name="email"
                       value="<?= e($email) ?>"
                       maxlength="255"
                       autocomplete="email"
                       required>
            </div>

            <div>
                <label for="password">Slaptažodis</label>
                <input type="password" id="password"
                       name="password"
                       autocomplete="current-password"
                       required>
            </div>

            <button class="button" type="submit">
                Prisijungti
            </button>

            <p>
                Neturi paskyros?
                <a href="register.php">Registruokis</a>
            </p>

        </form>

    </div>

</section>

<?php require __DIR__ . '/../app/views/footer.php'; ?>
