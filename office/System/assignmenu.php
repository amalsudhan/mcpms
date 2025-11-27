<?php
session_start();
$menuval=$_REQUEST['q'];
$_SESSION['ModuleSel']=$menuval;
echo $menuval;
?>