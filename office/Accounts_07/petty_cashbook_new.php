<?php
	if(!isset($_SESSION)) session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	$conn= dbconnect();
	$curnt_date=date('d/m/Y');	 
	
    if(isset($_REQUEST['btn_show']))
    {
  
   
     $startdate=isset($_POST['start_dt']) && trim($_POST['start_dt'] )? test_input($_POST['start_dt']) :'';
	 if($startdate) 
	 $startdate=getdbdate($startdate); 
	 else $startdate="";
	 
	 $enddate=isset($_POST['end_dt']) && trim($_POST['end_dt'] )? test_input($_POST['end_dt']) :'';
	 if($enddate)
	  $enddate=getdbdate($enddate); 
	 else $enddate="";
	/*if($startdate)
	 $startdate=getdbdate($startdate);
	else $startdate="";
	
	$edate=$enddate;
	if($enddate)
	 $enddate=getdbdate($enddate);
	else $enddate="";*/
	
	//$_SESSION['startdate'] = $startdate;
   // $_SESSION['enddate'] = $enddate;
	}


	?>
        <html>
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
<!------------------------------------------------------------------------------------------->
		<script type="text/javascript"> 
		
		function go_pdf()
		{
		    var stdate=document.getElementById('start_dt').value;
		    var endate=document.getElementById('end_dt').value;
			 //alert(stdate +"==="+endate);
			//window.open ('petty_cashbook_pdf.php');
			window.open("petty_cashbook_pdf_new.php");
		}
		function go_excel()
		{
		     var stdate=document.getElementById('start_dt').value;
		     var endate=document.getElementById('end_dt').value;
			//window.open ('petty_cash_excel.php');
			window.open("petty_cash_excel.php?sdate="+stdate+"&edate="+endate);
		}
		function clearsearch()
	      {
		     window.parent.location.href='petty_cashbook.php';
	      }
        </script>
</head>
<body>
 <form action=""  method="post"  id="frm"  name ="frm">
	<?php MasterPageHeader("../");?>
	 <br><br><br><br>
	 <table  class="tb_main1m" width="108%" cellpadding="3" cellspacing="3" border="0" align="middile" margin="2%">
       <tr class="headerrow"><td colspan="3">PETTY CASH BOOK</td></tr>
       <tr><td width="2%" height="275">&nbsp;</td>
       <td width="96%" class="labels">	<fieldset class="fieldsetnew1"  style="width:auto " >
          <table width="77%" height="29"><tr><td width="25%" height="16"><legend>Search </legend></td></tr></table>
		  
          
               <table width="96%" border="0" cellpadding="0" cellspacing="0"><!------------------------------------------------------------------------------------->
                    <tr>
						  <td width="232" height="31"><div align="right"><font class="style22">Start Date</font></div></td>
						  <td width="12" align="center"><strong>&nbsp;:&nbsp;</strong></td>
						  <td colspan="2"><input name="start_dt" type="text" id="start_dt" value="<?Php if($sdate){ echo $sdate;} else  {echo $curnt_date;} ?>"size="12" 
                          maxlength="10" onBlur="checkDate(this);"  onpaste="return false" onKeyPress="return numeric(event);">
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
                 <tr><td width="232" height="31"><div align="right"><font class="style22">End Date</font></div></td>
                 <td width="12" align="center"><strong>&nbsp;:&nbsp;</strong></td>
                 <td width="182"><input name="end_dt" type="text" id="end_dt" value="<?Php if ($edate) echo $edate; else  echo $curnt_date?>" size="12" maxlength="10" 
                 onBlur="checkDate(this);"  onpaste="return false" onKeyPress="return numeric(event);">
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
                     <tr>
    <td>&nbsp;&nbsp;</td></tr>
    <tr>
    <td>&nbsp;&nbsp;</td>
    <td>
    <br>
    <input type="submit" name="btn_show" id="btn_show"  value="Show Cash book"/>
    
    </td>
   </tr>
