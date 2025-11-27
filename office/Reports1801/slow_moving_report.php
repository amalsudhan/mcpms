<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Godown/mcpmscost.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	//echo $CurUsId;
	
	$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	
	$rprt_type=isset($_POST['dis_rad']) && trim($_POST['dis_rad'] )? $_POST['dis_rad'] :1;
	if($rprt_type==1)
	{
		$start_vlue=isset($_POST['txt_start']) && trim($_POST['txt_start'] )? $_POST['txt_start'] :'0';
		$end_vlue=isset($_POST['txt_end']) && trim($_POST['txt_end'] )? $_POST['txt_end'] :'0';
	}
	
	
	
	
	
	$cmpany_id=isset($_POST['txt_cmpany']) && trim($_POST['txt_cmpany'] )? $_POST['txt_cmpany'] :'';
	//$counter_indx=8;
	if($counter_indx)
	$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_indx");
	
	$date1=isset($_POST['dated_from']) && trim($_POST['dated_from'] )? $_POST['dated_from'] :'';
	if($date1)
		$db_from=getdbdate($date1);
	$date2=isset($_POST['dated_to']) && trim($_POST['dated_to'] )? $_POST['dated_to'] :'';
	if($date2)
		$db_to=getdbdate($date2);
	
	$rprt_typ=isset($_POST['rad_from']) && trim($_POST['rad_from'] )? $_POST['rad_from'] :1;
	$search_by=isset($_POST['sel_by']) && trim($_POST['sel_by'] )? $_POST['sel_by'] :1;
	$search_type=isset($_POST['sel_typ']) && trim($_POST['sel_typ'] )? $_POST['sel_typ'] :1;
	$search_value=isset($_POST['txt_value']) && trim($_POST['txt_value'] )? $_POST['txt_value'] :'';
	$counter_sel=isset($_POST['sel_counter']) && trim($_POST['sel_counter'] )? $_POST['sel_counter'] :'';
	$counter_to=isset($_POST['to_counter']) && trim($_POST['to_counter'] )? $_POST['to_counter'] :0;
	$title="Exhausted Product Report Of ";
	if($counter_sel)
	{
		$cuntr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_sel");
		$title .=$cuntr_id;
	}
	
	if($search_value)
	{
		if($search_by==1)
			$title_cnd='Product Id';
		else
		if($search_by==2)
			$title_cnd='Description';
		else
		if($search_by==3)
			$title_cnd='Product Type';
		else
		if($search_by==4)
			$title_cnd='Chemical Name';
		else
		if($search_by==5)
			$title_cnd='Company Id';
			
		if($search_type==1)
			$title_cnd=$title_cnd." Start With ".$search_value;
		else
		if($search_type==2)
			$title_cnd=$title_cnd." Have Any Where ".$search_value;
			
		$title_cnd_d=$title." And ".$title_cnd;
	}
	else
	$title_cnd_d=$title;
	//echo $title_cnd_d;
	if(isset($_POST['butn_show']))
	{
		if($search_by)
		$_SESSION['search_by']=$search_by;
		if($title_cnd_d)
		$_SESSION['title_exhast']=$title_cnd_d;
		if($search_value)
		$_SESSION['search_value1']=$search_value;
		$_SESSION['rprt_typ']=$rprt_typ;
	}
////////////////////for pagination////////////////////////////////////////////////////////////////////////////////////////
	$FromSelVal=isset($_REQUEST['hidFromSel']) && $_REQUEST['hidFromSel'] ? $_REQUEST['hidFromSel'] : 0; 
	$GgloSel=isset($_REQUEST['gloSel']) && $_REQUEST['gloSel'] ? $_REQUEST['gloSel'] : ""; 
	$FirstReg=isset($_REQUEST['txtEntVal']) && $_REQUEST['txtEntVal'] ? $_REQUEST['txtEntVal'] : 0;
	
	
	$ActType=isset($_REQUEST['radioacttype']) && $_REQUEST['radioacttype'] ? $_REQUEST['radioacttype'] : "";
	
	if(isset($_REQUEST['cmbmaxrowdisplay']))
	{
		$_SESSION['maxrowdisplay']=$_REQUEST['cmbmaxrowdisplay'];
	}
	else
	{
	  $_SESSION['maxrowdisplay']=10;
	}
	
	$Lmt=$_SESSION['maxrowdisplay'];
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

