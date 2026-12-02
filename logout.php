<?php
// ele inicia uma sessão 
session_start();
session_destroy();
header("Location: login.php");
?>