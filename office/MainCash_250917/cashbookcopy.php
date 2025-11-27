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
                  <option value="Date" <?php if($type=="Date") print("selected"); ?>>Date</option>
                  <option value="Month" <?php if($type=="Month") print("selected"); ?>>Month</option>
                  <option value="Year" <?php if($type=="Year") print("selected"); ?>>Year</option>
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
                      <td colspan="2"><input name="start_dt" type="text" id="start_dt" value="<?Php echo $curnt_date ?>"size="12" maxlength="10" onBlur="checkDate(this);"  onpaste="return false" onKeyPress="return numeric(event);">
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
	      //$selqry="select amount from counter.refund_exp_d where edate";//counter.refund_exp_d
	
		   $sql="select * from  accounts.cash_to_refund_d where refno_index is not null";
		   
		   //$selqry="select amount from counter.refund_exp_d where refund_exp_index is not nuLl";
		 //  $qryconditn=" where refno_index is not null ";
		  // $qryconditn1=" where refund_exp_index is not null ";
		   if($type=="Date")
		   {
		      $sql.=" and rdate='$date_d' ";
              $qryconditn.=" and rdate='$date_d' ";
			 // $sql.=" and rdate='$date_d' ";
              $qryconditn1.=" and rdate='$date_d' ";
		   }
		   if($type=="Month")
		   {
		      $sql.=" and rdate between '$startdate' and '$enddate' ";
			  $qryconditn.=" and rdate between '$startdate' and '$enddate' ";
		   }
		   if($type=="Year")
		   {
		      $sql.=" and rdate between '$year_s1' and '$year_s2' ";
			  $qryconditn.=" and rdate between '$year_s1' and '$year_s2' ";
		   }
		 // print $sql;
		 $_SESSION['cashsql']=$sql;
		  $res=pg_query($conn,$sql);
		  ?>
        
  <?php 
  		$totrecptamount=0;
		 $totexp=0;
		  while($row=pg_fetch_object($res))
		  {
		  	
		    $date1=$row->rdate;
			$amountreund=$row->amount;
			$openingbalance=$openingbalance;
			$ref_no=$row->refno;
			$person=getAfield($conn,"person","accounts.daily_expense_d","where refno='$ref_no'");
			$totrecptamount+=$amountreund;
			?>
		              			<tr>
             <td width="398" align="right" scope="col"><?php echo getdisplaydate($date1);?></td>                   
			<td width="302" align="right"   scope="col">Openning Balance</td>
			<td width="134" scope="col"><?php echo $openingbalance; ?></td>
  </tr>
                    	<tr>
			<td scope="col"  colspan='2'><?php print("Received from Main Cash by ".$person);?></td>
			<td scope="col"><?php echo $amountreund; ?></td>
			</tr>
			<?php }?>
<?php

			 $selrefund="select refund_amount,billno from counter.refund_m where refund_index is not null and refund_date is not null";
			  if($type=="Date")
			   {
				  $selrefund.=" and refund_date='$date_d' ";
				  $qryconditnref.=" and refund_date='$date_d' ";
				 // $sql.=" and rdate='$date_d' ";
				  $qryconditnref1.=" and refund_date='$date_d' ";
			   }
			   if($type=="Month")
			   {
				  $selrefund.=" and refund_date between '$startdate' and '$enddate' ";
				  $qryconditnref.=" and refund_date between '$startdate' and '$enddate' ";
			   }
			   if($type=="Year")
			   {
				  $selrefund.=" and refund_date between '$year_s1' and '$year_s2' ";
				  $qryconditnref.=" and refund_date between '$year_s1' and '$year_s2' ";
			   }
			 $_SESSION['selrefund']=$selrefund;
			 //print  $selrefund;
			 $result1=pg_query($conn,$selrefund);
		     while($rows1=pg_fetch_object($result1))
		     {
		       $refund_amount=$rows1->refund_amount;
			   
		       $billno=$rows1->billno;
			    $totexp+= $refund_amount;
				if(! $refund_amount)   
				  $totexp=0;
          ?>
                    	<tr>
		  
			<td scope="col"  colspan='2' align="right"><?php echo "Refunded Bill  ". $billno; ?></td>
			<td scope="col"><?php echo $refund_amount; ?></td>
			</tr>
<?php
			
			
			 $closingbal=$totrecptamount-$totexp; 
			}
			//}
			
			?>
            <tr>
			<td colspan='2'scope="col" align="right" >Total Receipt </td>
			<td scope="col"><?php echo $totrecptamount ?></td>
			</tr>
			 <tr>
			<td colspan='2'scope="col" align="right" >Total Expense</td>
			<td scope="col"><?php echo $totexp ?></td>
			</tr>
			 <tr>
			<td colspan='2'scope="col" align="right" >Closing Balance</td>
			<td scope="col"><?php echo $closingbal ?></td>
			</tr>
			<?php
			
			}
			
			
			?>
</table>
</form>
</body>
</html>

