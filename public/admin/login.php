<?php

$query = isset($_GET['disabled']) ? '?disabled=1' : '';
header('Location: /login.php' . $query);
exit;
