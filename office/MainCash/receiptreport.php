<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../MainCash/daily_expense_ajax.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	//include("../MainCash/daily_expense_ajax.js");
	$conn=dbconnect();
	//$today=date("Y-m-d H:i:s");
	$cur_userid=getCurUserId();
	     $curnt_date=date('d/m/Y');
	     $fromdate1=isset($_POST['from_date']) && trim($_POST['from_date'] )? $_POST['from_date'] :'';
		 if($fromdate1) $fromdate=getdbdate($fromdate1);
	     $todate1=isset($_POST['to_date']) && trim($_POST['to_date'] )? $_POST['to_date'] :'';
		 if($todate1) $todate=getdbdate($todate1);
         $type=isset($_POST["c_type"]) && $_POST["c_type"] ? test_input($_POST["c_type"]) : '';
		 $chk_type=isset($_POST["cmb_chk_type"]) && $_POST["cmb_chk_type"] ? test_input($_POST["cmb_chk_type"]) : '';
	//print ("aaa".$c_type);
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
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	
	<script>
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='receiptreport.php';
		}
		/*function fullvalid(btnid)
		{
		//var btnvlue=document.getElementById(btnid).value;
			
		}*/
        </script>
		<script type="text/javascript">
		function go_pdf()
		{
					window.open ('receipt_pdf.php');
		}
		function go_excel(id)
		{
					window.open ('receipt_excel.php');
		}</script>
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
		<td align="center"><b>Receipt Report</b></td>
		</tr>
		<tr>
		<td >
		         <fieldset class="fieldsetnew">
		        <table width="760" height="121" >
                  <tr>
                    <td height="15" colspan="6" ><legend>Receipt Report</legend>                        
                    </td>
                  </tr>
                  <tr>
                                        
                    <td width="153" height="49"  align="left">&nbsp;</td>
                    <td width="95"  align="left">Type</td>
                    <td width="12">:</td>
                    <td width="146"><select name="c_type" id="c_type">
                      <option value="0">--Select--</option>
                      <option value="Cash"  <?php if($type == "Cash" ) echo "selected"; ?>>Cash</option>
                      <option value="Cheque"  <?php if($type == "Cheque" ) echo "selected"; ?>>Cheque</option>
                      <option value="Rtgs"  <?php if($type == "Rtgs" ) echo "selected"; ?>>Rtgs</option>
                      <option value="Neft"  <?php if($type == "Neft" ) echo "selected"; ?>>Neft</option>
                    </select></td>
                    <td width="43"  align="left">Check Type </td>
                    <td width="3" >:</td>
                    <td width="276">
					<select name="cmb_chk_type" id="cmb_chk_type" class="" >
					<option value="0">--Select Type --</option>
					<option value="pending" <?php if($chk_type == "pending" ) echo "selected"; ?>>pending</option>
					<option value="cancelled" <?php if($chk_type == "cancelled" ) echo "selected"; ?>>cancelled</option>
					<option value="Cleared" <?php if($chk_type == "Cleared" ) echo "selected"; ?>>Cleared</option>
					</select>
					</td>
					
                  </tr>
                  <tr>
                    <td height="47" align="left">&nbsp;</td>
                    <td align="left">From</td>
                    <td>:</td>
                    <td><input type="text" name="from_date" id="from_date"  class="textboxsmall1" onBlur="checkDate(this);" value="<?php if($fromdate1) print($fromdate1); else echo $curnt_date; ?>"  autofocus="autofocus" maxlength="10" onKeyPress=" return numeric(event);" onpaste="return false">
                      <img src="../images/cal.gif" alt="" name="cal1" width="23" height="18" border="0" align="absmiddle" id="call"/>
                   <script type="text/javascript">
				Calendar.setup({
				inputField : "from_date",
				ifFormat : "%d/%m/%Y",
				button : "call"
				}); 
			    </script> </td>
                <td  align="left"> To<span class="mandatory"></span></td>
                    <td >:</td>
                    <td ><input type="text" name="to_date" id="to_date"  class="textboxsmall1" onBlur="checkDate(this);" value="<?php if($todate1) print($todate1); else echo $curnt_date; ?>"  autofocus="autofocus" maxlength="10" onPaste="return false" onKeyPress="return numeric(event);">
                      <img src="../images/cal.gif" alt="" name="cal1" width="23" height="18" border="0" align="absmiddle" id="call2"/>
                  <script type="text/javascript">
				Calendar.setup({
				inputField : "to_date",
				ifFormat : "%d/%m/%Y",
				button : "call2"
				}); 
			    </script>                  </tr>
                 </table>
          </fieldset></td></tr><tr>
                    <td align="center">
                    <input type="submit" name="butn_show" id="butn_show" value="Show" class="button1m" />
					<input type="button" name="btn_print" id="btn_print" value="Print" onClick="go_print();" style="display:none "/>
                  <input type="reset" name="butn_clear" id="butn_clear" value="Clear" class="button1m" onClick="return resetall();"/></td>
                    <td>&nbsp;</td>
                    <td >&nbsp;</td>
                  </tr>
	  </table>

