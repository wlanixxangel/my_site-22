<?php
$id = max(0, (int) ($_GET['id'] ?? 0));
header('Location: /public/index.php?action=user&id=' . $id, true, 302);
exit;
