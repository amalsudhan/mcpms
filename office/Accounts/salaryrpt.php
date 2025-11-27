	<?php
	if(!isset($_SESSION)) session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("mcpmsajaxaccounts.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Godown/mcpmscost.js");
	$conn= dbconnect();
	$curnt_date=date('d/m/Y');
    $basicpay=isset($_POST['emp_basic']) && trim($_POST['emp_basic'] )? test_input($_POST['emp_basic']) :'';
	$basicselect=isset($_POST['basic_select']) && trim($_POST['basic_select'] )? $_POST['basic_select'] :'';
    $name=isset($_POST['empname']) && trim($_POST['empname'] )? test_input($_POST['empname']) :'';
	$basic2=isset($_POST['basic2']) && trim($_POST['basic2'] )? $_POST['basic2'] :'';
	$dop1=isset($_POST['pdate']) && trim($_POST['pdate'] )? test_input($_POST['pdate']) :'';
	if($dop1)$dop=getdbdate($dop1);else $dop="";
    $dop21=isset($_POST['joinDt2']) && trim($_POST['joinDt2'] )? $_POST['joinDt2'] :'';
	if($dop21) $dop2=getdbdate($dop21); else $dop2="";
	$dopsel=isset($_POST['pay_select']) && trim($_POST['pay_select'] )? test_input($_POST['pay_select']) :'';
	if(!$dopsel) $dopsel=3;
	//echo $name;
	$title_cnd="Salary Report";
	if($name)
	{
		//$cuntr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_sel");
		$title_cnd.=" Of ".$name;
	}
	if($basicpay)
	{
		if($basicselect==1)
			$title_cnd.="Salary Above ".$basicpay;
		else
		if($basicselect==2)
			$title_cnd.="Salary Between ".$basicpay." And ".$basic2;
		else
		if($basicselect==3)
			$title_cnd.="Salary Below ".$basicpay;
		
		/*if($search_type==1)
			$title_cnd=$title_cnd." Start With ".$search_value;
		else
		if($search_type==2)
			$title_cnd=$title_cnd." Have Any Where ".$search_value;
			*/
		
	}
	
	if($dop)
	{
	   if($dopsel==1)
			$title_cnd.=" ,Date After ".getdisplaydate($dop);
		else
		if($dopsel==2)
			$title_cnd.=" ,Date Between ".getdisplaydate($dop)." And ".getdisplaydate($dop2);
		else
		if($dopsel==3)
			$title_cnd.=" ,Date Before ".getdisplaydate($dop);
	}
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
		window.open ('salaryrpt_pdf.php');
		}
		function go_excel(id)
		{
					window.open ('salaryrpt_excel.php');
		}</script>
		<script>
	$(function() {
	$( "#empname" ).autocomplete({
		source: 'search_name.php',
		minLength: 1
		});
		
	});
	
</script>
        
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
function loaddt1(val)
{

	if(val==1)
	{
		document.getElementById("dtdate1").style.display="none";
	}
	else if(val==2)
	{
	   
		document.getElementById("dtdate1").style.display="block"; 
		
	}
	else if(val==3)
	{
		document.getElementById("dtdate1").style.display="none";
	}
}

function loaddt2(val)
{

	if(val==1)
	{
		document.getElementById("dtdate2").style.display="none";
	}
	else if(val==2)
	{
		document.getElementById("dtdate2").style.display="block";
	}
	else if(val==3)
	{
		document.getElementById("dtdate2").style.display="none";
	}
}

