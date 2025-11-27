<?php
include("../Functions/commonfns.php");	
	include("functions.php");
	//include('../Functions/dbconns.php');
	include("mesfns.php");

	$conn=dbconnect();
	
	$mSecId=104;
	/*print("In php");*/
	$cMess=$_GET['Chatmes'];
	$cSender=$_GET['ChatSender'];
	$cWayOfCall=$_GET['CallWay'];
	$pMess=$_GET['preMess'];
	
	//variables for pagewise display
	$pLimit=$_GET['mlimit'];
	$pOffset=$_GET['moffs'];
	$pBalRows=$_GET['mBrows'];
	$pBtnName=$_GET['BtName'];
	$pTotRows=$_GET['mTrows'];
	$pCstatus=$_GET['cStatus'];
	$HClick=$_GET['HC'];
 $sel=$_GET['sel'];
$mLmt=getAfield($conn,"chatmeslimit","messaging.msgparms","");
     //$mLmt=getAfield($conn,"chatmeslimit","messaging.msgparms","");
	// Send Message ============================================= STARTS
	// Send Message ============================================= STARTS
	$SQR=pg_query($conn,"select max(chatmesid) as newid from messaging.chat");
	if($SQR)
	{
		$rs=pg_fetch_object($SQR);
		if($rs->newid) $NewId=($rs->newid)+1;
		else $NewId=1;
	}
	
	if($cWayOfCall=="by send" && $cMess && $cSender && $NewId)
	{
		$cTime=time();
		 if($sel)
		 { 
		  $level=fetchafieldfromdbtable("messaging.chat","chatlevel","where chatmesid=$sel");
		  
		 $IQ="insert into messaging.chat(chatmesid,messource,mesrecetime,chatmessage,replayid,chatlevel) ";
		 $IQ.="values($NewId,'$cSender',$cTime,'$cMess',$sel,$level+1);";
		 }
		else
		  {
		 $IQ="insert into messaging.chat(chatmesid,messource,mesrecetime,chatmessage,chatlevel) ";
		 $IQ.="values($NewId,'$cSender',$cTime,'$cMess',1);";
		 }
		pg_query($conn,$IQ);
		/* if($sel)
		{
		$NewId.=",";
		$UP="update messaging.chat SET replayid='$NewId' where chatmesid='$sel'";
		pg_query($conn,$UP);
		$Qry="select count(chatmesid) as totmes from messaging.chat";
		} */
	}
	// Send Message ============================================= ENDS

		
	$SQR=pg_query($conn,"select count(chatmesid) as totmes from messaging.chat where replayid IS NULL");
	if($SQR)
	{
		$rs=pg_fetch_object($SQR);
		$totmes=$rs->totmes;
	}
	if($totmes<=$mLmt) $mOffset=0;
	else $mOffset=$totmes-$mLmt;
	
	// FOR DISPLAY 
	$SQR=pg_query($conn,"select count(chatmesid) as countmes from messaging.chat");
	if($SQR)
	{
		$rs=pg_fetch_object($SQR);
		$countmes=$rs->countmes;
	}
	if($cWayOfCall=="by refresh" && $pCstatus=="home")
	{
		$ifno=1;
		if($countmes>$pMess || $HClick==1) 
			$SQ="select * from messaging.chat  where replayid IS NULL order by mesrecetime limit $mLmt offset $mOffset";
		else $SQ="";
		
		$pCstatus=="home";
		$pOffset=0;
		$pBalRows=$mLmt;
	}
	else if($cWayOfCall=="by page" && $pLimit && $pBalRows && $pBtnName)
	{
		$ifno=2;
		if($pBtnName=="next") //md next
		{
			if($pBalRows)
			{
				if($pBalRows>$mLmt)
				{
					$pOffset+=$mLmt;
					$pBalRows-=$mLmt;
				}
			}
			$SQ="select * from messaging.chat  where replayid IS NULL order by mesrecetime limit $mLmt offset $pOffset";
			$pCstatus="next"; //md next
		}
		else if($pBtnName=="pre") //md pre
		{
			if(!$pOffset) 
			$pOffset=$mOffset;
			$pOffset-=$mLmt;
			if($pOffset < 0)
			$pOffset = 0;
			$pBalRows+=$mLmt;
			if($pOffset>$mOffset) 
			{
				$pOffset=$mOffset;
				$pBalRows=$totmes;
			}
			if($pBalRows>$totmes)
			{
			$mLmt=$mLmt-($pBalRows-$totmes);
			}
			$SQ="select * from messaging.chat  where replayid IS NULL order by mesrecetime limit $mLmt offset $pOffset";
			$pCstatus="pre"; //md pre
			//print("pOffset".$pOffset."pBalRows".$pBalRows."tot:::".$totmes);
		}
	}
	else if($cWayOfCall=="by send")
	{
		$ifno=3;
		$SQ="select * from messaging.chat  where replayid IS NULL order by mesrecetime limit $mLmt offset $mOffset";
		
		$pCstatus="home";
		$pOffset=$mOffset;
	}
	else
	{
		$ifno=4;
		$pOffset=$mOffset;
	}

	
	
	
	
	if($SQ && $cWayOfCall && ($cWayOfCall!="by refresh" || $pCstatus=="home" || ($cWayOfCall && $countmes>$pMess)))
	{
		$SQR=pg_query($conn,$SQ);
		//print("<table width='100%' border='0' cellspacing='0' cellpadding='0'>");
		while($rs=pg_fetch_object($SQR))
		{
			$chtid=$rs->chatmesid;
			 $mSec=$rs->messource;
			$mSecName=getAfield($conn,"loginname","security.userdetails","where userid=$mSec");
			//$mSecName=fetchafieldfromdbtable("users","username","where userid=$mSec");
			$mTarg=$rs->mestarget;
			$mMessage=$rs->chatmessage;
			$mTime=$rs->mesrecetime;
			$mTime=date('dM Y h:i',$mTime);
			$mTime1=substr($mTime,0,2);
			$mTime2=substr($mTime,2);
			$level=$r->chatlevel;
			
			//$Msource=104;
			//$userid=fetchafieldfromdbtable("users","userid","where username='$mSecName'");
			$mucolor=getUserColor($mSec);
			
			
				 print("<table width='100% ' border='0' cellspacing='0' cellpadding='0'>");
				   		print("<tr>");
				  			// print("<td valign='bottom' align='left'  width='1px'></td>");
				  			 print("<td valign='bottom' align='left' colspan='0' width='98%'>&nbsp;<input type='radio' name='radfileid' value='$chtid' title='Click here for replay'>");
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
		print("~$countmes");
		print("~$pOffset~$pBalRows~$pCstatus");
		print("~$totmes~$ifno === $SQ");
	}
			
			function recursion($chtid)
			{ 
			 $conn=dbconnect();
			 //echo "<br>hhh ".$chtid." level ".$level;
			 $Subchat="select *from messaging.chat where replayid=$chtid";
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
					//$Msource=104;
					 //$userid=fetchafieldfromdbtable("users","userid","where username='$mSecName'");
					 $mucolor=getUserColor($mSec);
			
			 print("<table width='100%' border='0' cellspacing='0' cellpadding='0'>");
				      	 	print("<tr>");
					  			print("<td width= '$first_width px' align='right'><input type='radio' name='radfileid' value='$subchatid' title='Click here for replay'></td>");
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
					      $Sub="select *from messaging.chat where replayid=$subchatid";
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