<?php
function mesmenu()
{
	$CurPage=basename($_SERVER['PHP_SELF']);
	print("<table width=\"100%\" border=\"0\" align=\"center\">");
	print("<tr>");
	print("<td align=\"center\">");
	print("<a href=\"noticeboard.php\" class=\"myMenu\">");
	if($CurPage=="noticeboard.php") print("<font color='#009900'>Notoce Board</font>");
	else print("Notoce Board");
	print("</a> | <a href=\"newnotice.php\" class=\"myMenu\">");
	if($CurPage=="newnotice.php") print("<font color='#009900'>Add Notice</font>");
	else print("Add Notice");
	print("</a> | <a href=\"mailgroup.php\" class=\"myMenu\">");
	if($CurPage=="mailgroup.php" || $CurPage=="mailbox.php") print("<font color='#009900'>Mail Box</font>");
	else print("Mail Box");
	print("</a> | ");
	print("<a href=\"chatroom.php\" class=\"myMenu\">");
	if($CurPage=="chatroom.php") print("<font color='#009900'>Chat Room</font>");
	else print("Chat Room");
	print("</a> | <a href=\"filetransfer.php\" class=\"myMenu\">");
	if($CurPage=="filetransfer.php") print("<font color='#009900'>File Transfer</font>");
	else print("File Transfer");
	print("</a> | <a href=\"mesparameters.php\" class=\"myMenu\">");
	if($CurPage=="mesparameters.php") print("<font color='#009900'>Parameters</font>");
	else print("Parameters");
	print("</a> | <a href=\"../logout.php\" class=\"myMenu\">Logout</a>");
	
	print("</td>");
	print("</tr>");
	print("</table>");		
}

function getUserColor($UId)
{
	$rem=($UId*4)%5;
	if($rem==0) $uColor="#660000";
	else if($rem==1) $uColor="#990099";
	else if($rem==2) $uColor="#550000";
	else if($rem==3) $uColor="#AA0000";
	else if($rem==4) $uColor="#FF0011";
	else $uColor="#B45F00";
	return($uColor);
}

?>