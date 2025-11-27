<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$fn =	$_GET['funct'];
	$GloId = $_GET['dat'];
	$row_id= $_GET['id'];
	$RetStr="$GloId|";
	$extra_data=$_GET['extra_data'];
	$scheme_id =	$_GET['scheme_id'];
	$type =	$_GET['type'];
	//$GloId='Load_Invoice_D';
	$newdate=getdbdate($fn);
	$spltdate=explode('-',$newdate);
	$year=$spltdate[0];
	$month=$spltdate[1];
	$day=$spltdate[2];

	$daydate=$year.'-'.$month.'-'.'01';

	
          
if($type=='L' )//LOCAL PURCHASE
{
        if($newdate)
        {
                $Total_Scheme_Receipt_Amount=getAfield($conn,"sum(amount)","counter.scheme_amount_receipt","where scheme_type=1 and cancel_flag is null and scheme_id=$scheme_id ");
                $Total_thisyear=getAfield($conn,"sum(total)","counter.sales_m","where scheme_type='L' and hold_status!=1 and cancel_flag!=3 and scheme_index=$scheme_id");
                $current_yr_blnce=$Total_Scheme_Receipt_Amount-$Total_thisyear;
                //$current_yr_blnce=100;
               if($current_yr_blnce<500000)//below 5 lakh
               {
                $font_color="red";
               }else $font_color="";
               
                $str="";
                $str="<table width='50%' height='15' bgcolor='#FFFFFA' border='1'>";
                
                $str.=" <tr>";
                $str.=" <td><font size='3'><b>Balance</b> :</font> <font size='3' color=$font_color> $current_yr_blnce</font><input type='hidden' name='hdn_limit' id='hdn_limit' value='$current_yr_blnce'></td>";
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
                else
                {
                    $rslt=pg_query($conn,"select last_billno,scheme_prefix  from counter.lp_sales_countup  where  scheme_index=$scheme_id ");
	
                    if($myRow=pg_fetch_object($rslt))
                    $nbillno=$myRow->last_billno;
                    $prefix=$myRow->scheme_prefix;
                    
                    $nxtid=$nbillno+1;
                    $billno ='LP'.'/'.$prefix.'/'.$nxtid;
                      
                }
                print("$GloId|@|$str|@|$billno");
                
        }		
}
	
?>
