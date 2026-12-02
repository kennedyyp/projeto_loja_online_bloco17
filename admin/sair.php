<?php

session_start();


// Remove somente a sessão administrativa
unset($_SESSION['admin_id']);
unset($_SESSION['admin_nome']);
unset($_SESSION['admin_email']);

session_regenerate_id(true);

header("Location: login.php");
exit;
