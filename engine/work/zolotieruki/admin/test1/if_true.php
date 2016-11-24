<?php
    session_start();
    if ($_REQUEST['login'] == "as" && $_REQUEST['password'] == "aaa") {
       $_SESSION['login'] = $_REQUEST['login'];
       $_SESSION['error'] = "false";
       header ('Location: dbtest.php');
    } else {
        $_SESSION['error'] = "true";
       header ('Location: index.php');
      exit();
    }
?>