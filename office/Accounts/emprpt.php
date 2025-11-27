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

?>
	<html >
	<body>	
	<head>
	<title>MCPMS</title>
    <link rel="stylesheet" href="../css/jquery.css">
    <link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
	<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
	<link type="text/css"  rel="stylesheet" href="../css/mcpmsstyle.css">
	<link type="text/css"  rel="stylesheet" href="../js/jscalendar/calendar-win2k-cold-2.css">
	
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
					window.open ('emprpt_pdf.php');
					//document.frm.submit();
		}
		function go_excel(id)
		{
		
			if(document.getElementById("empname").checked==true)
			{
			var empname=document.getElementById("empname").value; 
			}
			else
			empname=0;
			 if(document.getElementById("desig").checked==true)
			{
			var desig=document.getElementById("desig").value; 
			}
			else
			desig=0;
			 if(document.getElementById("addr").checked==true)
			{
			var addr=document.getElementById("addr").value; 
			}
			else
			addr=0;
			 if(document.getElementById("phone").checked==true)
			{
			var phone=document.getElementById("phone").value; 
			}
			else
			phone=0;
			if(document.getElementById("blood").checked==true)
			{
			var blood=document.getElementById("blood").value; 
			}
			else
			blood=0;
			if(document.getElementById("dojdt").checked==true)
			{
			var dojdt=document.getElementById("dojdt").value; 
			}
			else
			dojdt=0; 
			if(document.getElementById("dobdt").checked==true)
			{
			var dobdt=document.getElementById("dobdt").value; 
			}
			else
			dobdt=0;
			 if(document.getElementById("basic").checked==true)
			{
			var basic=document.getElementById("basic").value; 
			}
			else
			basic=0;
			 if(document.getElementById("dor").checked==true)
			{
			var dor=document.getElementById("dor").value; 
			}
			else
			dor=0;
			 if(document.getElementById("aadhar").checked==true)
			{
			var aadhar=document.getElementById("aadhar").value; 
			}
			else
			aadhar=0;
			window.open ('emprpt_excel.php?empname='+empname+'&desig='+desig+'&addr='+addr+'&blood='+blood+'&phone='+phone+'&dob='+dobdt+'&basic='+basic+'&doj='+dojdt+'&dor='+dor+'&aadhar='+aadhar);
			//window.open ('emprpt_excel.php?counter_type='+id);
		}
		</script>
        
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
			var basic_s=document.getElementById("basic_select").value;
			var dob_s=document.getElementById("dob_select").value;
			var doj_s=document.getElementById("doj_select").value;
			//alert(basic_s);
			if(!name && !address && design==0 && !basic && qualifi==0 && !date1s && !date2s)
			{
				alert("Please Select any one option");
				return false;
			}
			else if( basic_s==2 ||  dob_s==2 ||  doj_s==2)
			{
			   var dob1=document.getElementById("txtdt2").value;
			   var doj1=document.getElementById("joinDt2").value;
			   var basic1=document.getElementById("basic2").value;
			  // alert(basic1);
			   if(basic_s==2 && !basic1)
			   {
                   alert("Please enter basic");
				   document.getElementById("basic2").focus();
			       return false;
			   }   
			    if(dob_s==2 && !dob1)
			   {
                   alert("Please enter Date");
				   document.getElementById("txtdt2").focus();
			       return false;
			   }   
			   if(doj_s==2 && !doj1)
			   {
                   alert("Please enter Date");
				   document.getElementById("joinDt2").focus();
			       return false;
			   }   
			 }	   
			 else return true;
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
		  window.parent.location.href='emprpt.php';
	    }
        
        </script>
	<form action=""  method="post"  id="frm"  name ="frm">

		<?php MasterPageHeader("../");?>
		<?php
    $dob1=isset($_POST['dob']) && trim($_POST['dob'] )? test_input($_POST['dob']) :'';
	$name1=isset($_POST['emp_name']) && trim($_POST['emp_name'] )? test_input($_POST['emp_name']) :'';
	$name=strtoupper($name1);
	$address1=isset($_POST['emp_add']) && trim($_POST['emp_add'] )? test_input($_POST['emp_add']) :'';
	$address=strtoupper($address1);
	$basicpay=isset($_POST['emp_basic']) && trim($_POST['emp_basic'] )? test_input($_POST['emp_basic']) :'';
	$design=isset($_POST['desig_select']) && trim($_POST['desig_select'] )? test_input($_POST['desig_select']) :'';
	$doj1=isset($_POST['doj']) && trim($_POST['doj'] )? test_input($_POST['doj']) :'';
	$qualif=isset($_POST['quali']) && trim($_POST['quali'] )? test_input($_POST['quali']) :'';
    $empselect=isset($_POST['emp_select']) && trim($_POST['emp_select'] )? test_input($_POST['emp_select']) :'';
    $addselect=isset($_POST['add_select']) && trim($_POST['add_select'] )? test_input($_POST['add_select']) :'';
    $basicselect=isset($_POST['basic_select']) && trim($_POST['basic_select'] )? test_input($_POST['basic_select']) :'';
    $dobsel=isset($_POST['dob_select']) && trim($_POST['dob_select'] )? test_input($_POST['dob_select']) :'';
	if(!$dobsel) $dobsel=3;
    $dojsel=isset($_POST['doj_select']) && trim($_POST['doj_select'] )? test_input($_POST['doj_select']) :'';
	if($dob1)$dob=getdbdate($dob1);else $dob="";
	if($doj1)$doj=getdbdate($doj1);else $doj="";
	$basic2=isset($_POST['basic2']) && trim($_POST['basic2'] )? $_POST['basic2'] :'';
    $dob21=isset($_POST['txtdt2']) && trim($_POST['txtdt2'] )? $_POST['txtdt2'] :'';
    $doj21=isset($_POST['joinDt2']) && trim($_POST['joinDt2'] )? $_POST['joinDt2'] :'';
	if($dob21)$dob2=getdbdate($dob21);else $dob2=$curnt_date;
	if($doj21)$doj2=getdbdate($doj21);else $doj2=$curnt_date;
