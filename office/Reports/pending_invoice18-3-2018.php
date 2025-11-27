	<?php
	if(!isset($_SESSION)) session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	//include("mcpmsajaxaccounts.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Godown/mcpmscost.js");
	$conn= dbconnect();
	$curnt_date=date('d/m/Y');
  	$dop1=isset($_POST['pdate']) && trim($_POST['pdate'] )? test_input($_POST['pdate']) :'';
	if($dop1)$dop=getdbdate($dop1);else $dop="";
	$time = strtotime($dop);
	//$final = date("Y-m-d", strtotime("+1 month", $time));
	$final=date('Y-m-d', strtotime($dop. ' - 45 days')); 
   	//echo $name;
	$title_cnd="Payment penidng invoice list";

	?>
        <html >
        <link type="text/css" rel="stylesheet" href="../css/extstyle.css">
        <link rel="stylesheet" href="../css/jquery.css">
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
		<script type="text/javascript">
		function go_pdf()
		{
		var pdate=document.getElementById("pdate").value;
		window.open ('pending_invoices_pdf.php?pdate='+pdate);
		
		}
		function go_excel(id)
		{
					window.open ('pending_invoices_excel.php');
		}</script>
		
        <script type="text/javascript">
		function fullvalid()
		{
		    var name=document.getElementById("emp_name").value;
			//alert(name);
		    var date2s=document.getElementById("pdate").value;
			var basic=document.getElementById("emp_basic").value;
			var basic_s=document.getElementById("basic_select").value;
			var dop_s=document.getElementById("pay_select").value;
			if(!name  && !basic && !date2s)
			{
				alert("Please Select any one option");
				return false;
			}
			if( basic_s==2 ||  dop_s==2)
			{
			   var dop1=document.getElementById("joinDt2").value;
			   var basic1=document.getElementById("basic2").value;
			   if(basic_s==2 && !basic1)
			   {
                   alert("Please enter basic");
				   document.getElementById("basic2").focus();
			       return false;
			   }   
			   if(dop_s==2 && !dop1)
			   {
                   alert("Please enter Date");
				   document.getElementById("joinDt2").focus();
			       return false;
			   }   
			 }	   
		}

        
        function clearsearch()
	    {
		
		  window.parent.location.href='pending_invoice.php';
	    }
        
        </script>
	</head>
	
	<body>
	<form action=""  method="post"  id="frm"  name ="frm">
		<?php MasterPageHeader("../");?>
		<br><br><br><br>
		<table  class="tb_main1m" width="108%" cellpadding="3" cellspacing="3" border="0" align="middile" margin="2%">
		<tr class="headerrow">
		<td colspan="3">Payment Pending Invoices List
		</td>
		</tr>
        <tr>
		<td width="2%" height="275">&nbsp;</td>
		<td width="96%" class="labels">	<fieldset class="fieldsetnew1"  style="width:auto " >
		<table width="90%">
	<tr>
		<td height="16" colspan="2"><legend>Payment Pending Invoices List Report </legend></td>
		</tr>
		<tr>
		  <td width="2%" height="35" class="fontlabel">&nbsp;</td>
		  <td width="25%" class="fontlabel"><div align="right">Date </div></td>
		  <td width="1%">:</td>
		  <td width="72%"><input type="text" name="pdate" id="pdate" value="<?php if($dop1) print($dop1); else echo $curnt_date;?>" onBlur="checkDate(this);"  onpaste="return false" onKeyPress="return numeric(event);" maxlength="10" size="10">
		    <img src="../images/cal.gif" name="cal13" width="22" height="19" border="0" align="absmiddle" id="cal12"/>
		  <script type="text/javascript">
		Calendar.setup({
		inputField : "pdate",
		ifFormat : "%d/%m/%Y",
		button : "cal12"
		}); 
	  </script>
	  	</font></font> </label>
		</div></td>
		  </tr>
		<tr>
        <td height="52" class="fontlabel">&nbsp;</td>
        <td>&nbsp;</td>
        <td class="fontlabel">&nbsp;</td><td><span class="fontlabel">
        <input type="submit" name="butn_show" id="butn_show" value="Show" class="button" onClick="go_pdf();">
        <input type="reset" name="butn_clear" id="butn_clear" value="Clear" class="button" onClick="return clearsearch();">
		</span></td>
		</tr>
		</table>
		</fieldset></td>
		<td width="2%">&nbsp;</td>
		</tr>
		</table> 
	</form>
<br>

<!-- <table>
        <?php
		//if(isset($_POST['butn_show']))
		//{
		?>
		<tr>
			<td width="71%"></td>
			<td width="19%"></td>
		  <td>        <img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "onClick="go_pdf();">&nbsp;
		<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel();">&nbsp;&nbsp;</div>
		</td></tr></table>
        <table width="93%" align="center">
		<tr>
		<td>
		<table id="pending_invoice_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th width="18%" >Company Id</th>
		<th width="18%" >No.Invoices</th>
		<th width="18%" >Adj.Amount</th> 
                
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th width="18%" >Company Id</th>
		<th width="18%" >No.Invoices</th>
		<th width="18%" >Adj.Amount</th> 
        
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#pending_invoice_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 2 }],
					"sAjaxSource": "pending_invoices_grid.php"
				});
				
		  		$('#pending_invoice_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#pending_invoice_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
	</td>
	</tr>
	</table>-->

     <?php 
	/*		if($dop)
			{
			   $salsql="select comp_id,count(invoiceno) as num,sum(amount) as amount from godown.purchase_invoice_m where invoice_index is not null and invoice_date between '$dop' and '$final' and chqstatus='P' group by comp_id";
			   $TotCon="  where invoice_date between '$dop' and '$final' group by comp_id";
		  }
		
		print( $salsql);
		 $_SESSION['sal_qry'] = $TotCon;
		 $_SESSION['sal_sql'] = $salsql;
	      $_SESSION['title']=$title_cnd;
   //}*/
 ?>

</body>
</form>
</html>

