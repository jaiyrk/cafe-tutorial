<?php
// Setup check. Open /check.php once to confirm your environment works.
// You can delete this file when your own pages are running.
require __DIR__ . '/../src/db.php';

$checks = [];
$checks['PHP version'] = PHP_VERSION;
$checks['pdo_sqlite loaded'] = extension_loaded('pdo_sqlite') ? 'Yes' : 'NO - ask your teacher';

try {
    $db = getDb();
    $checks['Database connection'] = 'Yes (database/app.sqlite)';
} catch (Throwable $e) {
    $checks['Database connection'] = 'NO - ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Setup check</title>
  <style>body{font-family:Calibri,Arial,sans-serif;margin:2rem}td,th{padding:.3rem .8rem;border:1px solid #ccc;text-align:left}</style>
</head>
<body>
  <h1>Setup check</h1>
  <table>
    <?php foreach ($checks as $label => $result): ?>
      <tr><th><?= htmlspecialchars($label) ?></th><td><?= htmlspecialchars($result) ?></td></tr>
    <?php endforeach; ?>
  </table>
  <p>If every row says Yes (or shows a version number), you are ready to build.</p>
</body>
</html>
