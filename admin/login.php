<?php
$next = (string)($_GET['next'] ?? '');
header('Location: ../login.php'.($next!==''?'?next='.rawurlencode(basename($next)):'')); exit;
