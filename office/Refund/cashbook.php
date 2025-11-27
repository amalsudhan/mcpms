<?php
	if(!isset($_SESSION)) session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	
	$conn= dbconnect();
	$curnt_date=date('d/m/Y');	 
	$type=isset($_POST['cbotype']) && trim($_POST['cbotype'] )? test_input($_POST['cbotype']) :'';
	/*if($type=="Date")
	{
       $date_d=isset($_POST['date_dt']) && trim($_POST['date_dt'] )? test_input($_POST['date_dt']) :'';
	   if($date_d) $date_d=getdbdate($date_d); else $date_d="";
	}*/
	if($type=="Month")
	{
       $startdate=isset($_POST['start_dt']) && trim($_POST['start_dt'] )? test_input($_POST['start_dt']) :'';
	   if($startdate) $startdate=getdbdate($startdate); else $startdate="";
	   $enddate=isset($_POST['end_dt']) && trim($_POST['end_dt'] )? test_input($_POST['end_dt']) :'';
	   if($enddate) $enddate=getdbdate($enddate); else $enddate="";
	   $newDatestart = date("d-m-Y", strtotime($startdate));
	   $newDateend = date("d-m-Y", strtotime($enddate));
	}
	/*if($type=="Year")
	{
       $year=isset($_POST['year_sel']) && trim($_POST['year_sel'] )? test_input($_POST['year_sel']) :'';	  
	   $year_s1="01/04/".$year;
	   $year2=$year+1;
	   $year_s2="31/03/".$year2;
      
	   if($year_s1) $year_s1=getdbdate( $year_s1); else  $year_s1="";
	   if($year_s2) $year_s2=getdbdate( $year_s2); else  $year_s2="";
	   // echo $year_s2;
		// echo $year_s1;
	}  */
	?>
<html >
        <link rel="stylesheet" href="../css/jquery.css">
        <link type="text/css" rel="stylesheet" href="../css/extstyle.css">
        <link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
        <link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
        <link type="text/css"  rel="stylesheet" href="../css/mcpmsstyle.css">
        <link type="text/css"  rel="stylesheet" href="../js/jscalendar/calendar-win2k-cold-2.css">
<head>
		<title>MCPMS</title>
	    <script src="../js/jquery2.js"></script>
	    <script src="../js/jquery3.js"></script>
	    <script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	    <script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
        <script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	    <script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
        <script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
		<script type="text/javascript">
		function go_pdf()
		{
					window.open ('cashbook_pdf.php');
		}
		function go_excel()
		{
					window.open ('cashbook_excel.php');
		}
        </script>
        <script type="text/javascript">
		/*function fullvalid()
		{*/
			/*	  			
		    var fdate=document.getElementById("fromdate").value;
			var tdate=document.getElementById("todate").value;
			   if(!fdate)
			   {
                   alert("Please enter Date");
				   document.getElementById("fromdate").focus();
			       return false;
			   }   
			    if(!tdate)
			   {
                   alert("Please enter Date");
				   document.getElementById("todate").focus();
			       return false;
			   }   
		}
*/
        
       function clearsearch()
	   {
		  window.parent.location.href='cashbook.php';
	   }
       </script>
</head>
	