<br>

 <table>
		<?php
		if(isset($_POST['butn_show']))
		{
		?>
		<tr>
			<td width="73%"></td>
			<td width="19%"></td>
			<td><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer " onClick="go_pdf();">&nbsp;
<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel();">&nbsp;&nbsp;</div>
</td></tr>
		
		</table>
  		<table width="93%" align="center">
		<tr>
		<td >
		<table id="receipt_grid" class="display compact"  cellspacing="0" width="100%" >
	    <thead>
	    <tr >
		<th width="11%" align="left">Date</th>
		<th width="12%" align="left">Type</th>
		<th width="12%" align="left">Head</th>
        <th width="12%" align="left">Particular</th>
		<th width="12%" align="left">Remarks</th>
		<th width="12%" align="left">Amount</th>
	   </tr>
	    </thead>
	   <tfoot>
	    <tr >
		<th width="11%" align="left">Date</th>
		<th width="12%" align="left">Type</th>
		<th width="12%" align="left">Head</th>
        <th width="12%" align="left">Particular</th>
		<th width="12%" align="left">Remarks</th>
		<th width="12%" align="left">Amount</th>
	</tr>
	</tfoot>
	</table>
		
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#receipt_grid').DataTable({
					 "order": [3, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 5 }],
					"sAjaxSource": "receipt_grid.php"
				});
				
		  		$('#receipt_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#receipt_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
   </script>
	</td>
	</tr>
	</table>
    <?php
/*	if(isset($_POST['butn_show']))
	{
*/	   $rcpqry="select rdate from  accounts.daily_receipt_d where receipt_index is not null ";
      // $rcp_qry="select * from accounts.daily_receipt_d where receipt_index is not null";
	   $rcpqrycond="where receipt_index is not null";
	   $maintitle="Receipt Report For the period ";
		   if($type)
		   { 
	           $rcpqry.=" and rtype='$type'";
			   $rcp_qry.=" and rtype='$type'";
			   $rcpqrycond.=" and rtype='$type'";
			  // $maintitle.="of Type ".$type." And ";
	       }
		   
		   if($chk_type)
		   {
		      $rcpqry.=" and status='$chk_type'";
			   $rcp_qry.=" and status='$chk_type'";
			   $rcpqrycond.=" and status='$chk_type'";
		   }
		   
		   if($fromdate && $todate)
		   { 
	           $rcpqry.=" and rdate>='$fromdate' and rdate<='$todate'";
			   $rcp_qry.=" and rdate>='$fromdate' and rdate<='$todate'";
			   $rcpqrycond.=" and rdate>='$fromdate' and rdate<='$todate' ";
			   $maintitle.="From: ".getdisplaydate($fromdate)." To: ".getdisplaydate($todate);
	       }
		  
		   //$rcpqry.="order by receipt_index asc";
	  	  $_SESSION['rcp_cond'] = $rcpqrycond;
		 // $_SESSION['rcp_ex']= $rcp_qry;
		  $_SESSION['rcp_qry'] = $rcpqry;
		 $_SESSION['title']=$maintitle;
		 $_SESSION['rtype']=$type; 
}		
	?>
</form>
</body>
</html>
