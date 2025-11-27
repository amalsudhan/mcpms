<?php
	if(!isset($_SESSION)) session_start();
	include("../Functions/commonfns.php");
	$conn=dbconnect();
	$Cuid=getCurUserId();
	$m=UpdateQry($conn,"security.userdetails","useronline='f'","where userid=$Cuid");
	session_destroy();
	print("<meta http-equiv='refresh' content='0;url=../index.php'>");
?>