<?php
	if(!isset($_SESSION)) session_start();
	include("../Functions/commonfns.php");	
	include("headermaster.php");
	include("functions.php");
	include("mesfns.php");
	
	$conn=dbconnect();

	$unm=$_SESSION['SCUser'];
	$unmId=getCurUserId();

	$mLmt=getAfield($conn,"chatmeslimit","messaging.msgparms","");
	//print "limit==========".$mLmt;
	$SQR=pg_query($conn,"select count(chatmesid) as totmes from messaging.chat where replayid IS NULL");
	if($SQR)
	{
		$rs=pg_fetch_object($SQR);
		$totmes=$rs->totmes;
	}
	if($totmes<=$mLmt) $mOffset=0;
	else $mOffset=$totmes-$mLmt;
	//print "mOffset==========".$mOffset;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<link rel="stylesheet" type="text/css" media="screen" href="style.css" />
<link rel="stylesheet" href="menu_style.css" type="text/css" media="screen" />
<link type="text/css" rel="stylesheet" href="messtyle.css">
<script src="chatlist.js" type="text/javascript"></script>
<script type="text/javascript">
var UserHere="";
var preMessages=0;
var curMessages=0;

//variables for pagewise display
var pLimit;
var pOffset=0;
var pBalRows=0;
var pBtnName;
var pCStatus="home";
var pTotRows=0;
var HomeClick=0;

function ShowReqPage(val)
{
	//alert("ffffchatroom"+val);
	pBtnName=val;
	var mystring = document.frm.txtmessage.value;
	mystring = mystring.replace('&',' and ');
	ShowChatWindow(mystring,UserHere,'','by page');
}

function ValidateChatMes(cuser)
{
	if(document.frm.txtmessage.value)
	{ 
		var radios = document.getElementsByName('radfileid');
		//alert('llll'+radios);
			for (var i = 0, length = radios.length; i < length; i++) 
			{
				if (radios[i].checked) 
				{
				var radio= radios[i].value;
				break;
				}
			} 
				//alert('jjjj'+radio);
			if(radio)
			ShowChatWindow(document.frm.txtmessage.value,cuser,radio,'by send');
			else
			ShowChatWindow(document.frm.txtmessage.value,cuser,'','by send');
		//alert('jjjj'+radio);
	}
	/*if(document.frm.txtmessage.value)
	{
	var mystring = document.frm.txtmessage.value;
	mystring = mystring.replace('&',' and ');
		ShowChatWindow(mystring,cuser,'','by send');
	}*/
}
function RepeatRefresh()
{
	//alert(preMessages);
	var mystring = document.frm.txtmessage.value;
	mystring = mystring.replace('&',' and ');
	setInterval("ShowChatWindow(mystring,UserHere,'','by refresh')",5000);
	//,FocusBottomOfDiv();
}
function FocusBottomOfDiv()
{
	var objDiv = document.getElementById("ChatWindow");
	objDiv.scrollTop = objDiv.scrollHeight;
}
</script>
<title>Discussion Forum</title>
</head>
<body> 
<?php
	//MasterPageHeader("../");
?>
<form method="post" name="frm">
<?php
	$fFace="Times New Roman";
	$fSize="3";
	
	$Head="Chat";

?>
<br/>
	<table border="0" width="76%">
<tr>
			<td width="15%" align="left"></td>
			<td width="42%" align="center"><font class="mesHead"><u><!--CHAT ROOM--></u></font></td>
			<td width="43%">&nbsp;</td>
		</tr>
	</table>
  <TABLE width="87%" border="0"  cellpadding="0" cellspacing="0">
