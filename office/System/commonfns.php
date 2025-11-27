<?php
//To get the current user's id
function getCurUserId()
{
	$conn=dbconnect();
	$CurUserName=$_SESSION['kelerpuser'];
	if($CurUserName)
	{
	$CurUserId=getAfield($conn,"userid","kelerp.userdetails","where loginname='$CurUserName'");
	//msgprint("In GET UID FN :$CurUserId");
	}
	else
	{
	$CurUserId="";
	}
	return($CurUserId);
}

function msgprint($mes)
{
	print("<br/><strong>$mes</strong><br/>");
}
//To alert a text
function msgalert($mes)
{
	if($mes) print("<script type=\"text/JavaScript\">alert(\"$mes\"); </script>");
}

//To get the connection string
include('dbconns.php');

////////////////banner function///////////
function getBanner($projectname)
{
	$conn=dbconnect();
	$Bsel="select bannerfilepath from kelerp.bannermaster where projectname='$projectname' and activeflag=1";
	//print $Bsel;
	$Execqry=pg_query($conn,$Bsel);
	$Resltb=pg_fetch_object($Execqry);
	$Bannerimg=$Resltb->bannerfilepath;
	if(!$Bannerimg) $Bannerimg="";
	return $Bannerimg;
}
//To check a given value exist in the table
function ChekRowExist($conn,$field,$table,$cond)
{
	$rslt=pg_query("select $field from $table $cond");
	//msgprint("select $field from $table $cond");
	if(pg_num_rows($rslt)) $ret=true;
	else $ret=false;
	return($ret);
}
function getNextIndex($conn,$field,$table)
{
	$rslt=pg_query("select max($field) as myfield from $table");
	//print "select max($field) as myfield from $table";
	$myRow=pg_fetch_object($rslt);
	$MyIndex=$myRow->myfield;
	if($MyIndex) $MyIndex+=1;
	else $MyIndex=1;
	return($MyIndex);
}

//To get the value of a field in the table
function getAfield($conn,$field,$table,$cond)
{
	if($conn=="")
	{
	//echo '';
	$MyField="";
	}
	else
	{
	//	echo '<br>'.$qry="select $field as myfield from $table $cond";
	$rslt=pg_query("select $field as myfield from $table $cond");
	/*if($table=="cadets.cadetdetails")
	msgprint("select $field as myfield from $table $cond");*/
	$myRow=pg_fetch_object($rslt);
	$MyField=$myRow->myfield;
	}
	return($MyField);
}
//To insert values to the table
function InsertQry($conn,$table,$fields,$values)
{
	$qry="insert into $table($fields) values($values)";
	//	
	//msgprint($qry);
	$rslt=pg_query($conn,$qry);
	if($rslt) $mes="Saved Successfully";
	else $mes="This Operation Failed";
	return($mes);
}

//To update the row(s) in the table
function UpdateQry($conn,$table,$FieldValList,$cond)
{
	//echo '<br>'.
	$qry="update $table set $FieldValList $cond";
	//if($table=="parameters.userdetails")
   // print $qry;
	$rslt=pg_query($qry);
	if($rslt) $mes="Updated Successfully";
	else $mes="This Operation Failed";
	return($mes);
}

