<?php

function requireRole($role_id){

if($_SESSION['role_id'] != $role_id){

header("Location: index.php");
exit;

}

}