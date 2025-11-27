<?php
	$passStr=explode(',',$_GET['data']);
	$CurrentLoginId=$passStr[0];
	
	$CuUserPwd=$passStr[1];
	$CuPwdEnt=md5($passStr[2]);//(sha1(crc32(md5(base64_decode))))
	$NewPassword=md5($passStr[3]);///(sha1(crc32(md5(base64_decode))))
	
	if($CuUserPwd!=$CuPwdEnt)
	{
		print("Current Password Entered is Wrong");	
	}
	else
	{
		include("commonfns.php");
        $conn=dbconnect();
		
		$UpQry="update security.userdetails set pasword='$NewPassword' where userid=$CurrentLoginId";
		$UpQryRslt=pg_query($conn,$UpQry);
		if($UpQryRslt) $mes="Password Changed";
		else $mes="This Operation Failed";
		print($mes);	
	}
?>
