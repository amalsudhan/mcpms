<?php
function getscreenX()
{
	if($_SESSION['scrX']>=640) 
		return($_SESSION['scrX']);
	else
		 return(800);
}

function getscreenY()
{
	if($_SESSION['scrY']>=480)
		 return($_SESSION['scrY']);
	else
		 return(600);	
}

function getbodycolour()
{
	return("#EFF6FF");//DDD2D6 A3C2C2 F7F5DE
}

function ListHeadColour()
{
	return("#0868A8");
}

function ListHeadFontColour()
{
	return("#ffffff");
}

function ListPageColour()
{
	return("#946C54");
}

function BtnBgColour()
{
	return("#946C54");
}

function FirstRowColour()
{
	return("#FFFFFF");
}

function NextRowColour()
{
	return("#F1F8FC");
}
//=============================================================================================================
//The Function getcurrentuser is written to get the current login user
//Return Value:
//			This function returns the current login user
//			Otherwise it returns blank
//==============================================================================================================
function getcurrentuser() 
{
	if(isset($_SESSION["cul_login"])) return($_SESSION["cul_login"]);
	else return("");
}

//=============================================================================================================
//The Function getCurrentUserID is written to get the current user's ID
//Return Value:
//			This function returns current user's ID
//			Otherwise it returns zero
//==============================================================================================================
function getCurrentUserID() 
{
	$connection=dbconnect();
	$cuser=getcurrentuser();
	if($cuser)
	{
		$qry="select userindex from security.users where username='$cuser'";
		//print($qry);
		$rslt=pg_query($connection,$qry);
		if(pg_num_rows($rslt))
		{
			$row=pg_fetch_object($rslt);
			return($row->userindex);
		}
		else return(0);
	}
	else return(0);
}

//=============================================================================================================
//The Function getAllUserNames is written to get all user names
//Return Value:
//			This function returns all user names as an array
//==============================================================================================================
/*function getAllUserNames() 
{
    $allusename="";
	$count="";
	$connection=dbconnect();
	$qry="select username from administration.users order by username";
	$rslt=pg_query($connection,$qry);
	if(pg_num_rows($rslt))
	{
		while($rows=pg_fetch_object($rslt))
	 	{
			$allusename=$allusename.$rows->username.",";
			$count=$count+1;
	 	}						
	}  
	return($count.",".$allusename);
}*/

//=============================================================================================================
//The Function getuserlogstatus is written to check the login status of the user
//==============================================================================================================
function getuserlogstatus($user) 
{
	if($user==(getcurrentuser())) 
		return true;
	else 
		return false;
}


//=============================================================================================================
//The Function getAllDistricts is written to get all district codes as an array
//Return Value:
//			This function returns all district codes as an array
//==============================================================================================================
function getAllDistricts() 
{
	$count=0;
	$codearray="";
	$connection=dbconnect();
	$qry="select distcode,distname from security.district order by distcode";
	$rslt=pg_query($connection,$qry);
	if(pg_num_rows($rslt))
	{
		$flag=false;
		while($rows=pg_fetch_object($rslt))
		{
			if($flag==true) 
			{
				$codearray=$codearray.",";
				$flag=false;
			}
			$distcode=$rows->distcode;
			$distname=$rows->distname;
			$codearray=$codearray.$distcode.",".$distname;
			$flag=true;
		}
	}
	return($codearray);
}

//=============================================================================================================
//The Function districtindex2code is written to get the districtcode(01,02,....) of the the given districtindex
//Parameters:
//			$index 	:  District Index
//Return Value:
//			This function returns districtcode if a district exist with given index
//			Otherwise it returns blank
//==============================================================================================================

function districtindex2code($index,$Condn)
{
	$connection=dbconnect();
	if($index)
	{
		$Qry="select tempdistcode from security.district where distcode=$index $Condn";
		$Rslt=pg_query($connection,$Qry);
		if(pg_numrows($Rslt))
		{
			$row=pg_fetch_object($Rslt);
			$distcode=$row->tempdistcode;
		}
		else $distcode="";
	}
	else $distcode="";
	return($distcode);
}

function getAllDistrictShortName() // Return All district Short names
{
	$count=0;
	$codearray="";
	$connection=dbconnect();
	$qry="select distshortname from administration.district";
	$rslt=pg_query($connection,$qry);
	if(pg_num_rows($rslt))
	{
		while($rows=pg_fetch_object($rslt))
		{
			$distsname=$rows->distshortname;
			$codearray=$codearray.$distsname.",";
			$count=$count+1;
		}
	}
	return($count.",".$codearray);
}