?>
<html>
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
<head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	

	<script>
	$(function() {

		$( "#txt_cmpany" ).autocomplete({
		source: 'search_cmpany.php',
		minLength: 1
		});
		
		$( ".txtboxavrg12" ).autocomplete({
		source: 'searchmunit.php',
		minLength: 1
		});
		
	});
	</script>
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<script>
		function fullvalid()
		{
			var date1s=document.getElementById("dated_from").value;
			var date2s=document.getElementById("dated_to").value;
			if(!document.getElementById("dated_from").value)
			{
				alert("Please Select The Date");
				document.getElementById("dated_from").focus();
				return false;
			}
			if(date1s && date2s)
			{
				dateFirst = date1s.split('/');
				dateSecond = date2s.split('/');
				var D1 = new Date(dateFirst[2], dateFirst[1], dateFirst[0]); //Year, Month, Date
				var D2 = new Date(dateSecond[2], dateSecond[1], dateSecond[0]);
				
				if(D1>D2)
				{
					alert("Please Enter A Valid Date Differene");
					document.getElementById("dated_from").focus();
					return false;
				}
			}
			
		}
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='exhausted_stock_report.php';
		}
		function go_pdf(date1,date2,serch_val)
		{
			
			window.open ('exhausted_stock_pdf.php?datep1='+date1+'&datep2='+date2+'&serch_val='+serch_val);
		}
		function go_excel(date1,date2,serch_val)
		{
			
			window.open ('exhausted_stock_excel.php?datep1='+date1+'&datep2='+date2+'&serch_val='+serch_val);
		}
		function check_cntr()
		{
			var frm_vlue=document.getElementById("sel_counter").value;
			var to_value=document.getElementById("to_counter").value;
			if(frm_vlue==to_value)
			{
				document.getElementById("to_counter").value=0;
				alert("Transfer Report Not Possible In Same Counter");
				return false;
			}
		}
		
	</script>
	
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
</head>
<body>
	<form id="frm" name="frm" method="post" action="">
	<div id="loading" align="center" style=" 
				width: 100%;
		   height: 100%;
		   top: 0px;
		   left: 0px;
		   position: fixed;
		   display: none;
		   opacity: 0.7;
		   background-color: #fff;
		   z-index: 100;
		   text-align: center;" > 
	  <p align="center" style="font-size: large; top:50px; left:30px;">
	
		<img align="" src="../images/processing.gif" width="5%" height="5%" style="position: absolute;
  top: 350px;
  left: 520px;
  z-index: 100; ">
		
	  </p>
