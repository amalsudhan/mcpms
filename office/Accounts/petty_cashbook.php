<?php
	if(!isset($_SESSION)) session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	$conn= dbconnect();
	$curnt_date=date('d/m/Y');	 
	
    if(isset($_REQUEST['btn_show']))
    {
  
   
	$type=isset($_POST['cbotype']) && trim($_POST['cbotype'] )? test_input($_POST['cbotype']) :'';
    $startdate=isset($_POST['start_dt']) && trim($_POST['start_dt'] )? test_input($_POST['start_dt']) :'';
	$sdate=$startdate;
	if($startdate) $startdate=getdbdate($startdate); else $startdate="";
	$enddate=isset($_POST['end_dt']) && trim($_POST['end_dt'] )? test_input($_POST['end_dt']) :'';
	$edate=$enddate;
	if($enddate) $enddate=getdbdate($enddate); else $enddate="";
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
			window.open("petty_cashbook_pdf.php?sdate="+stdate+"&edate="+endate);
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
  
  
	$type=isset($_POST['cbotype']) && trim($_POST['cbotype'] )? test_input($_POST['cbotype']) :'';
    $startdate=isset($_POST['start_dt']) && trim($_POST['start_dt'] )? test_input($_POST['start_dt']) :'';
	$sdate=$startdate;
	   

	if($startdate)
	 $startdate=getdbdate($startdate); 
	else $startdate="";
	echo $date=date('Y-m-d',strtotime('+1 days',$startdate));
	$enddate=isset($_POST['end_dt']) && trim($_POST['end_dt'] )? test_input($_POST['end_dt']) :'';
	$edate=$enddate;
	if($enddate)
	 $enddate=getdbdate($enddate);
	else $enddate="";
	
	//$_SESSION['startdate'] = $startdate;
   // $_SESSION['enddate'] = $enddate;
	

  ?> 
    <tr>
    <td>&nbsp;&nbsp;</td>
    <td>
    <br>
    
    <img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "onClick= 
           "go_pdf();">&nbsp;
    
    <img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " 
    onClick="go_excel();">&nbsp;&nbsp;</td>
   </tr>

</table>
<table  width="100%" border="1">
    <?php
		echo "<h3>Petty cashbook From    $sdate    To    $edate </h3></br>";
		$total_hand=0;
		$open_bal=0;
		$close_bal=0;
		$maincash=0;
		$close_bal=0;
		
		$tot_open_bal=0;
		$tot_expense=0;
		$tot_balance=0;
		$tot_from_maincash=0;
	
      echo $sql="SELECT petty_cash_m_index,edate FROM accounts.petty_cash_m  WHERE edate BETWEEN  '$startdate' AND  '$enddate' and   
	  approveflg=3  order by edate asc";
     $res=pg_query($conn,$sql);
	 $rowscount = pg_num_rows($res);
     if($rowscount>0)
     {   
   	   while($obj=pg_fetch_object($res))
	   {
	    $open_bal=$open_bal;
	 	$index=$obj->petty_cash_m_index;
	    $edate=$obj->edate;
		$maincash=getAfield($conn,"amount ","accounts.cash_to_office_d","where rdate='$edate' order by rdate asc ");
		//echo "<br>"."edate=".$edate."<br>";
		$d1=strtotime($edate);
	    $d2=strtotime($startdate); 
		$d3=strtotime($date1); 
		if($d1==$d2 &&  $d1!=$d3)
		{
			$dateDiff=1;
		}
		else
		{
		 $datetimeObj1 = new DateTime($date1);
         $datetimeObj2 = new DateTime($edate);
		 $interval = $datetimeObj1->diff($datetimeObj2);
         $dateDiff = $interval->format('%R%a');
		}
        if($dateDiff != 0)
	    {	$date=getdisplaydate($edate);
          echo "<b>".$date ."---------------------------------"."Opening Balance---------------------=". $open_bal."</b></br>";
	     if($maincash)
	     {
          echo "Received from Main Cash"."----------------------".$maincash."</br>";
         }
	      $sq="select * from  accounts.petty_cash_d   WHERE petty_cash_m_index IN(SELECT petty_cash_m_index  FROM  	
			 accounts.petty_cash_m WHERE  edate='$edate')" ;
	     $ru=pg_query($conn,$sq);
	     if($ru)
	     {
		   while($row=pg_fetch_object($ru))
		   {
				   $particular=$row->particular;
				   $amount=$row->amount;
				   $total_hand=$total_hand+$amount;
				   $close_bal=($open_bal+$maincash)-$total_hand;
		
              echo $particular."----------------------------".$amount."</br>";
		   }
	     }
		 if(!$maincash)$maincash=0;
		 $maincash=$open_bal+$maincash;
	      echo "<b>Cash in Hand</b>"."--------------------------------------------------------------------=".$maincash."</br>";
		  echo "<b>Total Expenses</b>"."--------------------------------------------------------------------=".$total_hand."</br>";
		  echo "<b>Closing Balance</b>"."--------------------------------------------------------------------=".$close_bal."</br></br>";
        
			 $open_bal=$close_bal;
			 $total_hand=0;
        }
		$date1=$edate;
	 }
   }
   
   //echo $date=date($sdate,strtotime('+1 day'));
   //$date = new DateTime($edate);
   //echo "ssssss".$date->modify('+1 day');
   
   else
   {
    echo "dddddddddddddddd";
	$sel_main_total="select amount from accounts.cash_to_office_d where rdate between '$startdate' and '$enddate' ";
	$res_sel_main_total=pg_query($conn,$sel_main_total);
	  while($res_sel_main_total_row=pg_fetch_object($res_sel_main_total))
		   {
				   $main_cash_amount=$res_sel_main_total_row->amount;
				   if($main_cash_amount>0)
				   $main_cash_amount=$main_cash_amount;
				   else
				   $main_cash_amount=0;
				   echo "<b>Received from Main Cash</b>"."--------------------------------------------------=".$main_cash_amount."</br>";   
		   }
   }
   
 $tot_main="select sum(amount) as m_amt from accounts.cash_to_office_d where rdate between '$startdate' and '$enddate'";
	 $tot_m_res=pg_query($conn,$tot_main);
	  while($tot_m_row=pg_fetch_object($tot_m_res))
		   {
				   $m_amt=$tot_m_row->m_amt;
		   }
		   
    $tot_exp="select sum(amount) as e_amt from accounts.petty_cash_d WHERE petty_cash_m_index IN(SELECT petty_cash_m_index FROM accounts.petty_cash_m WHERE edate between '$startdate' and '$enddate')";
	$tot_e_res=pg_query($conn,$tot_exp);
	  while($tot_e_row=pg_fetch_object($tot_e_res))
		   {
				   $e_amt=$tot_e_row->e_amt;
		   }
		
	if($m_amt>0)
	$m_amt=$m_amt;
	else
	$m_amt=0;
	if($e_amt>0)
	$e_amt=$e_amt;
	else
	$e_amt=0;
	echo "<b>Total From Maincash</b>"."--------------------------------------------------=".$m_amt."</br>";
	echo "<b>Total Expense</b>"."----------------------------------------------------------=".$e_amt."</br></br>"; 
    echo "<b>Balance</b>"."--------------------------------------------------=".($m_amt-$e_amt)."</br>";
       
   
}
   ?>
	</table>
</form>
</body>
</html>