<body>
	<form action=""  method="post"  id="frm"  name ="frm">
	<?php MasterPageHeader("../");?>
		<br><br><br><br>
	  <table  class="tb_main1m" width="108%" cellpadding="3" cellspacing="3" border="0" align="middile" margin="2%">
          <tr class="headerrow">
            <td colspan="3">Cash Book</td>
          </tr>
          <tr>
            <td width="2%" height="275">&nbsp;</td>
            <td width="96%" class="labels">	<fieldset class="fieldsetnew1"  style="width:auto " >
          <table width="77%" height="29">
          <tr>
            <td width="25%" height="16"><legend>Search </legend></td>
          </tr>
          </table>
        <table width="664" height="114" border="0">
            <tr>
              <td width="230"><div align="right"><font class="style22">Type</font></div></td>
              <td width="7"><div align="center">:</div></td>
            <td width="135"><select name="cbotype" class="cbostyle2" onChange="submit(this.form)">
                  <option value="0">--select--</option>
                  <option value="Month" <?php if($type=="Month") print("selected"); ?>>Month</option>
                  
                              </select>
                &nbsp;</td>
              <td width="38">&nbsp;</td>
              <td width="232">&nbsp;</td>
            </tr>
            <tr>
              <td colspan="5"><?php
					if($type=="Month")
					{
				?>
                  <table width="96%" border="0" cellpadding="0" cellspacing="0">
                    <tr>
                      <td width="232" height="31"><div align="right"><font class="style22">Start Date</font></div></td>
                      <td width="12" align="center"><strong>&nbsp;:&nbsp;</strong></td>
                      <td colspan="2"><input name="start_dt" type="text" id="start_dt" value="<?Php if($startdate) echo $newDatestart; else echo $curnt_date ?>"size="12" maxlength="10" onBlur="checkDate(this);"  onpaste="return false" onKeyPress="return numeric(event);">
                        <img src="../images/cal.gif" alt="" width="20" height="18" border="0" align="absmiddle" id="cal1"/> 
			<script type="text/javascript">
				Calendar.setup({
				inputField : "start_dt",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			  </script></td>
                    </tr>
                    <tr>
                      <td>&nbsp;</td>
                      <td><div align="right"></div></td>
                      <td height="27" align="center" valign="middle"><select name="mon_sel" id="mon_sel" onChange="goenable(document.frm.cboDtContn.value);">
                        <option value="2" <?php if($DateSel=='2') print("selected"); ?>>Between</option>
                      </select></td>
                      <td width="208">&nbsp;</td>
                    </tr>
                    <td width="232" height="31"><div align="right"><font class="style22">End Date</font></div></td>
            <td width="12" align="center"><strong>&nbsp;:&nbsp;</strong></td>
                      <td width="182"><input name="end_dt" type="text" id="end_dt" value="<?Php if($enddate) echo $newDateend; else echo $curnt_date ?>" size="12" maxlength="10" onBlur="checkDate(this);"  onpaste="return false" onKeyPress="return numeric(event);">
                        <img src="../images/cal.gif" alt="" width="20" height="18" border="0" align="absmiddle" id="cal12"/> 
                      <script type="text/javascript">
				Calendar.setup({
				inputField : "end_dt",
				ifFormat : "%d/%m/%Y",
				button : "cal12"
				}); 
			  </script></td>
                      <td>&nbsp;</td>
                    </tr>
                  </table>
                <?php
						}
				?>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
   
                </table></td>
            </tr>
            <tr>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td colspan="3"><input type="submit" name="btn_show" id="btn_show" value="Show" class="button" onClick="return fullvalid();">
                  <input type="submit" name="btn_clear" id="btn_clear" value="Clear" class="button" onClick="return clearsearch();"></td>
            </tr>
          </table>
		</fieldset></td>
    <td width="2%">&nbsp;</td>
  </tr>
</table>
    </form>
<br>

<div style="width:100% " align="right">
<img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "onClick="go_pdf();">&nbsp;
<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel();">&nbsp;&nbsp;</div>
<table width="856" height="30" border="1">
      <!--    <tr>
            <th scope="col">Sl.No</th>
            <th scope="col">Date </th>
            <th scope="col">Amount</th>
          </tr>
  </tr>-->
		 
  <?php 
			 
  
   if(isset($_REQUEST['btn_show']))
    {
	function dayCount($from, $to)
		  {
				$first_date = strtotime($from);
				$second_date = strtotime($to);
				$offset = $second_date-$first_date; 
				return floor($offset/60/60/24);
        }
			
	  if($type=="Month")
	  {
			
		   $setdate='2017-01-22';
		   $_SESSION['setdate'] = $setdate;
		   $_SESSION['startdate'] = $startdate;
		   $_SESSION['enddate'] = $enddate;
			 $total_hand=0;
		   $open_bal=0;
		   $close_bal=0; 
		   $days=dayCount($setdate,$startdate); 
		   for($j=0;$j<$days;$j++)
		   {
		    //echo "<br>"."haiiiiiiiiiii".$j;
		    $open_bal=$open_bal+$close_bal;
			//echo "<br>"."<br>"."Opening Balance--------------------------------".$open_bal;
			$close_bal=0;
			
		  
		     $sel="select sum(amount) as tot from  accounts.cash_to_refund_d where rdate='$setdate' ";//refno_index is not null
			 				
				    $res=pg_query($conn,$sel);
					$row=pg_fetch_object($res);
					$am=$row->tot;
			$sel_main_amt="select sum(refund_amount) as amt from counter.refund_m where refund_date='$setdate' ";
						
					$selmainsult=pg_query($conn,$sel_main_amt);
					$rowresultmain=pg_fetch_object($selmainsult);
					$main_amt=$rowresultmain->amt;
					
				$close_bal=($open_bal+($am-$main_amt));
					 
					 
					  $date = new DateTime($setdate);
					  $date->modify('+1 day');
					  $setdate=$date->format('Y-m-d');	
					  
					 $open_bal=0;
					
		   //echo "<br>"."<br>"."Opening Balance--------------------------------of 29-01-2017".$open_bal=($am)-($main_amt+$petty_amt+$refund_amt);
					
					
		   } 
		   
		 $open_bal=$close_bal;
		//  echo "<br>"."-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------"; 
		    
		   $days=dayCount($startdate,$enddate); 
			$days=$days+1;   
		   
	for($i=0;$i<$days;$i++)
		   { 
		     $tot_amount=0;  $tot_refund_amount=0; 
			 
		    //echo "<br>"."<br>"."Opening Balance--------------------------------".$open_bal=($amount1+$amount2+$amount3+$amount4)-($main_amt+$petty_amt+$refund_amt);
			
			echo "<br>"."<br>"."Opening Balance======================". $open_bal;
			//$close_bal
			echo "<br>";
			echo "<br>";
            
			  
			  
				
				//echo "<br>"."<br>"."Opening Balance--------------------------------".$open_bal=($tot_amount)-($tot_refund_amount);
			    echo "<br>";
			    echo "<br>";
			 // $tot_amount=0;  $tot_refund_amount=0;  $closing_bal=0;  $open_bal=0;
		     // echo "<br>".$i;
			  echo "<br>";
			 $sql="select * from  accounts.cash_to_refund_d where rdate='$startdate' ";//refno_index is not null
			 $result=pg_query($conn,$sql);
			
				while($row=pg_fetch_object($result))
				{
				    $amount=$row->amount;
					$tot_amount=$tot_amount+$amount;
				    $refno=$row->refno;
					$person=getAfield($conn,"person","accounts.daily_expense_d","where refno='$refno'");
					echo "<br>"."Received from Main Cash-------------------------------------------------".$amount;
					echo "<br>".$person."-------------------------------------------------";
					//echo "<br>".$tot_amount;
					 echo "<br>";
					 echo "<br>";
				}
				
				$selrefund="select refund_amount,billno from counter.refund_m where refund_date='$startdate' ";//refund_index is not null and refund_date is not null
				$result1=pg_query($conn,$selrefund);
					 while($rows1=pg_fetch_object($result1))
					 {
					   $refund_amount=$rows1->refund_amount;
					   $tot_refund_amount= $tot_refund_amount+$refund_amount;
					   $billno=$rows1->billno;
					   echo "<br>"."Refund Bill Counter ".$billno."-------------------------".$refund_amount;
					   
					}
					
					echo "<br>";
					echo "<br>";
					echo "<br>"."Total Receipt-------------------------------------------".$tot_amount;
					echo "<br>"."Total Expenses----------------------------------------".$tot_refund_amount; 
					echo "<br>"."Closing Balance--------------------------------------".$closing_bal=($tot_amount-$tot_refund_amount)+($open_bal);
					echo "<br>";
					echo "<br>";
					echo "<br>";
					echo "<br>";
					
					$open_bal=$closing_bal;
			
			 		  $date = new DateTime($startdate);
					  $date->modify('+1 day');
					  $startdate=$date->format('Y-m-d');	
	        }
		}
	 
	}

			
			?>
</table>
</form>
</body>
</html>

