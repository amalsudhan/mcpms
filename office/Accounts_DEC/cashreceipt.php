<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../System/headermaster.php");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$cur_userid=getCurUserId();
	//$receipt_id = getReceiptId($conn);
	$CurUsId=getCurUserId();
	$roleid=$_SESSION['user_role']; 
	$encripted_menuidies=$_REQUEST['pstr']; 
	//$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	$flagfunc=1;
	//$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$savefunc=1;
if($_SERVER["REQUEST_METHOD"]=="POST")
{}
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

	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	
	<link type="text/css" rel="stylesheet" href="../css/default_style.css">
	<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
	<script>
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='cash_receipt.php';
		}

		
		function go_print()
			{
					var txt_receive_index=document.getElementById("txt_receive_index").value;
					if(txt_receive_index)
					window.open ('cash_receipt_pdf.php?receipt_index='+txt_receive_index);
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
	<?php
	if($flagfunc)
	{
	?>
	<form id="frm" name="frm" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" >
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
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
	
	<input type="hidden" name="txt_receive_index" id="txt_receive_index" value="">
	
    	
    <table width="89%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td align="center"><b> Cash Receipt From Main Cash </b></td>
		</tr>
		<tr>
		<td >
		          <fieldset  class="fieldsetnew" >
		        <table width="799" height="205" >
                  <tr>
                    <td colspan="6" ><legend>Cash Receipt Details</legend>
                    </td>
                  </tr>
                  
                  <tr>
                    <td colspan="6"  align="left"><fieldset class="fieldsetnew">
					<table width="670">
					<tr>
					  <td colspan="6"  align="left"><legend>Issue Details</legend></td>
					  </tr>
					<tr>
                    <td width="99"  align="left">Issue Ref. No. <span class="mandatory">*</span></td>
                    <td width="3" >:</td>
                    <td width="190" ><select name="cmb_issue_ref" id="cmb_issue_ref" >
					<option value="0">--Select Ref. No.--</option>
					
                    </select> 
					<input name="txt_issue_ref" class="txtbox" id="txt_issue_ref" type="text" readonly="true" style="display:none">                     
                     </td>
					  <td width="99"  align="left">Issue Date </td>
                      <td width="3" >:</td>
                    <td width="190" ><input type="text" name="issue_date" id="issue_date" value="" readonly="true"></td>
                  </tr>
                  <tr>
                    <td  align="left"> Person Taken. </td>
                    <td >:</td>
                    <td ><input type="text" name="txt_person" id="txt_person" class="txtbox"  maxlength="20" readonly="true"/></td>
                    <td  align="left"> Amount </td>
                    <td >:</td>
                    <td ><input type="text" name="txt_amount" id="txt_amount" class="txtbox"  maxlength="20"/>
                    </td>
                  </tr>
					</table>
					</fieldset></td>
                  </tr>
				  <tr>
                    <td colspan="6"  align="left"><fieldset class="fieldsetnew">
					<table width="670">
					<tr>
					  <td colspan="6"  align="left"></td>
					  </tr>
					<tr>
                    <td width="99"  align="left">Receipt Ref. No.</td>
                    <td width="3" >:</td>
                    <td width="190" >
					<input type="text" name="ref_num" id="ref_num" value="<?php print($nextid); ?>" class="txtboxreadonly" maxlength="20" >                    
                     </td>
                  </tr>
				  <tr>
				  <td width="99"  align="left">Issue Date  <span class="mandatory">*</span></td>
                      <td width="3" >:</td>
                    <td width="190" ><input type="text" name="issue_date" id="issue_date" value="" class="txtbox"></td></tr>
                  <tr>
                    <td  align="left"> Amount  <span class="mandatory">*</span></td>
                    <td >:</td>
                    <td ><input type="text" name="txt_amount" id="txt_amount" class="txtbox"  maxlength="20"/></td>
                    
                  </tr>
					</table>
					</fieldset></td>
                  </tr>
                  
                  
                  <tr>
                    <td>&nbsp;</td>
                    <td></td>
                    <td align="right">&nbsp;</td>
                    <td align="left">&nbsp;</td>
                    <td>&nbsp;</td>
                    <td >&nbsp;</td>
                  </tr>
                  <tr>
                    <td>&nbsp;</td>
                    <td></td>
                    <td align="right"><input type="submit" name="butn_save" id="butn_save" value="Save" onClick="return fullvalid(this.id);" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>/>
					<input type="button" name="btn_print" id="btn_print" class="button1m" value="Print" onClick="go_print();" style="display:none "/></td>
                    <td align="left"><input type="reset" name="butn_clear" class="button1m" id="butn_clear" value="Clear" onClick="return resetall();"/></td>
                    <td>&nbsp;</td>
                    <td >&nbsp;</td>
                  </tr>
                  </table>
		          </fieldset>
         </td>
   </tr>
	  </table>
</form>
		<!------------<table width="90%" align="center">
		<tr>
			<td ><table id="cash_receipt_grid" class="display compact"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th >Receipt Number</th>
		<th >Receipt Date</th>
		<th >Issue Ref. No.</th>
		<th > Received Amount</th>
		<th>Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th >Receipt Number</th>
		<th >Receipt Date</th>
		<th >Issue Ref. No.</th>
		<th >Received Amount</th>
		<th>Edit</th>
	</tr>
	</tfoot>
	</table></td>
		</tr>
		</table>-->
	<script type="text/javascript">
		/*$(document).ready(
		function(){
				$('#cash_receipt_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 //"processing": true,
					//"serverSide": true,
					// "columnDefs": [{ "orderable": false, "searchable": false, "targets": 4 }],
					//"sAjaxSource": "cash_receipt_grid.php"
				});
				
		  		$('#cash_receipt_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#cash_receipt_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});*/
	</script>
	<?php 
	}
	else
	{
	print("<script>alert('Not Sufficient Previlege!!');</script>");
	}
	?>
</body>
</html>
