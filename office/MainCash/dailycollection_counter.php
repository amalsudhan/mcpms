<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../MainCash/daily_expense_ajax.js");
	include("../Parameter/mcpmsajax.js");
	include("mcpmsajax111.js");
	include("../System/headermaster.php");
	include("../Counter/edit_color_change.js");

	//include("../MainCash/daily_expense_ajax.js");
	$conn=dbconnect();
	$today=date("Y-m-d H:i:s");
	$cur_userid=getCurUserId();
	$curnt_date=date('d/m/Y');
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	
    $roleid=$_SESSION['user_role'];
   	if($_REQUEST['pstr'])
	{
    $encripted_menuidies=$_REQUEST['pstr'];
	$_SESSION['menuidcollection']=$encripted_menuidies;
	}
	else $encripted_menuidies=$_SESSION['menuidcollection'];
	$flagfunc=check_permission($encripted_menuidies,$conn,$cur_userid,$roleid);
	$savefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,3);//update 
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$cur_userid."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
    $col_date=isset($_POST['txt_date']) && trim($_POST['txt_date'] )? $_POST['txt_date'] :$curnt_date;
	if($col_date) $col_date=getdbdate($col_date);
	$shift_time=isset($_POST["cmbo_shift"]) && $_POST["cmbo_shift"] ? test_input($_POST["cmbo_shift"]) : '';
	if($shift_time=='3')
	{
	  $date = new DateTime($col_date);
	  $date->modify('-1 day');
	  $col_date=$date->format('Y-m-d');	
	}
	else
	{
	  $col_date=$col_date;
	}
	
    $c_counter=isset($_POST["counter"]) && $_POST["counter"] ? test_input($_POST["counter"]) : '';
	$amount=isset($_POST["txt_amount"]) && $_POST["txt_amount"] ? test_input($_POST["txt_amount"]) : '0';
	$amount_new=isset($_POST["txt_amount_new"]) && $_POST["txt_amount_new"] ? test_input($_POST["txt_amount_new"]) : '0';
	$refund=isset($_POST["txt_refund"]) && $_POST["txt_refund"] ? test_input($_POST["txt_refund"]) : '0';
	$beg_wrk="BEGIN WORK";
	$ret_wrk="ROLLBACK WORK";
	$com_wrk="COMMIT WORK";

	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

	function getCollectionData($conn, $counter = null, $shift = null, $date = null) 
{
    $whereClause = "WHERE cancel_flag != 3 AND (counter_sale_holdstatus IS NULL OR counter_sale_holdstatus = 0)";

    if ($counter !== null) {
        $whereClause .= " AND counter_index = $counter";
    }

    if ($shift !== null) {
        $whereClause .= " AND shift = $shift";
    }

    if ($date !== null) {
        $whereClause .= " AND bill_date = '$date'";
    }

    $query = "SELECT counter_index, shift, SUM(total) AS totalamnt 
              FROM counter.sales_m 
              $whereClause 
              GROUP BY counter_index, shift 
              ORDER BY counter_index, shift";

    $result = pg_query($conn, $query) or die("Query Failed: " . pg_last_error($conn));

    $data = [];
    while ($row = pg_fetch_assoc($result)) {
        $counter_id = $row['counter_index'];
        $shift_id = $row['shift'];
        $total = $row['totalamnt'];

        // Get refund details
        $refund_query = "SELECT SUM(refund_amount) AS total_refund 
                         FROM counter.refund_m 
                         WHERE bill_index IN 
                               (SELECT bill_index FROM counter.sales_m WHERE counter_index = $counter_id AND bill_date = '$date') 
                         AND shift = $shift_id";

        $refund_result = pg_query($conn, $refund_query) or die("Refund Query Failed: " . pg_last_error($conn));

        $refund = 0; // Default refund to 0
        if ($refund_result) {
            $refund_row = pg_fetch_assoc($refund_result);
            if ($refund_row && isset($refund_row['total_refund'])) {
                $refund = $refund_row['total_refund'];
            }
        }

        $net_amount = $total - $refund;
        
        $data[$counter_id][$shift_id] = [
            'total' => $total,
            'refund' => $refund,
            'net' => $net_amount
        ];
    }

    return $data;
}


	// Fetch collection data
	// $collectionData = getCollectionData($conn);




		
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
			window.parent.location.href='dailycollection.php';
		}
		function fullvalid(btnid)
		{
        var btnvlue=document.getElementById(btnid).value;
			
	       if(document.getElementById("counter").value==0)
			{
				alert("Please select a Counter");
				document.getElementById("counter").focus();
				return false;
			}
			else if(document.getElementById("cmbo_shift").value==0)
			{
				alert("Please select a Shift Time");
				document.getElementById("cmbo_shift").focus();
				return false;
			}
			else if(!document.getElementById("txt_date").value)
			{
				alert("Please Select a Date");
				document.getElementById("txt_date").focus();
				return false;
			}
			/*else if(document.getElementById("txt_amount").value==0)
			{
				alert("Please Enter Amount ");
				document.getElementById("txt_amount").focus();
				return false;
			}*/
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
			else if(button_name == "Update")
				var r=confirm("Do you want to Update ..?");	
			if (r==true)
				return true;
			else
				return false;
		}
		
		function go_print()
			{
					var collection_id=document.getElementById("txt_collection_index").value;
					if(collection_id)
					window.open ('daily_collection_pdf.php?collection_id='+collection_id);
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
	<input type="hidden" name="txtcurdate" id="txtcurdate" value="<?php  print($curnt_date);?>">
	<input type="hidden" name="txt_collection_index" id="txt_collection_index" value="">
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
    <input type="hidden" name="img_id" id="img_id" value="">
		<?php
if($flagfunc)
{
?>
	<table width="89%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
		<td align="center"><b>Daily Collection Details </b></td>
		</tr>
		<tr>
		<td >
		         <fieldset class="fieldsetnew">
		        <table width="992" height="205" >
                  <tr>
                    <td colspan="6" ><legend>Daily COLLECTION Details</legend>                        </td>
                  </tr>
                  <tr>
                    <td width="104" align="left">Counter. <span class="mandatory">*</span></td>
                    <td width="10">:</td>
                    <td width="147" ><select name="counter" id="counter">
                      <option value="0">--Select--</option>
                      <?php  LoadCombo($conn,"parameter.counter_m","counter_index","counter_id",$counter_sel,"where status='C' order by counter_id" ); ?>
                    </select></td>
                    <td width="88" align="left">Date <span class="mandatory">*</span></td>
                    <td width="3" >:</td>
                    <td width="144" ><input type="text" name="txt_date" id="txt_date"  class="textboxsmall1" onChange="checkDate(this),cmpdates(this, document.frm.txtcurdate.value);"  value="<?php echo $curnt_date; ?>"  onKeypress="return false" autofocus="autofocus" maxlength="10">
                    <img src="../images/cal.gif" name="cal1" width="18" height="16" border="0" align="absmiddle" id="cal1"/>
					<script type="text/javascript">
				Calendar.setup({
				inputField : "txt_date",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			    </script></td>
                  </tr>
                    <tr>
                    <td  align="left">Shift Time. <span class="mandatory">*</span></td>
                    <td>:</td>
                    <td><select name="cmbo_shift" id="cmbo_shift" onChange="loadamount('amount');">
                      <option value="0">--Select--</option>
                      <?php  LoadCombo($conn,"parameter.shifttime","shift_id","shift_value",$shift_sel,""); ?>
                    </select></td>
                    <td  align="left">Amount </td>
                    <td >:</td>
                    <td>
			      <input type="text" name="txt_amount_new" id="txt_amount_new" class="txtbox"  onpaste=" return false" onKeyPress="return FloatChecknew(event,this.value);" onBlur="return stringchknum(this.value,this.id);"  maxlength="8"  readonly="readonly"/> </td>
                 <td width="109"  align="center">Refund </td>
                    <td width="203" >:
                      <input type="text" name="txt_refund" id="txt_refund" class="txtbox"  onpaste=" return false" onKeyPress="return FloatChecknew(event,this.value);" onBlur="return stringchknum(this.value,this.id);"  maxlength="8" readonly="readonly"/></td>
                    <td width="144">&nbsp;			      </td>
				
				  </tr>
				
                  <tr>
                    <td align="left">&nbsp;</td>
                    <td>&nbsp;</td>
                        <td  align="left">&nbsp;</td>
                     <td colspan="2" align="center">Net Amount :</td>
                    <td >
                    <input type="text" name="txt_amount" id="txt_amount" class="txtbox"  onpaste=" return false" onKeyPress="return FloatChecknew(event,this.value);" onBlur="return stringchknum(this.value,this.id);"  maxlength="8" readonly="readonly"/></td>
                    <td>&nbsp;			      </td>
                    <td >&nbsp;</td>
                  </tr>
                    <tr>
                    <td>&nbsp;</td>
                    </tr></table>
          </fieldset></td></tr><tr>
                    <td align="center"><input type="submit" name="butn_save" id="butn_save" value="Save"  <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?> onClick="return fullvalid(this.id);"/>
					<input type="button" name="btn_print" id="btn_print" class="button1m" value="Print" onClick="go_print();" style="display:none "/>
                    <input type="submit" name="butn_clear" id="butn_clear" value="Clear" class="button1m" onClick="return resetall();"/></td>
                    <td>&nbsp;</td>
                    <td >&nbsp;</td>
                    </tr>
	  </table>
</form>

		
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#dailycollection_grid').DataTable({
					 "order": [0, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 4 }],
					"sAjaxSource": "dailycollection_grid.php"
				});
				
		  		$('#dailycollection_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#dailycollection_grid tbody,tfoot').css(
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
	}
	else
	{
	print("<script>alert('Not Sufficient Previlege!!');</script>");
	}
	?>
	</form>
</body>
</html>