function getname($table,$code,$fieldname,$fieldcode) // Function to get the name of a field 
{													 // if the code is given
	$connection=dbconnect();						 // Entered Code is Character Type
	$qry="select $fieldname from $table where $fieldcode='$code'";
	//print($qry);
	$rslt=pg_query($connection,$qry);
	if(pg_num_rows($rslt))
	{
		$row=pg_fetch_object($rslt);
		$value=$row->$fieldname;
		return($value);
	}
	else 
		return("");
}

function getnameint($table,$code,$fieldname,$fieldcode) // Function to get the name of a field 
{													    // if the code is given
	$connection=dbconnect();
	$qry="select $fieldname from $table where $fieldcode=$code";
	//print($qry."<br>");
	$rslt=pg_query($connection,$qry);
	if(pg_num_rows($rslt))
	{
		$row=pg_fetch_object($rslt);
		$value=$row->$fieldname;
		return($value);
	}
	else
		 return("");
}

function chkrowexist($field,$table,$condition) // Function to check if any row exist in a table
{
	$connection=dbconnect();
	$qry="select $field from $table $condition";
	//print($qry);
	$rslt=pg_query($connection,$qry);
	if(pg_num_rows($rslt)) 
		return(true);
	else
		return(false);
}

function getMonthNames()
{
	$allmonth="January,February,March,April,May,June,";
	$allmonth.="July,August,September,October,November,December";
	return($allmonth);
}

function getMonthNamesWithCode()
{
	$MonthList="JANUARY~01~FEBRUARY~02~MARCH~03~APRIL~04~MAY~05~JUNE~06~JULY~07~AUGUST~08";
	$MonthList.="~SEPTEMBER~09~OCTOBER~10~NOVEMBER~11~DECEMBER~12";
	return($MonthList);
}

function getMonthNamesWithCode4FinancialYear()
{
	$MonthList="APRIL~04~MAY~05~JUNE~06~JULY~07~AUGUST~08~SEPTEMBER~09~OCTOBER~10";
	$MonthList.="~NOVEMBER~11~DECEMBER~12~JANUARY~01~FEBRUARY~02~MARCH~03";
	return($MonthList);
}

function getenddate($Year,$Month)
{
	if($Month=='01' || $Month=='03' || $Month=='05' || $Month=='07' || $Month=='08' || $Month=='10' || $Month=='12')
		$LastDt='31';
	else if($Month=='04' || $Month=='06' || $Month=='09' || $Month=='11')
		$LastDt='30';
	else if($Month=='02')
	{
		if(Isleapyear($Year))
			$LastDt='29';		
		else
			$LastDt='28';
	}
	$EndDt="$LastDt/$Month/$Year";
	return($EndDt);
}

function fillcombowithmonth($selmonth)
{
//print("selmonth.....".$selmonth);
	$allmonth=getMonthNames();//function to get MonthNames
	$montharray=explode(",",$allmonth);
	$monthcount=count($montharray);
	for($i=0;$i<=$monthcount-1;$i++)
	{
		if($selmonth)
		{
			if($montharray[$i]==$selmonth)
				print("<option selected>$montharray[$i]</option>");
			else
				print("<option>$montharray[$i]</option>");
		}
		else
			print("<option>$montharray[$i]</option>");	
	}
}

//function to get the Month in letters if corresponding number is given(01 to 12)
function getMonthName($monthNo)
{
	if($monthNo=="01") $monthnamme="January";
	else if($monthNo=="02")	$monthnamme="February";
	else if($monthNo=="03")	$monthnamme="March";
	else if($monthNo=="04")	$monthnamme="April";
	else if($monthNo=="05")	$monthnamme="May";
	else if($monthNo=="06")	$monthnamme="June";
	else if($monthNo=="07")	$monthnamme="July";
	else if($monthNo=="08")	$monthnamme="August";
	else if($monthNo=="09")	$monthnamme="September";
	else if($monthNo=="10")	$monthnamme="October";
	else if($monthNo=="11")	$monthnamme="November";
	else if($monthNo=="12")	$monthnamme="December";
	else $monthnamme="";
	return($monthnamme);
}
//function to get the Month number if corresponding name is given(01 to 12)
function getMonthCode($monthNm)
{
	if($monthNm=="January") $monthNo="01";
	else if($monthNm=="February")$monthNo="02";
	else if($monthNm=="March")$monthNo="03";
	else if($monthNm=="April")$monthNo="04";
	else if($monthNm=="May")$monthNo="05";
	else if($monthNm=="June")$monthNo="06";	
	else if($monthNm=="July")$monthNo="07";
	else if($monthNm=="August")$monthNo="08";
	else if($monthNm=="September")$monthNo="09";
	else if($monthNm=="October")$monthNo="10";
	else if($monthNm=="November")$monthNo="11";
	else if($monthNm=="December")$monthNo="12";
	else $monthNo="";
	return($monthNo);
}
function getMonthCodestr()
{
	$monthNo="01~02~03~04~05~06~07~08~09~10~11~12";
	return($monthNo);
}

