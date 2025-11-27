<?php
    include("commonfns.php");
	

	$conn = dbconnect();
	$fn =	$_GET['funct'];
	$GloId = $_GET['dat'];
	$RetStr="$fn|";
	
	switch($fn)
	{
		case 'department':
		    $GloIdArr=explode('~',$GloId);
			$GloDep=$GloIdArr[0];
			$GloOff=$GloIdArr[1];//officeid
			if($GloId)
			{ 
				$DeptShrtDes=getAfield($conn,"deptshort","kelerp.department","where deptid=$GloId");
				$RetStr.="$DeptShrtDes|";
				$SecCond=" where officeid=$GloOff";
				if($GloDep)  $SecCond.=" and deptid=$GloDep";
				$SQR=pg_query($conn,"select * from kelerp.section $SecCond order by sectionname");
				if($SQR)
				{
					if(pg_num_rows($SQR))
					{
						while($rows=pg_fetch_object($SQR))
						{
							$secname=$rows->sectionname;
							$secid=$rows->sectionid;
							$RetStr.="$secid~$secname~";
						}
					}
				}
				
			}
			$RetStr.="|";
			print($RetStr);
			break;
	  case 'section':
			$GloIdArr=explode('~',$GloId);
			$GloSec=$GloIdArr[0];
			$GloOff=$GloIdArr[1];//officeid
			$GloDep=$GloIdArr[2];//
			if($GloSec && $GloDep)
			{
				$SecShrtDes=getAfield($conn,"secshort","kelerp.section","where sectionid=$GloSec and officeid=$GloDep");
				$RetStr.="$SecShrtDes|";
				if($GloOff && $GloDep && $GloSec) $SeatCon=" where officeid=$GloOff and deptid=$GloDep and sectionid=$GloSec";
				if($GloOff && $GloDep && !$GloSec) $SeatCon=" where officeid=$GloOff and deptid=$GloDep";
				if($GloOff && !$GloDep && !$GloSec) $SeatCon=" where officeid=$GloOff";
				if(!$GloOff && !$GloDep && !$GloSec) $SeatCon=" ";
				$SQR=pg_query($conn,"select * from kelerp.seat $SeatCon order by seatname");
				if($SQR)
				{
					if(pg_num_rows($SQR))
					{
						while($rows=pg_fetch_object($SQR))
						{
							$seaname=$rows->seatname;
							$seaid=$rows->seatid;
							$RetStr.="$seaid~$seaname~";
						}
					}
				}
			}
			$RetStr.="|";
			print($RetStr);
			break;
		
		case 'seat':
			$GloIdArr=explode('~',$GloId);
			$GloSec=$GloIdArr[2];
			$GloDep=$GloIdArr[1];
			$GloSeat=$GloIdArr[0];
			if($GloSeat && $GloDep)
			{
				$SecShrtDes=getAfield($conn,"seatshort","kelerp.seat","where seatid=$GloSeat and officeid=$GloDep");
				$RetStr.="$SecShrtDes|";
			}
			$RetStr.="|";
			print($RetStr);
			break;
			
			default : break ;
	}		
	
	
?>
