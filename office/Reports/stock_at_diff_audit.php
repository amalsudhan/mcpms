<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Godown/mcpmscost.js");
	$conn=dbconnect();
/************************************************************/
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
	}
	if($counter_indx)
	$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_indx");
/*******************************************************************************************************/
	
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
/*********************************************************************************************************/
	$title="Stock Report Of ";
	if($counter_sel)
	{
		$cuntr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_sel");
		$title .=$cuntr_id;
	}
	/*if($date1 && $date2)
	{
		$title_cnd_d .=$title."  From ".$date1." To ".$date2;
	}
	else
	{
		$title_cnd_d .=$title. "  From ".$date1;
	}*/
	
	$title_cnd_d=$title;
	//echo $title_cnd_d;
/****************************************************************************************/
	if(isset($_POST['butn_show']))
	{
		if($search_by)
		$_SESSION['search_by']=$search_by;
		if($title_cnd_d)
		$_SESSION['title_stock_diff']=$title_cnd_d;
		if($search_value)
		$_SESSION['search_value1']=$search_value;
		$_SESSION['rprt_typ']=$rprt_typ;
		$_SESSION['search_cond']=$title_cnd;
	}
/****************************************************************************************/

?>
<html>

<head>
	<title>Govt.Medical College Hospital</title>
    
    <link rel="stylesheet" href="../css/jquery.css">
    <link type="text/css" rel="stylesheet" href="../css/extstyle.css">
    <link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
    
    
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
    <script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<script type="text/javascript">
	/**************************************************************************/
	 function type_autocomplete()
	     {
				  
				  $(function()
				   {
					 $( "#txt_value" ).autocomplete({
					 source: function(request, response) {
					 $.getJSON
					 (

						"Select_type.php",
						{ term:request.term, type:$('#sel_by').val() }, 
						 response
						);
					},
					minLength: 0
				});
			});
		  }
	/**************************************************************************/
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
	   /**************************************************************************/
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='stock_at_diff_audit.php';
		}
		/**************************************************************************/

		function go_pdf(date1,date2,serch_val,counter_index)
		{
			window.open ('stock_at_diff_audit_pdf.php?datep1='+date1+'&datep2='+date2+'&serch_val='+serch_val+'&counter_index='+counter_index);
		}
		/**************************************************************************/
		function go_excel(date1,date2,serch_val,counter_index)
		{
			if(document.getElementById("item_name").checked==true)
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
			 if(document.getElementById("sr").checked==true)
			{
			var sr=document.getElementById("sr").value; 
			}
			else
			sr=0;
			 if(document.getElementById("reorder").checked==true)
			{
			var reorder=document.getElementById("reorder").value; 
			}
			else
			reorder=0;
			if(document.getElementById("mrp").checked==true)
			{
			var mrp=document.getElementById("mrp").value; 
			}
			else
			mrp=0;
			if(document.getElementById("cost").checked==true)
			{
			var cost=document.getElementById("cost").value; 
			}
			else
			cost=0;
		window.open ('stock_at_diff_audit_excel.php?datep1='+date1+'&datep2='+date2+'&serch_val='+serch_val+'&counter_index='+counter_index+'&item='+item_name+'&type='+type+'&chem='+chem+'&mfgr='+mfgr+'&batch='+batch+'&expi='+expi+'&cr='+cr+'&qty='+qty+'&reorder='+reorder+'&sr='+sr+'&mrp='+mrp+'&cost='+cost);
			//window.open ('stock_at_diff_excel.php?datep1='+date1+'&datep2='+date2+'&serch_val='+serch_val+'&counter_index='+counter_index);
		}
		 function split_company(value)
		{
		var split_value=value.split('***');
		document.getElementById("txt_value").value=split_value[0];
		}
		
		function split_product(value)
		{
		var split_value=value.split('**');
		document.getElementById("txt_value").value=split_value[0];
		}
	   /*************************************************************************
	  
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
		}*/
		
	</script>
<!---------------------------------------------------------------------------------------->	
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
<!---------------------------------------------------------------------------------------->	

