<?php

function setSessionMsg(string $sessionMsg, string $msg, object $stmt){
  $_SESSION[$sessionMsg] = $msg . mysqli_stmt_error($stmt);
}

function getSessionMsg(string $sessionMsg){
  if(isset($_SESSION[$sessionMsg])){
    echo $_SESSION[$sessionMsg];
    unset($_SESSION[$sessionMsg]);
  }
}


?>