//To delete row(s) in the table
function DeleteQry($conn,$table,$cond)
{
	$qry="delete from $table $cond";
	//print $qry;
	//msgprint($qry);
	$rslt=pg_query($qry);
	if($rslt) $mes="Deleted Successfully";
	else $mes="This Operation Failed";
	return($mes);
}
//To get the current user's privilege 
function getCurrentUserPrivilege($conn)
{
	$UsrId=getCurUserId();
	if($UsrId)
	{
	$prlgeId=getAfield($conn,"userprivilage","kelerp.userdetails","where userid=$UsrId");
	}else
	{
	$prlgeId="";
	}
	return($prlgeId);
}
//LOAD THE COMBO BOX DATAS AND ITS CODE
function LoadCombo($conn,$TName ,$FiledCodeName ,$FieldDescName,$SelectCode,$Cond,$ordby)
{
	$sql="select ". $FiledCodeName. "," .$FieldDescName ." from ". $TName . " ". $Cond." ".$ordby ;
	//print $sql;
	$sql1=pg_query($sql);
	while($row=pg_fetch_array($sql1))
	{
		if($row[$FiledCodeName]==$SelectCode)
			print("<option value=\"$row[$FiledCodeName]\" selected=\"selected\">$row[$FieldDescName]</option>");
		else
			print("<option value=\"$row[$FiledCodeName]\">$row[$FieldDescName]</option>");
	}
}
function LoadOfficeCombo($conn,$SelectCode,$Cond)
{    
    $conn=dbconnect();
	$sql="select officeid,officename,distcode from kelerp.officedetails ". $Cond." order by distcode,officetypecode,officename" ;
	//print $sql;
	$sql1=pg_query($conn,$sql);
	$prediscode="";
	while($row=pg_fetch_array($sql1))
	{
		$DistCodedb=$row[distcode];
		$DistName=ucfirst(strtolower(getAfield($conn,"distname","kelerp.district","where distid=$DistCodedb")));
		
		if($prediscode!=$DistCodedb) print("<optgroup label='$DistName'>");
		
		if($row[officeid]==$SelectCode)
			print("<option value=\"$row[officeid]\" selected=\"selected\">$row[officename]</option>");
		else
			print("<option value=\"$row[officeid]\">$row[officename]</option>");
		
		$prediscode=$DistCodedb;
		if($prediscode!=$DistCodedb) print("</optgroup>");
		
	}
}
function setOffSetAndBalanceRows($GgloSel,$FirstCase,$Lmt,$RecLmt,$TotalRows)
{
	if($GgloSel=="pre")
	{	
		$_SESSION['SOffset']-=$Lmt;
		$_SESSION['BalRows']+=$Lmt;
		if($_SESSION['SOffset']<0)
		{
			$_SESSION['SOffset']=0;
			$_SESSION['BalRows']=$_SESSION['STotRows'];
		}
	}
	else if($GgloSel=="next")
	{	
		$cuoffset=$_SESSION['SOffset']+1;
		if($cuoffset==$FirstCase)
		{	
			if(isset($_SESSION['BalRows']) && $_SESSION['BalRows'])
			{	
				if($_SESSION['BalRows']>$Lmt)
				{		
					$_SESSION['SOffset']+=$Lmt;
					$_SESSION['BalRows']-=$Lmt;
				}
				else
				{
					$_SESSION['SOffset']+=$_SESSION['BalRows'];
					$_SESSION['BalRows']=0;
				}
			}
		}
		else
		{
			if($FirstCase)  
			{
				if($FirstCase<=$Lmt)
				{
					$_SESSION['SOffset']=0;
					$_SESSION['BalRows']=$_SESSION['STotRows'];
				}
				else
				{
					$_SESSION['SOffset']=$FirstCase-1;
					$_SESSION['BalRows']=$_SESSION['STotRows']-$_SESSION['SOffset'];
				}
			}		
		}
		//print("Offset".$_SESSION['SOffset']);
	}
	else if($GgloSel=="first")
	{
		$_SESSION['SOffset']=0;
		$_SESSION['BalRows']=$_SESSION['STotRows'];
	}
	else if($GgloSel=="last")
	{
		if($TotalRows>$Lmt)
			$_SESSION['SOffset']=$TotalRows-$Lmt;
		else $_SESSION['SOffset']=0;
		    $_SESSION['BalRows']=0;
	}
	else $_SESSION['SOffset']=0;
	$_SESSION['mysec']=$_SESSION['SOffset'];
	$_SESSION['mybalrows']=$_SESSION['BalRows'];
	//msgprint("<font color='$FColor'>Offset: ".$_SESSION['SOffset']."</font>");
	//msgprint("<font color='$FColor'>BalRows: ".$_SESSION['BalRows']."</font>");
	//msgprint("<font color='$FColor'>TotRows: ".$TotalRows."</font>");
}

