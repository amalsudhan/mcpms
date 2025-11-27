 	<?php
	if(!isset($_SESSION)) session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Accounts/mcpmsajaxaccounts.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Godown/mcpmscost.js");
	$conn= dbconnect();
	$curnt_date=date('d/m/Y');
	 $date1=isset($_POST['dated_from']) && trim($_POST['dated_from'] )? $_POST['dated_from'] :'';
	if($date1)
	{
		$db_from=getdbdate($date1);
		
	}
	 $date2=isset($_POST['dated_to']) && trim($_POST['dated_to'] )? $_POST['dated_to'] :'';
	 //$date2=isset($_POST['txt_hid_t']) && trim($_POST['txt_hid_t'] )? $_POST['txt_hid_t'] :'';
	if($date2)
		$db_to=getdbdate($date2);
	$selopt=isset($_POST['pdt_list']) && trim($_POST['pdt_list'] )? test_input($_POST['pdt_list']) :'1';
    $des1=isset($_POST['description']) && trim($_POST['description'] )? test_input($_POST['description']) :'';
	$des=strtoupper($des1);
    $desc_select=isset($_POST['desc_select']) && trim($_POST['desc_select'] )? test_input($_POST['desc_select']) :'';
	$title_cnd="Stock Report ";
	
	if($selopt)
	{
		if($selopt==1)
			$title_cnd.='Product Name ';
		else
		if($selopt==2)
			$title_cnd.='Manufacfurer ';
		else
		if($selopt==3)
			$title_cnd.='Batch ID ';
		
	}
	
	if($desc_select==1)
			$title_cnd=$title_cnd." Start With ".$des;
		else
		if($desc_select==2)
			$title_cnd=$title_cnd." Have Any Where ".$des;
	?>
<html >
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<link type="text/css"  rel="stylesheet" href="../css/mcpmsstyle.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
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
					window.open ('stockrpt_pdf.php');
		}
		function go_excel(id)
		{
					window.open ('stockrpt_excel.php');
		}</script>
        
        <script type="text/javascript">
		function fullvalid()
		{
	         if(document.getElementById("pdt_list").value==0)
			{
				alert("Please Select Any Option");
				document.getElementById("pdt_list").focus();
				return false;
			}    
			if(!document.getElementById("dated_from").value)
			{
				alert("Please Enter From Date");
				document.getElementById("dated_from").focus();
				return false;
			}
			if(!document.getElementById("dated_to").value)
			{
				alert("Please Enter To Date");
				document.getElementById("dated_to").focus();
				return false;
			}
		  /* else	if(!document.getElementById("description").value)
			{
				alert("Please Enter The Details");
				document.getElementById("description").focus();
				return false;
			} 
			*/
		}
        
        function clearsearch()
	    {
		  window.parent.location.href='stockdetailrpt.php';
	    }
        
        </script>
