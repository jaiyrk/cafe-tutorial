<?php
// Builds the database from the browser, for computers where you cannot use a terminal.
// Open http://localhost:8000/setup.php to run database/seed.php.
// DELETE THIS FILE before you hand in. It is only a helper.
header('Content-Type: text/plain; charset=utf-8');
echo "Running database/seed.php ...\n\n";
require __DIR__ . '/../database/seed.php';
echo "\nFinished. If you see an error above, read it before trying again.\n";
