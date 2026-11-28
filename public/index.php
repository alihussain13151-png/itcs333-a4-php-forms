<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/validate.php';

$values = [ 
    'name'    => '',
    'email'   => '',
    'message' => '',
];
$errors = [];
$submitted = isset($_GET['submitted']) && $_GET['submitted'] === '1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = isset($_POST['name']) && is_string($_POST['name']) ? $_POST['name'] : '';
    $email   = isset($_POST['email']) && is_string($_POST['email']) ? $_POST['email'] : '';
    $message = isset($_POST['message']) && is_string($_POST['message']) ? $_POST['message'] : '';

    $values = [
        'name'    => $name,
        'email'   => $email,
        'message' => $message,
    ];

    if (!validate_required($name)) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($name, 2, 60)) {
        $errors['name'] = 'Name must be between 2 and 60 characters.';
    }

    if (!validate_required($email)) {
        $errors['email'] = 'Email is required.';
    } elseif (!validate_email($email)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if (!validate_required($message)) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($message, 10, 1000)) {
        $errors['message'] = 'Message must be between 10 and 1000 characters.';
    }

    if (empty($errors)) {
        $path = strtok($_SERVER['REQUEST_URI'] ?? '/index.php', '?') ?: '/index.php';
        header('Location: ' . $path . '?submitted=1', true, 303);
        exit;
    }
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Form</title>
</head>
<body>
    <h1>Contact Us</h1>

    <?php if ($submitted): ?>
        <p role="status">Thank you! Your message has been submitted successfully.</p>
    <?php endif; ?>

    <form method="post" action="">
        <div>
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="<?= e($values['name']) ?>">
            <?php if (isset($errors['name'])): ?>
                <span class="error"><?= e($errors['name']) ?></span>
            <?php endif; ?>
        </div>

        <div>
            <label for="email">Email:</label>
            <input type="text" id="email" name="email" value="<?= e($values['email']) ?>">
            <?php if (isset($errors['email'])): ?>
                <span class="error"><?= e($errors['email']) ?></span>
            <?php endif; ?>
        </div>

        <div>
            <label for="message">Message:</label>
            <textarea id="message" name="message"><?= e($values['message']) ?></textarea>
            <?php if (isset($errors['message'])): ?>
                <span class="error"><?= e($errors['message']) ?></span>
            <?php endif; ?>
        </div>

        <button type="submit">Send</button>
    </form>
</body>
</html>
