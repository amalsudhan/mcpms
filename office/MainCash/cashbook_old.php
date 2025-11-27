<?php
	if(!isset($_SESSION)) session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	$conn= dbconnect();
	$curnt_date=date('d/m/Y');	 
	
	$type=isset($_POST['cbotype']) && trim($_POST['cbotype'] )? test_input($_POST['cbotype']) :'';
	if($type=="Date")
	{
       $date_d=isset($_POST['date_dt']) && trim($_POST['date_dt'] )? test_input($_POST['date_dt']) :'';
	   if($date_d) $date_d=getdbdate($date_d); else $date_d="";
	}
	if($type=="Month")
	{
       $startdate=isset($_POST['start_dt']) && trim($_POST['start_dt'] )? test_input($_POST['start_dt']) :'';
	   if($startdate) $startdate=getdbdate($startdate); else $startdate="";
	   $enddate=isset($_POST['end_dt']) && trim($_POST['end_dt'] )? test_input($_POST['end_dt']) :'';
	   if($enddate) $enddate=getdbdate($enddate); else $enddate="";
	}
	 if($type=="Year")
	{
       $year=isset($_POST['year_sel']) && trim($_POST['year_sel'] )? test_input($_POST['year_sel']) :'';	  
	   $year_s1="01/04/".$year;
	   $year2=$year+1;
	   $year_s2="31/03/".$year2;
	   if($year_s1) $year_s1=getdbdate( $year_s1); else  $year_s1="";
	   if($year_s2) $year_s2=getdbdate( $year_s2); else  $year_s2="";
	   // echo $year_s2;
		// echo $year_s1;
	}  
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
						  <option value="Date" <?php if($type=="Date") print("selected"); ?>>Date</option>
						  <option value="Month" <?php if($type=="Month") print("selected"); ?>>Month</option>
						  <option value="Year" <?php if($type=="Year") print("selected"); ?>>Year</option>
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
						  <td height="27" align="center" valign="middle"><select name="mon_sel" id="mon_sel" onChange="goenable(document.frm.cboDtContn.value);">
							<option value="2" <?php if($DateSel=='2') print("selected"); ?>>Between</option>
						  </select></td>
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
          <img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "onClick= 
           "go_pdf();">&nbsp;
     <img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " 
     onClick="go_excel();">&nbsp;&nbsp;</div>
   </tr>  
     <?php
	
	  if($type=="Date")
	  {
	      $total_hand=0;
		  $opening_bal=0;
		  $daily=0;
		  //print $end_dt = date($date_d, strtotime('-1 day'));
		  //print $date_d1 = strtotime($date_d);
		   $date = date_create($date_d);
           date_sub($date, date_interval_create_from_date_string('1 days'));
           $prev_date=date_format($date, 'Y-m-d');
		   
		     echo "Opening Balance============================================================================";
		     $sel_open="SELECT total FROM counter.sales_m where bill_date='$prev_date'";
             $result=pg_query($conn,$sel_open);
			 
			  while($row=pg_fetch_object($result))
				{
				     $shift_amt=$row->total;
					$tot_shift_amt=$tot_shift_amt+$shift_amt;
				}
				echo "<br>".$total=$opening_bal+$tot_shift_amt;
				
				 /*$sel_daily="SELECT amount FROM accounts.daily_expense_d where edate='$prev_date'";
				 $result=pg_query($conn,$sel_daily);
				while($row=pg_fetch_object($result))
				{
				    $daily_amount=$row->amount;
					$tot_daily_amt=$tot_daily_amt+$daily_amount;
				}
				echo "<br>".$tot_daily_amt;*/
				
				
				
			 //$row=pg_fetch_object($result);
			 //echo $amt=$row->amt;
		  //$col_date1="SELECT * from parameter.counter_m where status='C'";
		  /*while($row=pg_fetch_object($result))
				{
				    echo "<br>".$counter_name=$row->counter_name;
				    $counter_index=$row->counter_index;
					
					$selqry="select amount from accounts.daily_collection where collection_date='$date_d' and  counter_index= $counter_index";
					$selqry1=$selqry." and shift_index=1";
				    $selresult1=pg_query($conn,$selqry1);
					$rowresult1=pg_fetch_object($selresult1);
				    $shift1=$rowresult1->shift_index;
					echo "----------------------------------".$amount1=$rowresult1->amount;
					$total_hand=$total_hand+$amount1;
					//echo "<br>";
					//echo "<br>";
				}*/
		  
		  
		  //$opening_bal=$opening_bal+;
		  echo "<br>";
		  
		  
		  
		  
			$col_date1="SELECT * from parameter.counter_m where status='C'";
			$_SESSION['collectionsql']=$col_date1;
			$_SESSION['date_d']=$date_d;
			$result=pg_query($conn,$col_date1);
			echo "<br>";
			echo "<br>";
				while($row=pg_fetch_object($result))
				{
				    echo "<br>".$counter_name=$row->counter_name;
				    $counter_index=$row->counter_index;
					
					$selqry="select total from counter.sales_m where bill_date='$date_d'  and  counter_index= $counter_index";
					//echo $selqry;
					$sel_shiftname="select shift_value from parameter.shifttime where shift_id=1";
					$shiftselresult1=pg_query($conn,$sel_shiftname);
					$shiftrowresult1=pg_fetch_object($shiftselresult1);
				    $shifttime1=$shiftrowresult1->shift_value;
					
					echo "...........".$shifttime1;
					$selqry1=$selqry." and shift='1'";
				    $selresult1=pg_query($conn,$selqry1);
					$rowresult1=pg_fetch_object($selresult1);
				    $shift1=$rowresult1->shift_index;
					echo "----------------------------------".$amount1=$rowresult1->tot;
					$total_hand=$total_hand+$amount1;
					//echo "<br>";
					//echo "<br>";
				}
				
				echo "<br>";
				echo "<br>";
			$col_date1="SELECT * from parameter.counter_m where status='C'";
			$result=pg_query($conn,$col_date1);
				while($row=pg_fetch_object($result))
				{
				    echo "<br>".$counter_name=$row->counter_name;
				    $counter_index=$row->counter_index;
					
					$selqry="select sum(total) from counter.sales_m where bill_date='$date_d' and  counter_index= $counter_index";
					//echo $selqry;
					$sel_shiftname="select shift_value from parameter.shifttime where shift_id=2";
					$shiftselresult2=pg_query($conn,$sel_shiftname);
					$shiftrowresult2=pg_fetch_object($shiftselresult2);
				    $shifttime2=$shiftrowresult2->shift_value;
					
					echo "...........".$shifttime2;
					
					$selqry1=$selqry." and shift='2'";
				    $selresult1=pg_query($conn,$selqry1);
					$rowresult1=pg_fetch_object($selresult1);
					$shift1=$rowresult1->shift_index;
					echo "----------------------------------".$amount1=$rowresult1->tot;
					$total_hand=$total_hand+$amount1;
					//echo "<br>";
					//echo "<br>";
				}
				
			$col_date1="SELECT * from parameter.counter_m where status='C'";
			$result=pg_query($conn,$col_date1);
			echo "<br>";
			echo "<br>";
				while($row=pg_fetch_object($result))
				{
				    echo "<br>".$counter_name=$row->counter_name;
				    $counter_index=$row->counter_index;
					
					$selqry="select sum(total) from counter.sales_m where bill_date='$date_d' and  counter_index= $counter_index";
					//echo $selqry;
					$sel_shiftname="select shift_value from parameter.shifttime where shift_id=3";
					$shiftselresult3=pg_query($conn,$sel_shiftname);
					$shiftrowresult3=pg_fetch_object($shiftselresult3);
				    $shifttime3=$shiftrowresult3->shift_value;
					
					echo "...........".$shifttime3;
					
					$selqry1=$selqry." and shift='3'";
				    $selresult1=pg_query($conn,$selqry1);
					$rowresult1=pg_fetch_object($selresult1);
					$shift1=$rowresult1->shift_index;
					echo "----------------------------------".$amount1=$rowresult1->tot;
					$total_hand=$total_hand+$amount1;
				
				}
				
				
				$col_date1="SELECT * from parameter.counter_m where status='C'";
			$result=pg_query($conn,$col_date1);
			echo "<br>";
			echo "<br>";
				while($row=pg_fetch_object($result))
				{
				    echo "<br>".$counter_name=$row->counter_name;
				    $counter_index=$row->counter_index;
					
					$selqry="select sum(total) as tot from counter.sales_m where bill_date='$date_d' and  counter_index= $counter_index";
					//echo $selqry;
					$sel_shiftname="select shift_value from parameter.shifttime where shift_id=4";
					$shiftselresult4=pg_query($conn,$sel_shiftname);
					$shiftrowresult4=pg_fetch_object($shiftselresult4);
				    $shifttime4=$shiftrowresult4->shift_value;
					
					echo "...........".$shifttime4;
					
					$selqry1=$selqry." and shift='4'";
				    $selresult1=pg_query($conn,$selqry1);
					$rowresult1=pg_fetch_object($selresult1);
					$shift1=$rowresult1->shift_index;
					echo "----------------------------------".$amount1=$rowresult1->tot;
					$total_hand=$total_hand+$amount1;
				
				}
				
				
		   echo "<br>";
		   echo "<br>";
		   echo "EXCESS CASH FROM COUNTER";
		   echo "<br>";
		   echo "DIFFERENCE IN COMPUTER AMT AND CASH IN HAND";
		   echo "<br>";
		   echo "<br>";
           echo "<br>"."Total====================================================".$total_hand;		   echo "<br>";
		   echo "<br>";
		   echo "EXPENCE DETAILS";
		   echo "---------------------------------------";
		   echo "<br>";
		   $main_qey="SELECT amount,person FROM accounts.daily_expense_d where etype='Main' and edate='$date_d'";
           $result=pg_query($conn,$main_qey);
				while($row=pg_fetch_object($result))
				{
				 $person=$row->person;
				  $amount=$row->amount;
				  $main_amount=main_amount+$amount;
				  echo $person."(Main)----------------".$main_amount;

				}
				echo "<br>"."CASH REMMITTED TO BANK";
			
			
			$petty_qey="SELECT amount,person FROM accounts.daily_expense_d where etype='Petty' and edate='$date_d'";
           $result=pg_query($conn,$petty_qey);
				while($row=pg_fetch_object($result))
				{
				  $person=$row->person;
				  $amount=$row->amount;
				  $petty_amount=petty_amount+$amount;
				  echo  "<br>".$person."(Petty)----------------".$petty_amount;
				}
			echo "<br>"."FOR PETTY EXPENCES";
			
			
			$refund_qey="SELECT amount,person FROM accounts.daily_expense_d where etype='Refund' and edate='$date_d'";
           $result=pg_query($conn,$refund_qey);
				while($row=pg_fetch_object($result))
				{
				 $person=$row->person;
				  $amount=$row->amount;
				  $refund_amount=refund_amount+$amount;
				  echo "<br>".$person."(Refund)----------------".$refund_amount;
				}
			
			echo "<br>"."FOR REFUND COUNTER";
			
		   
	  
	  }
			 /*******************************************************************************************************************/
	       /*if($type=="Month")
	       {
		   
		   }*/}
			?>
</table>
</form>
</body>
</html>