//function displayRptButtons($_SESSION['SOffset'],$TotalRows,$_SESSION['BalRows'],$_SESSION['STotRows'],"SearchList.php")
function displayRptButtons4act($secOffset,$TotalRows,$secBalRows,$secTotRows,$spage,$FColor,$Lmt,$selmaxrow)
{
	if($TotalRows)
	{
	    $maxrowarr=array(25,50,100,500,1000,5000);	
		$blnctotal=$secOffset+$secBalRows;
		$sval="next";
		$fromnum=$secOffset+1;
		$tonum=$fromnum+$Lmt-1;
		//msgprint($TotalRows);
		if($tonum>$TotalRows) $tonum=$TotalRows;
		print("<table border='0' width='100%' cellpadding='0' cellspacing='0'>");
		print("<tr>");
		print("<td align='left' width='10%' valign='middle' height='30' nowrap>&nbsp;&nbsp;");
		print("<a href=\"$spage?gloSel=first\" title='First'>");
		print("<font color='$FColor'>");
		print("<img src='../images/first.gif' border='0'title='First' />");
		print("</font></a>&nbsp;&nbsp;");
		if($secBalRows==$secTotRows)
		{
			print("<font color='$FColor'>");
			print("<img src='../images/previous.gif' border='0' title='Previous'/>");
			print("</font>&nbsp;&nbsp;");
		}
		else
		{
		    print("<a href=\"$spage?gloSel=pre\">");
			print("<font color='$FColor'>");
			print("<img src='../images/previous.gif' border='0' title='Previous'/>");
			print("</font></a>&nbsp;&nbsp;");
		}
		print("</td>");
		print("<td align='left' width='20%' valign='middle' nowrap nowrap>");
		print("<input type='text' name='txtEntVal' id='txtEntVal' class='smalltxt' ");
		print(" onKeyPress='return Numeric(event)' maxlength='8' ");
		print("value='$fromnum'/>&nbsp;");
		print("<font color='$FColor'>&nbsp;to <strong>$tonum</strong>");
		print(" of <strong>&nbsp;$TotalRows</strong> &nbsp;&nbsp;</font>");
		print("<input type=\"hidden\" name=\"hidTotDisp\" id=\"hidTotDisp\" value=\"$tonum\"/></td>");
		print("<td align='left' width='70%' valign='middle' nowrap>");
		print("<font color='$FColor'>");
		print("<img src='../images/next.gif' border='0' class='btncur' title='Next'");
		
		print("onClick=\"sbtForm4act('$spage','$sval',$TotalRows)\"");
		
		print("/>");
		print("</font>");
		print("&nbsp;&nbsp;<a href=\"$spage?gloSel=last\">");
		print("<font color='$FColor'>");
		print("<img src='../images/last.gif' border='0' title='Last'/>");
		print("</font></a>");
		print("</td>");
		print("<td align='right' valign='middle'>");
		
		print("<table width=\"100%\" border=\"0\" class='gridstyle' cellspacing=\"0\" cellpadding=\"0\">");
		print("<tr>");
		print("<td align=\"right\">&nbsp;&nbsp;<font color='$FColor'>Show</font>&nbsp;</td>");
        print("<td>");
		print("<select name=\"cmbmaxrowdisplay\" onChange=\"sbtForm4act('$spage','',$TotalRows)\"   title='Number of rows to be displayed' >");
		 foreach($maxrowarr as $key=>$value)
                    {
						 if($value==$selmaxrow)
						 {
						   echo "<option value=$value selected='selected'>$value</option>";
						 }
						 else
						 {
						 	echo "<option value=$value>$value</option>";
						 }
					}
		print("</select>");
        print("</td>");
        print("</tr>");
		print("</table>");
		print("</td>");
		print("</tr>");
		print("</table>");
	} else print("&nbsp;");
}
//function displayRptButtons($_SESSION['SOffset'],$TotalRows,$_SESSION['BalRows'],$_SESSION['STotRows'],"SearchList.php")
function displayRptButtons($secOffset,$TotalRows,$secBalRows,$secTotRows,$spage,$FColor,$Lmt)
{
	if($TotalRows)
	{
	    $maxrowarr=array(25,50,100,500,1000,5000);	
		$blnctotal=$secOffset+$secBalRows;
		$sval="next";
		$fromnum=$secOffset+1;
		$tonum=$fromnum+$Lmt-1;
		//msgprint($TotalRows);
		if($tonum>$TotalRows) $tonum=$TotalRows;
		print("<table border='0' width='100%' cellpadding='0' cellspacing='0'>");
		print("<tr>");
		print("<td align='left' width='10%' valign='middle' height='30' nowrap>&nbsp;&nbsp;");
		print("<a href=\"$spage?gloSel=first\" title='First'>");
		print("<font color='$FColor'>");
		print("<img src='../images/first.gif' border='0'title='First' />");
		print("</font></a>&nbsp;&nbsp;");
		if($secBalRows==$secTotRows)
		{
			print("<font color='$FColor'>");
			print("<img src='../images/previous.gif' border='0' title='Previous'/>");
			print("</font>&nbsp;&nbsp;");
		}
		else
		{
		    print("<a href=\"$spage?gloSel=pre\">");
			print("<font color='$FColor'>");
			print("<img src='../images/previous.gif' border='0' title='Previous'/>");
			print("</font></a>&nbsp;&nbsp;");
		}
		print("</td>");
		print("<td align='left' width='20%' valign='middle' nowrap nowrap>");
		print("<input type='text' name='txtEntVal' id='txtEntVal' class='smalltxt' ");
		print(" onKeyPress='return Numeric(event)' maxlength='8' ");
		print("value='$fromnum'/>&nbsp;");
		print("<font color='$FColor'>&nbsp;to <strong>$tonum</strong>");
		print(" of <strong>&nbsp;$TotalRows</strong> &nbsp;&nbsp;</font>");
		print("<input type=\"hidden\" name=\"hidTotDisp\" id=\"hidTotDisp\" value=\"$tonum\"/></td>");
		print("<td align='left' width='70%' valign='middle' nowrap>");
		print("<font color='$FColor'>");
		print("<img src='../images/next.gif' border='0' class='btncur' title='Next'");
		
		print("onClick=\"sbtForm('$spage','$sval',$TotalRows)\"");
		
		print("/>");
		print("</font>");
		print("&nbsp;&nbsp;<a href=\"$spage?gloSel=last\">");
		print("<font color='$FColor'>");
		print("<img src='../images/last.gif' border='0' title='Last'/>");
		print("</font></a>");
		print("</td>");
		 /*print("<td align='right' valign='middle'>");
		
		print("<table width=\"100%\" border=\"0\" class='gridstyle' cellspacing=\"0\" cellpadding=\"0\">");
		print("<tr>");
		print("<td align=\"right\">&nbsp;&nbsp;<font color='$FColor'>Show</font>&nbsp;</td>");
       print("<td>");
		print("<select name=\"cmbmaxrowdisplay\" onChange=\"sbtForm('$spage','',$TotalRows)\"   title='Number of rows to be displayed' >");
		 foreach($maxrowarr as $key=>$value)
                    {
						 if($value==$selmaxrow)
						 {
						   echo "<option value=$value selected='selected'>$value</option>";
						 }
						 else
						 {
						 	echo "<option value=$value>$value</option>";
						 }
					}
		print("</select>");
        print("</td>");*/
		print("</tr>");
		print("</table>");
	} else print("&nbsp;");
}
function displayRptButtonsWithVal($secOffset,$TotalRows,$secBalRows,$secTotRows,$spage,$FColor,$Lmt,$TypeName,$value)
	{
		if($TotalRows)
		{
			$blnctotal=$secOffset+$secBalRows;
			$sval="next";
			$fromnum=$secOffset+1;
			$tonum=$fromnum+$Lmt-1;
			if($tonum>$TotalRows) $tonum=$TotalRows;
			print("<table border='0' width='100%' cellpadding='0' cellspacing='0'>");
			print("<tr>");
			print("<td align='left' width='10%' valign='middle' height='30' nowrap>&nbsp;&nbsp;");
			print("<a href=\"$spage?gloSel=first&$TypeName=$value\" title='First'>");
			print("<font color='$FColor'>");
			print("<img src='../images/first.gif' border='0'title='First'/>");
			print("</font></a>&nbsp;&nbsp;");
			if($secBalRows==$secTotRows)
			{
				print("<font color='$FColor'>");
				print("<img src='../images/previous.gif' border='0' title='Previous'/>");
				print("</font>&nbsp;&nbsp;");
			}
			else
			{
				print("<a href=\"$spage?gloSel=pre&$TypeName=$value\">");
				print("<font color='$FColor'>");
				print("<img src='../images/previous.gif' border='0' title='Previous'/>");
				print("</font></a>&nbsp;&nbsp;");
			}
			print("</td>");
			print("<td align='left' width='20%' valign='middle' nowrap nowrap>");
			print("<input type='text' name='txtEntVal' id='txtEntVal' class='smalltxt' ");
			print(" onKeyPress='return Numeric(event)' maxlength='10' ");
			print("value='$fromnum'/>&nbsp;");
			print("<font color='$FColor'>&nbsp;to <strong>$tonum</strong>");
			print(" of <strong>&nbsp;$TotalRows</strong> &nbsp;&nbsp;</font>");
			print("<input type=\"hidden\" name=\"hidTotDisp\" id=\"hidTotDisp\" value=\"$tonum\"/></td>");
			print("<td align='left' width='70%' valign='middle' nowrap>");
			print("<font color='$FColor'>");
			print("<img src='../images/next.gif' border='0' class='btncur' title='Next' ");
			
			print("onClick=\"sbtForm('$spage','$sval',$TotalRows)\"");
			
			print("/>");
			print("</font>");
			print("&nbsp;&nbsp;<a href=\"$spage?gloSel=last&$TypeName=$value\">");//,
			print("<font color='$FColor'>");
			print("<img src='../images/last.gif' border='0' title='Last'/>");
			print("</font></a>");
			print("</td>");
			
			print("</tr>");
			print("</table>");
		} else print("&nbsp;");
	}
	
