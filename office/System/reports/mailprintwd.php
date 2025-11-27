<?php
if(!isset($_SESSION))session_start();
include_once("../commonfns.php");
$conn=dbconnect();

$CuUid=getCurUserId();
$messageid=$_REQUEST['mailid'];

        if($messageid)
		{
		$query="select * from archives.maildetails where mailid=$messageid";
		$result=pg_query($conn,$query);
		if(pg_num_rows($result))
			{
			$row=pg_fetch_object($result);//htmlspecialchars(stripslashes($message));
			$displaymessage=$row->message;
			$mes1=$displaymessage;
			/* $displaymessage = preg_replace('/&nbsp;/','',$displaymessage); 
			 $displaymessage = preg_replace('/“/','',$mes1); 
			 $displaymessage =trim($displaymessage);*/
			 // $displaymessage = preg_replace('/"<p>"/','',$displaymessage); 
			$displaymessage1=$displaymessage;
			$msubject=$row->subject;
			$target=$row->target;
			$msgtime=$row->messagetime;
			date_default_timezone_set('Asia/Calcutta');
			$time=date('dM Y h:i A',$msgtime);
			$curtime1=substr($time,0,2);
			$curtime2=substr($time,2);
			$attachpath=getAfield($conn,"targetpath","archives.mail_attachment","where mailid=$messageid");
			$attachname=getAfield($conn,"targetfile","archives.mail_attachment","where mailid=$messageid");
			$Attachments=$attachpath.$attachname;
			$senmail='';
			if($senmail)
			{
				$sendto=getAfield($conn,"sendto","archives.mailsend_det","where mailid=$messageid and inoutbox=1");
				if($sendto)	$toName=getAfield($conn,"loginname","archives.userdetails","where userid=$sendto");	
				$fromName=getAfield($conn,"loginname","archives.userdetails","where userid=$CuUid");	
				$replyid=$sendto;if(!$target)$target=$toName;
			}
			else
			{
				$sendto=getAfield($conn,"sendto","archives.mailsend_det","where mailid=$messageid and inoutbox=0");
					
				if($sendto)	$fromName=getAfield($conn,"loginname","archives.userdetails","where userid=$sendto");	
				$toName=getAfield($conn,"loginname","archives.userdetails","where userid=$CuUid");
				$replyid=$sendto;if(!$target)$target=$toName;
			}
			
			}
		}
			
		header("Content-Type: application/vnd.ms-word");
	    header("Expires: 0");
    	header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
	    header("Content-Disposition: attachment; filename=$messageid.doc");?>
        <table width="100%" border="0">
  <tr>
    <td colspan="2" align="center"><?php print("KELERP Mail");?></td>
  </tr>
  
  <tr>
    <td width="10%" align="right">From:</td>
    <td width="90%" align="left"><?php print("$fromName");?></td>
  </tr>
  <tr>
    <td align="right">To:</td>
    <td align="left"><?php print("$target");?></td>
  </tr> 
  <tr>
    <td width="10%" align="right">Subject:</td>
    <td width="90%" align="left"><?php print("$msubject");?></td>
  </tr>
  <tr>
    <td align="right">Date :</td>
    <td><?php print("$curtime1$curtime2");?></td>
  </tr>
  <tr>
    <td colspan="2" ><?php print (html_entity_decode($displaymessage));?></td>
  </tr>
  <tr>
    <td colspan="2">Attachments</td>
	<?php
	$sel_att="select * from archives.mail_attachment where mailid=$messageid";
	$res_att=pg_query($conn,$sel_att);
	if(pg_num_rows($res_att))
	{				  
	  while($row_att=pg_fetch_object($res_att))
	  {
		  $mailattach_id=$row_att->mailattach_id;
		  $attachname=$row_att->targetfile;
		  $attachpath=$row_att->targetpath;
		  $actualname=$row_att->actualfile;
		  if(!$actualname)$actualname=$attachname;
		  
	?>
  </tr>
  <tr>
    <td colspan="2" align="left"><?php if($actualname) print($actualname); else print("Nill");?></td>
  </tr>
<?php
}
}
else
{
?> 
<tr>
    <td colspan="2" align="left"><?php print("Nill");?></td>
  </tr>
  <?php } ?> 
</table>
<?php
//}
?>

