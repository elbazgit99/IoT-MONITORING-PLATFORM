<?php

function setSessionMsg(string $sessionMsg, string $msg){
  $_SESSION[$sessionMsg] = $msg;
}

function getSessionMsg(string $sessionMsg){
  if(isset($_SESSION[$sessionMsg])){
    echo $_SESSION[$sessionMsg];
    unset($_SESSION[$sessionMsg]);
  }
}


?>