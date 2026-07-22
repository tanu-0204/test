<?php

session_start();

session_destroy();

header("Location:cuslogin.php");

exit();

?>