</div>
	<?php
	MasterPageHeader("../");

	?>
	<br><br><br><br>
	
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>SLOW MOVING PRODUCT REPORT </b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend>Search</legend></td>
		 		 <td></td>
		  	</tr>
			
		<tr>
			<td width="27%" align="left">&nbsp;</td>
			<td width="19%" align="left">&nbsp;</td>
			<td width="1%">&nbsp;</td>
			<td width="27%">&nbsp;</td>
			<td width="12%"></td>
			<td width="14%"></td>
		</tr>
		<tr>
			<td width="27%" align="left">&nbsp;</td>
			<td align="left">Company Id</td>
			<td>:</td>
			<td><input type="text" name="txt_cmpany" id="txt_cmpany" value="<?php if($cmpany_id) echo $cmpany_id; ?>" class="txtboxlarge1">
            </td>
			<td width="12%"></td>
			<td width="14%"></td>
			
		</tr>
		<tr>
			<td width="27%" align="left">&nbsp;</td>
			<td align="left">Search By</td>
			<td>:</td>
			<td><select name="sel_by" id="sel_by" onChange="">
			<?php
			
			if($search_by==1)
			{
			?>
			
			<option value="1" selected>Product Id</option>
			<option value="2">Description</option>
			<option value="3">Product Type</option>
			<option value="4">Chemical Name</option>
			<option value="5">Comp Id</option>
			<?php
			}
			else
			if($search_by==2)
			{
			?>
			
			<option value="1">Product Id</option>
			<option value="2" selected>Description</option>
			<option value="3">Product Type</option>
			<option value="4">Chemical Name</option>
			<option value="5">Comp Id</option>
			<?php
			}
			else
			if($search_by==3)
			{
			?>
			
			<option value="1">Product Id</option>
			<option value="2">Description</option>
			<option value="3" selected>Product Type</option>
			<option value="4">Chemical Name</option>
			<option value="5">Comp Id</option>
			<?php
			}
			else
			if($search_by==4)
			{
			?>
			
			<option value="1">Product Id</option>
			<option value="2">Description</option>
			<option value="3">Product Type</option>
			<option value="4" selected>Chemical Name</option>
			<option value="5">Comp Id</option>
			<?php
			}
			else
			if($search_by==5)
			{
			?>
			
			<option value="1">Product Id</option>
			<option value="2">Description</option>
			<option value="3">Product Type</option>
			<option value="4">Chemical Name</option>
			<option value="5" selected>Comp Id</option>
			<?php
			}
			?>
			</select>
            </td>
			<td width="12%"></td>
			<td width="14%"></td>
			
		</tr>
		<tr>
			<td width="27%" align="left">&nbsp;</td>
			<td align="left">Search Type</td>
			<td>:</td>
			<td><select name="sel_typ" id="sel_typ" onChange="">
			<?php
			if($search_type==1)
			{
			?>
			<option value="1" selected>Start With</option>
			<option value="2">Any Where</option>
			<?php
			}
			else
			if($search_type==2)
			{
			?>
			<option value="1">Start With</option>
			<option value="2" selected>Any Where</option>
			<?php
			}
			?>
			</select>
            </td>
			<td width="12%"></td>
			<td width="14%"></td>
			
		</tr>
		<tr>
			<td width="27%" align="left">&nbsp;</td>
			<td align="left">Search Value</td>
			<td>:</td>
			<td><input type="text" name="txt_value" id="txt_value" value="<?php if($search_value) echo $search_value; ?>" class="txtboxlarge1">
            </td>
			<td width="12%"></td>
			<td width="14%"></td>
			
		</tr>
		<tr>
			<td colspan="4" align="right"><input type="radio" name="dis_rad" id="dis_rad" value="1" checked>
			Diplay product with receipt and issue >=<input type="text" name="txt_start" id="txt_start"  class="txtboxavrg12" <?php if($start_vlue) { ?> value="<?php echo $start_vlue; ?>" <?php } ?>>
			And <=<input type="text" name="txt_end" id="txt_end"  class="txtboxavrg12" <?php if($end_vlue) { ?> value="<?php echo $end_vlue; ?>" <?php } ?>>
		    </td>
			<td align="left">&nbsp;</td>
			<td width="14%"></td>
			
		</tr>
		<tr>
			<td colspan="2" align="right"><input type="radio" name="dis_rad" id="dis_rad" value="2">
		    Diplay product with No Issue </td>
			<td align="right">&nbsp;</td>
			<td align="left">
            </td>
			<td align="left">&nbsp;</td>
			<td width="14%"></td>
			
		</tr>
	    </table>
    </fieldset></td>
   <td colspan="2"></td>
  </tr>
  <tr>
		<td align="center">
		  <input type="submit" name="butn_show" id="butn_show" class="button1m" value="Show" onClick="return fullvalid();"> 
		   <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
		<td width="1%">&nbsp;</td>
		<td width="1%"></td>
			
	</tr>
  <td class="labels"><fieldset class="fieldsetnew">
	<table width="100%">
		<tr>
			
			<td colspan="2" ><legend>Slow Moving Details</legend></td>
			 <td width="10%"></td>
		</tr>
		<?php
		if(isset($_POST['butn_show']))
		{
		?>
		<tr>
			<td width="71%"></td>
			<td width="19%"></td>
			<td><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
			onClick="go_pdf('<?php echo $date1 ?>','<?php echo $date2 ?>','<?php echo $search_value ?>');">&nbsp;
			<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel('<?php echo $date1 ?>','<?php echo $date2 ?>',<?php echo $rprt_typ ?>,'<?php echo $search_value ?>');">&nbsp;&nbsp;</td>
		</tr>
		<?php
		}
		?>
		<tr>
		<td colspan="3">
			<table width="99%">
			
				
			<tr bgcolor="#CC9999">
				<th width="10%" align="center" class="tdtr1tab">Sl No</th>
				<th width="20%" align="center" class="tdtr1tab">Product Name</th>
				<th width="10%" align="center" class="tdtr1tab">Type</th>
				<th width="10%" align="center" class="tdtr1tab">Company Id</th>
				<th width="10%" align="center" class="tdtr1tab">Receipt</th>
				<th width="10%" align="center" class="tdtr1tab">Issue</th>
				<th width="10%" align="center" class="tdtr1tab">Issue Percentage</th>
				<th width="10%" align="center" class="tdtr1tab">Last 60 days Issue</th>
				<th width="10%" align="center" class="tdtr1tab">Last Issue Date</th>
				<th width="10%" align="center" class="tdtr1tab">Stock</th>
				
				
			</tr>
			</table>
			<?php
				if(isset($_POST['butn_show']))
				{
				?>
			<div id="disp" style="overflow-y:scroll; height:300; width:100%; background-color:#ffffff">
			<table width="100%">
			<?php
			/*strSQLIssues = "SELECT Counter_Issue_D.Product_Id,Description,Type,Comp_Id," & _
                      "SUM(Qty_Issued) AS TotalIssues " & _
                      "FROM Product_M,Counter_Issue_M,Counter_Issue_D " & _
                      "WHERE Product_M.Product_Id=Counter_Issue_D.Product_Id " & _
                      "AND Counter_Issue_M.Issue_Id=Counter_Issue_D.Issue_Id " & _
                      "AND Counter_Issue_M.Issue_Date>='" & Format(GetCurDate - 60, "yyyy-mm-dd") & "' " & _
                      "AND Counter_Issue_M.Issue_Date<='" & Format(GetCurDate, "yyyy-mm-dd") & "' "
					  */
			$curnt_date=  date('Y-m-d');
			$previous_date=date('Y-m-d', strtotime("-60 days"));
			
			if($rprt_type==1) 
			{
				if($start_vlue && $end_vlue)
				{
					$qry_issue="select * from godown.counter_issue_d where issue_dep_index is not null and 
					issue_index IN(select issue_index from godown.counter_issue_m where issue_date between '$previous_date'
					 and '$curnt_date' and app_status=3) and qty_issued>='$start_vlue' and qty_issued<='$end_vlue'";
				}
				
			}
			else
			if($rprt_type==2)
			{
				$qry_issue="select * from godown.purchase_invoice_d where invoice_dep_index is not null and 
				invoice_index IN(select invoice_index from godown.purchase_invoice_m where invoice_date between '$previous_date'
				and '$curnt_date' and app_status=3)";
			}
					  
			//$qry_invce="select * from godown.counter_issue_m where invoice_index is not null";
			if($cmpany_id || $search_value)
			{
				$qry_sub=" and product_index IN(select product_index from parameter.product_m where product_index is not null";
				if($cmpany_id)
				$qry_sub.=" and comp_id='$cmpany_id'";
				if($search_value)
				{
					if($search_by==1)
					{
						if($search_type && $search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							if($search_type==1)
							$qry_sub .=" and product_id like '$strup%' or product_id like '$strlw%' or product_id like '$strfir%'";
							else
							if($search_type==2)
							$qry_sub .=" and product_id like '%$strup%' or product_id like '%$strlw%' or product_id like '%$strfir%'";
						}
					}
					else
					if($search_by==2)
					{
						if($search_type && $search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							if($search_type==1)
							$qry_sub .=" and description like '$strup%' or description like '$strlw%' or description like '$strfir%'";
							else
							if($search_type==2)
							$qry_sub .=" and description like '%$strup%' or description like '%$strlw%' or description like '%$strfir%'";
						}
					}
					else
					if($search_by==3)
					{
						if($search_type && $search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							if($search_type==1)
							$qry_sub .=" and ptype like '$strup%' or ptype like '$strlw%' or ptype like '$strfir%'";
							else
							if($search_type==2)
							$qry_sub .=" and ptype like '%$strup%' or ptype like '%$strlw%' or ptype like '%$strfir%'";
						}
					}
					else
					if($search_by==4)
					{
						if($search_type && $search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							if($search_type==1)
							$qry_sub .=" and chemical_name like '$strup%' or chemical_name like '$strlw%' or chemical_name like '$strfir%'";
							else
							if($search_type==2)
							$qry_sub .=" and chemical_name like '%$strup%' or chemical_name like '%$strlw%' or chemical_name like '%$strfir%'";
						}
					}
					else
					if($search_by==5)
					{
						if($search_type && $search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							if($search_type==1)
							$qry_sub .=" and comp_id like '$strup%' or comp_id like '$strlw%' or comp_id like '$strfir%'";
							else
							if($search_type==2)
							$qry_sub .=" and comp_id like '%$strup%' or comp_id like '%$strlw%' or comp_id like '%$strfir%'";
						}
					}
					
				}
				$qry_sub .=")";
			}
			echo $qry_sale=$qry_issue.$qry_sub;
			
			$_SESSION['qry_exhast_rprt'] = $qry_sale;
				$sql_pro=pg_query($conn,$qry_sale);
				$numrows=pg_num_rows($sql_pro);
				
				$slNo=1;
				while($Rows=pg_fetch_object($sql_pro))
				{
					
					$product_index=$Rows->product_index;
					$batch_id=$Rows->batch_id;
					$issue_id=$Rows->issue_id;
					$issue_index=$Rows->issue_index;
					$sr=$Rows->sr;
					$qty_issued=$Rows->qty_issued;
					$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
					$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
					$mfgr=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
					
					$recipt=getAfield($conn,"tot_quantity","godown.stock_godown_m","where product_index='$product_index' 
					and batch_id='$batch_id' and sel_price='$sr'");
					$blnce_stck=getAfield($conn,"quantity","godown.stock_godown_m","where product_index='$product_index' 
					and batch_id='$batch_id' and sel_price='$sr'");
					if($issue_index)
					$issue_date=getAfield($conn,"issue_date","godown.counter_issue_m","where issue_index='$issue_index'");
					$dis_issue=getdisplaydate($issue_date);
					if($recipt)
					{
						$issue_percentage=($qty_issued/$recipt)*100;
						$issue_percentage=round($issue_percentage, 2);
						//echo $countr_stck."<br>";
						if($color=="#e6ffee")
							$color="#e0ebeb";
						else
							$color="#e6ffee";
						if($countr_stck==0)
						{
					?>
					<tr bgcolor="<?php echo $color ?>">
						<td align="center" class="tdtr1" width="10%"><?php echo $slNo ?></td>
						<td align="left" class="tdtr1" width="20%"><?php echo $description ?></td>
						<td align="center" class="tdtr1" width="10%"><?php echo $ptype ?></td>
						<td align="center" class="tdtr1" width="10%"><?php echo $mfgr ?></td>
						<td align="center" class="tdtr1" width="10%"><?php echo $recipt ?></td>
						<td align="center" class="tdtr1" width="10%"><?php echo $issue_id ?></td>
						<td align="center" class="tdtr1" width="10%"><?php echo $issue_percentage ?></td>
						<td align="center" class="tdtr1" width="10%"><?php echo $qty_issued ?></td>
						<td align="center" class="tdtr1" width="10%"><?php echo $dis_issue ?></td>
						<td align="center" class="tdtr1" width="10%"><?php echo $blnce_stck; ?></td>
						
					
					</tr>
					<?php
					}
					$slNo++;
					}
				}
				if($numrows>0)
				{
				?>
				
				<?php
				}
				else
				{
				?>
				<tr bgcolor="#CC9999">
					<td align="center" colspan="6">No Records Found</td>
					
					</tr>
				<?php
				}
			}
			?>
			</table>
			</div>
		</td>
		</tr>
		</table>
     </fieldset></td>
    <td colspan="2"></td>
  	</tr>
		
	  </table>
		
	</form>
</body>
</html>