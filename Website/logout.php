<?php
session_start();
unset($_SESSION['counted']);
session_destroy();
header('Location: index.php');
exit();
