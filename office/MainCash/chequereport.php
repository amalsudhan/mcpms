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
	 $comp=isset($_POST["txt_distributor"]) && $_POST["txt_distributor"] ? test_input($_POST["txt_distributor"]) : '';
	//print ("aaa".$comp);
?>
<html>
<link rel="stylesheet" href="../css/jquery.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
	<link type="text/css" rel="stylesheet" href="../css/default_style.css">
	<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
	
<head>
	<title>Govt.Medical College Hospital</title>
	
         <link rel="stylesheet" href="../css/jquery.css">
         <link type="text/css" rel="stylesheet" href="../css/extstyle.css">
         <link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
         <link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
 <!----------------------------------------------------------------------------------------------------->
   
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<script> type="text/javascript"
	$(function(){
			  $( "#txt_distributor" ).autocomplete({
			  source: '../Reports/searchdistributor.php',
			  minLength:0
			  });
			});
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='chequereport.php';
		}
		/*function fullvalid(btnid)
		{
		//var btnvlue=document.getElementById(btnid).value;
			
		}*/
        </script>
		<script type="text/javascript">
		function go_pdf()
		{
					window.open ('cheque_pdf.php');
		}
		function go_excel(id)
		{
					window.open ('cheque_excel.php');
		}
        function split_supplier(value)
		{
		  var split_value=value.split('***');
		  document.getElementById("txt_distributor").value=split_value[0];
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
		<td align="center"><b>Cheque issue Report</b></td>
		</tr>
		<tr>
		<td >
		         <fieldset class="fieldsetnew">
		        <table width="760" height="121" >
                  <tr>
                    <td height="15" colspan="6" ><legend>Cheque issue Report</legend>                        
                    </td>
                  </tr>
                  <tr>
                                        
                    <td width="153" height="49"  align="left">&nbsp;</td>
                    <td width="95"  align="left">Supplier Name </td>
                    <td width="12">:</td>
                    <td width="146">
                    
                    <input type="text" name="txt_distributor" id="txt_distributor" value="<?php if($comp) echo $comp; ?>"
                     class="txtboxlarge1" onChange="split_supplier(this.value)";>
                    
                    <!--<select name="company" class="combo_small" id="company">
                      <option value="0" selected>--Select--</option>
                      <?php   LoadCombo($conn,"parameter.company_m" ,"comp_index" ,"company_name",$comp,"where active = 1","order by company_name  asc"); ?>
                     
                    </select>--></td>
                    <td width="39"  align="left"></td>
                    <td width="7" ></td>
                    <td width="276"></td>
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
		      $fromdate1=isset($_POST['from_date']) && trim($_POST['from_date'] )? $_POST['from_date'] :'';
		      if($fromdate1) $fromdate=getdbdate($fromdate1);
	          $todate1=isset($_POST['to_date']) && trim($_POST['to_date'] )? $_POST['to_date'] :'';
		      if($todate1) $todate=getdbdate($todate1);
              $comp=isset($_POST["txt_distributor"]) && $_POST["txt_distributor"] ? test_input($_POST["txt_distributor"]) : '';
			  
			  $cheqry="select  * from  accounts.cheque_m where refno_index is not null";
	          $cheqrycond="where refno_index is not null";
	          $maintitle="Cheque  Issue Details  ";
		      if($comp)
		      { 
			      $supplier=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$comp'");
				   $cheqry.=" and supplier_index='$supplier'";
				   $cheqrycond.=" and supplier_index='$supplier'";
				   //$c_name=getAfield($conn,"company_name","parameter.company_m","where comp_index=$comp");
				   $maintitle.="   Of Distributor:  ".$comp ;
	          }
		     if($fromdate && $todate)
		     { 
	            $cheqry.=" and issue_date>='$fromdate' and issue_date<='$todate'";
			    $cheqrycond.=" and issue_date>='$fromdate' and issue_date<='$todate'";
			    $maintitle.="  From:  ".getdisplaydate($fromdate)." TO: ".getdisplaydate($todate);
	          }
			//  echo $cheqry;
				  $_SESSION['che_cond'] = $cheqrycond;
				  $_SESSION['che_qry'] = $cheqry;
				  $_SESSION['title']=$maintitle;
				  $_SESSION['fdate'] = $fromdate;
				  $_SESSION['tdate']=$todate;
				  $_SESSION['name']=$comp;
	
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
		<table id="cheque_grid" class="display compact"  cellspacing="0" width="100%" >
	    <thead>
	    <tr >
		<th width="11%" >Distributor Name</th>
		<th width="12%" >cheque No</th>
        <th width="12%" >Issue Date</th>
		<th width="12%" >Invoice NO</th>
        <th width="12%" >Invoice Date</th>
		<th width="12%" >Deduction</th>
		 <th width="12%" >Remarks</th>
        <th width="12%" >Amount</th>
        <th width="12%" >Status</th>
	   </tr>
	    </thead>
	   <tfoot>
	    <tr >
		<th width="11%" >company Name</th>
		<th width="12%" >cheque No</th>
        <th width="12%" >Issue Date</th>
        <th width="12%" >Invoice NO</th>
        <th width="12%" >Invoice Date</th>
		 <th width="12%" >Deduction</th>
		 <th width="12%" >Remarks</th>
		<th width="12%" >Amount</th>
        <th width="12%" >Status</th>
	</tr>
	</tfoot>
	</table>
   
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#cheque_grid').DataTable({
					 "order": [4, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 4 }],
					"sAjaxSource": "cheque_grid.php"
				});
				
		  		$('#cheque_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#cheque_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
		});
   </script>
	</td>
	</tr>
	</table>
     <?php }
		?>
</form>
</body>
</html>