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
	$title="Exhausted Product Report OF: ";
	if($counter_sel)
	{
		$cuntr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_sel");
		$title .=$cuntr_id;
	}
	if($search_value)
	{
		if($search_by==1)
			$title_cnd='    Product Id  ';
		elseif($search_by==2)
			$title_cnd='     Product Name ';
		elseif($search_by==3)
			$title_cnd='    Product Type  ';
		elseif($search_by==4)
			$title_cnd='   Chemical Name  ';
		elseif($search_by==5)
		{
			$title_cnd='   Company  Name   ';
			$name=getAfield($conn,"company_name","parameter.company_m","where comp_id='$search_value'");
		}
		elseif($search_by==6)
		{
			$title_cnd='   Distributor Name ';
			$name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_id='$search_value'");
		}
		if($search_by==5 || $search_by==6)
			$title_cnd=$title_cnd." ".$name;
		else
		
			$title_cnd=$title_cnd."".$search_value;
			
		$title_cnd_d=$title." ".$title_cnd;
	}
	else
	$title_cnd_d=$title;
	//echo $title_cnd_d;
/****************************************************************************************/
	if(isset($_POST['butn_show']))
	{
		if($search_by)
		$_SESSION['search_by']=$search_by;
		if($title_cnd_d)
		$_SESSION['title_exhast']=$title_cnd_d;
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
			window.parent.location.href='exhausted_stock_report.php';//stock_at_diff.php
		}
		/**************************************************************************/

		function go_pdf(date1,date2,serch_val)
		{
			var sel_counter=document.getElementById('sel_counter').value;
			window.open ('exhausted_stock_pdf.php?serch_val='+serch_val+'&sel_counter='+sel_counter);
		}
		/**************************************************************************/
		function go_excel(date1,date2,serch_val)
		{
			var sel_counter=document.getElementById('sel_counter').value;
			window.open ('exhausted_stock_excel.php?serch_val='+serch_val+'&sel_counter='+sel_counter);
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
			<td colspan="3" align="center"><b>COUNTER WISE EXHAUSTED PRODUCT REPORT </b></td>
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
			 LoadCombo($conn,"parameter.counter_m","counter_index","counter_id",$counter_sel,"where status='C' order by counter_id asc");?>
			<?php
			}
			?>
			</select></td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
 <!---------------------------------------------------------------------------------------
	<tr>
		<td width="18%" align="left">&nbsp;</td>
		<td align="left">From Date</td>
		<td>:</td>
		<td><input type="text" name="dated_from" id="dated_from" value="<?php if($date1) echo $date1;?>" class="textboxsmall1" 
               onBlur="checkDate(this);" autofocus="autofocus" maxlength="10">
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
   <!--------------------------------------------------------------------------------------
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">To Date</td>
			<td>:</td>
			<td><input type="text" name="dated_to" id="dated_to" value="<?php if($date2) echo $date2;?>" class="textboxsmall1" 
                 onBlur="checkDate(this);" autofocus="autofocus" maxlength="10">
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
	<!--------------------------------------------------------------------------------------->      
		
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">Search By</td>
			<td>:</td>
			<td>
              <select name="sel_by" id="sel_by">
              <option value="1" <?php if($search_by==1) print("selected"); ?>>Product Id</option>
              <option value="2" <?php if($search_by==2) print("selected"); ?>>Description</option>
              <option value="3" <?php if($search_by==3) print("selected"); ?>>Product Type</option>
              <option value="4" <?php if($search_by==4) print("selected"); ?>>Chemical Name</option>
              <option value="5" <?php if($search_by==5) print("selected"); ?>>Comp Id</option>
			  <option value="6" <?php if($search_by==6) print("selected"); ?>>Distributor</option>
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
            class="txtboxsmall" onKeyPress="type_autocomplete();" onChange="split_company(this.value);" onBlur="split_product(this.value);"/>     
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
			<td colspan="2" ><legend>Exhausted Details</legend></td>
			 <td width="10%"></td>
		</tr>
        <!------------------------------------------------------------------------------------------------->
		<?php
		if(isset($_POST['butn_show']))
		{
		?>
		<tr>
			<td width="71%"></td>
			<td width="19%"></td>
			<td><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
			onClick="go_pdf('<?php echo $date1 ?>','<?php echo $date2 ?>','<?php echo $search_value ?>');">&nbsp;
			<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;" 
             style="cursor:pointer " onClick="go_excel('<?php echo $date1 ?>','<?php echo $date2 ?>',<?php echo $rprt_typ ?>,
             '<?php echo $search_value ?>');">&nbsp;&nbsp;</td>
		</tr>
		</table>
       <!------------------------------------------------------------------------------------------------->
		<table width="93%" align="center">
		<tr>
		<td>
		<table id="exhasted_stck_grid" class="display"  cellspacing="0" width="100%" >
	    <thead>
	    <tr>
		<th width="20%" align="left">Product Name</th>
		<th width="18%" align="left">Type</th>
		<th width="18%" align="left">Company Id</th>
		<th width="15%" align="left">Quantity</th>
	    </tr>
	    </thead>
	    <tfoot>
	    <tr>
		<th width="20%" align="left">Product Name</th>
		<th width="18%" align="left">Type</th>
		<th width="18%" align="left">Company Id</th>
		<th width="15%" align="left">Quantity</th>
	    </tr>
	    </tfoot>
	   </table>
  <!------------------------------------------------------------------------------------------------->

	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#exhasted_stck_grid').DataTable({
					
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": true, "targets": 3 }],
					"sAjaxSource": "exhasted_stck_grid.php"
				});
				
		  		$('#exhasted_stck_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#exhasted_stck_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
<!------------------------------------------------------------------------------------------------->
	</td>
	</tr>
	</table>
<!------------------------------------------------------------------------------------------------->
<?php
			
	$qry_sale="select distinct  product_index ,stock_godown_m_index from  godown.stock_godown_m where quantity>0 ";
	
	$qry="select product_index from parameter.product_m where product_index is not null";
	if($search_by)
	{
		   /*************************************************************/
			if($search_by==1)
			{
				  if($search_value)
				  {
					$strup = strtoupper($search_value);
					$strlw = strtolower($search_value);
					$strfir = ucfirst($search_value);
					$qry .=" and product_id like '$strup' or product_id like '$strlw' or product_id like '$strfir'";
				  }
			 }
			 /*************************************************************/
			elseif($search_by==2)
			{
				if($search_value)
				{
					$strup = strtoupper($search_value);
					$strlw = strtolower($search_value);
					$strfir = ucfirst($search_value);
					$qry .=" and description like '$strup' or description like '$strlw' or description like '$strfir'";
				}
			}
		   /*************************************************************/
			elseif($search_by==3)
			{
				if($search_value)
				{
					$strup = strtoupper($search_value);
					$strlw = strtolower($search_value);
					$strfir = ucfirst($search_value);
					$qry .=" and ptype like '$strup' or ptype like '$strlw' or ptype like '$strfir'";
				}
			}
			/*************************************************************/
			elseif($search_by==4)
			{
				if($search_value)
				{
					$strup = strtoupper($search_value);
					$strlw = strtolower($search_value);
					$strfir = ucfirst($search_value);
					$qry .=" and chemical_name like '$strup' or chemical_name like '$strlw' or chemical_name like '$strfir'";
				}
			}
			/*************************************************************/
			elseif($search_by==5)
			{
			  if($search_value)
			  {
				$strup = strtoupper($search_value);
				$strlw = strtolower($search_value);
				$strfir = ucfirst($search_value);
				$qry .=" and comp_id like '$strup' or comp_id like '$strlw' or comp_id like '$strfir'";
			  }
			}
		  /*************************************************************/
			elseif($search_by==6)
			{
				if($search_value)
				{
					$strup = strtoupper($search_value);
					$strlw = strtolower($search_value);
					$strfir = ucfirst($search_value);
					$qry.=" and comp_id IN (select a.comp_id from parameter.product_m  as a, parameter.supplier_d as b, 
					        parameter.supplier_m as c where a.comp_id=b.comp_id and b.sup_id=c.sup_id and c.sup_id like '$strup'  )";
				}
			}
  /*********************************************************************/
			$qry_sale=$qry_sale." and product_index IN (".$qry.")";
			$qry_grid="and product_index IN(".$qry.")";	
		}	
		
	  if($counter_sel)
	  {
	     $qry_sale=$qry_sale." and stock_godown_m_index IN(select stock_godown_m_index from godown.stock_godown_d
		                      where counter_index='$counter_sel'  and counter_quantity-sales_quantity<=0)";
							
	     $qry_grid.=" and stock_godown_m_index IN(select stock_godown_m_index from godown.stock_godown_d
					 where counter_index='$counter_sel' and counter_quantity-sales_quantity<=0)";
	  }	
	  $qry_sale.=" order by stock_godown_m_index desc";	
	
			    //echo $qry_sale;
				$_SESSION['qry_cexhast_rprt'] = $qry_sale;
				$_SESSION['qry_grid']= $qry_grid;
				$_SESSION['counter_sel'] = $counter_sel;
				
}
?>
<!------------------------------------------------------------------------------------------------->
</table>
</form>
</body>
</html>