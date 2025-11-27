<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	//include("../MainCash/daily_expense_ajax.js");
	$conn=dbconnect();
	$today=date("Y-m-d H:i:s");
	
?>
<html>
<link rel="stylesheet" href="../css/jquery.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
<link type="text/css" rel="stylesheet" href="../css/default_style.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
	
<head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
	
	<script>
		function go_pdf()
		{
			window.open ('tax_report_pdf.php');
			
		}
		
		/*function go_print()
			{
					var collection_index=document.getElementById("txt_collection_index").value;
					if(collection_index)
					window.open ('daily_collection_pdf.php?collection_index='+collection_index);
			}*/
	
	</script>
	<style type="text/css">
	.mandatory
	{
		color:red;
	}
	</style>
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
</head>
<body>
<?php
	MasterPageHeader("../");
	?>
	<br><br><br><br>
	<form id="frm" name="frm" method="post" action="" >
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
	<input type="hidden" name="txt_collection_index" id="txt_collection_index" value="">
	<table width="89%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
		<td align="center"><b>Tax Report </b></td>
		</tr>
		<tr>
		<td >
		         <fieldset class="fieldsetnew">
		        <table width="772" height="131" >
                  <tr>
                    <td height="26" colspan="6" ><legend>Tax Report </legend></td>
                  </tr>
                
                  <tr>
                    <td width="156" height="47" align="left">&nbsp;</td>
                    <td width="107">&nbsp;</td>
                    <td width="203" >&nbsp;</td>
                    <td width="120" align="left"><input name="cont_btn" type="submit" id="cont_btn" value="Show Report" onClick="go_pdf();"/>
                    <!--<input type="submit" onClick="loadClose_details(document.frm.txt_date2.value,'Load_close_Det')">--></td>
                    <td width="40" ></td>
                    <td width="118" >&nbsp;</td>
                  </tr>
                 </table>
		         </fieldset></td></tr><tr>
                    <td align="center">
                    <td>&nbsp;</td>
                    <td >&nbsp;</td>
                  </tr>
	  </table>
	
</form>
</body>
</html>
