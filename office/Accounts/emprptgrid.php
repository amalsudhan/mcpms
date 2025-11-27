<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../js/snccjsfns.js");
include("mcpmsajaxaccounts.js");
include("../System/headermaster.php");
include("../Godown/mcpmsajaxforval.js");
include("../Godown/mcpmscost.js");
$conn= dbconnect();


    $dob=isset($_POST['dob']) && trim($_POST['dob'] )? $_POST['dob'] :'';
	$name=isset($_POST['emp_name']) && trim($_POST['emp_name'] )? test_input($_POST['emp_name']) :'';
	$address=isset($_POST['emp_add']) && trim($_POST['emp_add'] )? test_input($_POST['emp_add']) :'';
	$basicpay=isset($_POST['emp_basic']) && trim($_POST['emp_basic'] )? test_input($_POST['emp_basic']) :'';
	$design=isset($_POST['desig_select']) && trim($_POST['desig_select'] )? test_input($_POST['desig_select']) :'';
	$doj=isset($_POST['doj']) && trim($_POST['doj'] )? test_input($_POST['doj']) :'';
	$qualif=isset($_POST['quali']) && trim($_POST['quali'] )? test_input($_POST['quali']) :'';
    $empselect=isset($_POST['emp_select']) && trim($_POST['emp_select'] )? $_POST['emp_select'] :'';
    $addselect=isset($_POST['add_select']) && trim($_POST['add_select'] )? $_POST['add_select'] :'';
    $basicselect=isset($_POST['basic_select']) && trim($_POST['basic_select'] )? $_POST['basic_select'] :'';
    $dobsel=isset($_POST['dob_select']) && trim($_POST['dob_select'] )? $_POST['dob_select'] :'';
    $dojsel=isset($_POST['doj_select']) && trim($_POST['doj_select'] )? $_POST['doj_select'] :'';
	//echo $empselect;

 /*//$_SESSION['counter_no'] =$counter_index;
$fields_qry = "select counter_index, counter_id,counter_name, status from parameter.counter_m ";
if($counter_index )
$fields_qry .= "  where counter_index = $counter_index ";
$fields_qry .= " order by  status,counter_name  asc";

$_SESSION['fields_qry'] = $fields_qry;
$select_field =  isset($_POST['cmb_search_item'] ) && $_POST['cmb_search_item'] ? trim($_POST['cmb_search_item']) : 0;
$key_wrd =  isset($_POST['txt_keyword'] ) && $_POST['txt_keyword'] ? test_input($_POST['txt_keyword']) : "";
//echo $fields_qry;
*/


////////////////////for pagination////////////////////////////////////////////////////////////////////////////////////////
	$FromSelVal=isset($_REQUEST['hidFromSel']) && $_REQUEST['hidFromSel'] ? $_REQUEST['hidFromSel'] : 0; 
	$GgloSel=isset($_REQUEST['gloSel']) && $_REQUEST['gloSel'] ? $_REQUEST['gloSel'] : ""; 
	$FirstReg=isset($_REQUEST['txtEntVal']) && $_REQUEST['txtEntVal'] ? $_REQUEST['txtEntVal'] : 0;
	
	
	$ActType=isset($_REQUEST['radioacttype']) && $_REQUEST['radioacttype'] ? $_REQUEST['radioacttype'] : "";
	
	if(isset($_REQUEST['cmbmaxrowdisplay']))
	{
		$_SESSION['maxrowdisplay']=$_REQUEST['cmbmaxrowdisplay'];
	}
	else
	{
	  $_SESSION['maxrowdisplay']=10;
	}
	
	$Lmt=$_SESSION['maxrowdisplay'];
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
?>

