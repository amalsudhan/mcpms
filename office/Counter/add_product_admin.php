<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Counter/edit_color_change.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$prodct_cd=getnextcode($conn);
	///////////////Get Next Product Code/////////////////////////////////////////////////////////////////////////////////////////
	$CurUsId=getCurUserId();
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	$roleid=$_SESSION['user_role']; 
	//$encripted_menuidies=$_REQUEST['pstr']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_addpro'];
	$_SESSION['pster_addpro']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
	function getnextcode($conn)
	{
		$rslt=pg_query($conn,"select product_id from parameter.product_m where product_index=(select max(product_index) from parameter.product_m)");
		$myRow=pg_fetch_object($rslt);
		$prdct_id=$myRow->product_id;
		if($prdct_id)
		{
			$id=explode("/", $prdct_id);
			$nxtid=$id[1]+1;
			$nxt_prodct_id='PRD/'.$nxtid;
		}
		else
		{
			$nxtid=1;
			$nxt_prodct_id='PRD/'.$nxtid;
		}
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
	$hsn_code=isset($_POST['hsn_code']) && trim($_POST['hsn_code'] )?pg_escape_string(trim( $_POST['hsn_code'])) :'';
	$comp_index=isset($_POST['comp_index']) && trim($_POST['comp_index'] )? $_POST['comp_index'] :0;
	$comp_id=getAfield($conn,"comp_id","parameter.company_m","where  comp_index=$comp_index");
	
	$ptype=isset($_POST['product_type']) && trim($_POST['product_type'] )?pg_escape_string(trim( $_POST['product_type'])) :'';
	if(!$ptype)
		$ptype=0;
	$reorder_godown=isset($_POST['reordr_godown']) && trim($_POST['reordr_godown'] )?pg_escape_string(trim( $_POST['reordr_godown'])) :'';
	if(!$reorder_godown)
		$reorder_godown=0;
	$reorder_counter=isset($_POST['reordr_counter']) && trim($_POST['reordr_counter'] )?pg_escape_string(trim( $_POST['reordr_counter'])) :'';
	if(!$reorder_counter)
		$reorder_counter=0;
	$tax=isset($_POST['tax']) && trim($_POST['tax'] )?pg_escape_string(trim( $_POST['tax'])) :'';
	if(!$tax)
		$tax=0;
	$narcotic=isset($_POST['narcotic']) && trim($_POST['narcotic'] )? $_POST['narcotic'] :'0';
	if(!$narcotic)
		$narcotic=0;
	$costly=isset($_POST['costly']) && trim($_POST['costly'] )? $_POST['costly'] :'0';
	if(!$costly)
		$costly=0;
	$case_qty=isset($_POST['case_qntity']) && trim($_POST['case_qntity'] )?pg_escape_string(trim( $_POST['case_qntity'])) :'';
	if(!$case_qty)
		$case_qty=0;
	$shelf_life=isset($_POST['shelf_life']) && trim($_POST['shelf_life'] )?pg_escape_string(trim( $_POST['shelf_life'])) :'';
	if(!$shelf_life)
		$shelf_life='';
	$chemical_name=isset($_POST['chemicl_name']) && trim($_POST['chemicl_name'] )?pg_escape_string(trim( $_POST['chemicl_name'])) :'';
	$ob=isset($_POST['ob']) && trim($_POST['ob'] )?pg_escape_string(trim( $_POST['ob'])) :'';
	if(!$ob)
		$ob=0;
	$ob_date=isset($_POST['ob_date']) && trim($_POST['ob_date'] )?pg_escape_string(trim( $_POST['ob_date'])) :'';
	$ob_dbdate=getdbdate($ob_date);
	
	$month_req=isset($_POST['month_requird']) && trim($_POST['month_requird'] )?pg_escape_string(trim( $_POST['month_requird'])) :'';
	if(!$month_req)
		$month_req=0;
	$beg_sls_date=isset($_POST['beg_sls_date']) && trim($_POST['beg_sls_date'] )?pg_escape_string(trim( $_POST['beg_sls_date'])) :'';
	$beg_dbdate=getdbdate($beg_sls_date);

	echo "manuval===".$manuval=isset($_POST['manuval']) && trim($_POST['manuval'] )? $_POST['manuval'] :'0';
	if(!$manuval)
	$manuval=0;
	echo "cgst===".$cgst=isset($_POST['cgst']) && trim($_POST['cgst'] )?pg_escape_string(trim( $_POST['cgst'])) :0;
	echo "sgst===".$sgst=isset($_POST['sgst']) && trim($_POST['sgst'] )?pg_escape_string(trim( $_POST['sgst'])) :0;
	
	//////////////Save Product/////////////////////////////////////////////////////////////////////////////////////////////////	
	
	if($_POST['butn_product']=="Add Product")
	{
		$begtrans="BEGIN ";
		$exctrans=pg_query($conn,$begtrans);
		$product_id=getnextcode($conn);
		$chkrowexist=getAfield($conn,"description","parameter.product_m","where  description='$description' and ptype='$ptype' and comp_id='$comp_id' ");// or chemical_name='$chemical_name'
		if($chkrowexist)
		{
			print("<script>alert('The Product is Existed');</script>");
		}
		else
		{
			$qry_insert="INSERT INTO parameter.product_m(product_id,description,comp_index,comp_id,hsn_code,userid";
			$values="VALUES('$product_id','$description','$comp_index','$comp_id','$hsn_code',$CurUsId";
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
			$qry_insert;
			$sql_result=pg_query($conn,$qry_insert);
			if($sql_result)
			{
		       $count=getAfield($conn,"count(*)","parameter.counter_m","where  status='C' "); // or chemical_name='$chemical_name'
			   for($r=1;$r<=$count;$r++)
			   {
			    $s=$r+7;
				 $insr="INSERT INTO parameter.reorder_level(
						product_id, description, ptype, comp_id,comp_index,counter_index,reorder_level)
						VALUES ('$product_id', '$description', '$ptype', '$comp_id','$comp_index', '$s', '0')";
						$ex_insr=pg_query($conn,$insr);
				}
			}
			
			$activityflag=2;
			$activity_table_name='parameter.product_m';
			$activity_table_index1=getmaximumvalue('product_index',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			if($sql_result && $activityqry==1)
			{
			pg_query($conn,"COMMIT");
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
		$begtrans="BEGIN ";
		$exctrans=pg_query($conn,$begtrans);
		$prduct_index=isset($_POST['prduct_index']) && trim($_POST['prduct_index'] )?pg_escape_string(trim( $_POST['prduct_index'])) :'';
		
		/*$chkrowexist=getAfield($conn,"description","parameter.product_m","where  description='$description'");// or chemical_name='$chemical_name'
		if($chkrowexist)
		{
			print("<script>alert('The Product is Existed');</script>");
		}
		else
		{*/
			echo "update parameter.product_m set description='$description',comp_index='$comp_index',comp_id='$comp_id',hsn_code='$hsn_code',userid='$CurUsId',
		ptype='$ptype',reorder_godown='$reorder_godown',reorder_counter='$reorder_counter',tax='$tax',narcotic='$narcotic',
		costly='$costly',case_qty='$case_qty',shelf_life='$shelf_life',chemical_name='$chemical_name',ob='$ob',ob_date='$ob_dbdate',
		month_req='$month_req',beg_sls_date='$beg_dbdate',mauval_flag=$manuval,cgst='$cgst',sgst='$sgst' where product_index=$prduct_index ";

	 	$mes=UpdateQry($conn,"parameter.product_m","description='$description',comp_index='$comp_index',comp_id='$comp_id',hsn_code='$hsn_code',userid='$CurUsId',
		ptype='$ptype',reorder_godown='$reorder_godown',reorder_counter='$reorder_counter',tax='$tax',narcotic='$narcotic',
		costly='$costly',case_qty='$case_qty',shelf_life='$shelf_life',chemical_name='$chemical_name',ob='$ob',ob_date='$ob_dbdate',
		month_req='$month_req',beg_sls_date='$beg_dbdate',mauval_flag=$manuval,cgst='$cgst',sgst='$sgst'","where product_index=$prduct_index");

		$prod_id=getAfield($conn,"product_id","parameter.product_m","where product_index=$prduct_index");

		if($mes)
		{
			 $updateqry="UPDATE parameter.reorder_level SET comp_id='$comp_id', comp_index='$comp_index',ptype='$ptype',description='$description' where product_id='$prod_id' ";
			 $ex_updateqry=pg_query($conn,$updateqry);
		}
		//}
			$activityflag=3;
			$activity_table_name='parameter.product_m';
			$activity_table_index1=getmaximumvalue('product_index',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
		if($mes==true && $activityqry==1)
		{
		pg_query($conn,"COMMIT");
		print("<script>alert('Updated Successfully');window.parent.location.href='add_product.php';</script>");
		/*print("<script>alert('Updated Successfully''); window.parent.location.href='add_product.php';</script>");*/
		}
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
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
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
		if(!document.getElementById("hsn_code").value)
		{
			alert("Please Enter HSN Code");
			document.getElementById("hsn_code").focus();
			return false;
		}
		else
		if(!document.getElementById("chemicl_name").value)
		{
			alert("Please Enter Chemical Name");
			document.getElementById("chemicl_name").focus();
			return false;
		}
		/*else
		if(!document.getElementById("hsn_code").value)
		{
			alert("Please Enter HSN Code ");
			document.getElementById("hsn_code").focus();
			return false;
		}*/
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
		source: 'search.php',
		minLength: 1
		});
		
		$( "#product_type" ).autocomplete({
		source: 'search1.php'
		});
		
		$( "#product_descrpn" ).autocomplete({
		source: 'search_descr.php'
		});
	});
	
function compautocomplete(val,str)
{

// clear_row(val);
//var supp_id=document.frm.supplier.value;

	//var func=document.getElementById("order_index").value;
	
	//if(supp_id)
	{
  $(document).ready(function(){
  $("#company").autocomplete({
        source:  'companyNameAutocopl.php', // The source of the AJAX results
        minLength: 1, // The minimum amount of characters that must be typed before the autocomplete is triggered
        focus: function( event, ui ) { // What happens when an autocomplete result is focused on
		
            $("#company").val( ui.item.value );
            return false;
      },
      select: function ( event, ui ) { // What happens when an autocomplete result is selected
	
          $("#company").val( ui.item.value );
          $('#comp_index').val( ui.item.id );
		  
      }
  });
});
//if(document.getElementById("product_sel"+val).value=="")
//clear_row(val);
}
}
function goaction(categ,type,svalue)
		{
			
			window.open('add_product_pdf.php?categ='+categ+'&type='+type+'&svalue='+svalue);
		}
		function goactionex(categ,type,svalue)
		{
			
			window.open('add_product_excel.php?categ='+categ+'&type='+type+'&svalue='+svalue);
		}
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
	<?php
	MasterPageHeader("../");

	?>
	<br><br><br><br>
	<?php
	if($flagfunc)
	{
	?>
	<input type="hidden" name="prduct_index" id="prduct_index" value="">
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="hidaprvval" id="hidaprvval" value="<?php print($approvfunc)?>">
	<input type="hidden" name="img_id" id="img_id" value="">
    <table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="6" align="center"><b>PRODUCT DETAILS</b></td>
		</tr>
		<tr>
		<td colspan="4" class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend>Product Details</legend></td>
		 		 <td colspan="2"></td>
		  	</tr>
		<tr>
			<td width="4%">&nbsp;</td>
			<td width="18%">&nbsp;</td>
			<td width="3%"></td>
			<td width="34%"></td>
			<td width="18%" align="center"><label class="fontlabel">Product Code </label></td>
			<td width="4%">:</td>
			<td width="19%"><input type="text" name="product_code" id="product_code" value="<?php echo $prodct_cd;  ?>" class="txtboxreadonly" readonly="readonly"></td>
		</tr>
		<tr>
			<td width="4%">&nbsp;</td>
			<td width="18%" align="left"><label class="fontlabel">Description  <span class="mandatory">*</span></label></td>
			<td width="3%">:</td>
			<td width="34%"><input type="text" name="product_descrpn" id="product_descrpn" value="" class="txtboxlarge1" maxlength="50" autofocus="autofocus"></td>
			<td width="18%" align="left"><label class="fontlabel">Product Type</label></td>
			<td width="4%">:</td>
			<td width="19%"><input type="text" name="product_type" id="product_type" value="" class="txtbox" maxlength="10"></td>
			
		</tr>
		<tr>
			<td width="4%">&nbsp;</td>
			<td width="18%" align="left"><label class="fontlabel">Chemical Name  <span class="mandatory">*</span></label></td>
			<td width="3%">:</td>
			<td width="34%"><input type="text" name="chemicl_name" id="chemicl_name" value="" class="txtboxlarge1" onKeyPress="return dropvalues();" maxlength="100"></td>
			<td width="18%" align="left"><label class="fontlabel">HSN Code<span class="mandatory">*</span></label></td>
			<td width="4%">:</td>
			<td width="19%"><input type="text" name="hsn_code" id="hsn_code" value="" class="txtbox"  onBlur="return stringchknum(this.value,this.id);" maxlength="25"></td>
		</tr>
		<tr>
			<td width="4%" ></td>
			<td width="18%" align="left"><label class="fontlabel">Reorder Godown</label></td>
			<td width="3%">:</td>
			<td width="34%"><input type="text" name="reordr_godown" id="reordr_godown" value="" class="txtbox" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);" maxlength="15"></td>
			<td width="18%" align="left"><label class="fontlabel">Company  <span class="mandatory">*</span></label></td>
			<td width="4%">:</td>
			<td width="19%">
			<input type="text" name="company" id="company" class="txtboxlarge1"  maxlength="100" onKeyPress="return compautocomplete(1,this.value);"  value="<?php if($comp_Name) print($comp_Name);?>">
			
			<input name="comp_index" id="comp_index" type="hidden" value="<?php if($comp_index) print($comp_index);?>">
	 		<!--<option value="0">--Select Company--</option>
			<?php // LoadCombo($conn,"parameter.company_m","comp_index","company_name",'',"order by company_name asc"); ?>
			</select>--></td>
		</tr>
		<tr>
			
			<td width="4%"></td>
			<td width="18%" align="left"><label class="fontlabel">Reorder Counter</label></td>
			<td width="3%">:</td>
			<td width="34%"><input type="text" name="reordr_counter" id="reordr_counter" value="" class="txtbox" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);" maxlength="15"></td>
			<td width="18%" align="left"><label class="fontlabel">Case Quantity</label></td>
			<td width="4%">:</td>
			<td width="19%"><input type="text" name="case_qntity" id="case_qntity" value="" class="txtbox" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);" maxlength="15"></td>
		</tr>
		<tr>
			<td width="4%"></td>
			<td width="18%" align="left"><label class="fontlabel">Tax</label></td>
			<td width="3%">:</td>
			<td width="34%"><input type="text" name="tax" id="tax" value="" class="txtbox" maxlength="11" onBlur="return stringchknum(this.value,this.id);"></td>
			<td width="18%" align="left"><label class="fontlabel">Shelf Life</label></td>
			<td width="4%">:</td>
			<td width="19%"><input type="text" name="shelf_life" id="shelf_life" value="" class="txtbox" maxlength="20"></td>
		</tr>
		<tr>
			<td width="4%"></td>
			<td width="18%" align="left"><label class="fontlabel">Narcotic</label></td>
			<td width="3%">:</td>
			<td width="34%"><input type="checkbox" name="narcotic" id="narcotic" value="1"></td>
			<td width="18%" align="left"><label class="fontlabel">Monthly Requirement</label></td>
			<td width="4%">:</td>
			<td width="19%"><input type="text" name="month_requird" id="month_requird" value="" class="txtbox" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);" maxlength="15"></td>
		</tr>
		<tr>
			<td width="4%"></td>
			<td width="18%" align="left"><label class="fontlabel">Costly</label></td>
			<td width="3%">:</td>
			<td width="34%"><input type="checkbox" name="costly" id="costly" value="1"></td>
			<td width="18%" align="left"><label class="fontlabel">OB</label></td>
			<td width="4%">:</td>
			<td width="19%"><input type="text" name="ob" id="ob" value="" class="txtbox" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);" maxlength="15"></td>
		</tr>
		<tr>
			<td width="4%"></td>
			<td width="18%" align="left"><label class="fontlabel">Begining Sales Date</label></td>
			<td width="3%">:</td>
			<td width="34%"><input type="text" name="beg_sls_date" id="beg_sls_date" value="<?php echo $curnt_date; ?>" class="textboxsmall1" onBlur="checkDate(this);" maxlength="10">
			<img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
			<script type="text/javascript">
				Calendar.setup({
				inputField : "beg_sls_date",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			</script>
			</td>
			<td width="18%" align="left"><label class="fontlabel">OB Date</label></td>
			<td width="4%">:</td>
			<td width="19%"><input type="text" name="ob_date" id="ob_date" value="<?php echo $curnt_date; ?>" class="textboxsmall1" onBlur="checkDate(this);" maxlength="10">
			<img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal5"/>
			<script type="text/javascript">
				Calendar.setup({
				inputField : "ob_date",
				ifFormat : "%d/%m/%Y",
				button : "cal5"
				}); 
			</script>
			</td>
		</tr>

			<tr>
			<td width="4%"></td>
			<td width="18%" align="left"><label class="fontlabel">Manuval Gst Mode</label></td>
			<td width="3%">:</td>
			<td width="34%"><input type="checkbox" name="manuval" id="manuval" value="1"></td>
			<td width="18%" align="left"><label class="fontlabel"></label></td>
			<td width="4%">:</td>
			<td width="19%"></td>
		</tr>
			<tr>
			<td width="4%"></td>
			<td width="18%" align="left"><label class="fontlabel">CGST</label></td>
			<td width="3%">:</td>
			<td width="34%"><input type="text" name="cgst" id="cgst" value=""></td>
			<td width="18%" align="left"><label class="fontlabel">SGST</label></td>
			<td width="4%">:</td>
			<td width="19%"><input type="text" name="sgst" id="sgst" value="">
		
		</table>
    </fieldset></td>
    <td colspan="2"></td>
  	</tr>
		<tr>
			<td width="4%">&nbsp;</td>
			<td width="17%"></td>
			<td width="31%" align="right"><input type="submit" name="butn_product" id="butn_product" value="Add Product" onClick="return fullvalid(this.id);"  <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>></td>
			<td width="47%" align="left" ><input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return clearsearch();"></td>
			<td width="1%" colspan="2">&nbsp;</td>
		</tr>
		<tr>
			<td width="4%">&nbsp;</td>
			<td width="17%"></td>
			<td width="31%"></td>
			<td width="47%"></td>
			<td width="1%" ></td>
			
		</tr>
</table>
	<div id="printDiv" align="right" > 
	<?php print("<img src='../images/pdf.png' height='30' width='30' onClick=goaction('$searchbys','$searchtypes','$searchvalues');>");?>						  <!-- <input type="reset" name="clear_search" id="clear_search" value="Clear" onClick="return clearsearch();"> -->
	<?php print("<img src='../images/excel_icon1.png' height='30' width='30' onClick=goactionex('$searchbys','$searchtypes','$searchvalues');>");?>
	</div>
	<table id="prod_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th >Product code</th>
		<th >Product Description</th>
		<th >Chemical Name </th>
		<th>Company </th>
		<th >Product Type </th>
		<th >manuval </th>
		<th >CGST </th>
		<th >SGST </th>
		<th>Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th >Product code</th>
		<th >Product Description</th>
		<th >Chemical Name </th>
		<th>Company </th>
		<th >Product Type </th>
			<th >manuval </th>
		<th >CGST </th>
		<th >SGST </th>
		<th>Edit</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#prod_grid').DataTable({
					 "order": [ 1, 'asc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 5 }],
					"sAjaxSource": "add_product_admin_grid.php"
				});
				
		  		$('#prod_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#prod_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>

	</form>
	<?php 
	}
	else
	{
	print("<script>alert('Not Sufficient Previlege!!');</script>");
	}
	?>
</body>
</html>