//get rowlimit for pagination	
function rowlimit()
{
	$conn=dbconnect();
	$SQ="select rowlimit from kelerp.sysparms";
	$SQR=pg_query($conn,$SQ);
	$Numrw=pg_num_rows($SQR);
	if($Numrw)
	{
		$rs=pg_fetch_object($SQR);
		$nLimit=$rs->rowlimit;
	}
	else $nLimit=5;
	return $nLimit;
}
//Function to convert date from dd-mm-yyyy to yyyy-mm-dd format
function getDateIn_YMD($dt)
{
	$year=substr($dt,6,4);
	$month=substr($dt,3,2);
	$day=substr($dt,0,2);
	$date=$year."-".$month."-".$day;
	return($date);

}

//Function to convert date from yyyy-mm-dd to dd-mm-yyyy format
function getDateIn_DMY($dt) 
{
	if($dt)
	{
		$year=substr($dt,0,4);
		$month=substr($dt,5,2);
		$day=substr($dt,8,2);
		$date=$day."/".$month."/".$year;
		return($date);
	}
	else return("");
}

function lockandfetchnextval($connection,$tbl)
{
	$qry       = "begin"; 
	$qryrslt   = pg_query($connection,$qry);
	if($qryrslt != "false")
	{
		$qry = "LOCK TABLE $tbl";
		$qryrslt = pg_query($connection,$qry);
		if($qryrslt != "false")
		{
			$qry = "select maxregid from  $tbl ";
			$rslt  = pg_query($connection,$qry);
			if(pg_num_rows($rslt))
			{
				$rowlocal = pg_fetch_object($rslt);
				$locid = $rowlocal->maxregid ;
				$locid += 1;
				$qry = "update  $tbl set maxregid=$locid";
				$rslt = pg_query($connection,$qry);
				if($rslt != "false")
				{
					$cmtransn= "commit"; 
					$rslt1= pg_query($connection,$cmtransn);
					return($locid);
				}	
				/*else
				{
					$cmtransn= "rollback"; 
					$rslt1= pg_query($connection,$cmtransn);
					return(false);
				}	*/
			}
			else
			{
				//Create table and variable and initialize the variable
                            $locid = 1;
				$qry = "insert into $tbl(maxregid) values($locid )";
				$rslt = pg_query($connection,$qry);
				if($rslt != "false")
				{
					$cmtransn= "commit"; 
					$rslt1= pg_query($connection,$cmtransn);
					return($locid);
				}
				/*else
				{
					$cmtransn= "rollback"; 
					$rslt1= pg_query($connection,$cmtransn);
					return(false);
				}	*/
			}
		}
		else
		{
			//Lock operation failed.
		}
		$cmtransn= "rollback"; 
		$rslt1= pg_query($connection,$cmtransn);
		return(false);
	}
	else 
	{
		///Begin operation failed.
	}
	return(false);
}