<style type="text/css"> 
@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
</style>
<style type="text/css"> 
@import url("../css/mcpmsstyle.css"); 
</style>
	</head>
	
	<body>
	<form action=""  method="post"  id="frm"  name ="frm">
		<?php MasterPageHeader("../");?>
		<br><br><br><br>
		<table width="108%" height="118" border="0" align="middile" cellpadding="3" cellspacing="3"  class="tb_main1m" margin="2%">
		<tr class="headerrow">
		<td colspan="3">Stock  Details
		</td>
		</tr>
        <tr>
		<td width="2%" height="275">&nbsp;</td>
		<td width="96%" class="labels">	<fieldset class="fieldsetnew1"  style="width:auto " >
		<table width="90%">
			<tr>
				<td height="16" colspan="2"><legend>Stock Details </legend></td>
	      </tr>
			    <tr>
				<td height="35" class="fontlabel">&nbsp;</td>
				<td width="22%" class="fontlabel"><div align="left">Product</div></td>
				<td width="2%">:</td>
				<td width="65%">
           </font></font> </label>
           <select name="pdt_list" id="pdt_list">
             <option value="0">SELECT</option>
             <option value="1"<?php if($selopt=='1') echo "selected";?>>Product Name</option>
             <option value="2"<?php if($selopt==2) echo "selected";?>>Manufacturer</option>
             <option value="3"<?php if($selopt==3) echo "selected";?>>Batch ID</option>
           <!-- <option value="4">Quantity</option>-->
           </select></td>
      </tr>
      <tr>
        <td width="11%" height="26" class="fontlabel">&nbsp;</td>
        <td width="22%" class="fontlabel"><div align="left">Keyword To Find </div></td>
        <td>:</td>
        <td><input type="text" name="description" id="description" value="<?php if($des1) echo $des1?>" maxlength="100">
          <select name="desc_select" id="desc_select">
			  <option value="1"<?php if($desc_select=='1')echo "selected";?> >Start With</option>
		    <option value="2"<?php if($desc_select=='2') echo "selected";?>>Anywhere</option></select></td>
      </tr>
	  
	  
	  <tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">From Date</td>
			<td>:</td>
			<td><input type="text" name="dated_from" id="dated_from" value="<?php if($dis_date_f) echo $dis_date_f; ?>" class="textboxsmall1"  maxlength="7" placeholder="dd/mm/yyyy" onBlur="checkDate(this);">
              <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
				
                <script type="text/javascript">
				Calendar.setup({
				inputField : "dated_from",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			  </script>  
            </td>
			<td width="10%"></td>
			<td width="25%"></td>
			
		</tr>
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">To Date</td>
			<td>:</td>
			<td><input type="text" name="dated_to" id="dated_to" value="<?php if($dis_date_t) echo $dis_date_t; ?>" class="textboxsmall1" maxlength="7" placeholder="dd/mm/yyyy" onBlur="checkDate(this);">
            <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal2"/>
				
                <script type="text/javascript">
				Calendar.setup({
				inputField : "dated_to",
				ifFormat : "%d/%m/%Y",
				button : "cal2"
				}); 
			  </script>
		    </td>
			<td width="10%"></td>
			<td width="25%"></td>
			
		</tr>
		
		
		
		
		
		
		
	  
	  
	  
	  
      <tr>
        <td height="52" class="fontlabel">&nbsp;</td>
        <td>&nbsp;</td>
        <td class="fontlabel">&nbsp; </td><td><span class="fontlabel">
          <input type="submit" name="butn_show" id="butn_show" value="Show" class="button" onClick="return fullvalid();">
          <input type="reset" name="butn_clear" id="butn_clear" value="Clear" class="button" onClick="return clearsearch();">
</span></td>
      </tr>
    </table>
    </fieldset>
    <td width="2%">&nbsp;</td>
  </tr>
</table>
    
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
			<td><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer " onClick="go_pdf();">&nbsp;
<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel();">&nbsp;&nbsp;</div>
</td>
    </tr>
		</table> 
        <table width="93%" align="center">
		<tr>
		<td>
  		<table id="stockdetailrptgrid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		
		<th width="18%" >Product Name</th>
		<!-- <th width="18%" >Type</th>
		<th width="18%" >Company Id</th> -->
		<th width="20%" >Batch ID</th>
		<th width="20%" >Manufacturer</th>
		<th width="20%" >Quantity </th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		
		<th width="18%" >Product Name</th>
		<!-- <th width="18%" >Type</th>
		<th width="18%" >Company Id</th> -->
		<th width="20%" >Batch ID</th>
		<th width="20%" >Manufacturer</th>
		<th width="20%" >Quantity </th>
	</tr>
	</tfoot>
	</table>

  
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#stockdetailrptgrid').DataTable({
					 "order": [ 3, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 3 }],
					"sAjaxSource": "stockdetailrptgrid.php"
				});
				
		  		$('#stockdetailrptgrid thead').css(
				{
					'cursor':'pointer',
					'font-size':'small'
				}
				);
				$('#stockdetailrptgrid tbody,tfoot').css(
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
	    $sql="select * from  counter.refund_stock where product_id  is not null and qty_in-qty_out>0";
		 $sqlcondn=" where product_id  is not null and qty_in-qty_out>0 ";
		
		 if($selopt==1)
		   {
				if($desc_select==1) 
				{
				  $sql.=" and  product_id in(select product_id from  parameter.product_m where description LIKE '".$des."%')";
				  $sqlcondn.="and  product_id in(select product_id from  parameter.product_m where description LIKE '".$des."%') and expiry_date between '$db_from' and '$db_to'";
				  
				 } 
				else if($desc_select==2) 
				{
				 $sql.=" and product_id in(select product_id from  parameter.product_m where description LIKE '%".$des."%')"; 
				 $sqlcondn.=" and product_id in(select product_id from  parameter.product_m where description LIKE '%".$des."%') and expiry_date between '$db_from' and '$db_to'"; 
				 }

		  } 
		  if($selopt==2)
		  {
		        if($desc_select==1) 
				{
				 $sql.=" and product_id in(select product_id from parameter.product_m where comp_id in(select comp_id from  parameter.company_m where company_name LIKE '".$des."%'))";
				 $sqlcondn.=" and product_id in(select product_id from parameter.product_m where comp_id in(select comp_id from  parameter.company_m where company_name LIKE '".$des."%') and expiry_date between '$db_from' and '$db_to') ";
                }
            else if($desc_select==2) 
			{
			 $sql.=" and product_id in(select product_id from parameter.product_m where comp_id in(select comp_id from  parameter.company_m where company_name LIKE '%".$des."%'))"; 
		 	 $sqlcondn.=" and product_id in(select product_id from parameter.product_m where comp_id in(select comp_id from  parameter.company_m where company_name LIKE '%".$des."%') and expiry_date between '$db_from' and '$db_to')"; 
            }
			}
		  if($selopt==3)
		  {
		        if($desc_select==1)
				{
				  $sql.=" and batch_id LIKE '".$des."%' and expiry_date between '$db_from' and '$db_to'";
				  $sqlcondn.=" and batch_id LIKE '".$des."%' and expiry_date between '$db_from' and '$db_to'";
				  }
				else if($desc_select==2)  
				{
				$sql.=" and batch_id LIKE '%".$des."%'"; 
				$sqlcondn.=" and batch_id LIKE '%".$des."%'";
				}
		  }
		   $sql.=" and expiry_date between '$db_from' and '$db_to' order by product_index";
		 //   $sqlcondn.=" order by refund_stock_index";
		  /* if($selopt==4)
		  {
		        if($desc_select==1)  $sql.="select * from  counter.refund_stock where qty_in LIKE '".$des."%'";
				else if($desc_select==2)  $sql.="select * from  counter.refund_stock where qty_in LIKE '%".$des."%'"; 
		  } 
		 */
		// print( $sql);
		 // print("sql.....................".$sqlcondn);
		//  $_SESSION['sal_qry'] = $sql;
		  $rslt=pg_query($conn,$sql);
		  $slno=1;
      if(pg_num_rows($rslt))
      {
		while($rslt_row = pg_fetch_object($rslt))
		{
				/*$product_index = $rslt_row -> product_index;
				$batchid = $rslt_row -> batch_id;
				$comp_index =getAfield($conn,"comp_index","parameter.product_m","where product_index='$product_index'");
				$manufacturer =getAfield($conn,"company_name","parameter.company_m","where comp_index='$comp_index'");
			    $description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
				$qtyin=$rslt_row ->qty_in;
				$qtyout=$rslt_row ->qty_in;*/
				
	   }	
     } 
	
				$_SESSION['sal_qry'] = $sqlcondn;
				$sqlcondn;
				$sql;
				//print("". $sql.$_SESSION['sal_qry']);
				$_SESSION['sal_pdf'] = $sql;
				$_SESSION['title']=$title_cnd;
				
  }
  
?>
</form>
</body>

</html>

