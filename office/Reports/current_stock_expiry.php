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
	
	//$counter_indx=10;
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
	$title="Current Stock Report ";
	if($counter_sel)
	{
		$cuntr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_sel");
		$title .=$cuntr_id;
	}
	
	if($search_value)
	{
		if($search_by==1)
			$title_cnd='Item Name';
		else
		if($search_by==2)
			$title_cnd='Type';
		else
		if($search_by==3)
			$title_cnd='Chemical name';
		else
		if($search_by==4)
			$title_cnd='Manufacturer';
					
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
			window.parent.location.href='current_stock_expiry.php';
		}
		function go_pdf(serch_val)
		{
			window.open ('current_stock_exp_pdf.php?serch_val='+serch_val);
			//window.open ('current_stock_exp_pdf.php?serch_val='+serch_val+'&item='+item_name+'&type='+type+'&chem='+chem+'&mfgr='+mfgr+'&batch='+batch+'&expi='+expi+'&cr='+cr+'&qty='+qty+'&price='+price+'&group='+group+'&cost='+cost);
		}
		function go_excel(serch_val)
		{
		
			/*if(document.getElementById("item_name").checked==true)
			{
			var item_name=document.getElementById("item_name").value; 
			}
			else
			item_name=0;
			 if(document.getElementById("type").checked==true)
			{
			var type=document.getElementById("type").value; 
			}
			else
			type=0;
			 if(document.getElementById("chem").checked==true)
			{
			var chem=document.getElementById("chem").value; 
			}
			else
			chem=0;
			 if(document.getElementById("mfgr").checked==true)
			{
			var mfgr=document.getElementById("mfgr").value; 
			}
			else
			mfgr=0;
			if(document.getElementById("batch").checked==true)
			{
			var batch=document.getElementById("batch").value; 
			}
			else
			batch=0;
			if(document.getElementById("exp").checked==true)
			{
			var expi=document.getElementById("exp").value; 
			}
			else
			expi=0;
			if(document.getElementById("cr").checked==true)
			{
			var cr=document.getElementById("cr").value; 
			}
			else
			cr=0;
			 if(document.getElementById("qty").checked==true)
			{
			var qty=document.getElementById("qty").value; 
			}
			else
			qty=0;
			 if(document.getElementById("group").checked==true)
			{
			var group=document.getElementById("group").value; 
			}
			else
			group=0;
			 if(document.getElementById("price").checked==true)
			{
			var price=document.getElementById("price").value; 
			}
			else
			price=0;
			if(document.getElementById("cost").checked==true)
			{
			var cost=document.getElementById("cost").value; 
			}
			else
			cost=0;
			window.open ('current_stock_exp_excel.php?serch_val='+serch_val+'&item='+item_name+'&type='+type+'&chem='+chem+'&mfgr='+mfgr+'&batch='+batch+'&expi='+expi+'&cr='+cr+'&qty='+qty+'&group='+group+'&price='+price+'&cost='+cost);
			*/
			window.open ('current_stock_exp_excel.php?serch_val='+serch_val);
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
		 function type_autocomplete()
	     {
				  
				  $(function()
				   {
					 $( "#txt_value" ).autocomplete({
					 source: function(request, response) {
					 $.getJSON
					 (
						"Select_type_current_exp.php",
						{ term:request.term, type:$('#sel_by').val() }, 
						 response
						);
					},
					minLength: 0
				});
			});
		  }
		function split_product(value)
		{
		var split_value=value.split('***');
		document.getElementById("txt_value").value=split_value[0];
		}
	</script>
	
	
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
			<td colspan="3" align="center"><b>CURRENT STOCK REPORT</b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend>Search</legend></td>
		 		 <td></td>
		  	</tr>
			
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">&nbsp;</td>
			<td width="1%">&nbsp;</td>
			<td width="27%">&nbsp;</td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
		
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">Search By</td>
			<td>:</td>
			<td><select name="sel_by" id="sel_by" onChange="">
			<?php
			
			if($search_by==1)
			{
			?>
			<option value="1" selected>Item Name</option>
			<option value="2">Type</option>
			<option value="3">Chemical Name</option>
			<option value="4">Manufacturer</option>
			<?php
			}
			else
			if($search_by==2)
			{
			?>
			<option value="1" >Item Name</option>
			<option value="2" selected>Type</option>
			<option value="3">Chemical Name</option>
			<option value="4">Manufacturer</option>
			<?php
			}
			else
			if($search_by==3)
			{
			?>
			<option value="1" >Item Name</option>
			<option value="2" >Type</option>
			<option value="3" selected>Chemical Name</option>
			<option value="4">Manufacturer</option>
			<?php
			}
			else
			if($search_by==4)
			{
			?>
			<option value="1" >Item Name</option>
			<option value="2" >Type</option>
			<option value="3" >Chemical Name</option>
			<option value="4" selected>Manufacturer</option>
			<?php
			}
			/*else
			if($search_by==5)
			{
			?>
			<option value="1" >Item Name</option>
			<option value="2" >Type</option>
			<option value="3" >Chemical Name</option>
			<option value="4" >mfg</option>
			<?php
			}*/
			?>
			</select>
            </td>
			<td width="10%"></td>
			<td width="25%"></td>
			
		</tr>
		<!--<tr>
			<td width="18%" align="left">&nbsp;</td>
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
			<td width="10%"></td>
			<td width="25%"></td>
			
		</tr>-->
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">Search Value</td>
			<td>:</td>
			<td><input type="text" name="txt_value" id="txt_value" value="<?php if($search_value) echo $search_value; ?>" class="txtboxlarge1" onKeyPress="type_autocomplete();" onChange="split_product(this.value);">
            </td>
			<td width="10%"></td>
			<td width="25%"></td>
			
		</tr>
	    </table>
    </fieldset></td>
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
			
			<td colspan="2" ><legend>Current Stock Details</legend></td>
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
			onClick="go_pdf('<?php echo $search_value ?>');">&nbsp;
			<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel('<?php echo $search_value ?>');">&nbsp;&nbsp;</td>
		</tr>
		<?php
		}
		?>
	
			<tr>
		<td colspan="3">
			<table width="99%">
			
				
			<tr bgcolor="#CC9999">
				<th width="4%" align="center" class="tdtr1tab">Sl No</th>
				<th width="13%" align="left" class="tdtr1tab">Item Name</th>
				<th width="5%" align="left" class="tdtr1tab">Type</th>
				<th width="15%" align="left" class="tdtr1tab">Chemical Name</th>
				<th width="10%" align="left" class="tdtr1tab">Manufacturer</th>
				<th width="8%" align="left" class="tdtr1tab">Batch</th>
				<th width="8%" align="left" class="tdtr1tab">Expiry</th>
				<th width="8%" align="left" class="tdtr1tab">C.Rate</th>
				<th width="8%" align="left" class="tdtr1tab">Quantity</th>
				<th width="8%" align="left" class="tdtr1tab">Price</th>
				<th width="8%" align="left" class="tdtr1tab">Cost</th>
				<!--<th width="8%" align="left" class="tdtr1tab">Group</th>-->
			</tr>
				</table>
			
		<?php
		if(isset($_POST['butn_show']))
		{
		?>
		<div id="disp" style="overflow-y:scroll; height:300; width:100%; background-color:#ffffff">
			<table width="99%">

			<?php
			
					//$qry_sale="select comp_index from parameter.company_m where comp_index is not null";
				
					$qry="select product_index from parameter.product_m where product_index is not null ";
					if($search_by==1)
					{
						if($search_type && $search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							//if($search_type==1)
							$qry .=" and description like '$strup' or description like '$strlw' or description like '$strfir'";
							//else
							//if($search_type==2)
							//$qry .=" and description like '%$strup%' or description like '%$strlw%' or description like '%$strfir%'";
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
							//if($search_type==1)
							$qry .=" and ptype like '$strup' or ptype like '$strlw' or ptype like '$strfir'";
							//else
							//if($search_type==2)
							//$qry .=" and ptype like '%$strup%' or ptype like '%$strlw%' or ptype like '%$strfir%'";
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
							//if($search_type==1)
							$qry .=" and chemical_name like '$strup' or chemical_name like '$strlw' or chemical_name like '$strfir'";
							//else
							//if($search_type==2)
							//$qry .=" and chemical_name like '%$strup%' or chemical_name like '%$strlw%' or chemical_name like '%$strfir%'";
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
							//if($search_type==1)
							$qry .=" and comp_id like '$strup' or comp_id like '$strlw' or comp_id like '$strfir'";
							//else
							//if($search_type==2)
							//$qry .=" and comp_id like '%$strup%' or comp_id like '%$strlw%' or comp_id like '%$strfir%'";
						}
					}
					/*else
					if($search_by==5)
					{
						if($search_type && $search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							if($search_type==1)
							$qry .=" and batch_id like '$strup%' or batch_id like '$strlw%' or batch_id like '$strfir%')";
							else
							if($search_type==2)
							$qry .=" and batch_id like '%$strup%' or batch_id like '%$strlw%' or batch_id like '%$strfir%')";
						}
					}*/
				
					if($search_value)
					{
						$qry_sale="Select product_m.description,ptype,chemical_name,company_m.comp_id as comp_id,batch_id,expiry_date,cr,sel_price,damaged,
						expired,slowmoving,banned,pricerevision,
						(damaged+expired+slowmoving+banned+pricerevision+withoutorder) as quantity,
						(damaged+expired+slowmoving+banned+pricerevision)*cr  as cost from godown.stock_godown_m,parameter.product_m,
						parameter.company_m 
						where product_m.product_id = stock_godown_m.product_id 
						and product_m.comp_id = company_m.comp_id and (damaged > 0 OR expired>0 OR slowmoving>0 OR banned>0 OR pricerevision>0 OR withoutorder>0) and product_m.product_index in (".$qry.") order by (company_m.comp_id,product_m.description) asc";
						
						$qry_grid=" product_index IN(".$qry.")";
						
					}
					else
					{
					//$qry_sale="select * from godown.exgodown_receipt_d where product_index is not null order by expiry_date asc";
					/*$qry_sale="select distinct(product_index),batch_id,rate,expiry_date from  
						godown.exgodown_receipt_d where product_index is not null order by expiry_date asc";*/
						$qry_sale="Select product_m.description,ptype,chemical_name,company_m.comp_id as comp_id,batch_id,expiry_date,cr,sel_price,damaged,expired,slowmoving,banned,pricerevision,
						(damaged+expired+slowmoving+banned+pricerevision+withoutorder) as quantity,
						(damaged+expired+slowmoving+banned+pricerevision)*cr  as cost from godown.stock_godown_m,parameter.product_m,parameter.company_m where product_m.product_id = stock_godown_m.product_id 
						and product_m.comp_id = company_m.comp_id and (damaged > 0 OR expired>0 OR slowmoving>0 OR banned>0 OR pricerevision>0  OR withoutorder>0) order by (company_m.comp_id,product_m.description) asc";
					$qry_grid=" product_index is not null";
					}
				//echo $qry_sale;
				$_SESSION['qry_newprd_rprt'] = $qry_sale;
				$_SESSION['qry_grid'] = $qry_grid;
				$sql_pro=pg_query($conn,$qry_sale);
				$numrows=pg_num_rows($sql_pro);
				$sl=1;
				while($Rows=pg_fetch_object($sql_pro))
				{
					 $desc = $Rows ->description;
					$ptype = $Rows ->ptype;
						$chemical_name = $Rows ->chemical_name;
						 $comp_id = $Rows ->comp_id;
						  $exp_date = $Rows ->expiry_date;
						//  $dis_expire1=getdisplaydate($exp_dat);
						$newdate=split('-',$exp_date);
						$expiry_date=$newdate[1].'-'.$newdate[0];
						$batch_id=$Rows ->batch_id;
					 $qty_received=$Rows ->quantity;
					 $rate=$Rows ->cr;
					 $price=$Rows ->sel_price;
					$cost=$Rows ->cost;
					if($color=="#e6ffee")
						$color="#e0ebeb";
					else
						$color="#e6ffee";
					?>
					<tr bgcolor="<?php echo $color ?>">
					<td align="center" class="tdtr1" width="4%"><?php echo $sl ?></td>
					<td align="left" class="tdtr1" width="13%"><?php echo $desc ?></td>
					<td align="center" class="tdtr1" width="5%"><?php echo $ptype ?></td>
					<td align="left" class="tdtr1" width="15%"><?php echo $chemical_name ?></td>
					<td align="left" class="tdtr1" width="10%"><?php echo $comp_id ?></td>
					<td align="left" class="tdtr1" width="8%"><?php echo $batch_id ?></td>
					<td align="left" class="tdtr1" width="8%"><?php echo $expiry_date ?></td>
					<td align="left" class="tdtr1" width="8%"><?php echo $rate ?></td>
					<td align="left" class="tdtr1" width="8%"><?php echo $qty_received ?></td>
					<td align="left" class="tdtr1" width="8%"><?php echo $price?></td>
					<td align="left" class="tdtr1" width="8%"><?php echo $cost ?></td>
					<!--<td align="left" class="tdtr1" width="8%"><?php echo $group ?></td>-->
					</tr>
					<?PHP
					$sl++;
					//}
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