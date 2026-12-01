<?php
$next = basename((string)($_GET['next'] ?? 'reading-buddy-pengenalan.php'));
header('Location: login.php?next='.rawurlencode($next)); exit;
