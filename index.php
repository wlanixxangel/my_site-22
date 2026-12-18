<?php
$query = $_GET === [] ? '' : '?' . http_build_query($_GET);
header('Location: /public/index.php' . $query, true, 302);
exit;
