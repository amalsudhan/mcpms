<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");
include("../js/snccjsfns.js");
$conn= dbconnect();
$today =  date('d/m/Y');
$frm_date_dflt=date("d/m/Y", strtotime("-1 month"));
/****************************************************************************************************/

$frm_date  = isset($_POST["frm_date"]) && $_POST["frm_date"] ? test_input($_POST["frm_date"]) : '';
$to_date  = isset($_POST["to_date"]) && $_POST["to_date"] ? test_input($_POST["to_date"]) : '' ;
/****************************************************************************************************/
?>
<!doctype html>
<html>
	<head>
		<title>MCPMS</title>
		
        <link rel="stylesheet" href="../css/jquery.css">
        <link type="text/css" rel="stylesheet" href="../css/extstyle.css">
        <link type="text/css"  rel="stylesheet" href="../css/mcpmsstyle.css">
        <link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
        <link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
        <link type="text/css"  rel="stylesheet" href="../js/jscalendar/calendar-win2k-cold-2.css">
  <!----------------------------------------------------------------------------------------------->
   
	    <script src="../js/jquery2.js"></script>
	    <script src="../js/jquery3.js"></script>
	    <script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	    <script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
        <script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	    <script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
        <script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
		<script type="text/javascript">
		$(function() {
		$( "#txt_distributor" ).autocomplete({
			source: 'searchdistributor.php',
			minLength:0
			});
	     });
	
		function go_pdf()
		{
		//date1=document.getElementById("frm_date").value;
		//date2=document.getElementById("to_date").value;
		sel_counter=document.getElementById("sel_counter").value;

			if(sel_counter)
			window.open ('slow_fast_auto_pdf.php?sel_counter='+sel_counter);
			else
			{
			alert("Please Select Counter");
			return false;
			}
					
					
					
		}
		
		
		function go_pdf1()
		{
		//date1=document.getElementById("frm_date").value;
		//date2=document.getElementById("to_date").value;
		sel_counter=document.getElementById("sel_counter").value;

			if(sel_counter)
			window.open ('slow_auto_pdf.php?sel_counter='+sel_counter);
			else
			{
			alert("Please Select Counter");
			return false;
			}
					
					
					
		}
		function go_excel(id)
		{
					window.open ('slow_fast_excel.php');
		}
		function split_supplier(value)
		{
		var split_value=value.split('***');
		document.getElementById("txt_distributor").value=split_value[0];
		}
		
		/************************************************************/
		 function type_autocomplete()
	     {
				  $(function()
				   {
					 $( "#cmb_cmpny1" ).autocomplete({
					 source: function(request, response) {
					 $.getJSON
					 (
						"../Accounts/load_company.php",
						{ term:request.term, type:$('#txt_distributor').val() }, 
						 response
						);
					},
					minLength: 0
				});
			});
		  }
  
       function split_company(value)
	   {
		var split_value=value.split('***');
		document.getElementById("cmb_cmpny1").value=split_value[0];
	}
 		
 /********************************************************************/
        </script>
     <!---------------------------------------------------------------------------------->
	</head>
	<body>
    <!---------------------------------------------------------------------------------->
	 <form action=""  method="post"  id="frm"  name ="frm">
	 
		<?php MasterPageHeader("../");?>
		<br><br><br><br>
   <!---------------------------------------------------------------------------------->
	<table  class="tb_main1m" width="90%" cellpadding="3" cellspacing="3" border="0" align="center">
		<tr class="headerrow">
		  <td colspan="3">Slow/Fast Moving Register </td>
		</tr>
   <!---------------------------------------------------------------------------------->
     <tr>
      <td width="2%">&nbsp;</td>
	  
      <td width="96%" class="labels">	<fieldset class="fieldsetnew1"  style="width:auto " >
      <table width = "100%">
      <tr>
        <td colspan="2"><legend>AUTOMATIC </legend></td>
      </tr>
      <!---------------------------------------------------------------------------------->
	 
      <!---------------------------------------------------------------------------------->
      <tr>
			
			<td width="19%" align="left">Counter</td>
			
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
			</select>
		</tr>
	  
	  
	  
	  
	  
	  
	<tr> <td> </td></tr><tr> <td> </td></tr>
	<tr>
	  <td> </td>
	<td>
	<input type="button" class="button1m" value="Slow Moving" onClick="go_pdf1()">
	<input type="button" class="button1m" value="Fast Moving" onClick="go_pdf()">
	<input name="Reset" type="reset" class="button1m" value="clear">  </td></tr>
        
      <!--------------------------------------------------------------------------------------------->
    
			
		
</table>
</form>	
</body>
</html>