<!doctype html>
<html ><link type="text/css" rel="stylesheet" href="../css/extstyle.css">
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
		function go_pdf(id)
		{
					window.open ('godown_current_stock_pdf.php?counter_type='+id);
		}
		function go_excel(id)
		{
					window.open ('godown_current_stock_excel.php?counter_type='+id);
		}</script>
        
        <script type="text/javascript">
		function fullvalid()
		{
		    var name=document.getElementById("emp_name").value;
			var address=document.getElementById("emp_add").value;
			var design=document.getElementById("desig_select").value;
			var basic=document.getElementById("emp_basic").value;
			var qualifi=document.getElementById("quali").value;
			var date1s=document.getElementById("dob").value;
			var date2s=document.getElementById("doj").value;
			
			if(!name && !address && design==0 && !basic && qualifi==0 && !date1s && !date2s)
			{
				alert("Please Select any one option");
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
					document.getElementById("dob").focus();
					return false;
				}
			}
		}
        
        function clearsearch()
	    {
		  window.parent.location.href='emprpt.php';
	    }
        
        </script>
	</head>
	
	<body>
	<form action=""  method="post"  id="frm"  name ="frm">
		<?php MasterPageHeader("../");?>
		<br><br><br><br>
		<table  class="tb_main1m" width="90%" cellpadding="3" cellspacing="3" border="0" align="center">
		<tr class="headerrow">
		<td colspan="3">Employee Details
		</td>
		</tr>
  <tr>
    <td width="2%">&nbsp;</td>
    <td width="96%" class="labels">	<fieldset class="fieldsetnew1"  style="width:auto " >
    <table width = "91%">
      <tr>
        <td colspan="2"><legend>Search </legend></td>
      </tr>
      <tr>
        <td class="fontlabel">Name</td>
        <td><input type="text" name="emp_name" id="emp_name">
        <select name="emp_select" id="emp_select">
          <option value="1">Start With</option>
          <option value="2">Anywhere</option>
              </select></td>
        <td width="18%" class="fontlabel">Date of Birth</td>
        <td width="34%"><input type="text" name="dob" id="dob">
          <select name="dob_select" id="dob_select">
            <option value="1">After</option>
            <option value="2">Between</option>
            <option value="3">Before</option>
          </select>
          <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
			<script type="text/javascript">
				Calendar.setup({
				inputField : "dob",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			</script></td>
      </tr>
      <tr>
        <td width="12%" class="fontlabel">Address</td>
        <td width="36%"><input type="text" name="emp_add" id="emp_add">
            <select name="add_select" id="add_select">
              <option value="1">Start With</option>
              <option value="2">Anywhere</option>
            </select></td>
        <td class="fontlabel">Qualification</td>
        <td><select name="quali"  class="combo_small"  id="quali">
          <option value=0>--select--</option>
          <?php LoadCombo($conn,"security.qualification" ,"qualif_id" ,"qualif_name",$qualif_id,"order by  qualif_name  asc ");?>
        </select></td>
      </tr>
      <tr>
        <td height="32" class="fontlabel">Designation</td>
        <td><select name="desig_select" class="combo_small" id="desig_select">
          <option value=0>--select--</option>
          <?php LoadCombo($conn,"security.designation" ,"desigid" ,"designation",$desigid,"order by designation  asc"); ?>
        </select></td>
        <td class="fontlabel">Date of Joining</td>
        <td><input type="text" name="doj" id="doj">
          <select name="doj_select" id="doj_select">
            <option value="1">After</option>
            <option value="2">Between</option>
            <option value="3">Before</option>
          </select>
          <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal12"/>
			<script type="text/javascript">
				Calendar.setup({
				inputField : "doj",
				ifFormat : "%d/%m/%Y",
				button : "cal12"
				}); 
			</script></td>
      </tr>
      <tr>
        <td height="33" class="fontlabel">Basic</td>
        <td><input type="text" name="emp_basic" id="emp_basic">
          <select name="basic_select" id="basic_select">
            <option value="1">After</option>
            <option value="2">Between</option>
            <option value="3">Before</option>
          </select></td>
        <td class="fontlabel">&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td height="35" class="fontlabel">&nbsp;</td>
        <td>&nbsp;</td>
        <td class="fontlabel"><input type="submit" name="butn_show" id="butn_show" value="Show" class="button" onClick="return fullvalid();">
          <input type="submit" name="butn_clear" id="butn_clear" value="Clear" class="button" onClick="return clearsearch();"></td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
    </table>
    </fieldset></td>
    <td width="2%">&nbsp;</td>
  </tr>
</table>
    </form>
<br>
<br>

 <table>
		<?php
		if(isset($_POST['butn_show']))
		{
		?>
		<tr>
			<td width="71%"></td>
			<td width="19%"></td>
			<td><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
			onClick="go_pdf('<?php echo $date1 ?>','<?php echo $date2 ?>','<?php echo $search_value ?>',<?php echo $counter_sel ?>);">&nbsp;
			<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel('<?php echo $date1 ?>','<?php echo $date2 ?>','<?php echo $search_value ?>',<?php echo $counter_sel ?>);">&nbsp;&nbsp;</td>
		</tr>
		
		</table>
<table width="93%" align="center">
		<tr>
		<td>
		<table id="emprpt_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		
		<th width="18%" >Employee Name</th>
		<th width="18%" >Address</th> -->
		<th width="20%" >Date of Birth</th>
		
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		
		<th width="18%" >Employee Name</th>
		<th width="20%" >Address</th>
		<th width="20%" >Date of Birth</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#emprpt_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 5 }],
					"sAjaxSource": "emprpt_grid.php"
				});
				
		  		$('#emprpt_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#emprpt_grid tbody,tfoot').css(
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
	       //$sql="select * from parameter.employee_m where emp_index IN ";
		   $qry="select * from  parameter.employee_m where emp_index is not null";
		   if($name)
		   { 
		   
		    if($empselect==1)
			{
				$qry.=" and emp_name LIKE '".$name."%' ";
				//$TotCon="($qry) and emp_name LIKE '".$name."%' ";
			}
			else if($empselect==2)
			{
				$qry.=" and emp_name LIKE '%".$name."%' ";
				//$TotCon="($qry) and emp_name LIKE '%".$name."%' ";
			}
		  }
		    //  $_SESSION['qry_grid'] = $TotCon;
				//echo $TotCon;
				$_SESSION['qry_sql'] = $qry;
				
				$sql_pro=pg_query($conn,$qry);
				$numrows=pg_fetch_object($sql_pro);
		   /*$Row=pg_fetch_object(pg_query($connection,"select count(regid) as cnt from registration where $TotCon"));
		$TotalRows=$Row->cnt;
		
		$_SESSION['STotRows']=$TotalRows;
		$_SESSION['BalRows']=$TotalRows;*/
		}
		 ?>   
	    
	</body>

</html>