function getactualcode($string,$length)
{
	for($i=0;$i<$length;$i++) $string="0".$string;
	$length1=strlen($string);	
	$actstr=substr($string,$length1-$length,$length);
	return($actstr);
}

function getrowlimit4qry()
{
	$connection=dbconnect();
	$RecLmtRow=pg_fetch_object(pg_query($connection,"select rowcount from administration.systemparameter where purpose='query'"));
	if($RecLmtRow->rowcount) 
	{
		$RowLmt4qry=trim($RecLmtRow->rowcount);
		//print("RowLmt4qry---------->".$RowLmt4qry);		
	}
	return($RowLmt4qry);
}

function getrowlimit4display()
{
	$connection=dbconnect();
	$RecLmtRow=pg_fetch_object(pg_query($connection,"select rowcount from administration.systemparameter where purpose='display'"));
	if($RecLmtRow->rowcount) $RowLmt4display=$RecLmtRow->rowcount;
	return($RowLmt4display);
}

function getrowlimit4print()
{
	$connection=dbconnect();
	$RecLmtRow=pg_fetch_object(pg_query($connection,"select rowcount from administration.systemparameter where purpose='printfmt'"));
	if($RecLmtRow->rowcount) $RowLmt4print=$RecLmtRow->rowcount;
	return($RowLmt4print);
}

function getDistcodeFromOffice($Officeid)
{
	$connection=dbconnect();
	$retval=NULL;
	$sql="select distcode from security.officedetails where officeid=$Officeid";
	//echo $sql."<br>";
	$result=pg_query($connection,$sql);
	while($row=pg_fetch_object($result))
	{
		$retval=$row->distcode;
	}
	return($retval);
}

function getcurrentitem() 
{
	$item=getcurrentitemcode();
	if($item) 
		$distname=getname("administration.district",$item,"distname","distcode");
	else 
		$distname="";
	return($distname);
}
//=============================================================================================================
//The Function getcurrentitemcode is written to get current district code
//Return Value:
//			This function returns the current district code
//==============================================================================================================
function getcurrentitemcode() 
{
	if(isset($_SESSION['dc'])) 
		return($_SESSION['dc']);
	else 
		return("");
}
function gennumvlg($villagecode)
{
	$connection=dbconnect();
	$sql3="select villagename from administration.village where villagecode=$villagecode";
	$rslt3=pg_query($connection,$sql3);
	if($rw1=pg_fetch_object($rslt3)) $vcode=$rw1->villagename;
	return ($vcode);
}

function getDistrictShortNm($districtcode)
{
	$connection=dbconnect();
	$DistShortname="";
	$sql="select distshortname from security.district where distid=$districtcode";
	//print($sql);
	$Rslt=pg_query($connection,$sql);
	if(pg_num_rows($Rslt))
	{
		$Row=pg_fetch_object($Rslt); 
		$DistShortname=trim($Row->distshortname);
	}
	return($DistShortname);
}
function GetFreezingDate($SelOffice)//GetTransactionDate
{
	$connection=dbconnect();
	$FreezingDate=getname('accounting.transstatus',$SelOffice,'freezingdate','officecode');
    if($FreezingDate) $Freezdtdisp=getdisplaydate($FreezingDate);
	return($Freezdtdisp);
}

function CheckTransactnBeginflag($SelOffice)
{
	$connection=dbconnect();
	$DayBeginFg=getname('accounting.transstatus',$SelOffice,'daybeginflag','officecode');
	return($DayBeginFg);
	//return('t');
}

