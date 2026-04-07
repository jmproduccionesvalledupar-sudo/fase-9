<?php
session_start();
session_destroy();

header("Location: panel_admin_usuarios.php");
exit();
?>