/*	$title="Employee Report ";
	if($name)
	{
	    if($empselect==1)
		$title .="Name Start With " .$name;
		else
		if($empselect==2)
			$title.="Name Have Any Where ".$name;
	}
	if($address)
	{
	    if($addselect==1)
		$title .="Address Start With ".$address;
		else
		if($addselect==2)
			$title.="Address Have Any Where ".$address;
	}
	if($design)
	{
		$title.=" Designation is".$design;
	}
	if($basicpay)
	{
		if($basicselect==1)
			$title.="Salary Above ".$basicpay;
		else
		if($basicselect==2)
			$title.="Salary Between ".$basicpay." And ".$basic2;
		else
		if($basicselect==3)
			$title.="Salary Below ".$basicpay;
    }			
	if($dob)
	{
		if($dobsel==1)
			$title.="Date of Birth After ".getdisplaydate($dob);
		else
		if($dobsel==2)
			$title.="Date of Birth Between ".getdisplaydate($dob)." And ".getdisplaydate($dob2);
		else
		if($dobsel==3)
			$title.="Date of Birth Before ".getdisplaydate($dob);
    }			
	if($doj)
	{
		if($dojsel==1)
			$title.=" And Date of Join After ".getdisplaydate($doj);
		else
		if($dojsel==2)
			$title.=" And Date of Join Between ".getdisplaydate($doj)." And ".getdisplaydate($doj2);
		else
		if($dojsel==3)
			$title.=" And Date of Join Before ".getdisplaydate($doj);
    }	
	if($qualif)
	{
		$title.=" Qualification is".$qualif;
	}
*/	//}
	
	/*if($dob)   $_SESSION['sdob']=$dob;
	if($name)   $_SESSION['sname']=$name;
	if($address)   $_SESSION['saddress']=$address;
	if($basicpay)   $_SESSION['sbasicpay']=$basicpay;
	if($design)   $_SESSION['sdesign']=$design;
	if($doj)   $_SESSION['sdoj']=$doj;
	if($qualif)   $_SESSION['squalif']=$qualif;
	if($empselect)   $_SESSION['sempselect']=$empselect;
	if($addselect)   $_SESSION['saddselect']=$addselect;
	if($basicselect)   $_SESSION['sbasicselect']=$basicselect;
	if($dobsel)   $_SESSION['sdobsel']=$dobsel;
	if($dojsel)   $_SESSION['sdojsel']=$dojsel;
	if($basic2)   $_SESSION['sbasic2']=$basic2;
	if($dob2)   $_SESSION['sdob2']=$dob2;
	if($doj2)   $_SESSION['sdoj2']=$doj2;*/
	?>
	  <table  class="tb_main1m" width="150%" cellpadding="3" cellspacing="3" border="0" align="middile" margin="2%">
		<tr class="headerrow">
		<td colspan="3">Employee Details
		</td>
		</tr>
  <tr>
    <td width="2%" height="275">&nbsp;</td>
    <td width="96%" class="labels">	<fieldset class="fieldsetnew1"  style="width:auto " >
    <table width="89%" border="0" align="center">
      <tr>
        <td height="16" colspan="2"><legend>Employee Details Report </legend></td>
      </tr>
      <tr>
        <td height="45" class="fontlabel">Name</td>
        <td>:
          <input type="text" name="emp_name" id="emp_name" size="10" value=" <?Php if($name1) print($name1); ?>" maxlength="50">
          <select name="emp_select" id="emp_select">
            <option value="1" <?php if($empselect=='1') print("selected"); ?>>Start With</option>
            <option value="2" <?php if($empselect=='2') print("selected"); ?>>Anywhere</option>
          </select></td>
        <td width="16%" class="fontlabel">Date of Birth</td>
        <td width="38%">:
          <input type="text" name="dob" id="dob" size="10" value="<?php if($dob1) echo($dob1);  else echo $curnt_date; ?>" onBlur="checkDate(this);"  onpaste="return false"  maxlength="10">
          <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
          <select name="dob_select" id="dob_select" onChange="loaddt2(this.value)">
            <option value="3" <?php if($dobsel=='3') print("selected"); ?>>Before</option>
            <option value="2" <?php if($dobsel=='2') print("selected"); ?>>Between</option>
            <option value="1" <?php if($dobsel=='1') print("selected"); ?>>After</option>
          </select>
			<script type="text/javascript">
				Calendar.setup({
				inputField : "dob",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			</script>
              <label id="dtdate2" <?php if($dobsel!=2) { ?> style="display:none"<?php } ?>>
              <input name="txtdt2" type="text" id="txtdt2" style="border-style:groove; border-width:thin;;border-color:#CCCCCC;" size="10" maxlength="10" onBlur="checkDate(this);"  onpaste="return false"  value="<?Php if($dob21) print($dob21); ?>"> <font color="#663300"><font color="#000000">
              <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal14"/>
			<script type="text/javascript">
				Calendar.setup({
				inputField : "txtdt2",
				ifFormat : "%d/%m/%Y",
				button : "cal14"
				}); 
			</script></font></font> </label><div align="left"></div>  </td>
      </tr>
      <tr>
        <td height="26" class="fontlabel">Address</td>
        <td>:
          <input type="text" name="emp_add" id="emp_add" size="10" value=" <?Php if($address1) print($address1); ?>" maxlength="100">
          <select name="add_select" id="add_select">
            <option value="1" <?php if($addselect=='1') print("selected"); ?>>Start With</option>
            <option value="2" <?php if($addselect=='2') print("selected"); ?>>Anywhere</option>
              </select></td>
        <td class="fontlabel">Qualification</td>
        <td>:
          <select name="quali"  class="combo_small"  id="quali">
          <option value=0>--select--</option>
          <?php LoadCombo($conn,"security.qualification" ,"qualif_id" ,"qualif_name",$qualif,"order by  qualif_name  asc ");?>
        </select></td>
      </tr>
      <tr>
        <td width="15%" height="39" class="fontlabel">Designation</td>
        <td width="31%">:
          <select name="desig_select" class="combo_small" id="desig_select" >
          <option value=0>--select--</option>
          <?php LoadCombo($conn,"security.designation" ,"desigid" ,"designation",$design,"order by designation  asc"); ?>
        </select></td>
        <td class="fontlabel">Date of Joining</td>
        <td>:
          <input type="text" name="doj" id="doj" value="<?php if($doj1) echo($doj1);  else echo $curnt_date; ?>"onBlur="checkDate(this);"  onpaste="return false" maxlength="10" size="10">
          <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal12"/>
			<script type="text/javascript">
				Calendar.setup({
				inputField : "doj",
				ifFormat : "%d/%m/%Y",
				button : "cal12"
				}); 
			</script>
            <select name="doj_select" id="doj_select" onChange="loaddt1(this.value)">
              <option value="3">Before</option>
              <option value="2"  <?php if($dojsel=='2') print("selected"); ?>>Between</option>
              <option value="1">After</option>
            </select>
            <label id="dtdate1" <?php if($dojsel!=2) { ?> style="display:none"<?php } ?>>
           <input name="joinDt2" id="joinDt2"type="text" size="10" class="datetextbox_look"  onChange="return checkDate(document.frm.joinDt2)" onBlur="checkDate(this);"  onpaste="return false" onKeyPress="return numeric(event);" maxlength="10" value="<?Php if($doj21) print($doj21); ?>">
	       <font color="#663300"><font color="#000000"><img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal13"/>
			<script type="text/javascript">
				Calendar.setup({
				inputField : "joinDt2",
				ifFormat : "%d/%m/%Y",
				button : "cal13"
				}); 
			</script>
           </font></font> </label>
           <div align="left"></div></td>
      </tr>
      <tr>
        <td height="26" class="fontlabel">Basic</td>
        <td>:
          <input type="text" name="emp_basic" id="emp_basic" size="10" onpaste="return false" onKeyPress="return numeric(event);" value=" <?Php if($basicpay) print($basicpay); ?>">
          <select name="basic_select" id="basic_select" onChange="loaddt3(this.value)">
            <option value="3" <?php if($basicselect=='3') print("selected"); ?>>Below</option>
            <option value="2"<?php if($basicselect=='2') print("selected"); ?>>Between</option>
            <option value="1" <?php if($basicselect=='1') print("selected"); ?>>Above</option>
              </select>
          <label id="dtdate3" <?php if($basicselect!=2) { ?> style="display:none"<?php } ?>>
          <input name="basic2" type="text" id="basic2" style="border-style:groove; border-width:thin;;border-color:#CCCCCC;" size="5" maxlength="3" value="<?Php if($basic2) print($basic2); ?>">  </label><div align="left"></div>          </td>
        <td class="fontlabel">&nbsp;</td>
        <td><p>&nbsp;</p>          </td>
      </tr>
      <tr>
        <td height="52" class="fontlabel">&nbsp;</td>
        <td colspan="2" align="center"><input type="submit" name="butn_show" id="butn_show" value="Show" class="button" >
          <input type="reset" name="butn_clear" id="butn_clear" value="Clear" class="button" onClick="return clearsearch();"></td>
        <td>&nbsp;</td>
      </tr>
    </table>
    </fieldset></td>
    <td width="2%">&nbsp;</td>
  </tr>
</table>
  
<br>

 <table>
		<?php
		if(isset($_POST['butn_show']))
		{
		?>
		<tr>
			<td width="72%"></td>
			<td width="19%"></td>
			<td>
<img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer " onClick="go_pdf();">&nbsp;
<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel();">&nbsp;&nbsp;</div>
</td></tr>
<table width="93%" align="center">
		<tr>
		<td>
		<table id="emprpt_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	<tr ><th width="18%" align="left"><input type="checkbox" checked="checked" value="1" name="empname" id="empname"/></th>
	  <th width="18%" align="left"><input type="checkbox" checked="checked" value="2" name="desig" id="desig"/></th>
	  <th width="18%" align="left"><input type="checkbox" checked="checked" value="3" name="addr" id="addr"/></th>
	   <th width="18%" align="left"><input type="checkbox" checked="checked" value="4" name="phone" id="phone"/></th>
	  <th width="18%" align="left"><input type="checkbox" checked="checked" value="5" name="blood" id="blood"/></th>
	  <th width="18%" align="left"><input type="checkbox" checked="checked" value="6" name="dobdt" id="dobdt"/></th>
	  <th width="18%" align="left"><input type="checkbox" checked="checked" value="7" name="dojdt" id="dojdt"/></th> 
	   <th width="18%" align="left"><input type="checkbox" checked="checked" value="8" name="basic" id="basic"/></th>
	 <th width="18%" align="left"><input type="checkbox" checked="checked" value="9" name="dor" id="dor"/></th>
	 <th width="18%" align="left"><input type="checkbox" checked="checked" value="10" name="aadhar" id="aadhar"/></th>
	  </tr>
	  	  <tr >
		
		<th width="18%" >Employee Name</th>
		<th width="18%" >Designation</th>
		<th width="18%" >Address</th> 
		<th width="18%" >Ph.No</th>
		<th width="18%" >Aadhar No</th>
		<th width="18%" >Blood Group</th>
		<th width="20%" >Date of Birth</th>
		<th width="18%" >Date of Joining</th> 
		<th width="18%" >Basic</th>
		<th width="18%" >Date of Retirement</th> 
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		
		<th width="18%" >Employee Name</th>
		<th width="18%" >Designation</th>
		<th width="18%" >Address</th> 
		<th width="18%" >Ph.No</th>
		<th width="18%" >Aadhar No</th>
		<th width="18%" >Blood Group</th>
		<th width="20%" >Date of Birth</th>
		<th width="18%" >Date of Joining</th> 
		<th width="18%" >Basic</th>
		<th width="18%" >Date of Retirement</th> 
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#emprpt_grid').DataTable({
					 "order": [ 6, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 9 }],
					"sAjaxSource": "emprpt_grid_new.php"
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
	/*if(isset($_POST['butn_show']))
	{*/
	   $empqry="select * from  parameter.employee_m where emp_index is not null";
	   $empqrycond="where emp_index is not null";
	   $maintitle="Details of Employees";
		  if($name)
		   { 
				if($empselect==1)
				{ 
				 $empqry.=" and emp_name LIKE '".$name."%' ";
				 $empqrycond.=" and emp_name LIKE '".$name."%' ";
				 //$maintitle.=" Name start with ".$name;
				}
				else if($empselect==2)
				{
				 $empqry.=" and emp_name LIKE '%".$name."%' ";
				 $empqrycond.=" and emp_name LIKE '%".$name."%' ";
				 // $maintitle.=" Name start with ".$name;
				}
			 }
		   
		   if($address)
		   { 
				if($addselect==1)
				{
					$empqry.=" and address LIKE '".$address."%' ";
					$empqrycond.=" and address LIKE '".$address."%' ";
				  //  $maintitle.=" Name start with ".$name;
				}	
				else if($addselect==2)
				{
				 $empqry.=" and address LIKE '%".$address."%' ";
				 $empqrycond.=" and address LIKE '%".$address."%' ";
			    }
			}
		   if($design)
		   { 
		        $desig=getAfield($conn,"designation","security.designation","where desigid='$design' ");
    			$empqry.=" and designation='$desig' ";
				$empqrycond.=" and designation='$desig' ";
		   }
		   if($basicpay)
		   { 
				if($basicselect==1) 
				    {
					$empqry.=" and basic>'$basicpay' ";
					$empqrycond.=" and basic>'$basicpay' ";
					}
				else if($basicselect==2)
				    {
					$empqry.=" and basic>='$basicpay' and basic<='$basic2' ";
					$empqrycond.=" and basic>='$basicpay' and basic<='$basic2' ";
					}
				else if($basicselect==3)
				    {
					$empqry.=" and basic<'$basicpay' ";
					$empqrycond.=" and basic<'$basicpay' ";
					}
		   }
		    if($dob)
		   { 
				if($dobsel==1) 
				{
				$empqry.=" and dob>'$dob' ";  
				$empqrycond.=" and dob>'$dob' ";  
				}
				else if($dobsel==2)
				{
				$empqry.=" and dob>='$dob' and dob<='$dob2' ";
				$empqrycond.=" and dob>='$dob' and dob<='$dob2' ";
				}
				else if($dobsel==3) 
				{
				$empqry.=" and dob<'$dob' ";
				
				$empqrycond.=" and dob<'$dob' ";
				}
		   }
		   if($qualif)
		   { 
		        $quali=getAfield($conn,"qualif_name","security.qualification","where qualif_id='$qualif' ");
    			$empqry.=" and qualification='$quali' ";
				$empqrycond.=" and qualification='$quali' ";
		   }
		   
		    if($doj)
		   { 
		   
		    if($dojsel==1)
			{
				$empqry.=" and djoin>'$doj' ";
				$empqrycond.=" and djoin>'$doj' ";
			}
			else if($dojsel==2)
			{
				$empqry.=" and djoin>='$doj' and djoin<='$doj2' ";
				$empqrycond.=" and djoin>='$doj' and djoin<='$doj2' ";
			}
			else if($dojsel==3)
			{
				$empqry.=" and djoin<'$doj' ";
				$empqrycond.=" and djoin<'$doj' ";
			}
		   }

            $empqry.="order by emp_index asc";
		//echo $empqry;
		 $_SESSION['empqryses'] = $empqrycond;
		// $_SESSION['title']=$title;
		 $_SESSION['empqry'] = $empqry;
								
	}			
?>
</form>
</body>
</html>