function CheckTransactnStatus($TransDt,$SelOffice)
{
	$ret=0;
	$temp = CheckTransactnBeginflag($SelOffice); 
	if($temp == 't')
	{
		$FreezeDt=GetFreezingDate($SelOffice);
		//print("Transdate.......".$TransDt."<br>");
		//print("FreezeDt.......".$FreezeDt."<br>");
		if(BeDateToTimeStamp($TransDt)<BeDateToTimeStamp($FreezeDt)) $ret=10;
		else $ret=1;
	
	}
	else $ret=9;
	return($ret);	
}

function getcodefromint($table,$code,$fieldname,$fieldcode) // Function to get the code of a field 
{													    	// if the index is given
	$connection=dbconnect();
	$qry="select $fieldname from $table where $fieldcode=$code";
	//print($qry);
	$rslt=pg_query($connection,$qry);
	if(pg_num_rows($rslt))
	{
		$row=pg_fetch_object($rslt);
		$value=$row->$fieldname;
		return($value);
	}
	else
		 return("");
}
function get_member_max_age_limit($Memregid)
{
	//return(get_max_age_limit(getMemberRegnType($Memregid)));
	return(55);
	
}

function get_max_age_limit($RegnType)
{
	 return(55);
}

function get_member_min_age_limit($Memregid)
{
	return(18);
}

