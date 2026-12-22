<?php
declare(strict_types=1);

require_once __DIR__ . '/security.php';

function collectFeedbackInput(): array
{
    $name = trim((string) filter_input(INPUT_POST, 'name'));
    $email = trim((string) filter_input(INPUT_POST, 'email'));
    $ratingRaw = trim((string) filter_input(INPUT_POST, 'rating'));
    $captcha = trim((string) filter_input(INPUT_POST, 'captcha'));
    $token = (string) filter_input(INPUT_POST, 'token');

    $rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 5],
    ]);

    return [
        'token' => $token,
        'name' => $name,
        'email' => $email,
        'ratingRaw' => $ratingRaw,
        'rating' => $rating,
        'captcha' => $captcha,
    ];
}

function validateFeedback(array $data): array
{
    $messages = [];

    if ($data['name'] === '' || mb_strlen($data['name']) > 50) {
        $messages[] = 'Isi nama (tidak melebihi 50 aksara).';
    }

    if ($data['email'] === '' || filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
        $messages[] = 'Masukkan alamat e-mel yang sah.';
    }

    if (!is_int($data['rating'])) {
        $messages[] = 'Beri penilaian dari 1 hingga 5.';
    }

    if (!isCorrectCaptcha($data['captcha'])) {
        $messages[] = 'Jawapan CAPTCHA salah.';
    }

    return $messages;
}

$input = [
    'token' => '',
    'name' => '',
    'email' => '',
    'ratingRaw' => '',
    'rating' => null,
    'captcha' => '',
];
$errors = [];
$submittedOk = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = collectFeedbackInput();

    if (!isValidToken($input['token'])) {
        http_response_code(403);
        exit('Permintaan tidak sah.');
    }

    $errors = validateFeedback($input);
    $submittedOk = ($errors === []);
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

    <?php if ($submittedOk): ?>
        <p>
            Terima kasih, <?= escape($input['name']) ?> (<?= escape($input['email']) ?>).
            Penilaian anda: <?= (int) $input['rating'] ?>.
        </p>
    <?php else: ?>
        <?php foreach ($errors as $msg): ?>
            <p style="color: red;"><?= escape($msg) ?></p>
        <?php endforeach; ?>

        <form method="post" novalidate>
            <input type="hidden" name="token" value="<?= escape(csrfToken()) ?>">

            <p>
                Nama:
                <input type="text" name="name" value="<?= escape($input['name']) ?>">
            </p>
            <p>
                E-mel:
                <input type="text" name="email" value="<?= escape($input['email']) ?>">
            </p>
            <p>
                Penilaian (1-5):
                <input type="text" name="rating" value="<?= escape($input['ratingRaw']) ?>">
            </p>
            <p>
                Berapakah <?= escape(newCaptcha()) ?>?
                <input type="text" name="captcha">
            </p>
            <button type="submit">Hantar</button>
        </form>
    <?php endif; ?>
</body>
</html>