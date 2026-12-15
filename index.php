<?php
declare(strict_types=1);

// Compatibility redirect while Open Server reloads the configured public directory.
header('Location: /public/', true, 302);
exit;