</head>
<body>
 <!---------------------------------------------------------------------------------------->	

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
   <!---------------------------------------------------------------------------------------->	

	<?php
	MasterPageHeader("../");

	?>
	<br><br><br><br>
	<!---------------------------------------------------------------------------------------->	

	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>STOCK Details </b></td>
		</tr>
        <!---------------------------------------------------------------------------------------->	
		<tr>
		 <td class="labels"><fieldset class="fieldsetnew">
		  <table width="100%">
			<tr>
		  		<td colspan="5" ><legend>Search</legend></td>
		 		 <td></td>
		  	</tr>
		<!---------------------------------------------------------------------------------------->	
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">Counter</td>
			<td width="1%">:</td>
			<td width="27%"><select name="sel_counter" id="sel_counter">
			<?php
			if($counter_indx)
			{ 
			?>
			<option value="<?php echo $counter_indx ?>" selected><?php echo $counter_id ?></option>
			<?php
			}
			else
			{
			 LoadCombo($conn,"parameter.counter_m","counter_index","counter_id",$counter_sel," order by counter_id asc"); ?>
			<?php
			}
			?>
			</select></td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>

		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">Search By</td>
			<td>:</td>
			<td>
              <select name="sel_by" id="sel_by">
              <option value="2" <?php if($search_by==2) print("selected"); ?>>Description</option>
              <option value="4" <?php if($search_by==4) print("selected"); ?>>Chemical Name</option>
              <option value="5" <?php if($search_by==5) print("selected"); ?>>Manufacturer</option>
			  </select>
              </td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
	<!------------------------------------------------------------------------------------------------->
	<tr>
		<td width="18%" align="left">&nbsp;</td>
		<td align="left">Search Value</td>
		<td>:</td>
		<td><input type="text" name="txt_value" id="txt_value" value="<?php if($search_value) echo $search_value; ?>" 
            class="txtboxlarge1" onKeyPress="type_autocomplete();" onChange="split_product(this.value);" onBlur="split_company(this.value);"/>     
        </td>
		<td width="10%"></td>
		<td width="25%"></td>
	</tr>
    <!------------------------------------------------------------------------------------------------->
	    </table>
    </fieldset></td>
   <td colspan="2"></td>
  </tr>
  <!------------------------------------------------------------------------------------------------->
  <tr>
	<td align="center">
    <input type="submit" name="butn_show" id="butn_show" class="button1m" value="Show" onClick="return fullvalid();"> 
    <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
	<td width="1%">&nbsp;</td>
	<td width="1%"></td>
 </tr>
 <!------------------------------------------------------------------------------------------------->
  <td class="labels"><fieldset class="fieldsetnew">
	<table width="100%">
		<tr>
			<td colspan="2" ><legend>Stock Details</legend></td>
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
			onClick="go_pdf('<?php echo $date1 ?>','<?php echo $date2 ?>','<?php echo $search_value ?>','<?php echo $counter_sel ?>');">&nbsp;
			<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;" 
             style="cursor:pointer " onClick="go_excel('<?php echo $date1 ?>','<?php echo $date2 ?>',
             '<?php echo $search_value ?>','<?php echo $counter_sel?>');">&nbsp;&nbsp;</td>
		</tr>
		</table>
       
		<table width="93%" align="center">
		<tr>
		<td>
		<table id="sock_at_diff_grid" class="display"  cellspacing="0" width="100%" >
	    <thead>
		 <tr ><th width="30%" align="left"><input type="checkbox" checked="checked" value="1" name="item_name" id="item_name"/></th>
	  <th width="12%" align="left"><input type="checkbox" checked="checked" value="2" name="type" id="type"/></th>
	  <th width="12%" align="left"><input type="checkbox" checked="checked" value="3" name="mfgr" id="mfgr"/></th>
	   <th width="20%" align="left"><input type="checkbox" checked="checked" value="4" name="chem" id="chem"/></th>
	  <th width="8%" align="left"><input type="checkbox" checked="checked" value="5" name="batch" id="batch"/></th>
	  <th width="12%" align="left"><input type="checkbox" checked="checked" value="6" name="exp" id="exp"/></th>
	  <th width="8%" align="left"><input type="checkbox" checked="checked" value="7" name="qty" id="qty"/></th> 
	   <th width="20%" align="left"><input type="checkbox" checked="checked" value="8" name="reorder" id="reorder"/></th>
	 <th width="8%" align="left"><input type="checkbox" checked="checked" value="9" name="cr" id="cr"/></th>
	   <th width="12%" align="left"><input type="checkbox" checked="checked" value="10" name="sr" id="sr"/></th>
	    <th width="8%" align="left"><input type="checkbox" checked="checked" value="11" name="mrp" id="mrp"/></th>
		<th width="12%" align="left"><input type="checkbox" checked="checked" value="12" name="cost" id="cost"/></th>
		<th width="1%" align="left"></th>
	  </tr>
	    <tr>
		<th width="30%" >Item Name</th>
        <th width="12%" >Type</th>
		<th width="12%" >Company</th>
	   <th width="20%" >Chemical Name</th>
		<th width="8%" >Batch</th>
        <th width="12%" >Expiry</th>
		<th width="8%" >Qty</th>
		 <th width="20%" >Reorder</th>
	  <!--<th width="12%" >Total</th>
		<th width="12%" >Gdn.Re.Ord.</th>
	   <th width="8%" >Count.Re.Ord.</th>-->
		<th width="8%" >CR</th>
        <th width="12%" >SR</th>
		<th width="8%" >MRP</th>
        <th width="12%" >Cost</th>
		<th width="1%" ></th>
	    </tr>
	    </thead>
	    <tfoot>
		
	    <tr>
		<th width="30%" >Item Name</th>
        <th width="12%" >Type</th>
		<th width="12%" >Company</th>
	   <th width="20%" >Chemical name</th>
		<th width="8%" >Batch</th>
        <th width="12%" >Expiry</th>
		<th width="8%" >Qty</th>
		 <th width="5%" >Reorder</th>
      <!-- <th width="12%" >Total</th>
		<th width="12%" >Gdn.Re.Ord.</th>
	   <th width="8%" >Count.Re.Ord.</th>-->
		<th width="8%" >CR</th>
        <th width="12%" >SR</th>
		<th width="8%" >MRP</th>
        <th width="12%" >Cost</th>
		 <th width="1%" ></th>
	    </tr>
	    </tfoot>
	   </table>
  <!------------------------------------------------------------------------------------------------->
