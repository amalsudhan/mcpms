<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$prodct_cd=getnextcode($conn);
	///////////////Get Next Product Code/////////////////////////////////////////////////////////////////////////////////////////
	function getnextcode($conn)
	{
		$rslt=pg_query($conn,"select product_id from parameter.product_m where product_index=(select max(product_index) from parameter.product_m)");
		$myRow=pg_fetch_object($rslt);
		$prdct_id=$myRow->product_id;
		$id=explode("/", $prdct_id);
		$nxtid=$id[1]+1;
		$nxt_prodct_id='PRD/'.$nxtid;
		return($nxt_prodct_id);
	}
	
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
$searchbys=isset($_POST['searchby']) && trim($_POST['searchby'] )? $_POST['searchby'] :'0';
$searchtypes=isset($_POST['searchtype']) && trim($_POST['searchtype'] )? $_POST['searchtype'] :'1';
$searchvalues=isset($_POST['searchvalue']) && trim($_POST['searchvalue'] )?pg_escape_string(trim( $_POST['searchvalue'])) :'';
if(isset($_POST['butn_product']))
{
	///////////////Value Posted//////////////////////////////////////////////////////////////////////////////////////////////////
	
	$product_id=isset($_POST['product_code']) && trim($_POST['product_code'] )? $_POST['product_code'] :'NULL';
	$description=isset($_POST['product_descrpn']) && trim($_POST['product_descrpn'] )?pg_escape_string(trim( $_POST['product_descrpn'])) :'';
	$comp_index=isset($_POST['company']) && trim($_POST['company'] )? $_POST['company'] :'NULL';
	$comp_id=getAfield($conn,"comp_id","parameter.company_m","where  comp_index=$comp_index");
	
	$ptype=isset($_POST['product_type']) && trim($_POST['product_type'] )?pg_escape_string(trim( $_POST['product_type'])) :'';
	$reorder_godown=isset($_POST['reordr_godown']) && trim($_POST['reordr_godown'] )?pg_escape_string(trim( $_POST['reordr_godown'])) :'';
	$reorder_counter=isset($_POST['reordr_counter']) && trim($_POST['reordr_counter'] )?pg_escape_string(trim( $_POST['reordr_counter'])) :'';
	
	$tax=isset($_POST['tax']) && trim($_POST['tax'] )?pg_escape_string(trim( $_POST['tax'])) :'';
	$narcotic=isset($_POST['narcotic']) && trim($_POST['narcotic'] )? $_POST['narcotic'] :'0';
	if(!$narcotic)
		$narcotic=0;
	$costly=isset($_POST['costly']) && trim($_POST['costly'] )? $_POST['costly'] :'0';
	if(!$costly)
		$costly=0;
	$case_qty=isset($_POST['case_qntity']) && trim($_POST['case_qntity'] )?pg_escape_string(trim( $_POST['case_qntity'])) :'';
	$shelf_life=isset($_POST['shelf_life']) && trim($_POST['shelf_life'] )?pg_escape_string(trim( $_POST['shelf_life'])) :'';
	$chemical_name=isset($_POST['chemicl_name']) && trim($_POST['chemicl_name'] )?pg_escape_string(trim( $_POST['chemicl_name'])) :'';
	
	$ob=isset($_POST['ob']) && trim($_POST['ob'] )?pg_escape_string(trim( $_POST['ob'])) :'';
	$ob_date=isset($_POST['ob_date']) && trim($_POST['ob_date'] )?pg_escape_string(trim( $_POST['ob_date'])) :'';
	$ob_dbdate=getdbdate($ob_date);
	
	$month_req=isset($_POST['month_requird']) && trim($_POST['month_requird'] )?pg_escape_string(trim( $_POST['month_requird'])) :'';
	$beg_sls_date=isset($_POST['beg_sls_date']) && trim($_POST['beg_sls_date'] )?pg_escape_string(trim( $_POST['beg_sls_date'])) :'';
	$beg_dbdate=getdbdate($beg_sls_date);
	
	//////////////Save Product/////////////////////////////////////////////////////////////////////////////////////////////////	
	
	if($_POST['butn_product']=="Add Product")
	{
		$chkrowexist=getAfield($conn,"description","parameter.product_m","where  description='$description'");
		if($chkrowexist)
		{
			print("<script>alert('The Product is Existed');</script>");
		}
		else
		{
			$qry_insert="INSERT INTO parameter.product_m(product_id,description,comp_index,comp_id";
			$values="VALUES('$product_id','$description','$comp_index','$comp_id'";
			if($ptype)
			{
				$qry_insert.=",ptype";
				$values.=",'$ptype'";
			}
			if($reorder_godown)
			{
				$qry_insert.=",reorder_godown";
				$values.=",'$reorder_godown'";
			}
			if($reorder_counter)
			{
				$qry_insert.=",reorder_counter";
				$values.=",'$reorder_counter'";
			}
			if($tax)
			{
				$qry_insert.=",tax";
				$values.=",'$tax'";
			}
			if($narcotic==1 || $narcotic==0)
			{
				$qry_insert.=",narcotic";
				$values.=",'$narcotic'";
			}
			if($costly==1 || $costly==0)
			{
				$qry_insert.=",costly";
				$values.=",'$costly'";
			}
			if($case_qty)
			{
				$qry_insert.=",case_qty";
				$values.=",'$case_qty'";
			}
			if($shelf_life)
			{
				$qry_insert.=",shelf_life";
				$values.=",'$shelf_life'";
			}
			if($chemical_name)
			{
				$qry_insert.=",chemical_name";
				$values.=",'$chemical_name'";
			}
			if($ob)
			{
				$qry_insert.=",ob";
				$values.=",'$ob'";
			}
			if($ob_date)
			{
				$qry_insert.=",ob_date";
				$values.=",'$ob_dbdate'";
			}
			if($month_req)
			{
				$qry_insert.=",month_req";
				$values.=",'$month_req'";
			}
			if($beg_sls_date)
			{
				$qry_insert.=",beg_sls_date";
				$values.=",'$beg_dbdate'";
			}
			$qry_insert.=")";
			$values.=")";
			$qry_insert.="$values";
			//echo $qry_insert;
			$sql_result=pg_query($conn,$qry_insert);
			if($sql_result)
			{
				print("<script>alert('The Product Added Sucessfully'); window.parent.location.href='add_product.php';</script>");
			}
			else
			{
				print("<script>alert('The Product Adding Failed');</script>");
			}
			
		}
	}
	if($_POST['butn_product']=="Update")
	{
		$prduct_index=isset($_POST['prduct_index']) && trim($_POST['prduct_index'] )?pg_escape_string(trim( $_POST['prduct_index'])) :'';
		$mes=UpdateQry($conn,"parameter.product_m","description='$description',comp_index='$comp_index',comp_id='$comp_id',
		ptype='$ptype',reorder_godown='$reorder_godown',reorder_counter='$reorder_counter',tax='$tax',narcotic='$narcotic',
		costly='$costly',case_qty='$case_qty',shelf_life='$shelf_life',chemical_name='$chemical_name',ob='$ob',ob_date='$ob_dbdate',
		month_req='$month_req',beg_sls_date='$beg_dbdate'","where product_index=$prduct_index");
		if($mes==true)
		print("<script>alert('Updated Successfully');</script>");
		else
		print("<script>alert('Updation Failed!!');</script>");
	}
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
<head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	
	<script type="text/javascript">
	
	function stringchknum(vlue,idv)
	{
		if (isNaN(vlue))
		{
			document.getElementById(idv).value="";
			alert("Only Numbers are Possible");
			return false;
		}
		else
		{
			return true;
		}
	}
	function fullvalid(btnid)
	{
		var btnvlue=document.getElementById(btnid).value;
		if(!document.getElementById("product_descrpn").value)
		{
			alert("Please Enter Product Description");
			document.getElementById("product_descrpn").focus();
			return false;
		}
		else
		if(document.getElementById("company").value==0)
		{
			alert("Please Select Company Name");
			document.getElementById("company").focus();
			return false;
		}
		else
		if(!document.getElementById("chemicl_name").value)
		{
			alert("Please Enter Chemical Name");
			document.getElementById("chemicl_name").focus();
			return false;
		}
		else
		var  val = show_confirm(btnvlue);
		if(val==true)
		{
			return true;
		}
		else
		return false;
	
	}
	function show_confirm(button_name)
	{
		if(button_name == "Add Product")
			var r=confirm("Do you want to Add Product ..?");
		else if(button_name == "Update")
			var r=confirm("Do you want to Update ..?");
				
		if (r==true)
			return true;
		else
			return false;
	}
	function resetall()
	{
		document.getElementById("butn_product").value='Add Product';
	}
	function searchvalid()
	{
		if(document.getElementById("searchby").value==0)
		{
			alert("Please Select Search By");
			document.getElementById("searchby").focus();
			return false;
		}
		else
		if(!document.getElementById("searchvalue").value)
		{
			alert("Please Enter Search Value");
			document.getElementById("searchvalue").focus();
			return false;
		}
		else
		return true;
	}
	function clearsearch()
	{
		window.parent.location.href='add_product.php';
	}
	
	</script>
	 <script>
	$(function() {

		$( "#chemicl_name" ).autocomplete({
		source: 'searchcmp.php',
		minLength: 1
		});
		
		$( "#product_type" ).autocomplete({
		source: 'search1.php'
		});
	});
	
	/*$(function() {
    src = 'http://domain.com/index.php';

    // Load the cities straight from the server, passing the country as an extra param
    $("#city_id").autocomplete({
        source: function(request, response) {
            $.ajax({
                url: src,
                dataType: "json",
                data: {
                    term : request.term,
                    country_id : $("#country_id").val()
                },
                success: function(data) {
                    response(data);
                }
            });
        },
        min_length: 3,
        delay: 300
    });
});*/

	$("#product").autocomplete({
	  source: function(request, response) {
		$.getJSON("product_auto_complete.php", { postcode: $('#zipcode').val() }, 
				  response);
	  },
	  minLength: 2,
	  select: function(event, ui){
		//action
	  }
	});
	</script>
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	 
	

	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
</head>
<body>
	<form id="frm" name="frm" method="post" action="">
	<input type="hidden" name="prduct_index" id="prduct_index" value="">
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center">
		<tr>
			<td colspan="7" align="center"><b>ADD PRODUCT</b></td>
		</tr>
		<tr>
			<td width="4%">&nbsp;</td>
			<td width="18%">&nbsp;</td>
			<td width="3%"></td>
			<td width="34%"></td>
			<td width="18%">Product Code </td>
			<td width="4%">:</td>
			<td width="19%"><input type="text" name="product_code" id="product_code" value="<?php echo $prodct_cd;  ?>" class="txtboxreadonly" readonly="readonly"></td>
		</tr>
		<tr>
			<td width="4%">&nbsp;</td>
			<td width="18%" align="left"><label class="fontlabel">Description</label><font  color="#FF0000">*</font></td>
			<td width="3%">:</td>
			<td width="34%"><input type="text" name="product_descrpn" id="product_descrpn" value="" class="txtboxlarge" maxlength="50" autofocus="autofocus"></td>
			<td width="18%" align="left"><label class="fontlabel">Product Type</label></td>
			<td width="4%">:</td>
			<td width="19%"><input type="text" name="product_type" id="product_type" value="" class="txtbox" maxlength="10"></td>
			
		</tr>
		<tr>
			<td width="4%">&nbsp;</td>
			<td width="18%" align="left"><label class="fontlabel">Chemical Name</label><font  color="#FF0000">*</font></td>
			<td width="3%">:</td>
			<td width="34%"><input type="text" name="chemicl_name" id="chemicl_name" value="" class="txtboxlarge" onKeyPress="return dropvalues();" maxlength="100"></td>
			<td width="18%" align="left"><label class="fontlabel">Reorder Godown</label></td>
			<td width="4%">:</td>
			<td width="19%"><input type="text" name="reordr_godown" id="reordr_godown" value="" class="txtbox" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);" maxlength="15"></td>
		</tr>
		<tr>
			
			<td width="4%">&nbsp;</td>
			<td width="18%" align="left"><label class="fontlabel">Company<font  color="#FF0000">*</font></label></td>
			<td width="3%">:</td>
			<td width="34%"><select name="company" id="company" class="combo_small">
	 		<option value="0">--Select Company--</option>
			<?php  LoadCombo($conn,"parameter.company_m","comp_index","company_name",'',"order by company_name asc"); ?>
			</select></td>
			<td width="18%" align="left"><label class="fontlabel">Reorder Counter</label></td>
			<td width="4%">:</td>
			<td width="19%"><input type="text" name="reordr_counter" id="reordr_counter" value="" class="txtbox" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);" maxlength="15"></td>
			
		</tr>
		<tr>
			<td width="4%">&nbsp;</td>
			<td width="18%" align="left"><label class="fontlabel">Case Quantity</label></td>
			<td width="3%">:</td>
			<td width="34%"><input type="text" name="case_qntity" id="case_qntity" value="" class="txtbox" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);" maxlength="15"></td>
			<td width="18%" align="left"><label class="fontlabel">Tax</label></td>
			<td width="4%">:</td>
			<td width="19%"><input type="text" name="tax" id="tax" value="" class="txtbox" maxlength="11" onBlur="return stringchknum(this.value,this.id);"></td>
			
		</tr>
		<tr>
			<td width="4%">&nbsp;</td>
			<td width="18%" align="left"><label class="fontlabel">Shelf Life</label></td>
			<td width="3%">:</td>
			<td width="34%"><input type="text" name="shelf_life" id="shelf_life" value="" class="txtbox" maxlength="20"></td>
			<td width="18%" align="left"><label class="fontlabel">Narcotic</label></td>
			<td width="4%">:</td>
			<td width="19%"><input type="checkbox" name="narcotic" id="narcotic" value="1"></td>
		</tr>
		<tr>
			<td width="4%">&nbsp;</td>
			<td width="18%" align="left"><label class="fontlabel">Monthly Requirement</label></td>
			<td width="3%">:</td>
			<td width="34%"><input type="text" name="month_requird" id="month_requird" value="" class="txtbox" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);" maxlength="15"></td>
			<td width="18%" align="left"><label class="fontlabel">Costly</label></td>
			<td width="4%">:</td>
			<td width="19%"><input type="checkbox" name="costly" id="costly" value="1"></td>
			
		</tr>
		<tr>
			<td width="4%">&nbsp;</td>
			<td width="18%" align="left"><label class="fontlabel">OB</label></td>
			<td width="3%">:</td>
			<td width="34%"><input type="text" name="ob" id="ob" value="" class="txtbox" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);" maxlength="15"></td>
			<td width="18%" align="left"><label class="fontlabel">Begining Sales Date</label></td>
			<td width="4%">:</td>
			<td width="19%"><input type="text" name="beg_sls_date" id="beg_sls_date" value="<?php echo $curnt_date; ?>" class="textboxsmall" onBlur="checkDate(this);">
			<img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
			<script type="text/javascript">
				Calendar.setup({
				inputField : "beg_sls_date",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			</script>
			</td>
		
		</tr>
		<tr>
			<td width="4%">&nbsp;</td>
			<td width="18%" align="left"><label class="fontlabel">OB Date</label></td>
			<td width="3%">:</td>
			<td width="34%"><input type="text" name="ob_date" id="ob_date" value="" class="textboxsmall" onBlur="checkDate(this);">
			<img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal5"/>
			<script type="text/javascript">
				Calendar.setup({
				inputField : "ob_date",
				ifFormat : "%d/%m/%Y",
				button : "cal5"
				}); 
			</script>
			</td>
			<td width="18%" align="left"></td>
			<td width="4%"></td>
			<td width="19%"></td>
		</tr>
		<tr>
			<td width="4%">&nbsp;</td>
			<td width="18%"></td>
			<td width="3%"></td>
			<td width="34%" align="right"><input type="submit" name="butn_product" id="butn_product" class="button1" value="Add Product" onClick="return fullvalid(this.id);"></td>
			<td width="18%" align="left"><input type="reset" name="butn_clear" id="butn_clear" class="button1" value="Clear" onClick="return clearsearch();"></td>
			<td width="4%"></td>
			<td width="19%"></td>
		</tr>
		<tr>
			<td width="4%">&nbsp;</td>
			<td width="18%"></td>
			<td width="3%"></td>
			<td width="34%"></td>
			<td width="18%" ></td>
			<td width="4%"></td>
			<td width="19%"></td>
		</tr>
		<tr>
			
			<td colspan="7" rowspan="1" >
				<table width="100%" bgcolor="#99CCFF">
					
					<tr>
						<td width="158" align="right">Search By</td>
						<td width="8">:</td>
						<td width="121">
						<select name="searchby" id="searchby" onChange="">
						<?php
							if($searchbys==0)
							{
							
						?>
							<option value="0"></option>
							<option value="1">Description</option>
							<option value="2">Chemical Name</option>
							<option value="3">Code</option>
							<option value="4">Type</option>
							<?php
							}
							else
							{
							
								if($searchbys==1)
								{
									echo "<option value=1 selected='selected'>Description</option>";
									echo "<option value=2>Chemical Name</option>";
									echo "<option value=3>Code</option>";
									echo "<option value=4>Type</option>";
								}
								else
								if($searchbys==2)
								{
									echo "<option value=1>Description</option>";
									echo "<option value=2 selected='selected'>Chemical Name</option>";
									echo "<option value=3>Code</option>";
									echo "<option value=4>Type</option>";
								}
								else
								if($searchbys==3)
								{
									echo "<option value=1>Description</option>";
									echo "<option value=2>Chemical Name</option>";
									echo "<option value=3 selected='selected'>Code</option>";
									echo "<option value=4>Type</option>";
								}
								else
								if($searchbys==4)
								{
									echo "<option value=1>Description</option>";
									echo "<option value=2>Chemical Name</option>";
									echo "<option value=3>Code</option>";
									echo "<option value=4 selected='selected'>Type</option>";
								}
							
						
							}
						?>
						</select>
						</td>
					
						<td width="128" align="right">Search Type</td>
						<td width="11">:</td>
						<td width="93">
						<select name="searchtype" id="searchtype" onChange="">
						<?php
							if($searchtypes==1)
							{
						?>
							<option value="1" selected="selected">Start With</option>
							<option value="2">Equal To</option>
						<?php
							}
							else
							{
								echo "<option value=1>Start With</option>";
								echo "<option value=2 selected='selected'>Equal To</option>";
							}
						?>
						</select>
						</td>
					
						<td width="128" align="right">Search Value</td>
						<td width="15">:</td>
						<td width="144"><input type="text" name="searchvalue" id="searchvalue" value="<?php echo $searchvalues ?>" class="txtbox"></td>
					
						<td width="9" align="right">&nbsp;</td>
						<td width="8">&nbsp;</td>
						<td width="113"><input type="submit" name="btn_search" id="btn_search" value="Search" onClick="return searchvalid();">
						<!-- <input type="reset" name="clear_search" id="clear_search" value="Clear" onClick="return clearsearch();"> --></td>
					</tr>
			  </table>
			</td>
		</tr>
		<tr>
			
		</tr>
		
		
	</table>
	<?php
		$table_quey="select * from parameter.product_m";
		//echo $searchvalues;
		if($searchbys!=0 &&  $searchtypes && $searchvalues)
		{
			if($searchtypes==1)
			{
				$strup = strtoupper($searchvalues);
				$strlw = strtolower($searchvalues);
				$strfir = ucfirst($searchvalues);
				if($searchbys==1)
					$table_quey.="  where description like '$strup%' or description like '$strlw%' or description like '$strfir%'";
				else
				if($searchbys==2)
					$table_quey.="  where chemical_name like '$strup%' or chemical_name like '$strlw%' or chemical_name like '$strfir%'";
				else
				if($searchbys==3)
					$table_quey.="  where product_id like '$strup%' or product_id like '$strlw%' or product_id like '$strfir%'";
				else
				if($searchbys==4)
					$table_quey.="  where ptype like '$strup%' or ptype like '$strlw%' or ptype like '$strfir%'";
			}
			else
			if($searchtypes==2)
			{
				$strup = strtoupper($searchvalues);
				$strlw = strtolower($searchvalues);
				$strfir = ucfirst($searchvalues);
				if($searchbys==1)
					$table_quey.="  where description='$strup' or description='$strlw' or description='$strfir'";
				else
				if($searchbys==2)
					$table_quey.="  where chemical_name='$strup' or chemical_name='$strlw' or chemical_name='$strfir'";
				else
				if($searchbys==3)
					$table_quey.="  where product_id='$strup' or product_id='$strlw' or product_id='$strfir'";
				else
				if($searchbys==4)
					$table_quey.="  where ptype='$strup' or ptype='$strlw' or ptype='$strfir'";
			}
				
		}
		//echo $table_quey;
		$qury_row=pg_query($conn,$table_quey);
		$TotalRows=pg_num_rows($qury_row);
		if($TotalRows>0)
		{
			$_SESSION['STotRows']=$TotalRows;
			if(!isset($_SESSION['BalRows'])) $_SESSION['BalRows']=$TotalRows;
		
			setOffSetAndBalanceRows($GgloSel,$FirstVal,$Lmt,$Lmt,$TotalRows);
			$table_quey.="  order by product_index desc";
			setOffSetAndBalanceRows($GgloSel,$FirstReg,$Lmt,$Lmt,$TotalRows);
				
			$offset=$_SESSION['SOffset'];
				
			
			$table_quey=$table_quey." offset ".$_SESSION['SOffset']." limit $Lmt";
			$qury_reslt=pg_query($conn,$table_quey);
			
			
			
	
	?>
	<table width="80%" cellpadding="3" cellspacing="3" border="1" align="center" class="tableclass">
	<tr>
		<th colspan="8" bgcolor="#6699FF" align="left">
		<?php
			$FColor="#000000";
			displayRptButtons($_SESSION['SOffset'],$TotalRows,$_SESSION['BalRows'],$_SESSION['STotRows'],"add_product.php",$FColor,$Lmt,$_SESSION['maxrowdisplay']);
		?>	
		</th>
    </tr>
	<tr>
		<th class="tdth" width="8%">Sl No</th>
		<th class="tdth" width="10%">Product code</th>
		<th class="tdth" width="20%">Product Description</th>
		<th class="tdth" width="20%">Chemical Name</th>
		<th class="tdth" width="20%">Company</th>
		<th class="tdth" width="10%">Product Type</th>
		<th class="tdth" width="6%">Edit</th>
	</tr>
	<?php
		$sln=1;
		while($table=pg_fetch_object($qury_reslt))
		{
			$product_index=$table->product_index;
			$product_id=$table->product_id;
			$description=$table->description;
			$comp_index=$table->comp_index;
			if($comp_index)
			$disply_comp=getAfield($conn,"company_name","parameter.company_m","where  comp_index=$comp_index");
			$ptype=$table->ptype;
			$tax=$table->tax;
			$chemical_name=$table->chemical_name;
			$passstr="$product_index,Edit_product";
			if($color=="#C0D5DA")
			{
				$color="#A6B9D0";
			}
			else
			{
				$color="#C0D5DA";
			}
			
	?>
	<tr bgcolor="<?php echo $color ?>">
		<td class="tdtr"><?php echo $sln ?></td>
		<td class="tdtr"><?php echo $product_id ?></td>
		<td class="tdtr"><?php echo $description ?></td>
		<td class="tdtr"><?php echo $chemical_name ?></td>
		<td class="tdtr"><?php echo $disply_comp ?></td>
		<td class="tdtr"><?php echo $ptype ?></td>
		<td class="tdtr"><img src="../images/bedit.png" title="Click for Edit" <?php print(" onclick=\"ajaxpagemcpms('$passstr')\"");?>/></td>
	</tr>
	<?php
			$sln++;
		}
	?>
	</table>
	<?php
		}
		else
		print("<script>alert('No Records Found!!');</script>");
	?>
	</form>
</body>
</html>
