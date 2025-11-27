<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../MainCash/daily_expense_ajax.js");
	include("../MainCash/daily_ajax.js");
	include("../System/headermaster.php");
	//include("../MainCash/daily_expense_ajax.js");
	$conn=dbconnect();
	$today=date("Y-m-d H:i:s");
	$name=isset($_POST['con_name']) && trim($_POST['con_name'] )? $_POST['con_name'] :'';
    if(isset($_REQUEST['cont_btn']))
    {
      $conQry="SELECT contact_index,contact_name,mobile, phone,address FROM parameter.contact_m where contact_index is not null  ";
      if($name) 
	  { 
		$strup = strtoupper($name);
		$strlw = strtolower($name);
		$strfir = ucfirst($name); 
	    $conQry.=" and  contact_name like '%$strup' or contact_name like '%$strlw' or contact_name like '%$strfir' order by 
        contact_index";
		
      }
	$_SESSION['con_qry']=$conQry;
	print"<script type='text/javascript'>window.open ('contactlist.php');</script>";
  }	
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
		function call()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.open ('contactlist.php');
		}
		function fullvalid(btnid)
		{
            var btnvlue=document.getElementById(btnid).value;
			 if(!document.getElementById("txt_date2").value)
			{
				alert("Please Select a Date");
				document.getElementById("txt_date2").focus();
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
			if(button_name == "Save")
				var r=confirm("Do you want to Save ..?");
			
			if (r==true)
				return true;
			else
				return false;
		}
		
		/*function go_print()
			{
					var collection_index=document.getElementById("txt_collection_index").value;
					if(collection_index)
					window.open ('daily_collection_pdf.php?collection_index='+collection_index);
			}*/
	function auto_name()
	{		
		$(function() {
		$( "#con_name" ).autocomplete({
		source: 'searchcontact.php',
		minLength: 1
		});
		
		});
	}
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
		<td align="center"><b>Contact Report </b></td>
		</tr>
		<tr>
		<td >
		         <fieldset class="fieldsetnew">
		        <table width="772" height="131" >
                  <tr>
                    <td height="26" colspan="6" ><legend>Contact Report </legend></td>
                  </tr>
                  <tr>
                    <td height="48" align="left">&nbsp;</td>
                    <td>Name</td>
                    <td ><input name="con_name" type="text" id="con_name" onKeyPress="auto_name();"/></td>
                    <td align="left">&nbsp;</td>
                    <td ></td>
                    <td >&nbsp;</td>
                  </tr>
                  <tr>
                    <td width="121" height="47" align="left">&nbsp;</td>
                    <td width="83">&nbsp;</td>
                    <td width="166" ><input name="cont_btn" type="submit" id="cont_btn" value="Show contact"/>    
                                   </td>
                    <td width="37" align="left"><!--<input type="submit" onClick="loadClose_details(document.frm.txt_date2.value,'Load_close_Det')">--></td>
                    <td width="1" ></td>
                    <td width="168" >&nbsp;</td>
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
