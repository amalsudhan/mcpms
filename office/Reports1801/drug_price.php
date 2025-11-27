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
	
	//$counter_indx=8;
	if($counter_indx)
	$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_indx");
	
	$date1=isset($_POST['dated_from']) && trim($_POST['dated_from'] )? $_POST['dated_from'] :'';
	if($date1)
		$db_from=getdbdate($date1);
	$date2=isset($_POST['dated_to']) && trim($_POST['dated_to'] )? $_POST['dated_to'] :'';
	if($date2)
		$db_to=getdbdate($date2);
	
	
	
	$counter_sel=isset($_POST['sel_counter']) && trim($_POST['sel_counter'] )? $_POST['sel_counter'] :'';
	
	
	if(isset($_POST['butn_show']))
	{
		$drg_cost=isset($_POST['txt_price']) && trim($_POST['txt_price'] )? $_POST['txt_price'] :0;
		if($counter_sel)
		{
			$cuntr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_sel");
			$title="Drug Cost Report of ".$cuntr_id;
		}
		if($date1 && $date2)
		{
			$title .=", Date Between ".$date1." And ".$date2;
		}
		else
		{
			$title .=" And Date :-".$date1;
		}
		if($drg_cost)
		{
			$title .=",Cost Greater Than ".$drg_cost;
		}
		if($search_by)
		$_SESSION['search_by']=$search_by;
		if($title)
		$_SESSION['title_exp']=$title;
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

		$( ".txtboxlarge1" ).autocomplete({
		source: 'searchmeterial.php',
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
			if(document.getElementById("sel_categry").value==0)
			{
				alert("Please Select The Type");
				document.getElementById("sel_categry").focus();
				return false;
			}
			if(!document.getElementById("dated_from").value)
			{
				alert("Please Select The Date");
				document.getElementById("dated_from").focus();
				return false;
			}
			if(date1s && date2s)
			{
				/*if( (new Date(date1s).getTime() <= new Date(date2s).getTime()))
				{	*/			
				var strtDt  = new Date(date1s);
				var endDt  = new Date(date2s);
				var flag = 0; // false
				
				if (strtDt<=endDt)
				{
				   flag = 1; // true
				  
				}
				else
				{
					alert("Please Enter A Valid Date Difference");
					return false;
				}
			}
			
		}
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='bad_stock_report.php';
		}
		function go_pdf(date1,date2)
		{
			
			window.open ('drug_price_pdf.php?datep1='+date1+'&datep2='+date2);
		}
		function go_excel(date1,date2)
		{
			
			window.open ('drug_price_excel.php?datep1='+date1+'&datep2='+date2);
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
			<td colspan="3" align="center"><b>DRUG COST REPORT </b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend>Search</legend></td>
		 		 <td></td>
		  	</tr>
			
		<!-- <tr>
			<td width="18%" align="left"></td>
			<td align="left" class="tdtr"><input type="radio" name="rad_from" id="rad_from" value="1" <?php if($rprt_typ==1 || !$rprt_typ) { ?> checked <?php }?> onClick="submit(this.form);">Counter From</td>
			<td></td>
			<td class="tdtr"><input type="radio" name="rad_from" id="rad_from" value="2" <?php if($rprt_typ==2) { ?> checked <?php }?> onClick="submit(this.form);">Counter To</td>
			<td width="10%"></td>
			<td width="25%"></td>
			
		</tr> -->
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">Counter</td>
			<td width="1%">:</td>
			<td width="27%"><select name="sel_counter" id="sel_counter" >
			<?php
			if($counter_indx)
			{ 
			?>
			<option value="<?php echo $counter_indx ?>" selected><?php echo $counter_id ?></option>
			<?php
			}
			else
			{
			
			 LoadCombo($conn,"parameter.counter_m","counter_index","counter_id",$counter_sel,"where status='C' order by counter_id asc"); ?>
			<?php
			}
			
			?>
			</select></td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
		
		
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">From Date</td>
			<td>:</td>
			<td><input type="text" name="dated_from" id="dated_from" value="<?php if($date1) echo $date1; else  echo $curnt_date;?>" class="textboxsmall1" onBlur="checkDate(this);" autofocus="autofocus" maxlength="10">
                <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
                <script type="text/javascript">
				Calendar.setup({
				inputField : "dated_from",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			  </script>
            </td>
			<td width="10%"></td>
			<td width="25%"></td>
			
		</tr>
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">To Date</td>
			<td>:</td>
			<td><input type="text" name="dated_to" id="dated_to" value="<?php if($date2) echo $date2; ?>" class="textboxsmall1" onBlur="checkDate(this);" autofocus="autofocus" maxlength="10">
                <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal12"/>
                <script type="text/javascript">
				Calendar.setup({
				inputField : "dated_to",
				ifFormat : "%d/%m/%Y",
				button : "cal12"
				}); 
			  </script>
            </td>
			<td width="10%"></td>
			<td width="25%"></td>
			
		</tr>
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">Drug Cost Greater Than</td>
			<td width="1%">:</td>
			<td width="27%"><input type="text" name="txt_price" id="txt_price" value="<?php if($drg_cost) echo $drg_cost ?>" class="txtbox" maxlength="10"></td>
			<td width="10%"></td>
			<td width="25%"></td>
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
			
			<td colspan="2" ><legend>Drug Cost Details</legend></td>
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
			onClick="go_pdf('<?php echo $date1 ?>','<?php echo $date2 ?>');">&nbsp;
			<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " 
			onClick="go_excel('<?php echo $date1 ?>','<?php echo $date2 ?>');">&nbsp;&nbsp;</td>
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
				<th width="10%" align="center" class="tdtr1tab">Batch Id</th>
				<th width="10%" align="center" class="tdtr1tab">Company Id</th>
				<th width="10%" align="center" class="tdtr1tab">Cost</th>
				<th width="10%" align="center" class="tdtr1tab">Sales Count</th>
			</tr>
			</table>
			<?php
				if(isset($_POST['butn_show']))
				{
				?>
			<div id="disp" style="overflow-y:scroll; height:300; width:100%; background-color:#ffffff">
			<table width="100%">
			<?php
			
				$qry_sale="select distinct product_index,batch_id from counter.sales_d where bill_dep_index is not null";
				$qry_cnt="select count(bill_dep_index) as cnt_pro,mrp from counter.sales_d where bill_dep_index is not null";
				if($date1)
				{
					
					//$qry=$qry_sale." and bill_index IN";
					$qry_cnt .=" and bill_index IN";
					if($date1 && $date2)
					{
						$qry.="(select bill_index from counter.sales_m where counter_index='$counter_sel' and bill_date between '$db_from' and '$db_to')";
					}
					else
					$qry.="(select cdamage_index from counter.sales_m where counter_index='$counter_sel' and bill_date='$db_from')";
				}
				if($drg_cost)
					$qry.=" and mrp>=$drg_cost";
				$qry_sale=$qry_sale." and bill_index IN".$qry;
				
				
				$_SESSION['qry_drug_stc'] = $qry_sale;
				$_SESSION['qry_sub_drug'] = $qry_cnt;
				$_SESSION['qry_q'] = $qry;
				$sql_pro=pg_query($conn,$qry_sale);
				$numrows=pg_num_rows($sql_pro);
				
				$slNo=1;
				while($Rows=pg_fetch_object($sql_pro))
				{
					
					$batch_id=$Rows->batch_id;
					$product_index=$Rows->product_index;
					$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
					$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
					$mfgr=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
					$qry_cnt_q=$qry_cnt.$qry." and product_index='$product_index' and batch_id='$batch_id' group by mrp";
					$sql_pro_cnt=pg_query($conn,$qry_cnt_q);
					if($cnt_rw=pg_fetch_object($sql_pro_cnt))
					{
						$cnt_pro=$cnt_rw->cnt_pro;
						$mrp=$cnt_rw->mrp;
					}
					$totl_cunt=$totl_cunt+$cnt_pro;
					//echo "<br>";
					$qry_cnt_q="";
					if($color=="#e6ffee")
						$color="#e0ebeb";
					else
						$color="#e6ffee";
				?>
				<tr bgcolor="<?php echo $color ?>">
					<td align="center" class="tdtr1" width="10%"><?php echo $slNo ?></td>
					
					<td align="left" class="tdtr1" width="20%"><?php echo $description ?></td>
					<td align="center" class="tdtr1" width="10%"><?php echo $ptype; ?></td>
					<td align="center" class="tdtr1" width="10%"><?php echo $batch_id; ?></td>
					<td align="center" class="tdtr1" width="10%"><?php echo $mfgr ?></td>
					<td align="center" class="tdtr1" width="10%"><?php echo $mrp; ?></td>
					<td align="center" class="tdtr1" width="10%"><?php echo $cnt_pro; ?></td>
				
				</tr>
				<?php
				$slNo++;
				}
				if($numrows>0)
				{
				?>
				<tr bgcolor="#CC9999">
					<td align="center" colspan="6">Total Count</td>
					<td align="center" class="tdtr1"><?php echo $totl_cunt ?></td>
					
				</tr>
				<?php
				}
				else
				{
				?>
				<tr bgcolor="#CC9999">
					<td align="center" colspan="9">No Records Found</td>
					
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