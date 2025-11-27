	<?php
	if(!isset($_SESSION)) session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	$conn= dbconnect();
	$curnt_date=date('d/m/Y');	 
	$f_date1=isset($_POST['fromdate']) && trim($_POST['fromdate'] )? test_input($_POST['fromdate']) :'';
	if($f_date1)$f_date=getdbdate($f_date1);else $f_date="";
    $t_date1=isset($_POST['todate']) && trim($_POST['todate'] )? $_POST['todate'] :'';
	if($t_date1) $t_date=getdbdate($t_date1); else $t_date="";
	$title="Intend Details from Refund Counter to Godown";
	if($f_date && $t_date)
	{
		$title.=" From: ".getdisplaydate($f_date)." To: ".getdisplaydate($t_date);
	}

	?>
<html >
      <link rel="stylesheet" href="../css/jquery.css">
      <link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
      <link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
      <link type="text/css" rel="stylesheet" href="../css/extstyle.css">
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
		<script type="text/javascript">
		function go_pdf()
		{
					window.open ('intendrpt_pdf.php');
		}
		function go_excel(id)
		{
					window.open ('intend_excel.php');
		}</script>
        
        <script type="text/javascript">
		function fullvalid()
		{
				  			
		    var fdate=document.getElementById("fromdate").value;
			var tdate=document.getElementById("todate").value;
			   if(!fdate)
			   {
                   alert("Please enter Date");
				   document.getElementById("fromdate").focus();
			       return false;
			   }   
			    if(!tdate)
			   {
                   alert("Please enter Date");
				   document.getElementById("todate").focus();
			       return false;
			   }   
		}

        
    function clearsearch()
	{
		  window.parent.location.href='intendreport.php';
    }
        
        </script>
	</head>
	
	<body>
	<form action=""  method="post"  id="frm"  name ="frm">
		<?php MasterPageHeader("../");?>
		<br><br><br><br>
		<table  class="tb_main1m" width="108%" cellpadding="3" cellspacing="3" border="0" align="middile" margin="2%">
		<tr class="headerrow">
		<td height="22" colspan="3">Intend  Details		</td>
		</tr>
        <tr>
		<td width="2%" height="194">&nbsp;</td>
		<td width="96%" class="labels"><fieldset class="fieldsetnew1"  style="width:auto " >
        <table width="77%" height="29">
          <tr>
            <td width="25%" height="16"><legend>Search </legend></td>
          </tr>
        </table>
        <table width="664" height="93" border="0">
          <tr>
            <td width="176" height="57">&nbsp;</td>
            <td width="45"><div>From</div></td>
            <td colspan="2"> :
              <input type="text" name="fromdate" id="fromdate" value="<?php if($f_date1) echo $f_date1; else echo $curnt_date; ?>"  onBlur="checkDate(this);"  onpaste="return false" onKeyPress="return numeric(event);" maxlength="10" size="10">
                <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
                <script type="text/javascript">
				Calendar.setup({
				inputField : "fromdate",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			  </script>            </td>
            <td width="40"><div>To</div></td>
            <td width="232">:
              <input type="text" name="todate" id="todate" value="<?php if($t_date1) echo $t_date1; else echo $curnt_date; ?>" onBlur="checkDate(this);" onpaste="return false" onKeyPress="return numeric(event);" maxlength="10" size="10">
                <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal12"/>
                <script type="text/javascript">
				Calendar.setup({
				inputField : "todate",
				ifFormat : "%d/%m/%Y",
				button : "cal12"
				}); 
			</script>            </td>
          </tr>
          <tr>
            <td height="30">&nbsp;</td>
            <td>&nbsp;</td>
            <td width="97">&nbsp;</td>
            <td colspan="3"><input type="submit" name="btn_show" id="btn_show" value="Show" class="button" onClick="return fullvalid();">
                <input type="reset" name="btn_clear" id="btn_clear" value="Clear" class="button" onClick="return clearsearch();"></td>
          </tr>
        </table>
		</fieldset></td>
    <td width="2%">&nbsp;</td>
  </tr>
</table>
    
<br>

 
<?php
	if(isset($_POST['btn_show']))
	{
?>
<div style="width:90% " align="right">
<img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "onClick="go_pdf();">&nbsp;
<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel();">&nbsp;&nbsp;</div>
       
        <table width="93%" align="center">
		<tr>
		<td>
		<table id="intendgrid" class="display compact"  ccellspacing="0" width="100%" >
	    <thead>
	    <tr >
		<th width="14%" >Indent ID</th>
		<th width="20%" >Description</th>
		<th width="21%" >Manufacture</th>
		<th width="18%" >Batch</th>
		<th width="14%" >Expiry Date</th>
	     <th width="13%">Quantity</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th width="14%" >Indent ID</th>
		<th width="20%" >Description</th>
		<th width="21%" >Manufacture</th>
		<th width="18%" >Batch</th>
		<th width="14%" >Expiry Date</th>
		<th width="13%">Quantity</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#intendgrid').DataTable({
					 "order": [ 5, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 5 }],
					"sAjaxSource": "intendgrid.php"
				});
				
		  		$('#intendgrid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#intendgrid tbody,tfoot').css(
				{				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
	</td>
	</tr></table>
        <?php 
/* if(isset($_REQUEST['btn_show']) )
    {*/
		   $sql="select * from  counter.refund_intend_d where intend_id in(select intend_id from  counter.refund_intend_m where intend_date>='$f_date' and intend_date<='$t_date') ";
		   $int_cond=" where intend_id in(select intend_id from  counter.refund_intend_m where intend_date>='$f_date' and intend_date<='$t_date') ";
		   //print( $sql);
		   $_SESSION['int_qry'] = $sql;
		    $_SESSION['int_con'] = $int_cond;
		    $_SESSION['title']=$title;
		 
  }
?>
</form>
</body>
</html>

