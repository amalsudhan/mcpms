<?php
function datediff($timestamp1,$timestamp2,$interval)
{   //INPUT : Timestamps of two dates,Interval "D" as for days difference
	//Returns Difference as Days/Month/Year
    if($interval=="D")
	{	$diff=$timestamp2-$timestamp1;
		$diff=($diff/86400);
		//print("diff----------".$diff."<br>");
	}
	else if($interval=="M")
	{		
		$y1=(date("Y",$timestamp1))-1;
		$y2=(date("Y",$timestamp2))-1;
		
		$month1=date("m",$timestamp1);
		$month2=date("m",$timestamp2);
		$diff=(($y2*12)+$month2)-(($y1*12)+$month1);
	}
	else if($interval=="Y")
	{	$y1=date("Y",$timestamp1);
		$y2=date("Y",$timestamp2);
		$diff=$y2-$y1;
	}
	return($diff);
}

function BeDateToTimeStamp($dDate)  //Date must be in "dd-mm-yyyy"
{	
	$day=substr($dDate,0,2);
	$month=substr($dDate,3,2);
	$year=substr($dDate,6,4);
	$dTimeStamp=mktime(0,0,0,$month,$day,$year);
	return($dTimeStamp);
}

 //Add No. of Days/Months/Year to Particular Date 
 //Parameters		--> $nTimeStamp = TimeStamp of Date
 //					--> $interval   = "D" for Days
 //					--> $interval   = "M" for Months
 //					--> $interval   = "Y" for Years
 //					--> $number     = count
function dateadd($nTimeStamp,$interval,$number)
{   
    $day=date("d",$nTimeStamp);
	$month=date("m",$nTimeStamp);
	$year=date("Y",$nTimeStamp);
		
    if($interval=="D")
		$newDate=date("d/m/Y",mktime(0,0,0,$month,$day+$number,$year));
	elseif($interval=="M")
		$newDate=date("d/m/Y",mktime(0,0,0,$month+$number,$day,$year));
	elseif($interval=="Y")
		$newDate=date("d/m/Y",mktime(0,0,0,$month,$day,$year+$number));
	return($newDate); 
}

function datesubtract($nTimeStamp,$interval,$number)
{   
    // print("<br>nTimeStamp ******* ".$nTimeStamp);
	$day=date("d",$nTimeStamp);
	$month=date("m",$nTimeStamp);
	$year=date("Y",$nTimeStamp);
		
    if($interval=="D")
		$newDate=date("d/m/Y",mktime(0,0,0,$month,$day-$number,$year));
	elseif($interval=="M")
		$newDate=date("d/m/Y",mktime(0,0,0,$month-$number,$day,$year));
	elseif($interval=="Y")
		$newDate=date("d/m/Y",mktime(0,0,0,$month,$day,$year-$number));
	return($newDate); 
}

function Isleapyear($year)
{
	if($year%100==0)
	{
		if($year%400==0) return(true);
	}
	else if($year%4==0) return(true);
	else return(false);
}
//function for Fd matured amount calculation

function pnrInterest($dbfixeddt,$maturity,$fixedamt,$interest)
{
	$fixeddt=BeDateToTimeStamp($dbfixeddt);
	//print($fixeddt);
	$maturitydt=dateadd(BeDateToTimeStamp($dbfixeddt),"M",$maturity);
	$fdday=datediff($fixeddt,BeDateToTimeStamp($maturitydt),"D");
	$int_1year=$fixedamt*($interest)/100;
	$int_1day=$int_1year/365.25;
	$fd_matureamt=$fdday*$int_1day;
	$mat_amt1=$fixedamt+$fd_matureamt;
	$mat_amt=round($mat_amt1,2);
	return($mat_amt);
}

//function returns the no. of years,months,days between two dates
function act_date_diff($d1,$d2)
{
	$retval="";
	$d1 = (is_string($d1) ? strtotime($d1) : $d1);
	$d2 = (is_string($d2) ? strtotime($d2) : $d2);

	$diff_secs = abs($d1 - $d2);
	$base_year = min(date("Y", $d1), date("Y", $d2));

	$diff = mktime(0, 0, $diff_secs, 1, 1, $base_year);
	$yy = date("Y", $diff) - $base_year;
	$mm = date("n", $diff) - 1;
	$dd = date("j", $diff) - 1;
	$retval="$yy~$mm~$dd";
	return($retval);
}

//$GnDt must be in dd/mm/yyyy format
// It returns true if given date less than or equal to current date. Otherwise it returns false
function CompareGnDtWithCurDt($GnDt)
{
	$CurDt=date('d/m/Y');
	$CurDtTsmp=BeDateToTimeStamp($CurDt);
	$GnDtTsmp=BeDateToTimeStamp($GnDt);
	$DayDiff=datediff($GnDtTsmp,$CurDtTsmp,"D");
	if($DayDiff>=0) return(true);
	else return(false);
}

?>