<<<<<<< HEAD
<?php require 'config.php';session_destroy();header('Location:login.php');exit;
=======
<?php
require_once 'config.php';
session_unset();
session_destroy();
header('Location: login.php');
exit;
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
