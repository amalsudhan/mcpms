<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$fn =	$_GET['funct'];
	$GloId = $_GET['dat'];
	$row_id= $_GET['id'];
	$RetStr="$GloId|";
	$extra_data=$_GET['extra_data'];
	$counter_index =	$_GET['index'];
	$type =	$_GET['type'];
	//$GloId='Load_Invoice_D';
	$newdate=getdbdate($fn);
	$spltdate=explode('-',$newdate);
	$year=$spltdate[0];
	$month=$spltdate[1];
	$day=$spltdate[2];
	$fullamount_year=2400000.00;
	$fullamount_month=200000.00;
	$daydate=$year.'-'.$month.'-'.'01';


   
	
            if($newdate)
            {
                    $Total_thisyear=getAfield($conn,"sum(total)","counter.sales_m","where scheme_type='P' and hold_status!=1 and cancel_flag!=3 and extract(year from bill_date )='$year'");
                    $current_yr_blnce=$fullamount_year-$Total_thisyear;
                    //$Total_thismonth=getafield($conn,"sum(total)","counter.sales_m","where scheme_type='P'and extract(month from bill_date )='$month'");
                    $Total_thismonth=getAfield($conn,"sum(total)","counter.sales_m","where scheme_type='P' and hold_status!=1 and cancel_flag!=3 and bill_date between '$daydate' and '$newdate'");
                    $current_month_blnce=$fullamount_month-$Total_thismonth;
                    $str="";
                    $str="<table width='105%' height='15' bgcolor='#FFFFFA' border='1'>";
                    $str.=" <tr>";
                    $str.=" <td width='105%' ><font size='1'>Purchase Summary as On $fn</font></td>";
                    $str.=" </tr>";
                    $str.=" <tr>";
                    $str.=" <td><font size='1'>Total Purchase This Year : $Total_thisyear</font></td>";
                    $str.=" </tr>";
                    $str.=" <tr>";
                    $str.=" <td><font size='1'>Total Purchase This Month : $Total_thismonth</font></td>";
                    $str.=" </tr>";
                    $str.=" <tr>";
                    $str.=" <td><font size='1'>Current Year Balance : $current_yr_blnce</font></td>";
                    $str.=" </tr>";
                    $str.=" <tr>";
                    $str.=" <td><font size='1'>Current Month Balance : $current_month_blnce</font></td>";
                    $str.=" </tr>";
                    $str.="</table>";
                    
                    $counter_name=getAfield($conn,"counter_name","parameter.counter_m","where counter_index='$counter_index'");
                    if($type=='L')
                    $rslt=pg_query($conn,"select nbillno  from counter.salescountup where  counterid='LP' ");
                    else
                    $rslt=pg_query($conn,"select nbillno  from counter.salescountup where  counterid='PP' ");
                    
                    if($myRow=pg_fetch_object($rslt))
                    $nbillno=$myRow->nbillno;
                    $nxtid=$nbillno+1;
                    if($type=='P')
                    {
                    $billno = 'PP'.'/'.$nxtid;
                    }
                    /*else
                    {
                    $billno = 'LP'.'/'.$nxtid;
                    }*/
                    print("$GloId|@|$str|@|$billno");
                    
            }		

	
?>
