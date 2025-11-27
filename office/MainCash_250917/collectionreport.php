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
		$shift_time=isset($_POST["cmbo_shift"]) && $_POST["cmbo_shift"] ? test_input($_POST["cmbo_shift"]) : '';
        $c_counter=isset($_POST["counter"]) && $_POST["counter"] ? test_input($_POST["counter"]) : '';
	//$maintitle="";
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
			window.parent.location.href='collectionreport.php';
		}
		/*function fullvalid(btnid)
		{
		//var btnvlue=document.getElementById(btnid).value;
			
		}*/
        </script>
		<script type="text/javascript">
		function go_pdf()
		{
					window.open ('collection_pdf.php');
		}
		function go_excel(id)
		{
					window.open ('collection_excel.php');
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
		<td align="center"><b>Daily Collection Report</b></td>
		</tr>
		<tr>
		<td >
		         <fieldset class="fieldsetnew">
		        <table width="760" height="115" >
                  <tr>
                    <td height="15" colspan="6" ><legend>Daily COLLECTION Report</legend>                        </td>
                  </tr>
                  <tr>
                                        
                    <td width="142" height="49"  align="left">&nbsp;</td>
                    <td width="96"  align="left">Counter</td>
                    <td width="11">:</td>
                    <td width="135"><select name="counter" id="counter" >
                      <option value="0">--Select--</option>
                      <?php  LoadCombo($conn,"parameter.counter_m","counter_index","counter_id",$c_counter,"where status='C' order by counter_id asc"); ?>
                    </select></td>
                    <td width="65"  align="left"><!--Shift Time--></td>
                    <td width="6" ></td>
                    <td width="273"><!--<select name="cmbo_shift" id="cmbo_shift">
                      <option value="0">Shift Time</option>
                      <option value="1">7 AM to 1 PM</option>
                      <option value="2">1 PM to 7 PM</option>
                      <option value="3">7 PM to 7 AM</option>
                    </select>--></td>
                  </tr>
                  <tr>
                    <td height="41" align="left">&nbsp;</td>
                    <td align="left">From</td>
                    <td>:</td>
                    <td><input type="text" name="from_date" id="from_date"  class="textboxsmall1" onBlur="checkDate(this);" value="<?php if($fromdate1 ) print($fromdate1); else echo $curnt_date; ?>"  autofocus="autofocus" maxlength="10" onKeyPress=" return numeric(event);" onPaste="return false">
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
                    <td ><input type="text" name="to_date" id="to_date"  class="textboxsmall1" onBlur="checkDate(this);" value="<?php if($todate1 ) print($todate1); else echo $curnt_date; ?>"  autofocus="autofocus" maxlength="10" onPaste="return false" onKeyPress="return numeric(event);">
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
			<td>
            <img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer " onClick="go_pdf();">&nbsp;
            <img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel();">&nbsp;&nbsp;</div>
	
</td></tr>
<tr><td></td></tr>
		</table>
        <table width="93%" align="center">
		<tr>
		<td >
		<table id="collection_grid" class="display compact"  cellspacing="0" width="100%" >
	    <thead>
	    <tr >
		<th width="11%" align="left">Counter</th>
		<th width="11%" align="left">Date</th>
		<th width="12%" align="left">Shift1</th>
		<th width="12%" align="left">Shift2</th>
		<th width="12%" align="left">Shift3</th>
		<th width="12%" align="left">Shift4</th>
		<th width="10%" align="left">Total</th>
	   </tr>
	    </thead>
	   <tfoot>
	    <tr >
		<th align="left">Counter</th>
        <th align="left">Date</th>
		<th align="left">Shift1</th>
		<th align="left">Shift2</th>
		<th align="left">Shift3</th>
		<th align="left">Shift4</th>
		<th align="left">Total</th>
	</tr>
	</tfoot>
	</table>
		
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#collection_grid').DataTable({
					 "order": [5, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 6 }],
					"sAjaxSource": "collection_grid.php"
				});
				
		  		$('#collection_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#collection_grid tbody,tfoot').css(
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
	//if(isset($_POST['butn_show']))
	//{
	   $colqry="select  cdate  from  accounts.daily_collection_d where collection_index is not null";
	   $col_ex="select * from accounts.daily_collection_d where collection_index is not null";
	   $colqrycond="where collection_index is not null";
	   $maintitle="Collection Report ";
		   if($c_counter)
		   { 
	           $colqry.=" and counter_index=$c_counter";
			   $col_ex.=" and counter_index=$c_counter";
			   $colqrycond.=" and counter_index=$c_counter";
		       $cname=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$c_counter");
			   //$maintitle.="of ".$cname." And ";
	       }
		  /* else
		   $maintitle.="of All Counters And ";*/
		  /* if($shift_time)
	       { 
		     /* if($shift_time==1)
		      {
   	             $colqry.=" and shift1='$shift_time'";
			     $colqrycond.=" and shift1='$shift_time'";
	          }
			  if($shift_time==2)
		      {
   	             $colqry.=" and shift2='$shift_time'";
			     $colqrycond.=" and shift2='$shift_time'";
	          }
			  if($shift_time==3)
		      {
   	             $colqry.=" and shift1='$shift_time'";
			     $colqrycond.=" and shift1='$shift_time'";
	          }*/
			  
		   //}
		   if($fromdate && $todate)
		   { 
	           $colqry.=" and cdate>='$fromdate' and cdate<='$todate'";
			   $col_ex.=" and cdate>='$fromdate' and cdate<='$todate'";
			   $colqrycond.=" and cdate>='$fromdate' and cdate<='$todate'";
			   $maintitle.="From: ".getdisplaydate($fromdate)." To: ".getdisplaydate($todate);
	       }
		  
		  // $colqry.="order by collection_index asc";
	  	  $_SESSION['col_cond'] = $colqrycond;
		  $_SESSION['col_qry'] = $colqry;
		  $_SESSION['title']=$maintitle;
	      $_SESSION['counter']=$c_counter;
		//  $_SESSION['coll_ex']=$col_ex;
		  //echo  $_SESSION['counter'];
}		
	?>
	</form>
</body>
</html>
