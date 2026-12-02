
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// Bloqueia usuários não autenticados
if (!isset($_SESSION['admin_id'])) {

    header("Location: login.php");
    exit;

}
