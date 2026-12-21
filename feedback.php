<?php
declare(strict_types=1);

require_once __DIR__ . '/security.php';

$errors = [];
$success = false;

$name = '';
$email = '';
$ratingRaw = '';
$rating = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = (string) filter_input(INPUT_POST, 'token');
    if (!isValidToken($token)) {
        http_response_code(403);
        exit('Permintaan tidak sah.');
    }

    $name = trim((string) filter_input(INPUT_POST, 'name'));
    $email = trim((string) filter_input(INPUT_POST, 'email'));
    $ratingRaw = trim((string) filter_input(INPUT_POST, 'rating'));
    $rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 5],
    ]);

    if ($name === '' || mb_strlen($name) > 50) {
        $errors[] = 'Isi nama (tidak melebihi 50 aksara).';
    }

    if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Masukkan alamat e-mel yang sah.';
    }

    if (!is_int($rating)) {
        $errors[] = 'Beri penilaian dari 1 hingga 5.';
    }

    $captchaAnswer = trim((string) filter_input(INPUT_POST, 'captcha'));
    if (!isCorrectCaptcha($captchaAnswer)) {
        $errors[] = 'Jawapan CAPTCHA salah.';
    }

    $success = ($errors === []);
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Maklum Balas</title>
</head>
<body>
    <h1>Maklum Balas Kursus</h1>

    <?php if ($success): ?>
        <p>
            Terima kasih, <?= escape($name) ?> (<?= escape($email) ?>).
            Penilaian anda: <?= (int) $rating ?>.
        </p>
    <?php else: ?>
        <?php foreach ($errors as $error): ?>
            <p style="color: red;"><?= escape($error) ?></p>
        <?php endforeach; ?>

        <form method="post">
            <input type="hidden" name="token" value="<?= escape(csrfToken()) ?>">

            <p>
                Nama:
                <input name="name" value="<?= escape($name) ?>">
            </p>
            <p>
                E-mel:
                <input type="email" name="email" value="<?= escape($email) ?>">
            </p>
            <p>
                Penilaian (1-5):
                <input name="rating" value="<?= escape($ratingRaw) ?>">
            </p>
            <p>
                Berapakah <?= escape(newCaptcha()) ?>?
                <input name="captcha">
            </p>
            <button type="submit">Hantar</button>
        </form>
    <?php endif; ?>
</body>
</html>