<TR>
			<TD align="center" valign="top" width="98%">
  <table border="0" width="100%" cellpadding="2" cellspacing="0">
					<tr>
						<td width="21%" align="left">
					  </td>
						<td width="57%" align="center"><img src="mesimages/chat.png" /></td>
						<td width="15%" align="center">
							<img src="mesimages/SearchHome.gif" border="0" id="home" style="cursor:pointer" 
							<?php print("onclick=\"pCStatus='home'; HomeClick=1,ShowChatWindow('document.frm.txtmessage.value','$unmId','','by refresh');\" ");?>/>
							<img src="mesimages/previous.gif" border="0" style="cursor:pointer" id="pre" 
							onclick= "if(parseInt(pBalRows)<parseInt(pTotRows)) ShowReqPage('pre');"/>
							<img src="mesimages/next.gif" border="0" style="cursor:pointer" 
							onclick="if(parseInt(pBalRows)>parseInt(pLimit)) ShowReqPage('next');" id="next"/>						</td>
					    <td width="7%" align="right">&nbsp;</td>
					</tr>
				</table>
        <table  width="85%" border="0" cellspacing="1" cellpadding="2" align="center" style="background-color:#FFFFFF; border:solid 2px #660000; border-radius:20px; -moz-border-radius: 20px; -webkit-border-radius: 20px; -khtml-border-radius: 20px;"  bgcolor="#EFFBE8">
          <tr> 
            <td width="85%"> <table width="99%" align="center" border="0">
                <tr> 
                  <!--auto background-color:#FFFFFF; -->
                  <td align="left"><div id="ChatWindow" style="width: 100%;height:250px;overflow:auto;"> 
                      <?php
					  
					//$SQ="select * from messaging.chat where replayid IS NULL order by mesrecetime limit $mLmt offset $mOffset";
					$SQ="select * from messaging.chat where replayid IS NULL order by mesrecetime ";
					$SQR=pg_query($conn,$SQ);
					//print("<table width='100%' border='0' cellspacing='0' cellpadding='0' >");
					while($rs=pg_fetch_object($SQR))
					{
						$chtid=$rs->chatmesid;
						$mSec=$rs->messource;
						$mSecName=getAfield($conn,"loginname","security.userdetails","where userid=$mSec");
						$mTarg=$rs->mestarget;
						$mMessage=$rs->chatmessage;
						$mTime=$rs->mesrecetime;
						date_default_timezone_set('Asia/Calcutta');
						$mTime=date('dM Y h:i A',$mTime);
						$mTime1=substr($mTime,0,2);
						$mTime2=substr($mTime,2);
						
						//$Msource=$rs->messource;//getCurUserId();
						
						$mucolor=getUserColor($mSec);

						 print("<table width='100% ' border='0' cellspacing='0' cellpadding='0'>");
				   		print("<tr>");
				  			// print("<td valign='bottom' align='left'  width='1px'></td>");
				  			 print("<td valign='bottom' align='left' colspan='0' width='98%'><input type='radio' name='radfileid' value='$chtid' title='Click here for replay'>");
		          	 		 	print("<font color='$mucolor' face='Arial' size='-1'>$mTime1</font>&nbsp;");
				     		  	print("<font color='$mucolor' face='Arial' size='-1'>");
				  	   	     	print("$mTime2 <b>&nbsp;&nbsp;<font color='$mucolor'>$mSecName</font> </b>:");
				    		    print("</font><font color='#123456' face='Arial' size='-1'></font>");//$mMessage
				      		 print("</td>");						
				        print("</tr>");
						 print("</table>");
						 print("<table width='100% ' border='0' cellspacing='0' cellpadding='0'>");
				        print("<tr>");
					 		 print("<td valign='bottom' align='left' colspan='0' width='3%'></td>");
					 		 print("<td valign='bottom' align='left' colspan='1' width='97%'>");
					  		    print("</font><font color='#123456' face='Arial' size='-1'><p style='display:inline'>$mMessage</p></font>");
					         print("</td>");
				        print("</tr>");
				    print("</table>");
			
				   if($chtid)
					recursion($chtid);
					 }
					//print("</table>");
				?>
                    </div></td>
                </tr>
              </table></td>
          </tr>
          <tr> 
            <td align="left"> <hr color="#FFFFFF" width="100%"/> <table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tr> 
                  <td valign="middle"> <table border='0'>
                      <tr> 
                        <td>&nbsp;&nbsp; <input type="button" name="btnuser" <?php print(" value='$unm'");?> 
							style="font-size:11px;background-color:#99CCFF;height:40px;font-weight:bold;border:0;"/> 
                        </td>
                        <td> <textarea  name="txtmessage" tabindex="1" onKeyPress="return checkchar(event)" id="txtmessage"
							 style="height:40px;width:368px;font-size:11px;"></textarea> 
                        </td>
                        <td> <input type="button" tabindex="2" name="btnsend" value="Send" 
						<?php print("onclick=\"ValidateChatMes('$unmId');\""); ?> 
							style="font-size:11px;background-color:#99CCFF;height:40px;font-weight:bold;"/> 
                        </td>
                      </tr>
                    </table></td>
                </tr>
              </table></td>
          </tr>
        </table>
	 </TD>
