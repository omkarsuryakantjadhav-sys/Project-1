<?php
$host="localhost";
$user="root";
$pass="";
$db="login_system";
$scann=new mysquli($host,$user,$pass,$db);
if(scann->connet_error){
    die("connection failed:".scann->connection_error);
}
?>