	<?php
	if(!isset($_SESSION)) session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	
	$conn= dbconnect();
	$curnt_date=date('d/m/Y');	 
	$type=isset($_POST['cbotype']) && trim($_POST['cbotype'] )? test_input($_POST['cbotype']) :'';
    $t_date=isset($_POST['todate']) && trim($_POST['todate'] )? $_POST['todate'] :'';
	if($t_date) $t_date=getdbdate($t_date); else $t_date="";
	?>
<html ><link type="text/css" rel="stylesheet" href="../css/extstyle.css">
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
					window.open ('intendrpt_pdf.php');
		}
		function go_excel(id)
		{
					window.open ('intend_excel.php');
		}</script>
        
        <script type="text/javascript">
		function fullvalid()
		{
				  			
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

        
    function clearsearch()
	{
		  window.parent.location.href='indentreport.php';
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
		<td width="100%" class="labels"><fieldset class="fieldsetnew1"  style="width:auto " >
		<table width="27%" height="29">
	  <tr>
				<td width="15%" height="16"><legend>Search </legend></td>
	      </tr>


    </table>
         <table width="590" height="153" border="0">
          <tr>
            <td width="213" height="50">&nbsp;</td>
            <td width="91">Type</td>
            <td width="201"><select name="cbotype" class="cbostyle2" onChange="submit(this.form)">
              <option value=""></option>
              <option value="Date" <?php if($type=="Date") print("selected"); ?>>Date</option>
              <option value="Month" <?php if($type=="Month") print("selected"); ?>>Month</option>
              <option value="Year" <?php if($type=="Year") print("selected"); ?>>Year</option>
            </select></td>
            <td width="67">&nbsp;</td>
          </tr>
          <?php
					if($type=="Month")
					{
		  ?>
          <tr>
            <td height="41">&nbsp;</td>
            <td><div align="left"><font class="style22">Start Date</font></font></div></td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td height="24">&nbsp;</td>
            <td>&nbsp;</td>
            <td><select name="cboDtContn" onChange="goenable(document.frm.cboDtContn.value);">
              <option value="2" <?php if($DateSel=='2') print("selected"); ?>>Between</option>
            </select></td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td height="28">&nbsp;</td>
            <td><div align="left"><font class="style22">End Date</font></div></td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
		 
          <?php
		    }
    		
		 ?>
         
        </table>
        <?php
           if($type=="Date")
			{
			?> 
        <table width="592" height="102" border="0">
          <tr>
            <td width="209">&nbsp;</td>
            <td width="97"><div align="left"><font class="style22"> Date</font></font></div></td>
            <td width="120"><select name="date3" class="cbostyle2" id="date3" >
              <?php 
											for($i=1;$i<=31;$i++)
											{
												$Date=$i;
												$Date=adjust_str_length($Date,2);
												if($Date==$CashDate)
													print("<option value='$Date' selected>$Date</option>");
												else
													print("<option value='$Date'>$Date</option>");
											}
										?>
            </select></td>
            <td width="148">&nbsp;</td>
          </tr>
		  
          <tr>
            <td>&nbsp;</td>
            <td><div align="left"><font class="style22">Month</font></div></td>
            <td><select name="month3" class="cbostyle2" id="month3" >
              <?php
											for($i=1;$i<=12;$i++)
											{
												$Month=$i;
												$Month=adjust_str_length($Month,2);
												$MontnNm=getMonthName($Month);
												if($Month==$CashMonth)
													print("<option value='$Month' selected>$MontnNm</option>");
												else
													print("<option value='$Month'>$MontnNm</option>");
											}
										?>
            </select></td>
            <td>&nbsp;</td>
          </tr>
           <?php
								}
							else if($type=="Year" || $type=="Date")
								{							
							?>
          <tr>
            <td>&nbsp;</td>
            <td><div align="left"><font class="style22">Year</font></div></td>
            <td><select name="year3" class="cbostyle2" id="year3" >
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
            <td>&nbsp;</td>
             
          </tr><?php
								}
							?>
          
        </table>
        <table width="590" height="40" border="0">
          <tr>
            <td width="250">&nbsp;</td>
            <td width="122"><input type="submit" name="btn_show" id="btn_show" value="Show" class="button" onClick="return fullvalid();">
            <input type="submit" name="btn_clear" id="btn_clear" value="Clear" class="button" onClick="return fullvalid();"></td>
            <td width="54">&nbsp;</td>
            <td width="146">&nbsp;</td>
          </tr>
        </table>
        <p>&nbsp;</p>
        <p>&nbsp;</p>
        <p>&nbsp;</p>
        <p>&nbsp;</p>
        <p>&nbsp;</p>
          </fieldset></td>
    <td width="2%">&nbsp;</td>
  </tr>
</table>
    </form>
<br>

<div style="width:100% " align="right">
<img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "onClick="go_pdf();">&nbsp;
<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel();">&nbsp;&nbsp;</div>
<table  border="1" cellpadding="1" width="50%" class ="search_result_tbl"  style="border-collapse:collapse" align="center">
  <caption >  <h2 class="time">  Search Result</h2>  </caption>
  <tr  class ="search_result_tbl" >
  	  <th width="6%" height="32" scope="col"><span class="time">SL.No</span>.</th>
    <th width="8%" scope="col">Indent ID</th>
    <th width="6%" scope="col">Description</th>
    <th width="6%" height="32" scope="col">Manufacture</th>
    <th width="8%" scope="col">Batch</th>
    <th width="6%" scope="col">Expiry Date</th>
    <th width="6%" scope="col">Quantity</th>
  </tr>
 
  <?php 
 if(isset($_REQUEST['btn_show']) )
    {
		   $sql="select * from  counter.refund_intend_d where intend_id in(select intend_id from  counter.refund_intend_m where intend_date>='$f_date' and intend_date<='$t_date') ";
		  
		  // print( $sql);
		   $_SESSION['int_qry'] = $sql;
		   //echo $_SESSION['int_qry'];
		   $rslt = pg_query($sql);
		   $sl =0;
           if(pg_num_rows($rslt))
          {
		     while($rows = pg_fetch_object($rslt))
		     {
				
				  $int_id = $rows -> intend_id;
				  $pro_index=$rows->product_index;
				  $com_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$pro_index'");
				  $com_name=getAfield($conn,"company_name","parameter.company_m","where comp_id='$com_id'");
			      $p_id = $rows -> product_id;
			      $batch_id = $rows -> batch_id;
			      $pro_name=getAfield($conn,"description","parameter.product_m","where product_id='$p_id'");
				  $exp = $rows -> expiry_date;
				  $exp=getdisplaydate($exp);
				  $qty = $rows -> quantity;			   
			      $mfr = $com_name;	
				
		      ?>
			  <tr>
			  <td height="33" scope="col"><?php echo ++$sl;?></td>
			  <td scope="col"><?php echo $int_id;?></td>
			  <td scope="col"><?php echo $pro_name; ?></td>
              <td height="33"><?php echo $mfr;?></td>
			  <td scope="col"><?php echo $batch_id;?></td>
			  <td scope="col"><?php echo $exp; ?></td>
              <td height="33"><?php echo $qty;?></td>
			 
   		<?php
	
	}	
   }	
  }
?>
</table>
</body>
</form>
</html>