function loaddt3(val)
{

	if(val==1)
	{
		document.getElementById("dtdate3").style.display="none";
	}
	else if(val==2)
	{
		document.getElementById("dtdate3").style.display="block";
	}
	else if(val==3)
	{
		document.getElementById("dtdate3").style.display="none";
	}
}
        
        function clearsearch()
	    {
		
		  window.parent.location.href='salaryrpt.php';
	    }
        
        </script>
	</head>
	
	<body>
	<form action=""  method="post"  id="frm"  name ="frm">
		<?php MasterPageHeader("../");?>
		<br><br><br><br>
		<table  class="tb_main1m" width="108%" cellpadding="3" cellspacing="3" border="0" align="middile" margin="2%">
		<tr class="headerrow">
		<td colspan="3">Salary  Details
		</td>
		</tr>
        <tr>
		<td width="2%" height="275">&nbsp;</td>
		<td width="96%" class="labels">	<fieldset class="fieldsetnew1"  style="width:auto " >
		<table width="90%">
	<tr>
		<td height="16" colspan="2"><legend>Salary Details Report </legend></td>
		</tr>
		<tr>
		  <td height="35" class="fontlabel">&nbsp;</td>
		  <td class="fontlabel"><div align="left">Pay Date </div></td>
		  <td>:</td>
		  <td><input type="text" name="pdate" id="pdate" value="<?php if($dop1) print($dop1); else echo $curnt_date;?>" onBlur="checkDate(this);"  onpaste="return false" onKeyPress="return numeric(event);" maxlength="10" size="10">
		    <img src="../images/cal.gif" name="cal13" width="22" height="19" border="0" align="absmiddle" id="cal12"/>
		    <select name="pay_select" id="pay_select" onChange="loaddt1(this.value)">
              <option value="3"  <?php if($dopsel=='3') print("selected"); ?>>Before</option>
              <option value="2"  <?php if($dopsel=='2') print("selected"); ?>>Between</option>
              <option value="1" <?php if($dopsel=='1') print("selected"); ?>>After</option>
            </select>
			
			<script type="text/javascript">
		Calendar.setup({
		inputField : "pdate",
		ifFormat : "%d/%m/%Y",
		button : "cal12"
		}); 
	  </script></td>
	  <td align="left"><label id="dtdate1" <?php if($dopsel!=2) { ?> style="display:none"<?php } ?>>
		<input name="joinDt2" id="joinDt2"type="text" size="10" class="datetextbox_look"  value="<?php if($dop21) print($dop21); else echo $curnt_date;?>"onChange="return checkDate(document.frm.joinDt2)" onBlur="checkDate(this);"  onpaste="return false" onKeyPress="return numeric(event);" maxlength="10">
		<font color="#663300"><font color="#000000"><img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal13"/>
	<script type="text/javascript">
		Calendar.setup({
		inputField : "joinDt2",
		ifFormat : "%d/%m/%Y",
		button : "cal13"
		}); 
	</script>
		</font></font> </label></td>
		</div>
		  </tr>
		<tr>
		<td height="35" class="fontlabel">&nbsp;</td>
		<td width="216" class="fontlabel"><div align="left">Employee Name </div></td>
		<td width="11">:</td>
		<td width="590"> <input type="text" name="empname" id="empname" value=" <?php if($name) print($name);?>" maxlength="50" size="12"></td>
		</tr>
		<tr>
        <td width="88" height="26" class="fontlabel">&nbsp;</td>
        <td width="216" class="fontlabel"><div align="left">Basic</div></td>
        <td>:</td>
        <td>
		<input name="emp_basic" type="text" id="emp_basic" value="<?php if($basicpay) print($basicpay);?>" onKeyPress="return numeric(event);" size="7" maxlength="6" onpaste="return false">
		<select name="basic_select" id="basic_select"  onChange="loaddt3(this.value)">
		<option value="3" selected <?php if($basicselect=='3') print("selected"); ?>>Below</option>
		<option value="2"<?php if($basicselect=='2') print("selected"); ?>>Between</option>
		<option value="1" <?php if($basicselect=='1') print("selected"); ?>>Above</option>
		</select>
		<label id="dtdate3"<?php if($basicselect!=2){?> style="display:none"<?php } ?>>
		<input name="basic2" type="text" id="basic2" border-color:"#CCCCCC;"  value="<?php if($basic2) print($basic2);?>"onpaste="return false" onKeyPress="return numeric(event);"  size="7" maxlength="6" ></label></td>
        </tr>
        <tr>
        <td height="52" class="fontlabel">&nbsp;</td>
        <td>&nbsp;</td>
        <td class="fontlabel">&nbsp;</td><td><span class="fontlabel">
        <input type="submit" name="butn_show" id="butn_show" value="Show" class="button" onClick="return fullvalid();">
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

 <table>
        <?php
		if(isset($_POST['butn_show']))
		{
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
		<table id="salaryrpt_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		
		<th width="18%" >Employee Name</th>
		<th width="18%" >Basic</th> 
        <th width="18%" >PayDate</th>
		<th width="18%" >Salary</th> 		
		
        
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		
		<th width="18%" >Employee Name</th>
		<th width="20%" >Basic</th>
		<th width="18%" >PayDate</th>
		<th width="18%" >Salary</th> 		
        
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#salaryrpt_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 3 }],
					"sAjaxSource": "salaryrpt_grid.php"
				});
				
		  		$('#salaryrpt_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#salaryrpt_grid tbody,tfoot').css(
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
 /*if(isset($_REQUEST['butn_show']) )
    {*/
		   $salsql="select * from  accounts.salary_d where emp_index is not null";
		   $TotCon=" where emp_index is not null";
		  
		   if($basicpay)
		   { 
		   
				if($basicselect==1)
				{
					$salsql.=" and basic>'$basicpay' ";
					$TotCon.=" and basic>'$basicpay' ";
				}
				else if($basicselect==2)
				{
					$salsql.=" and basic>='$basicpay' and basic<='$basic2' ";
					$TotCon.=" and basic basic>='$basicpay' and basic<='$basic2' ";
				}
				else if($basicselect==3)
				{
					$salsql.=" and basic<'$basicpay' ";
					$TotCon.=" and basic<'$basicpay' ";
				}
		   }
		     if($name)
		   { 
		       $ind=getAfield($conn,"emp_index","parameter.employee_m","where emp_name='$name'" );
		       $salsql.=" and emp_index=$ind ";
		       $TotCon.=" and emp_index=$ind ";
		   }
		   if($dop)
		   { 
				if($dopsel==1)
				{
					$salsql.=" and paydate>'$dop' ";
					$TotCon.=" and paydate>'$dop' ";
				}
				else if($dopsel==2)
				{
					$salsql.=" and paydate>='$dop' and paydate<='$dop2' ";
					$TotCon.=" and paydate>='$dop' and paydate<='$dop2' ";
				}
				else if($dopsel==3)
				{
					$salsql.=" and paydate<'$dop' ";
					$TotCon.=" and paydate<'$dop' ";
				}
		   }
		   $salsql.="order by salary_index asc";
		 //print( $salsql);
		 $_SESSION['sal_qry'] = $TotCon;
		 $_SESSION['sal_sql'] = $salsql;
	      $_SESSION['title']=$title_cnd;
   }
 ?>

</body>
</form>
</html>

