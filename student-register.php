<?php
$next = basename((string)($_GET['next'] ?? 'reading-buddy-pengenalan.php'));
header('Location: register.php?next='.rawurlencode($next)); exit;