function get_min_age_limit($RegnType)
{
	 return(18);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
function TogetLastPaidAkshayaNameFromMemregId11($MemRegId)
{
	$connection=dbconnect();
	$LstPaidCntrQry="select centrecode from akshayaremittance.contributionreceipt where  memregid=$MemRegId and ";
	$LstPaidCntrQry.="transdt in (select max(transdt) from akshayaremittance.contributionreceipt where memregid=$MemRegId )";
	//print($LstPaidCntrQry);
	$LstPaidCntrQryRslt=pg_query($connection,$LstPaidCntrQry);
	if(pg_num_rows($LstPaidCntrQryRslt))
	{
		$LstPaidCntrRws=pg_fetch_object($LstPaidCntrQryRslt);
		$centrecode=$LstPaidCntrRws->centrecode;
		if($centrecode>0)
		{
		$AkshayaName=TogetAkshyanameFromIndex($centrecode);
		}
		
	}
	return($AkshayaName);
}
function GetRegnNameFromTypeEnglish($RegnType) 
	{
		if($RegnType==1) return("Abroad");
		if($RegnType==2) return("Returned");
		if($RegnType==3) return("Out Side Kerala");
	}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function kel_addslashes_db($string)
{ 	
	//include("../Specific/sitename.php");
	$_SESSION['cul_site']="Keltron";
	$cul_site=$_SESSION['cul_site'];
	if($cul_site=="Data Centre")
	{
		$str=addslashes($string);
	}
	else
	{
		$str=$string;
	}
	return $str;
}
//String Convertion
function replacestring($string)
{
	$connection=dbconnect();
	$sql="select name from administration.tablestring order by strcode";
	$rslt=pg_query($connection,$sql);
	$num=pg_numrows($rslt);
	for($i=0;$i<pg_numrows($rslt);$i++)
	{
		$content=pg_fetch_array($rslt,$i);
		$array1[$i]=$content[0];
		//echo $array1[$i];
	}
	$sql2="select rname from administration.tablestring order by strcode";
	$rslt2=pg_query($connection,$sql2);
	$num2=pg_numrows($rslt2);
	for($x=0;$x<pg_numrows($rslt2);$x++)
	{
		$content2=pg_fetch_array($rslt2,$x);
		$array2[$x]=$content2[0];
	}
	$rstring = str_replace($array1, $array2, $string);
	return $rstring;
}

function getOfficecode2officer($officecode)
{
	$connection=dbconnect();
	$officername=NULL;
	if($officecode)
	{
		$sql="select officername from administration.officedetails where officecode='$officecode'";
		$result=pg_query($connection,$sql);
		if($row=pg_fetch_object($result))
		{
			$officername=$row->officername;	
		}
	}
	return($officername);
}

function replace_chil_ra($text)
{
		$text=str_replace('?','',$text);
		return($text);
}

function GetOffice_website($Officecode)
{
	$connection=dbconnect();
	$retval=NULL;
	if($Officecode)
	{
		$sql="select offweb from administration.officedetails where officecode='$Officecode'";
		$result=pg_query($connection,$sql);
		if($row=pg_fetch_object($result))
		{
			$retval=trim($row->offweb);
		}
	}
	return($retval);
}

function GetOffice_Address($Officecode)
{
	$connection=dbconnect();
	$retval=NULL;
	if($Officecode)
	{
		$sql="select offaddress from administration.officedetails where officecode='$Officecode'";
		$result=pg_query($connection,$sql);
		if($row=pg_fetch_object($result))
		{
			$retval=trim($row->offaddress);
		}
	}
	return($retval);
}

function GetOffice_Phone($Officecode)
{
	$connection=dbconnect();
	$retval=NULL;
	if($Officecode)
	{
		$sql="select offphone from administration.officedetails where officecode='$Officecode'";
		$result=pg_query($connection,$sql);
		if($row=pg_fetch_object($result))
		{
			$retval=trim($row->offphone);
		}
	}
	return($retval);
}

function GetOffice_Email($Officecode)
{
	$connection=dbconnect();
	$retval=NULL;
	if($Officecode)
	{
		$sql="select offemail from administration.officedetails where officecode='$Officecode'";
		$result=pg_query($connection,$sql);
		if($row=pg_fetch_object($result))
		{
			$retval=trim($row->offemail);
		}
	}
	return($retval);
}

function getTypeDesc($typecode)
{
	$connection=dbconnect();
	$retval=NULL;
	if($typecode)
	{
		$sql="select typedesc from types where typecode=$typecode";
		$result=pg_query($connection,$sql);
		if($row=pg_fetch_object($result))
		{
			$retval=$row->typedesc;
		}
	}
	return($retval);
}

function getMonthDesInMal($RegMonthNo)
{
	switch($RegMonthNo)
	{
		case '01':
			$strno="str1";
			break;		
		case '02':
			$strno="str2";
			break;
		case '03':
			$strno="str3";
			break;			
		case '04':
			$strno="str4";
			break;
		case '05':
			$strno="str5";
			break;		
		case '06':
			$strno="str6";
			break;
		case '07':
			$strno="str7";
			break;			
		case '08':
			$strno="str8";
			break;
		case '09':
			$strno="str9";
			break;		
		case '10':
			$strno="str10";
			break;
		case '11':
			$strno="str11";
			break;		
		case '12':
			$strno="str12";
			break;
		default :
			$strno="";
	}
	$connection=dbconnect();
	$retval=NULL;
	return($retval);
}

function talukid2code($index)
{
	$connection=dbconnect();
	$Qry="select talukabr from administration.taluk where talukcode=$index";
	//print($Qry);
	$Rslt=pg_query($connection,$Qry);
	if(pg_numrows($Rslt))
	{
		$row=pg_fetch_object($Rslt);
		$talukcode=$row->talukabr;
	}
	else
		$talukcode="";
	return($talukcode);
}
function distnmfrmcode($distindex)
{
	$connection=dbconnect();
	$Qry="select distname from administration.district where distcode=$distindex";
	//print($Qry);
	$Rslt=pg_query($connection,$Qry);
	if(pg_numrows($Rslt))
	{
		$row=pg_fetch_object($Rslt);
		$distname=$row->distname;
	}
	else
		$distname="";
	return($distname);
}

function taluknmfrmcode($distindex,$talindex)
{
	$connection=dbconnect();
	$Qry="select talukname from administration.taluk where distcode=$distindex and talukcode=$talindex";
	//print($Qry);
	$Rslt=pg_query($connection,$Qry);
	if(pg_numrows($Rslt))
	{
		$row=pg_fetch_object($Rslt);
		$talname=$row->talukname;
	}
	else
		$talname="";
	return($talname);
}

function villnmfrmcode($talindex,$villindex)
{
	$connection=dbconnect();
	$Qry="select villagename from administration.village where talukcode=$talindex and villagecode=$villindex ";
	//print($Qry);
	$Rslt=pg_query($connection,$Qry);
	if(pg_numrows($Rslt))
	{
		$row=pg_fetch_object($Rslt);
		$villname=$row->villagename;
	}
	else
		$villname="";
	return($villname);
}
function getpensionage()
{
	$connection=dbconnect();
	$PensionAgeRow=pg_fetch_object(pg_query($connection,"select pensionage from administration.systemparameter"));
	if($PensionAgeRow->pensionage) $PensionAge=$PensionAgeRow->pensionage;
	return($PensionAge);
}

?>