<!------------------------------------------------------------------------------------->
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
  
      	   $setdate='2017-05-28';        //2017-01-29
		   $startdate;
		   $enddate;
		   $_SESSION['setdate'] = $setdate;
		   $_SESSION['startdate'] =$startdate;
		   $_SESSION['enddate'] = $enddate;
  
  		   $days=dayCount($setdate,$startdate); 
		   
		   $open_bal=0;
		   $close_bal=0;
		   $tot_recpt_perd=0;
		   $tot_payment_perd=0;
		   $open_bal_perd=0;
		   $balance_period=0;
    
	        for($j=0;$j<$days;$j++)
		   {
		      $open_bal=$open_bal+$close_bal;
			  $close_bal=0;
			  $amt=0;
			  
			  		 $sel_recp="select sum(amount) as tot from accounts.cash_to_office_d where rdate='$setdate'";//total receipt amount
				     $res=pg_query($conn,$sel_recp);
					 $row=pg_fetch_object($res);
					 $tot=$row->tot;
					 
					 $sel_petty_pay__amt="SELECT petty_cash_m_index,edate FROM accounts.petty_cash_m WHERE edate='$setdate' and approveflg=3"; //Total expence
					 $selpetty_pay_sult=pg_query($conn,$sel_petty_pay__amt);
					  while($rowresult_petty_pay=pg_fetch_object($selpetty_pay_sult))
					   {
					      $petty_cash_m_index=$rowresult_petty_pay->petty_cash_m_index;
						
							$sel="SELECT sum(amount) as amt FROM accounts.petty_cash_d WHERE petty_cash_m_index=$petty_cash_m_index";
							$res=pg_query($conn,$sel);
							$row=pg_fetch_object($res);
							$am=$row->amt;
						    $amt=$amt+$am;
					   }
					   
			      $close_bal=($open_bal)+($tot-$amt);
			  
				  $date = new DateTime($setdate);
				  $date->modify('+1 day');
				  $setdate=$date->format('Y-m-d');	
				  
				 $open_bal=0; 

		   }
		   
		   
		   
		   
		   
		   /* $open_bal=$close_bal;
			
			$open_bal_perd= $open_bal; // for talling the total amount for a period
			
		     echo "<br>"."-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------"; 
		    
		   $days=dayCount($startdate,$enddate); 
			$days=$days+1;
			
		   for($i=0;$i<$days;$i++)
		   { 
		    		$tot_recpt=0; $tot_payment=0;$tot=0;$am=0;
			
			echo "<br>"."<br>"."Opening Balance===============================================".$open_bal;
			//$close_bal
			echo "<br>";
			echo "<br>";
			
					 $sel_recp="select sum(amount) as tot from accounts.cash_to_office_d where rdate='$startdate'";//total receipt amount
				     $res=pg_query($conn,$sel_recp);
					 $row=pg_fetch_object($res);
					 $tot=$row->tot;
					 $tot_recpt=$tot_recpt+$tot;
					 $tot_recpt_perd=$tot_recpt_perd+$tot_recpt;
					 
					 echo "<br>"."<br>"."Receive dfrom Maincash===============================================".$tot;
			
			        $sel_petty_pay__amt="SELECT petty_cash_m_index,edate FROM accounts.petty_cash_m WHERE edate='$startdate' and approveflg=3"; //Total expence
					 $selpetty_pay_sult=pg_query($conn,$sel_petty_pay__amt);
					  while($rowresult_petty_pay=pg_fetch_object($selpetty_pay_sult))
					   {
					       $petty_cash_m_index=$rowresult_petty_pay->petty_cash_m_index;
						
							 $sel="SELECT amount,particular FROM accounts.petty_cash_d WHERE petty_cash_m_index=$petty_cash_m_index";
							 $respay=pg_query($conn,$sel);
							 while($rowresult_pay=pg_fetch_object($respay))
					  			 {
									 $am=$rowresult_pay->amount;
									 $particular=$rowresult_pay->particular;
									 echo "<br>"."<br>".$particular."==============================".$am;
									 //$amt=$amt+$am;
									 $tot_payment= $tot_payment+$am;
									 
							    }
					   } 
					   
				  $tot_payment_perd= $tot_payment_perd+ $tot_payment;   
					   
				 echo "<br>"."<br>"."-----------------------------------------------------------------------------------------------------------------------";
				 echo "<br>"."-----------------------------------------------------------------------------------------------------------------------";
				 echo "<br>"."<br>"."Total Rceipts==============================".$tot_recpt;
				 echo "<br>"."<br>"."Total Expenses==============================".$tot_payment;
				  echo "<br>"."<br>"."Balance==============================".$balance=($tot_recpt-$tot_payment);
				 echo "<br>"."<br>"."Closing Balance====================".$close_bal=($open_bal)+($tot_recpt-$tot_payment);
				 echo "<br>";
				 echo "<br>";
				 
			 	$open_bal=$close_bal;
			 
			  $date = new DateTime($startdate);
			  $date->modify('+1 day');
			  $startdate=$date->format('Y-m-d');	
	     }
		    echo "<br>"."******************************************************************************************************";
			echo "<br>"."<br>"."Total Receipt From Maincash (period)====================".$tot_recpt_perd; 
            echo "<br>"."<br>"."Total Expenses (period)====================".$tot_payment_perd;
			echo "<br>"."<br>"."Total Balance (period)====================".$balance_period=($tot_recpt_perd-$tot_payment_perd)+$open_bal_perd;
  */
   
}
   ?>
	</table>
</form>
</body>
</html>