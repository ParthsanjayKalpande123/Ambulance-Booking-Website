<?php
session_start();
session_Destroy();
header('location:login.html');
?>