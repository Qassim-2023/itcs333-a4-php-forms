<?php
error_reporting(E_ALL);

require __DIR__ . '/../src/validate.php';

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// Read a POST field safely (ignores missing values and arrays like name[]=x)
function field(string $key): string
{
    $v = $_POST[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}

$values = ['name' => '', 'email' => '', 'message' => ''];
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    foreach ($values as $k => $_) {
        $values[$k] = field($k);
    }

    if (!validate_required($values['name'])) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($values['name'], 2, 60)) {
        $errors['name'] = 'Name must be 2-60 characters.';
    }

    if (!validate_required($values['email'])) {
        $errors['email'] = 'Email is required.';
    } elseif (!validate_email($values['email'])) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if (!validate_required($values['message'])) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($values['message'], 10, 1000)) {
        $errors['message'] = 'Message must be 10-1000 characters.';
    }

    if (!$errors) {
        // Post/Redirect/Get
        header('Location: ' . ($_SERVER['SCRIPT_NAME'] ?? 'index.php') . '?success=1', true, 303);
        exit;
    }
}

$success = ($_GET['success'] ?? '') === '1';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact</title>
</head>
<body>
<?php if ($success): ?>
  <p class="success">Thank you! Your message was sent.</p>
<?php else: ?>
  <form method="post" novalidate>
    <div>
      <label for="name">Name</label>
      <input type="text" id="name" name="name" value="<?= e($values['name']) ?>">
      <?php if (isset($errors['name'])): ?>
        <span class="error"><?= e($errors['name']) ?></span>
      <?php endif; ?>
    </div>
    <div>
      <label for="email">Email</label>
      <input type="text" id="email" name="email" value="<?= e($values['email']) ?>">
      <?php if (isset($errors['email'])): ?>
        <span class="error"><?= e($errors['email']) ?></span>
      <?php endif; ?>
    </div>
    <div>
      <label for="message">Message</label>
      <textarea id="message" name="message" rows="5"><?= e($values['message']) ?></textarea>
      <?php if (isset($errors['message'])): ?>
        <span class="error"><?= e($errors['message']) ?></span>
      <?php endif; ?>
    </div>
    <button type="submit">Send</button>
  </form>
<?php endif; ?>
</body>
</html>