<TD width="2%" valign="top" align="center">
				<!--<table border="0" cellpadding="1" cellspacing="1" width="100%">
					<tr><td height="40"><table width="169" border="0" cellpadding="0" cellspacing="0">
                      <tr>
                        <td width="59" height="19">&nbsp;</td>
                      </tr>
                      <tr>
                        <td height="29"  background="mesimages/UserOnline.gif" style="background-repeat:no-repeat">&nbsp;</td>
                      </tr>-->
                      <?php
					/* $countuser=1;
					 $AccessTime=time();
					 $delaytime=3600*1;
					 $curactive=$AccessTime-$delaytime;
			$prevtime = mktime(date("h")-12,date("i"),0,date("m"),date("d"),date("Y"));//AND lastlogintime>=$prevtime 
			$qry="select loginname from st.memberdetails where memstatus='t' and loginstatus=1 and lastaccess>$curactive order by lastaccess desc";//loginstatus=1 and
			$rslt=pg_query($conn,$qry);
			$totuser=pg_num_rows($rslt);
			if(pg_num_rows($rslt))
			{
				while($rows=pg_fetch_object($rslt))
				{
					
					//if($countuser<=10)
					{
					$usename=$rows->loginname;
					print("<tr><td valign='middle' height='15' align='left'
					background=\"mesimages/UserOnlineBg.gif\" style=\"background-repeat:repeat-y\">
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");
					
					print("<img src=\"images/green.png\" border='0' width='10' align=\"middle\"/>&nbsp;&nbsp;<font class=\"userval\">$usename</strong></td></tr>");
					$countuser++;
					}
				}
			}
			if($totuser<12)
			{
				$baluser=12-$totuser;
				for($i=1;$i<=$baluser;$i++)
				{
						print("<tr><td valign='middle' height='15' 
						background=\"mesimages/UserOnlineBg.gif\" style=\"background-repeat:repeat-y\">
						&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");
						//print("<input type='radio' name='seluser' value='$usename' onclick='showpage()'");
						//if($usename==$seluser) print("checked");
						//print("/>");
						print("</td></tr>");
				}
			}
			print("<tr><td valign='middle' height='10' 
						background=\"mesimages/UserOnlineBg.gif\" style=\"background-repeat:repeat-y\">
						&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");
						//print("<input type='radio' name='seluser' value='$usename' onclick='showpage()'");
						//if($usename==$seluser) print("checked");
						//print("/>");
						print("</td></tr>");*/
		?>
                     <!-- <tr>
                        <td height="25" background="mesimages/UserOnlineBottom.gif" style="background-repeat:no-repeat">&nbsp;</td>
                      </tr>
                    </table>--></td>
	    </tr>
				</table>
				<table border="0" width="100%" height="100%" cellpadding="0" cellspacing="0">
				<tr><td valign="top" align="center">&nbsp;</td>
		  </tr></table>
		  </TD>
		</TR>
		<TR> 
			<TD valign="top" align="center" colspan="2">
			</TD> 
		</TR>
	</TABLE>
  <div id="mess"></div>
<?php
if($msg)	
print("<script type=\"text/JavaScript\">alert(\"$msg\"); </script>");	//$bRows=$totmes-$mLmt;
	print("<script type=\"text/javascript\">");
	print("UserHere='$unmId';");
	print("preMessages='$totmes';");
	print("pLimit='$mLmt';");
	print("pBalRows='$mLmt';");
	print("pTotRows='$totmes';");
	print("RepeatRefresh();");
	print("</script>");
	//fnMsgPageClose();
		//DesignBy("../");
?>

</form>
</body>
</html>
<script type="text/javascript">
	var objDiv = document.getElementById("ChatWindow");
	objDiv.scrollTop = objDiv.scrollHeight;
</script>
<?php
function recursion($chtid)
			{ 
			 $conn=dbconnect();
			 $Subchat="select * from messaging.chat where replayid=$chtid";
			 $Subchatrslt=pg_query($conn,$Subchat);
				if(pg_num_rows($Subchatrslt))
				{
					while($r=pg_fetch_object($Subchatrslt))
					{
					 $subchatid=$r->chatmesid;
					 $mSec=$r->messource;
					$mSecName=getAfield($conn,"loginname","security.userdetails","where userid=$mSec");
					 $mTarg=$r->mestarget;
					 $mMessage=$r->chatmessage;
					 $mTime=$r->mesrecetime;
					 $mTime=date('dM Y h:i A',$mTime);
					 $mTime1=substr($mTime,0,2);
					 $mTime2=substr($mTime,2);
					 $replayid=$r->replayid;
			         $level=$r->chatlevel;
					 
					$mucolor=getUserColor($mSec);
					
					 $first_width=$level*3;
					 $second_width=100-$first_width;
			
			      print("<table width='100%' border='0' cellspacing='0' cellpadding='0'>");
				      	 	print("<tr>");
					  			print("<td width='$first_width px' align='right'><input type='radio' name='radfileid' value='$subchatid' title='Click here for replay'></td>");
								print(" <td colspan='0' width= '$second_width%'  >");
									print("<font color='$mucolor' face='Arial' size='-1'>$mTime1</font>&nbsp;");
					 				print("<font color='$mucolor' face='Arial' size='-1'>");
							  	    print("$mTime2 <b>&nbsp;&nbsp;<font color='$mucolor'>$mSecName</font> </b>:");
							    	print("</font><font color='#123456' face='Arial' size='-1'></font>");//$mMessage
							   print("</td>");						
					 		print("</tr>");
					 		print("<tr>");
					   			print("<td width='$first_width px'></td>");
					   			print("<td valign='bottom' align='left' colspan='0'width= '$second_width%'>");
									print("</font><font color='#123456' face='Arial' size='-1'>$mMessage </font>");
					 			print("</td>");
					  		print("</tr>");
						print("</table>");
					
					  if($subchatid) 
					 	{
					      $Sub="select * from messaging.chat where replayid=$subchatid";
						  $SubRes=pg_query($conn,$Sub);
						    if(pg_num_rows($SubRes))
							 {
							  recursion($subchatid);
					         }  
					    }//if($subchatid) 
				    }//while($r=pg_fetch_object($St))
				}//if(pg_num_rows($St))
			 }//function
?>