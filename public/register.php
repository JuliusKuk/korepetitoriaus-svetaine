<?php

require_once __DIR__ . '/../app/database.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/auth.php';

startSession();

$pageTitle = 'Registracija';
$activePage = 'register';

$errors = [];
$name = '';
$email = '';
$role = 'student';

$success = $_SESSION['registration_success'] ?? '';
unset($_SESSION['registration_success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'] ?? '';
    $name = is_string($name) ? trim($name) : '';

    $email = $_POST['email'] ?? '';
    $email = is_string($email) ? trim($email) : '';
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? '';

    // Duomenų tikrinimas
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Netinkama užklausa.';
    }

    if (!preg_match('/\A.{2,100}\z/u', $name)) {
        $errors[] = 'Vardas turi būti 2–100 simbolių.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($email) > 255) {
        $errors[] = 'Neteisingas el. paštas.';
    }

    if (!is_string($password)
        || strlen($password) < 8
        || strlen($password) > 72
        || strpos($password, "\0") !== false) {
        $errors[] = 'Slaptažodis turi būti 8–72 baitų.';
    }

    if ($password !== $confirm) {
        $errors[] = 'Slaptažodžiai nesutampa.';
    }

    if (!in_array($role, ['student', 'tutor'], true)) {
        $errors[] = 'Netinkamas paskyros tipas.';
        $role = 'student';
    }

    if (!$errors) {
        $db = null;

        try {
            $db = database();
            $db->beginTransaction();

            $stmt = $db->prepare(
                'SELECT id FROM users WHERE email = ?'
            );

            $stmt->execute([$email]);

            if ($stmt->fetch()) {
                $errors[] = 'Šis el. paštas jau naudojamas.';
                $db->rollBack();
            } else {
                $hash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $stmt = $db->prepare(
                    'INSERT INTO users
                    (name, email, password_hash, role)
                    VALUES (?, ?, ?, ?)'
                );

                $stmt->execute([
                    $name, $email, $hash, $role
                ]);

                $userId = $db->lastInsertId();

                // Sukuriamas korepetitoriaus profilis
                if ($role === 'tutor') {
                    $stmt = $db->prepare(
                        'INSERT INTO tutor_profiles
                        (user_id, bio, experience_years)
                        VALUES (?, ?, ?)'
                    );

                    $stmt->execute([$userId, '', 0]);
                }

                $db->commit();

                $_SESSION['registration_success'] =
                    'Registracija sėkminga!';

                header('Location: register.php', true, 303);
                exit;
            }

        } catch (Throwable $exception) {

            if ($db && $db->inTransaction()) {
                $db->rollBack();
            }

            if ($exception instanceof PDOException
                && ($exception->errorInfo[1] ?? 0) === 1062) {
                $errors[] = 'Šis el. paštas jau naudojamas.';
            } else {
                error_log('Registracijos operacija nepavyko.');
                $errors[] = 'Registracija nepavyko.';
            }
        }
    }
}

require __DIR__ . '/../app/views/header.php';
?>

<section class="container section">

    <div class="card auth-card">

        <h1>Registracija</h1>
        <p>Sukurk savo paskyrą.</p>

        <?php if ($success): ?>
            <div class="notice" role="status">
                <?= e($success) ?>
            </div>
        <?php endif; ?>

        <?php if ($errors): ?>
            <div class="notice" role="alert">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php"
              class="auth-form">

            <input type="hidden" name="csrf_token"
                   value="<?= e(csrfToken()) ?>">

            <div>
                <label for="name">Vardas</label>
                <input type="text" id="name" name="name"
                       maxlength="100"
                       autocomplete="name"
                       value="<?= e($name) ?>" required>
            </div>

            <div>
                <label for="email">El. paštas</label>
                <input type="email" id="email" name="email"
                       maxlength="255"
                       autocomplete="email"
                       value="<?= e($email) ?>" required>
            </div>

            <div>
                <label for="role">Paskyros tipas</label>

                <select id="role" name="role">
                    <option value="student"
                        <?= $role === 'student' ? 'selected' : '' ?>>
                        Mokinys
                    </option>

                    <option value="tutor"
                        <?= $role === 'tutor' ? 'selected' : '' ?>>
                        Korepetitorius
                    </option>
                </select>
            </div>

            <div>
                <label for="password">Slaptažodis</label>
                <input type="password" id="password"
                       name="password" minlength="8"
                       maxlength="72"
                       autocomplete="new-password" required>
            </div>

            <div>
                <label for="confirm_password">
                    Pakartok slaptažodį
                </label>

                <input type="password" id="confirm_password"
                       name="confirm_password"
                       autocomplete="new-password" required>
            </div>

            <button class="button" type="submit">
                Registruotis
            </button>

        </form>
    </div>
</section>

<?php require __DIR__ . '/../app/views/footer.php'; ?>