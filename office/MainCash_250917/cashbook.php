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
		function clearsearch()
	      {
		     window.parent.location.href='cashbook.php';
	      }
		
		
		    /*var fdate=document.getElementById("fromdate").value;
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
			   }   */
		
		 
        </script>
</head>
<body>
 <form action=""  method="post"  id="frm"  name ="frm">
	<?php MasterPageHeader("../");?>
	 <br><br><br><br>
	 <table  class="tb_main1m" width="108%" cellpadding="3" cellspacing="3" border="0" align="middile" margin="2%">
       <tr class="headerrow"><td colspan="3">Cash Book</td></tr>
       <tr><td width="2%" height="275">&nbsp;</td>
       <td width="96%" class="labels">	<fieldset class="fieldsetnew1"  style="width:auto " >
          <table width="77%" height="29"><tr><td width="25%" height="16"><legend>Search </legend></td></tr></table>
		  
             <table width="664" height="114" border="0">
			 <!------------------------------------------------------------------------------------->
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
            <td colspan="5"><?php if($type=="Month"){ ?>
			
               <table width="96%" border="0" cellpadding="0" cellspacing="0">
			   <!------------------------------------------------------------------------------------->
                    <tr>
						  <td width="232" height="31"><div align="right"><font class="style22">Start Date</font></div></td>
						  <td width="12" align="center"><strong>&nbsp;:&nbsp;</strong></td>
						  <td colspan="2"><input name="start_dt" type="text" id="start_dt" value="<?Php echo $curnt_date ?>"size="12" maxlength="10" onBlur="checkDate(this);"  onpaste="return false" onKeyPress="return numeric(event);">
						  <img src="../images/cal.gif" alt="" width="20" height="18" border="0" align="absmiddle" id="cal1"/> 
							<script type="text/javascript">
								Calendar.setup({
								inputField : "start_dt",
								ifFormat : "%d/%m/%Y",
								button : "cal1"
								}); 
							  </script>
						  </td>
                    </tr>
					<!------------------------------------------------------------------------------------->
                    <tr>
						  <td>&nbsp;</td>
						  <td><div align="right"></div></td>
						  <!--<td height="27" align="center" valign="middle"><select name="mon_sel" id="mon_sel" onChange="goenable(document.frm.cboDtContn.value);">
							<option value="2" <?php if($DateSel=='2') print("selected"); ?>>Between</option>
						  </select></td>-->
						  <td width="208">&nbsp;</td>
                    </tr>
				 <!------------------------------------------------------------------------------------->
                 <td width="232" height="31"><div align="right"><font class="style22">End Date</font></div></td>
                 <td width="12" align="center"><strong>&nbsp;:&nbsp;</strong></td>
                 <td width="182"><input name="end_dt" type="text" id="end_dt" value="<?Php echo $curnt_date ?>" size="12" maxlength="10" onBlur="checkDate(this);"  onpaste="return false" onKeyPress="return numeric(event);">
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
		<!------------------------------------------------------------------------------------->
<table width="100%" border="0" cellpadding="0" cellspacing="0">
     <tr>
		<?php
        if($type=="Date")
        { 
			?>
			<td width="35%" height="28"><div align="right"><font class="style22">Date</font></div></td>
			<td width="2%"><div align="center"><strong>&nbsp;:&nbsp;</strong></div></td>
			<td width="63%"><input name="date_dt" type="text" id="date_dt" value="<?Php echo $curnt_date ?>" size="12" maxlength="10" onBlur="checkDate(this);"  onpaste="return false" onKeyPress="return numeric(event);">
			   <img src="../images/cal.gif" alt="" width="20" height="18" border="0" align="absmiddle" id="cal13"/> 
			     <script type="text/javascript">
				Calendar.setup({
				inputField : "date_dt",
				ifFormat : "%d/%m/%Y",
				button : "cal13"
				}); 
			  </script></td>
        </tr>
		 <!------------------------------------------------------------------------------------->
		<?php
         }
	    if($type=="Year")
	     {							
		?>
		<tr>
		<td width="35%" height="28"><div align="right"><font class="style22">Year</font></div></td>
		<td width="2%"><div align="center"><strong>&nbsp;:&nbsp;</strong></div></td>
		<td width="63%"><select name="year_sel" id="year_sel">
		  <option value="0">--select--</option>
		<?php
		$CurYear=date('Y'); 
		$StartYr=$CurYear-7;
		for($i=$CurYear;$i>=$StartYr;$i--)
		{
			$Year=$i;
			if($Year==$CashYear)
			print("<option value=$Year selected>$Year</option>");
			else
			print("<option value=$Year>$Year</option>");
		}
		?>
		</select></td>
		</tr>
		<?php
	    }
	   ?>
	   </table>
	    <!------------------------------------------------------------------------------------->
            </td>
            </tr>
            <tr>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td colspan="3"><input type="submit" name="btn_show" id="btn_show" value="Show" class="button" onClick="fullvalid();">
                  <input type="submit" name="btn_clear" id="btn_clear" value="Clear" class="button" onClick="return clearsearch();"></td>
            </tr>
          </table>
		</fieldset></td>
    <td width="2%">&nbsp;</td>
  </tr>
</table>
   </form>
  <!------------------------------------------------------------------------------------->  
<br>
  <?php 
    if(isset($_REQUEST['btn_show']))
	{
	?>   
<table width="856" height="30" border="1" align="center">
  <tr>
     <div style="width:80% " align="right" id="grid" >
          <img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "onClick= "go_pdf();">&nbsp;
     <!--<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " 
     onClick="go_excel();">&nbsp;&nbsp;--></div>
   </tr>  
     <?php
	 function dayCount($from, $to)
		  {
				$first_date = strtotime($from);
				$second_date = strtotime($to);
				$offset = $second_date-$first_date; 
				return floor($offset/60/60/24);
        }
	
	if($type=="Month")
	  {

		   $setdate='2017-09-15';        //2017-01-29
		   $_SESSION['setdate'] = $setdate;
		   $_SESSION['startdate'] =$startdate;
		   $_SESSION['enddate'] = $enddate;

		    $days=dayCount($setdate,$startdate); 
			 //echo $days=$days+1;
				
			 
	       $total_hand=0;
		   $open_bal=0;
		   $close_bal=0;
		   
		   for($j=0;$j<$days;$j++)
		   {
		     //echo "<br>"."haiiiiiiiiiii".$j;
		    $open_bal=$open_bal+$close_bal;
			//echo "<br>"."<br>"."Opening Balance--------------------------------".$open_bal;
			$close_bal=0;
			
		   $sel="select sum(total) as tot from counter.sales_m where bill_date='$setdate'";
				    $res=pg_query($conn,$sel);
					$row=pg_fetch_object($res);
					$am=$row->tot;
					
			$sel_main_amt="SELECT sum(amount) as amt FROM accounts.daily_expense_d where etype='Main' and edate='$setdate'";
			
					$selmainsult=pg_query($conn,$sel_main_amt);
					$rowresultmain=pg_fetch_object($selmainsult);
					$main_amt=$rowresultmain->amt;
					
			$sel_petty_amt="SELECT sum(amount) as amt FROM accounts.daily_expense_d where etype='Petty' and edate='$setdate'";
			
					$selpettysult=pg_query($conn,$sel_petty_amt);
					$rowresultpetty=pg_fetch_object($selpettysult);
					$petty_amt=$rowresultpetty->amt;
					
			$sel_refund_amt="SELECT sum(amount) as amt FROM accounts.daily_expense_d where etype='Refund' and edate='$setdate'";
			
					$selrefundsult=pg_query($conn,$sel_refund_amt);
					$rowresultrefund=pg_fetch_object($selrefundsult);
					$refund_amt=$rowresultrefund->amt;
					
					 $close_bal=($open_bal+$am)-($main_amt+$petty_amt+$refund_amt);
					 
					 
					  $date = new DateTime($setdate);
					  $date->modify('+1 day');
					  $setdate=$date->format('Y-m-d');	
					  
					 $open_bal=0; 
					
		   //echo "<br>"."<br>"."Opening Balance--------------------------------of 29-01-2017".$open_bal=($am)-($main_amt+$petty_amt+$refund_amt);
					
					
		   }  
		   
					
		  
		   //echo $startdate;
		   //echo $enddate;
		  $open_bal=$close_bal;
		 /* echo "<br>"."-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------"; 
		    
		   $days=dayCount($startdate,$enddate); 
			$days=$days+1;
			
		   for($i=0;$i<$days;$i++)
		   { 
		     $total_shift1=0;$total_shift2=0;$total_shift3=0;$total_shift4=0; $main_amount=0;$petty_amount=0;$refund_amount=0;
			 $total_balamount1=0;$total_balamount2=0;$total_balamount3=0;$total_balamount4=0;
			 $ex_cash=0;
			 
		    //echo "<br>"."<br>"."Opening Balance--------------------------------".$open_bal=($amount1+$amount2+$amount3+$amount4)-($main_amt+$petty_amt+$refund_amt);
			
			echo "<br>"."<br>"."Opening Balance===============================================".$open_bal;
			//$close_bal
			echo "<br>";
			echo "<br>";
			 

			 $col_date1="SELECT * from parameter.counter_m where status='C'";
			 $result=pg_query($conn,$col_date1);
			
				while($row=pg_fetch_object($result))
				{
				    $counter_name=$row->counter_name;
					echo "<br>".$counter_id=$row->counter_id;
				    $counter_index=$row->counter_index;
					
					$selqry="select sum(total) as tot from counter.sales_m where bill_date='$startdate' and  counter_index= $counter_index";
					$selqry1=$selqry." and shift='1'";
				    $selresult1=pg_query($conn,$selqry1);
					$rowresult1=pg_fetch_object($selresult1);
					
					$selRfndqry="select sum(refund_amount) as rfnd_tot from counter.refund_m where refund_date='$startdate' and  counter_index= $counter_index";
					$selRfndqry1=$selRfndqry." and shift='1'";
					$selrefndres1=pg_query($conn,$selRfndqry1);
					$rowrfndres1=pg_fetch_object($selrefndres1);
					
					$selshiftname="select shift_value from parameter.shifttime where shift_id=1";
					$selshiftresult=pg_query($conn,$selshiftname);
					$rowshiftresult=pg_fetch_object($selshiftresult);
					$shiftname=$rowshiftresult->shift_value;
					
					
				    echo "----------------------------------".$shiftname;
					echo "----------------------------------".$amount1=$rowresult1->tot;
					echo "----------------------------------".$refamount1=$rowrfndres1->rfnd_tot;
					echo "----------------------------------".$balamount1=$amount1-$refamount1;
					 $total_shift1=$total_shift1+$amount1;
					 $total_refund_amount1=$total_refund_amount1+$refamount1;
					 $total_balamount1=$total_balamount1+$balamount1;
					//echo "<br>";
					//echo "<br>";
				}
				
				echo "<br>";
				echo "<br>";
				
				$col_date1="SELECT * from parameter.counter_m where status='C'";
			    $result=pg_query($conn,$col_date1);
				while($row=pg_fetch_object($result))
				{
				    $counter_name=$row->counter_name;
					echo "<br>".$counter_id=$row->counter_id;
				    $counter_index=$row->counter_index;
					
					$selqry="select sum(total) as tot from counter.sales_m where bill_date='$startdate' and  counter_index= $counter_index";
					$selqry1=$selqry." and shift='2'";
				    $selresult1=pg_query($conn,$selqry1);
					$rowresult1=pg_fetch_object($selresult1);
					
					$selRfndqry="select sum(refund_amount) as rfnd_tot from counter.refund_m where refund_date='$startdate' and  counter_index= $counter_index";
					$selRfndqry1=$selRfndqry." and shift='2'";
					$selrefndres1=pg_query($conn,$selRfndqry1);
					$rowrfndres1=pg_fetch_object($selrefndres1);
					
					$selshiftname="select shift_value from parameter.shifttime where shift_id=2";
					$selshiftresult=pg_query($conn,$selshiftname);
					$rowshiftresult=pg_fetch_object($selshiftresult);
					$shiftname=$rowshiftresult->shift_value;
					
					
				    echo "----------------------------------".$shiftname;
					echo "----------------------------------".$amount1=$rowresult1->tot;
					echo "----------------------------------".$refamount1=$rowrfndres1->rfnd_tot;
					echo "----------------------------------".$balamount1=$amount1-$refamount1;
					$total_shift2=$total_shift2+$amount1;
					$total_refund_amount2=$total_refund_amount2+$refamount1;
					$total_balamount2=$total_balamount2+$balamount1;
					//echo "<br>";
					//echo "<br>";
				}
				echo "<br>";
				echo "<br>";
				
				
				$col_date1="SELECT * from parameter.counter_m where status='C'";
			   $result=pg_query($conn,$col_date1);
			   echo "<br>";
			   echo "<br>";
				while($row=pg_fetch_object($result))
				{
				    $counter_name=$row->counter_name;
					echo "<br>".$counter_id=$row->counter_id;
				    $counter_index=$row->counter_index;
					
					$selqry="select sum(total) as tot from counter.sales_m where bill_date='$startdate' and  counter_index= $counter_index";
					$selqry1=$selqry." and shift='3'";
				    $selresult1=pg_query($conn,$selqry1);
					$rowresult1=pg_fetch_object($selresult1);
					
					$selRfndqry="select sum(refund_amount) as rfnd_tot from counter.refund_m where refund_date='$startdate' and  counter_index= $counter_index";
					$selRfndqry1=$selRfndqry." and shift='3'";
					$selrefndres1=pg_query($conn,$selRfndqry1);
					$rowrfndres1=pg_fetch_object($selrefndres1);
					
					$selshiftname="select shift_value from parameter.shifttime where shift_id=3";
					$selshiftresult=pg_query($conn,$selshiftname);
					$rowshiftresult=pg_fetch_object($selshiftresult);
					$shiftname=$rowshiftresult->shift_value;
					
					
				    echo "----------------------------------".$shiftname;
					echo "----------------------------------".$amount1=$rowresult1->tot;
					echo "----------------------------------".$refamount1=$rowrfndres1->rfnd_tot;
					echo "----------------------------------".$balamount1=$amount1-$refamount1;
					$total_shift3=$total_shift3+$amount1;
					$total_refund_amount3=$total_refund_amount3+$refamount1;
					$total_balamount3=$total_balamount3+$balamount1;
					//echo "<br>";
					//echo "<br>";
				}
				
				$col_date1="SELECT * from parameter.counter_m where status='C'";
			   $result=pg_query($conn,$col_date1);
			   echo "<br>";
			   echo "<br>";
				while($row=pg_fetch_object($result))
				{
				    $counter_name=$row->counter_name;
					echo "<br>".$counter_id=$row->counter_id;
				    $counter_index=$row->counter_index;
					
					$selqry="select sum(total) as tot from counter.sales_m where bill_date='$startdate' and  counter_index= $counter_index";
					$selqry1=$selqry." and shift='4'";
				    $selresult1=pg_query($conn,$selqry1);
					$rowresult1=pg_fetch_object($selresult1);
					
					$selRfndqry="select sum(refund_amount) as rfnd_tot from counter.refund_m where refund_date='$startdate' and  counter_index= $counter_index";
					$selRfndqry1=$selRfndqry." and shift='4'";
					$selrefndres1=pg_query($conn,$selRfndqry1);
					$rowrfndres1=pg_fetch_object($selrefndres1);
					
					$selshiftname="select shift_value from parameter.shifttime where shift_id=4";
					$selshiftresult=pg_query($conn,$selshiftname);
					$rowshiftresult=pg_fetch_object($selshiftresult);
					$shiftname=$rowshiftresult->shift_value;
					
					
				    echo "----------------------------------".$shiftname;
					echo "----------------------------------".$amount1=$rowresult1->tot;
					echo "----------------------------------".$refamount1=$rowrfndres1->rfnd_tot;
					echo "----------------------------------".$balamount1=$amount1-$refamount1;
					$total_shift4=$total_shift4+$amount1;
					$total_refund_amount4=$total_refund_amount4+$refamount1;
					$total_balamount4=$total_balamount4+$balamount1;
					//echo "<br>";
					//echo "<br>";
				}
				
				echo "<br>";
				echo "<br>";
				
				
		   echo "<br>";
		   echo "<br>";
		   
		   $sel_ex_cah="SELECT sum(amount) as ex_cash_amt  FROM accounts.daily_receipt_d where rdate='$startdate'";
		   $sel_ex_cash_res=pg_query($conn,$sel_ex_cah);
		   $row_ex_cashres=pg_fetch_object($sel_ex_cash_res);
		   
		   echo "EXCESS CASH FROM COUNTER==============================".$ex_cash= $row_ex_cashres->ex_cash_amt;
		   echo "<br>";
		   echo "DIFFERENCE IN COMPUTER AMT AND CASH IN HAND";
		   echo "<br>";
		   echo "<br>";
		   echo "TOTAL--------------------------------------------------------------------------------".($open_bal+$total_balamount1+$total_balamount2+$total_balamount3+$total_balamount4+$ex_cash);
		   echo "<br>";
		   echo "<br>";
		   echo "EXPENCE DETAILS";
		   echo "---------------------------------------";
		   echo "<br>";
		   echo "<br>";
		   echo "<br>";
		   echo "<br>";
		   
		   
		   $main_qey="SELECT amount,person FROM accounts.daily_expense_d where etype='Main' and edate='$startdate'";
           $result=pg_query($conn,$main_qey);
				while($row=pg_fetch_object($result))
				{
				  $person=$row->person;
				  $amount_m=$row->amount;
				  $main_amount=$main_amount+$amount_m;
				  echo "<br>".$person."(Main)----------------------------".$amount_m;

				}
				if($main_amount>0)
				{
				     echo "<br>"."CASH REMMITTED TO BANK";
				}
				
				
		   $petty_qey="SELECT amount,person FROM accounts.daily_expense_d where etype='Petty' and edate='$startdate'";
           $result=pg_query($conn,$petty_qey);
				while($row=pg_fetch_object($result))
				{
				  $person=$row->person;
				  $amount_p=$row->amount;
				  $petty_amount=$petty_amount+$amount_p;
				  echo "<br>".$person."(Petty)----------------".$amount_p;
				}
				if($petty_amount>0)
				{
					echo "<br>"."FOR PETTY EXPENCES";
			    }
			
			
		   $refund_qey="SELECT amount,person FROM accounts.daily_expense_d where etype='Refund' and edate='$startdate'";
           $result=pg_query($conn,$refund_qey);
				while($row=pg_fetch_object($result))
				{
				  $person=$row->person;
				  $amount_r=$row->amount;
				  $refund_amount=$refund_amount+$amount_r;
				  echo "<br>".$person."(Refund)----------------".$amount_r;
				}
				if($refund_amount>0)
				{
					echo "<br>"."FOR REFUND COUNTER";
			    }
				
			
			
			
			echo "<br>";
			echo "<br>";
			echo "<br>";
			echo "<br>"."Total==========".($main_amount+$petty_amount+$refund_amount);
			
			
			 echo "<br>"."<br>"."Closing Balance====================".$close_bal=($open_bal+$total_balamount1+$total_balamount2+$total_balamount3+$total_balamount4+$ex_cash)-($main_amount+$petty_amount+$refund_amount);
			 echo "<br>";
			 echo "<br>";
			 
			 $open_bal=$close_bal;
			
			 		  $date = new DateTime($startdate);
					  $date->modify('+1 day');
					  $startdate=$date->format('Y-m-d');	
		   }*/
	  }
}
			?>
</table>
</form>
</body>
</html>