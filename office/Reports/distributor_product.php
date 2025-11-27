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
			window.open ('distributor_product_pdf.php?serch_val='+serch_val);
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
			window.open ('product_list_excel.php?serch_val='+serch_val);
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
						"distributor_auto.php",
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
			<td colspan="3" align="center"><b>PRODUCT LIST  </b></td>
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
			
			
			<option value="1">Distributor</option>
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
				<th width="5%" align="center" class="tdtr1tab">Sl No</th>
				<th width="15%" align="left" class="tdtr1tab">Distributor</th>
				<th width="15%" align="left" class="tdtr1tab">Manufacturer</th>
				<th width="20%" align="left" class="tdtr1tab">Item Name</th>
				<th width="5%" align="left" class="tdtr1tab">Type</th>
				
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
						
						echo $strup = strtoupper($search_value);
						if($search_value)
							{
								//echo "111";
								$qry_sale="  select description,ptype,comp_id from parameter.product_m where comp_id in 
								(select comp_id from parameter.supplier_d where sup_id='$search_value') order by comp_id,description";
  
  										$sql_pro=pg_query($conn,$qry_sale);
										$numrows=pg_num_rows($sql_pro);
										$sl=1;
										while($Rows=pg_fetch_object($sql_pro))
										{
											 $desc = $Rows ->description;
											$ptype = $Rows ->ptype;
											 $comp_id = $Rows ->comp_id;
												 
											if($color=="#e6ffee")
												$color="#e0ebeb";
											else
												$color="#e6ffee";
											?>
											<tr bgcolor="<?php echo $color ?>">
											<td align="center" class="tdtr1" width="5%"><?php echo $sl ?></td>
											<td align="left" class="tdtr1" width="15%"><?php echo $search_value ?></td>
											<td align="left" class="tdtr1" width="15%"><?php echo $comp_id ?></td>
											<td align="left" class="tdtr1" width="20%"><?php echo $desc ?></td>
											<td align="left" class="tdtr1" width="5%"><?php echo $ptype ?></td>
											</tr>
											<?PHP
											$sl++;
											}
								
										}
										
							else
							{
							 $sl=1;
							//  echo "111";
								$qry_dis=" SELECT sup_id FROM parameter.supplier_m where sup_id not IN
								(select comp_id FROM parameter.company_m ) order by supplier_name";
  
  										$sql_dis=pg_query($conn,$qry_dis);
										$numrows_dis=pg_num_rows($sql_dis);
										
										while($Rows_dis=pg_fetch_object($sql_dis))
										{
											 $sup_id = $Rows_dis ->sup_id;
											 
															$qry_sale1="  select description,ptype,comp_id from parameter.product_m where comp_id in 
												(select comp_id from parameter.supplier_d where sup_id='$sup_id') order by comp_id,description";
					
														$sql_pro=pg_query($conn,$qry_sale1);
														$numrows=pg_num_rows($sql_pro);
														
														while($Rows=pg_fetch_object($sql_pro))
														{
														   
															 $desc = $Rows ->description;
															 $ptype = $Rows ->ptype;
															 $comp_id = $Rows ->comp_id;
																 
															if($color=="#e6ffee")
																$color="#e0ebeb";
															else
																$color="#e6ffee";
															?>
															<tr bgcolor="<?php echo $color ?>">
															<td align="center" class="tdtr1" width="5%"><?php echo $sl ?></td>
															<td align="left" class="tdtr1" width="15%"><?php echo $sup_id ?></td>
															<td align="left" class="tdtr1" width="15%"><?php echo $comp_id ?></td>
															<td align="left" class="tdtr1" width="20%"><?php echo $desc ?></td>
															<td align="left" class="tdtr1" width="5%"><?php echo $ptype ?></td>
															</tr>
															<?PHP
															$sl++;
															}
										}
							}
										
										
										
										
					}
					
				
					
				//echo $qry_sale;
				$_SESSION['qry_newprd_rprt'] = $qry_sale;
				$_SESSION['qry_dis'] = $qry_dis;
				
					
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