function spc($wrd)
{
$pieces = explode(" ", $wrd);
$n=sizeof($pieces);
$m1="";
for($i=0;$i<$n;$i++)
{
	if(!$m1)
	$m1=$m1." ".ucfirst($pieces[$i]);
	else
	$m1=$m1." ".ucfirst($pieces[$i]);
	
}
return trim($m1);
}
////////////////////////////////////ROLE ID//////////////////////////////////////////////
function get_permission($encripted_menuidies)
{
$conn=dbconnect();

if($encripted_menuidies)
	{
	$menuidies=base64_decode($encripted_menuidies);
	$dary=explode('@',$menuidies);
	
	//echo 'SelModuleid----'.
	$moduleid=$dary[2];
	if(!is_numeric($moduleid))$moduleid=0;
	//echo 'mainmenuid----'.
	$mainmenuid=$dary[1];
	if(!is_numeric($mainmenuid))$mainmenuid=0;
		if($dary[0]=="")
		$dary[0]='0';
	$submenuid=$dary[0];
	if(!is_numeric($submenuid))$submenuid=0;
		
		$UsrId=getCurUserId();
				//echo 'page_name---'.
		$page_name=get_page($submenuid,$mainmenuid,$moduleid);
		if($page_name==1)
		{
			if($UsrId)
			{
			//echo 'Seatid--'.
			$Seatid=getAfield($conn,"seatid","kelerp.seatassign","where userid=$UsrId and assigndt <= CURRENT_DATE order by assigndt desc");
			if($Seatid)
				{
				//				echo 'role_id--'.
				$role_id=getAfield($conn,"privilegeid","kelerp.prvassigntoseat","where seatid='$Seatid' order by assigndt desc");/**/
					if($role_id)
					{
					//echo '<br>'.
					$get_permission="select privid  from kelerp.privilagefunctions where functionid in (SELECT functionid  FROM kelerp.functions
						where moduleid='$moduleid' and status='1')and  status='1' and privid='$role_id'";
						$check=pg_query($conn,$get_permission);
						$Numrw=pg_num_rows($check);
							if($Numrw)
							{
							$msg=1;
							}
							else
							{
							$get_permission="";$check="";$Numrw="";
					//echo '<br>'.
					$get_permission="select functnasgnd  from kelerp.functionasgnseat where functionid in (SELECT functionid  FROM kelerp.functions
						where moduleid='$moduleid' and status='1')and  seatid='$Seatid'";//status='1' and 
						$check=pg_query($conn,$get_permission);
						$Numrw=pg_num_rows($check);
								if($Numrw)
								{
								$msg=1;
								}/**/
								else
								{
								$msg=0;
								}
							//$msg=0;
							}//elseif($Numrw)
					
					}else
					{
					$get_permission="";$check="";$Numrw="";
					//echo '<br>'.
					$get_permission="select functnasgnd  from kelerp.functionasgnseat where functionid in (SELECT functionid  FROM kelerp.functions
						where moduleid='$moduleid' and status='1')and  seatid='$Seatid'";//status='1' and 
						$check=pg_query($conn,$get_permission);
						$Numrw=pg_num_rows($check);
							if($Numrw)
							{
							$msg=1;
							}/**/
							else
							{
							$msg=0;
							}
					//$msg=0;
					}//else role_id
				}//Seatid
				else
				{
				$msg=0;
				}//else Seatid
			}//user_id
			else
			{
			$msg=0;
			}//elseuser_id
		}else
			{
			$msg=0;
			}//if($page_name==1)
	}///encripted_file
	else
	{
	$msg=0;
	}//elseencripted_file
	return($msg);
}
//////////////////////////////////////////////////////////////////
function get_page($submenuid,$mainmenuid,$moduleid)
{
$conn=dbconnect();
$CurPage=basename($_SERVER['PHP_SELF']);
//echo '<br>CurPageno---'.'<br>submenuid---'.$submenuid.'<br>mainmenuid---'.$mainmenuid.'<br>moduleid---'.$moduleid;
	if($submenuid!='0')
	{
	$selected_page=getAfield($conn,"submenufilename","kelerp.submenu","where moduleid='$moduleid' and mainmenuid='$mainmenuid' and submenuid='$submenuid' and activeflag='1'");
	$pages="";
	$pages=explode('/',$selected_page);
	$page_count=count($pages)-1;
	$selected_page=$pages[$page_count];			
	}//if($submenuid!='0')
	else
	{
	$selected_page=getAfield($conn,"mainmenufilename","kelerp.mainmenu","where moduleid='$moduleid' and mainmenuid='$mainmenuid' 
	and  activeflag='1'");//submenuid='$submenuid' and
	$pages="";
	$pages=explode('/',$selected_page);
	//echo '<br>no---'.
	$page_count=count($pages)-1;
	//	echo '<br>selected_page---'.
	$selected_page=$pages[$page_count];
	}//else if($submenuid!='0')
	if($selected_page==$CurPage)
		{
		$page_value=1;
		}
		else
		{
		$page_value=0;
		}
return ($page_value);
}//get_page
?>