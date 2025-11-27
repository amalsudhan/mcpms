<?php
	if(!isset($_SESSION)) session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	$conn= dbconnect();
	 $curnt_date=date('d/m/Y');	 
	
    if(isset($_REQUEST['btn_show']))
    {
  
   
     $startdate=isset($_POST['start_dt']) && trim($_POST['start_dt'] )? test_input($_POST['start_dt']) :'';
	 if($startdate) 
	  $startdate=getdbdate($startdate); 
	 else $startdate="";
	 
	 $enddate=isset($_POST['end_dt']) && trim($_POST['end_dt'] )? test_input($_POST['end_dt']) :'';
	 if($enddate)
	   $enddate=getdbdate($enddate); 
	 else $enddate="";
	/*if($startdate)
	 $startdate=getdbdate($startdate);
	else $startdate="";
	
	$edate=$enddate;
	if($enddate)
	 $enddate=getdbdate($enddate);
	else $enddate="";*/
	
	//$_SESSION['startdate'] = $startdate;
   // $_SESSION['enddate'] = $enddate;
	}


	?>
        <html>
        <link rel="stylesheet" href="../css/jquery.css">
        <link type="text/css" rel="stylesheet" href="../css/extstyle.css">
        <link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
        <link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
        <link type="text/css"  rel="stylesheet" href="../css/mcpmsstyle.css">
        <link type="text/css"  rel="stylesheet" href="../js/jscalendar/calendar-win2k-cold-2.css">
        <head>
		<title>MCPMS</title>
	    <script src="../js/jquery2.js"></script>
	    <script src="../js/jquery3.js"></script>
	    <script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	    <script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
        <script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	    <script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
        <script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
<!------------------------------------------------------------------------------------------->
		<script type="text/javascript"> 
		
		function go_pdf()
		{ //alert("haiiii");
		    var startdate=document.getElementById('start_dt').value;
		    var enddate=document.getElementById('end_dt').value;
			//alert(startdate);
			//alert(enddate);
			 //alert(stdate +"==="+endate);
			//window.open ('petty_cashbook_pdf.php');
			window.open ('petty_cashbook_pdf_new.php?startdate='+startdate+'&enddate='+enddate);
		}
		function go_excel()
		{
		     var stdate=document.getElementById('start_dt').value;
		     var endate=document.getElementById('end_dt').value;
			//window.open ('petty_cash_excel.php');
			window.open("petty_cash_excel.php?sdate="+stdate+"&edate="+endate);
		}
		function clearsearch()
	      {
		     window.parent.location.href='petty_cashbook.php';
	      }
        </script>
</head>
<body>
 <form action=""  method="post"  id="frm"  name ="frm">
	<?php MasterPageHeader("../");?>
	 <br><br><br><br>
	 <table  class="tb_main1m" width="108%" cellpadding="3" cellspacing="3" border="0" align="middile" margin="2%">
       <tr class="headerrow"><td colspan="3">PETTY CASH BOOK</td></tr>
       <tr><td width="2%" height="275">&nbsp;</td>
       <td width="96%" class="labels">	<fieldset class="fieldsetnew1"  style="width:auto " >
          <table width="77%" height="29"><tr><td width="25%" height="16"><legend>Search </legend></td></tr></table>
		  
          
               <table width="96%" border="0" cellpadding="0" cellspacing="0"><!------------------------------------------------------------------------------------->
                    <tr>
						  <td width="232" height="31"><div align="right"><font class="style22">Start Date</font></div></td>
						  <td width="12" align="center"><strong>&nbsp;:&nbsp;</strong></td>
						  <td colspan="2"><input name="start_dt" type="text" id="start_dt" value="<?Php  if($startdate) echo getdisplaydate($startdate); else   echo $curnt_date ?>"size="12" 
                          maxlength="10" onBlur="checkDate(this);"  onpaste="return false" onKeyPress="return numeric(event);">
						  <img src="../images/cal.gif" alt="" width="20" height="18" border="0" align="absmiddle" id="cal1"/> 
							<script type="text/javascript">
								Calendar.setup({
								inputField : "start_dt",
								ifFormat : "%d/%m/%Y",
								button : "cal1"
								}); 
							  </script>
						  </td>
                    </tr>
<!------------------------------------------------------------------------------------->
                 <tr><td width="232" height="31"><div align="right"><font class="style22">End Date</font></div></td>
                 <td width="12" align="center"><strong>&nbsp;:&nbsp;</strong></td>
                 <td width="182"><input name="end_dt" type="text" id="end_dt" value="<?Php  if($enddate) echo getdisplaydate($enddate); else   echo $curnt_date ?>" size="12" maxlength="10" 
                 onBlur="checkDate(this);"  onpaste="return false" onKeyPress="return numeric(event);">
                        <img src="../images/cal.gif" alt="" width="20" height="18" border="0" align="absmiddle" id="cal12"/> 
                      <script type="text/javascript">
				Calendar.setup({
				inputField : "end_dt",
				ifFormat : "%d/%m/%Y",
				button : "cal12"
				}); 
			  </script></td>
                      <td>&nbsp;</td>
                    </tr>
                     <tr>
    <td>&nbsp;&nbsp;</td></tr>
    <tr>
    <td>&nbsp;&nbsp;</td>
    <td>
    <br>
    <input type="submit" name="btn_show" id="btn_show"  value="Show Cash book" onClick="go_pdf();"/>
    
    </td>
   </tr>
<!------------------------------------------------------------------------------------->
 
</form>
</body>
</html>