<?php
if($counter_sel==1 || $counter_index==1)
{
?>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#sock_at_diff_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 12 }],
					"sAjaxSource": "stock_at_diff_grid_godown.php"
				});
				
		  		$('#sock_at_diff_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#sock_at_diff_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
<?php
}

else
{
?>
<script type="text/javascript">
		$(document).ready(
		function(){
				$('#sock_at_diff_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 12 }],
					"sAjaxSource": "stock_at_diff_grid.php"
				});
				
		  		$('#sock_at_diff_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#sock_at_diff_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
<?php
}
?>
<!------------------------------------------------------------------------------------------------->
	</td>
	</tr>
	</table>
<!------------------------------------------------------------------------------------------------->
<?php
	if($counter_index)
	$counter_index=$counter_index;
	else
	$counter_index=$counter_sel;
	
	$qry="select product_index,description,comp_id  from parameter.product_m where product_index is not null";
	$qry1="select product_index  from parameter.product_m where product_index is not null";
	if($search_by)
	{
		 
			if($search_by==2)
			{
				  if($search_value)
				  {
					$strup = strtoupper($search_value);
					$strlw = strtolower($search_value);
					$strfir = ucfirst($search_value);
					$qry .=" and description like '$strup' or description like '$strlw' or description like '$strfir'";
					$qry1 .=" and description like '$strup' or description like '$strlw' or description like '$strfir'";
				  }
			 }
			
			elseif($search_by==4)
			{
				if($search_value)
				{
					$strup = strtoupper($search_value);
					$strlw = strtolower($search_value);
					$strfir = ucfirst($search_value);
					 $qry .=" and chemical_name like '$strup' or chemical_name like '$strlw' or chemical_name like '$strfir'";
					$qry1 .=" and chemical_name like '$strup' or chemical_name like '$strlw' or chemical_name like '$strfir'";
				}
			}
			
			elseif($search_by==5)
			{
			  if($search_value)
			  {
				$strup = strtoupper($search_value);
				$strlw = strtolower($search_value);
				$strfir = ucfirst($search_value);
				$qry .=" and comp_id like '$strup' or comp_id like '$strlw' or comp_id like '$strfir'";
				$qry1 .=" and comp_id like '$strup' or comp_id like '$strlw' or comp_id like '$strfir'";
			  }
			}
				
		}	
		$qry .=" order by (comp_id,description) asc";
		$qry1 .=" order by (comp_id,description) asc";
		//echo $qry; 
			if($counter_index==1)
			$qry_grid=" and product_index IN(".$qry1.")";
			else
			 $qry_grid=" and stock_godown_m_index in (select stock_godown_m_index from godown.stock_godown_d where counter_index='$counter_index' and counter_quantity-sales_quantity>0) and product_index IN(".$qry1.")";	
			
			  echo $qry;
				$_SESSION['qry_stock_diff'] = $qry;
				$_SESSION['qry_grid']= $qry_grid;
				$_SESSION['counter_sel'] = $counter_sel;
				$_SESSION['counter_index']=$counter_index;
				//$sql_pro=pg_query($conn,$qry_sale);
				//$numrows=pg_num_rows($sql_pro);
				
}
?>
<!------------------------------------------------------------------------------------------------->
</table>
</form>
</body>
</html>