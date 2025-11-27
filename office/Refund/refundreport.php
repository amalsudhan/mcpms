	<?php
	if(!isset($_SESSION)) session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	$conn= dbconnect();
	$curnt_date=date('d/m/Y');
	$rad_sel=isset($_POST['rad_sel']) && trim($_POST['rad_sel'] )? test_input($_POST['rad_sel']) :1;
	if(isset($_REQUEST['btn_show']))
	{
	   if($rad_sel==1)
	   {
	       $contr=isset($_POST['counter']) && trim($_POST['counter'] )? test_input($_POST['counter']) :'';
		   $shift_sel=isset($_POST['shift']) && trim($_POST['shift'] )? test_input($_POST['shift']) :'';
		  // echo $contr;
	   }
	   if($rad_sel==2)
	   {
	       $contr=isset($_POST['counter']) && trim($_POST['counter'] )? test_input($_POST['counter']) :'';
	       $p_select=isset($_POST['pro_sel']) && trim($_POST['pro_sel'] )? test_input($_POST['pro_sel']) :'';
           $descpn=isset($_POST['desc']) && trim($_POST['desc'] )? test_input($_POST['desc']) :'';
		   $descpn=strtoupper($descpn);
	       $d_select=isset($_POST['desc_sel']) && trim($_POST['desc_sel'] )? test_input($_POST['desc_sel']) :'';
	   } // echo $rad_sel;
	       $f_date1=isset($_POST['fromdate']) && trim($_POST['fromdate'] )? test_input($_POST['fromdate']) :'';
	       if($f_date1)$f_date=getdbdate($f_date1);else $f_date="";
           $t_date1=isset($_POST['todate']) && trim($_POST['todate'] )?  test_input($_POST['todate']) :'';
	       if($t_date1) $t_date=getdbdate($t_date1); else $t_date="";
	 } 
	?>
<html >
        <link rel="stylesheet" href="../css/jquery.css">
        <link type="text/css" rel="stylesheet" href="../css/extstyle.css">
        <link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
		<link type="text/css"  rel="stylesheet" href="../css/mcpmsstyle.css">
        <link type="text/css"  rel="stylesheet" href="../js/jscalendar/calendar-win2k-cold-2.css">
<style type="text/css">
<!--
.style26 {color: #FFFFFF}
-->
</style><head>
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
					window.open ('refund_pdf.php');
		}
		function go_excel(id)
		{
					window.open ('refund_excel.php');
		}</script>
        
        <script type="text/javascript">
		function fullvalid()
		{ 
		   var rad=document.getElementById("rad_sel").value;
		    var des=document.getElementById("desc").value;
			var pro=document.getElementById("pro_sel").value;
			/*   if(rad==true)
			   {
                   alert("Please select any counter");
				   document.getElementById("counter").focus();
			       return false;
			   }   */
			   /*if(!des)
			   {
                   alert("Please enter any search value");
				   document.getElementById("desc").focus();
			       return false;
			   }   
			    if(radsel==2 && pro==0)
			   {
                   alert("Please select any product");
				   document.getElementById("pro_sel").focus();
			       return false;
			   }   */
		}
    function clearsearch()
	{
		  window.parent.location.href='refundreport.php';
	 }
     </script>
     <script>
	
	$(function() {

		$( "#desc" ).autocomplete({
		source: 'refund_name_auto.php',
		minLength: 1
		});
		
	});
	
	</script>

	</head>
	<body>
	<form action=""  method="post"  id="frm"  name ="frm">
		<?php MasterPageHeader("../");?>
		<br><br><br><br>
		<table  class="tb_main1m" width="108%" cellpadding="3" cellspacing="3" border="0" align="middile" margin="2%">
		<tr class="headerrow">
		<td colspan="3">Refund  Details		</td>
		</tr>
        <tr>
		<td width="2%" height="275">&nbsp;</td>
		<td width="96%" class="labels">	<fieldset class="fieldsetnew1"  style="width:auto " >
		<table width="77%" height="29">
			<tr>
				<td width="25%" height="16"><legend>Search </legend></td>
	      </tr>
    </table>
        <table width="664" height="174" border="0">
          <tr>
            <td height="48" colspan="5"  align="center"><input type="radio" name="rad_sel" id="rad_sel" <?php if($rad_sel==1){ ?>checked <?php } ?> value="1" onClick="submit(this.form);">
              Counter wise
              <input type="radio" name="rad_sel" id="rad_sel2" <?php if($rad_sel==2){ ?>checked <?php } ?> value="2" onClick="submit(this.form);">
              Product wise 
            <input type="radio" name="rad_sel" id="rad_sel3" <?php if($rad_sel==3){ ?>checked <?php } ?> value="3" onClick="submit(this.form);">
              Bill wise</td>
          </tr>
          <?php
		   if($rad_sel==1 || $rad_sel==3)
		   {
		  ?>
          <tr>
            <td height="26" width="222" >&nbsp;</td>
            <td width="71">Counter</td>
            <td colspan="3">:
              <select name="counter" id="counter">
                  <option value="0">--Select--</option>
                  <?php  LoadCombo($conn,"parameter.counter_m","counter_index","counter_id",$contr,"where status='C' order by counter_id asc"); ?>
              </select></td>
          </tr>
		   <tr>
            <td height="26" width="222" >&nbsp;</td>
            <td width="71">Shift</td>
            <td colspan="3">:
              <select name="shift" id="shift">
                  <option value="0">--Select--</option>
                  <?php   LoadCombo($conn,"parameter.shifttime","shift_id","shift_value",$shift_sel,"where status=1 order by shift_id asc"); ?>
              </select></td>
          </tr>
		  
          <?php
		  }
		   if($rad_sel==2)
		  {
		  ?>
		  <tr>
            <td height="26" width="222" >&nbsp;</td>
            <td width="71">Counter</td>
            <td colspan="3">:
              <select name="counter" id="counter">
                  <option value="0">--Select--</option>
                  <?php  LoadCombo($conn,"parameter.counter_m","counter_index","counter_id",$contr,"where status='C' order by counter_id asc"); ?>
              </select></td>
          </tr>
		  
  <td width="222" height="26">&nbsp;</td>
      <td width="71"><div>Product</div></td>
    <td colspan="3">:
      <select name="pro_sel" id="pro_sel">
    <!--    <option value="0">---select---</option>-->
        <option value="1"<?php if($p_select=='1') echo "selected";?>>product id</option>
        <option value="2"<?php if($p_select=='2') echo "selected";?>>Description</option>
        <option value="3"<?php if($p_select=='3') echo "selected";?>>company id</option>
        <option value="4"<?php if($p_select=='4') echo "selected";?>>Type</option>
        <option value="5"<?php if($p_select=='5') echo "selected";?>>chemical name</option>
      </select></td>
  </tr>
  <tr>
    <td height="26">&nbsp;</td>
    <td>Description</td>
    <td colspan="3">:
      <input type="text" name="desc" id="desc"  value="<?php if($descpn) echo $descpn;?>" maxlength="10" size="10">
      <select name="desc_sel" id="desc_sel">
        <option value="1">start with</option>
        <option value="2">Anywhere</option>
    <?php // LoadCombo($conn,"parameter.counter_m","counter_index","counter_id",$contr,"where status='C' order by counter_id asc"); ?>
            </select></td>
  </tr>
  <?php
		  }
		  ?>
  <tr>
    <td height="31" width="222">&nbsp;</td>
    <td width="71"><div>From</div></td>
    <td width="141">:
      <input type="text" name="fromdate" id="fromdate" value="<?php if($f_date1) echo $f_date1; else echo $curnt_date; ?>"  onBlur="checkDate(this);"  onpaste="return false" onKeyPress="return numeric(event);" maxlength="10" size="10">
        <img src="../images/cal.gif" alt="" width="20" height="21" border="0" align="absmiddle" id="cal1"/>
        <script type="text/javascript">
				Calendar.setup({
				inputField : "fromdate",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			  </script>
    <td width="20">To </td>
    <td width="188">:
      <input type="text" name="todate" id="todate" value="<?php if($t_date1) echo $t_date1; else echo $curnt_date; ?>" onBlur="checkDate(this);" onpaste="return false" onKeyPress="return numeric(event);" maxlength="10" size="10">
        <img src="../images/cal.gif" alt="" width="23" height="21" border="0" align="absmiddle" id="cal12"/></td>
    <script type="text/javascript">
				Calendar.setup({
				inputField : "todate",
				ifFormat : "%d/%m/%Y",
				button : "cal12"
				}); 
			  </script>
  </tr>
        </table>
        <table width="665" height="53" border="0">
          <tr>
            <td width="298" height="49">&nbsp;</td>
            <td width="108"><input type="submit" name="btn_show" id="btn_show" value="Show" class="button" onClick="return fullvalid();">
            <input type="submit" name="btn_clear" id="btn_clear" value="Clear" class="button" onClick="return clearsearch();"></td>
            <td width="245">&nbsp;</td>
          </tr>
        </table>
        <p>&nbsp;</p>
		</fieldset></td>
    <td width="2%">&nbsp;</td>
  </tr>
</table>
    </form>
<br>

 <table>
		<?php
		if(isset($_POST['btn_show']))
		{
		?>
		<tr>
			<td width="72%"></td>
			<td width="19%"></td>
			<td>
<img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "onClick="go_pdf();">&nbsp;
<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel();">&nbsp;</div>
</td></tr>
		</table>
<table width="100%" align="center">
		<tr>
		<td>
		<table id="refund_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th width="18%" >Product</th>
		<th width="12%" >Batch</th>
		<th width="15%" >Refund ID</th>
		<th width="15%" >Date</th>
        <th width="15%" >Bill No</th>
		<th width="10%" >Deduct %</th>
		<th width="15%" >Amount</th>
		
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
	  <th width="18%" >Product</th>
		<th width="12%" >Batch</th>
		<th width="15%" >Refund ID</th>
		<th width="15%" >Date</th>
        <th width="15%" >Bill No</th>
		<th width="10%" >Deduct %</th>
		<th width="15%" >Amount</th>
	</tr>

	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#refund_grid').DataTable({
					 "order": [ 4, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 4 }],
					"sAjaxSource": "refund_grid.php"
				});
				
		  		$('#refund_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#refund_grid tbody,tfoot').css(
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
/* if(isset($_REQUEST['btn_show']) )
 {*/
	
	       $sqlcond=" where ";
	
		  if($rad_sel==1)
		  {    
		     $sqlqry=" select counter_index from  counter.refund_m where ";
		     $title="Counter Wise Refund Report ";
		     if($contr&& $shift_sel)
			 {
			   $sqlqry.="counter_index='$contr' and shift='$shift_sel' and refund_date>='$f_date' and refund_date<='$t_date'";
			   $sqlcond.="counter_index='$contr' and shift='$shift_sel' and refund_date>='$f_date' and refund_date<='$t_date' ";
	           $cuntr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$contr");
			   $title.="For the Period From: ".getdisplaydate($f_date)." To: ".getdisplaydate($t_date);
			 }
			else if($contr&& !$shift_sel)
			 {
			   $sqlqry.="counter_index='$contr' and refund_date>='$f_date' and refund_date<='$t_date'";
			   $sqlcond.="counter_index='$contr' and refund_date>='$f_date' and refund_date<='$t_date' ";
	           $cuntr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$contr");
			   $title.="For the Period From: ".getdisplaydate($f_date)." To: ".getdisplaydate($t_date);
			 }
			 else
			 {
			   $sqlqry.=" refund_date>='$f_date' and refund_date<='$t_date'";
			   $sqlcond.=" refund_date>='$f_date' and refund_date<='$t_date' ";
			   $title.="For the Period From: ".getdisplaydate($f_date)." To: ".getdisplaydate($t_date);
			 }  
		  }
		  if($rad_sel==2)
		  {
		       $sqlqry="select refund_index,refund_id,refund_date,billno,deduct_percent,refund_amount,(select sum(qty_returned) as ret_qty from counter.refund_d where refund_index=m.refund_index)
  from counter.refund_m as m where ";
			   $title="Product Wise Report ";
			   if($contr)
			   {
				$sqlqry.=" counter_index='$contr' and "; 
			   }
				if($p_select==1)
				{
					  if($d_select==1)	
					  {
					     $sqlqry.=" refund_id IN(select refund_id from  counter.refund_d where  qty_returned>0 and product_index IN(select product_index from parameter.product_m where upper(product_id) LIKE '".$descpn."%'))"; 
					     $sqlcond.="refund_id IN(select refund_id from  counter.refund_d where qty_returned>0 and product_index IN(select product_index from parameter.product_m where upper(product_id) LIKE '".$descpn."%'))";
                         //$title.=" Product Id start with ".$descpn;
					  }			   
					  else if($d_select==2)	
					  {
					     $sqlqry.=" refund_id IN(select refund_id from  counter.refund_d where qty_returned>0 and product_index IN(select product_index from parameter.product_m where upper(product_id) LIKE '%".$descpn."%'))"; 	        
					     $sqlcond.=" refund_id IN(select refund_id from  counter.refund_d where qty_returned>0 and product_index IN(select product_index from parameter.product_m where upper(product_id) LIKE '%".$descpn."%'))"; 	        
					     // $title.=" Product Id Have Any where ".$descpn;
					  }	  
				}
				if($p_select==2)
				{
					  if($d_select==1)
					  {
					  	  $sqlqry.=" refund_id IN(select refund_id from  counter.refund_d where qty_returned>0 and product_index IN(select product_index from parameter.product_m where upper(description) LIKE '".$descpn."%'))"; 
						  $sqlcond.=" refund_id IN(select refund_id from  counter.refund_d where qty_returned>0 and product_index IN(select product_index from parameter.product_m where upper(description) LIKE '".$descpn."%'))"; 
                         //$title.=" Description start with ".$descpn;
					  } 	           
					  else if($d_select==2)	 
					  {
					      $sqlqry.="refund_id IN(select refund_id from  counter.refund_d where qty_returned>0 and product_index IN(select product_index from parameter.product_m where upper(description) LIKE '%".$descpn."%'))";
					      $sqlcond.=" refund_id IN(select refund_id from  counter.refund_d where qty_returned>0 and product_index IN(select product_index from parameter.product_m where upper(description) LIKE '%".$descpn."%'))";
					     // $title.=" Description Have Any where ".$descpn;
					  }	           
				}
			
				if($p_select==3)
				{
					  if($d_select==1)	
					  {
						  $sqlqry.=" refund_id IN(select refund_id from  counter.refund_d where qty_returned>0 and product_index IN(select product_index from parameter.product_m where comp_id LIKE '".$descpn."%'))"; 
						  $sqlcond.=" refund_id IN(select refund_id from  counter.refund_d where qty_returned>0 andproduct_index IN(select product_index from parameter.product_m where comp_id LIKE '".$descpn."%'))"; 
                         //$title.=" Company Id start with ".$descpn;
					  }             
					  else if($d_select==2)
					  {
						  $sqlqry.=" refund_id IN(select refund_id from  counter.refund_d where qty_returned>0 and product_index IN(select product_index from parameter.product_m where comp_id LIKE '%".$descpn."%'))"; 
						  $sqlcond.="refund_id IN(select refund_id from  counter.refund_d where qty_returned>0 and product_index IN(select product_index from parameter.product_m where comp_id LIKE '%".$descpn."%'))"; 	
					     // $title.=" Company Id Have Any where ".$descpn;
					  }	             
				}
		
				if($p_select==4)
				{
					  if($d_select==1)	
					  {
					      $sqlqry.=" refund_id IN(select refund_id from  counter.refund_d where qty_returned>0 and product_index IN(select product_index from parameter.product_m where upper(ptype) LIKE '".$descpn."%'))"; 	
						  $sqlcond.=" refund_id IN(select refund_id from  counter.refund_d where qty_returned>0 and product_index IN(select product_index from parameter.product_m where upper(ptype) LIKE '".$descpn."%'))"; 
                         //$title.=" Type start with ".$descpn;
					  }		  
					  else if($d_select==2)	
					  {
						  $sqlqry.=" refund_id IN(select refund_id from  counter.refund_d where qty_returned>0 and product_index IN(select product_index from parameter.product_m where upper(ptype) LIKE '%".$descpn."%'))";
					      $sqlcond.=" refund_id IN(select refund_id from  counter.refund_d where qty_returned>0 and product_index IN(select product_index from parameter.product_m where upper(ptype) LIKE '%".$descpn."%'))"; 	
					     // $title.=" Type Have Any where ".$descpn;
					  }		  
				}
				if($p_select==5)
				{
					  if($d_select==1)	
					  {
						$sqlqry.=" refund_id IN(select refund_id from  counter.refund_d where qty_returned>0 and product_index IN(select product_index from parameter.product_m where upper(chemical_name) LIKE '".$descpn."%'))"; 
						$sqlcond.="refund_id IN(select refund_id from  counter.refund_d where qty_returned>0 and product_index IN(select product_index from parameter.product_m where upper(chemical_name) LIKE '".$descpn."%'))"; 
                         //$title.=" Chemical Name start with ".$descpn;
					  }           
					  else if($d_select==2)	
					  {
					   $sqlqry.="refund_id IN(select refund_id from  counter.refund_d where qty_returned>0 and product_index IN(select product_index from parameter.product_m where upper(chemical_name) LIKE '%".$descpn."%'))"; 	
					   $sqlcond.=" refund_id IN(select refund_id from  counter.refund_d where qty_returned>0 and product_index IN(select product_index from parameter.product_m where upper(chemical_name) LIKE '%".$descpn."%'))"; 	
					     // $title.=" Chemical Name Have Any where ".$descpn;
				      }       
				}


	           $sqlqry.=" and refund_date>='$f_date' and refund_date<='$t_date'";
			   $sqlcond.=" and refund_date>='$f_date' and refund_date<='$t_date' ";
			   $title.="For the Period From: ".getdisplaydate($f_date)." To: ".getdisplaydate($t_date);

		}
  	      //$sqlqry.="order by refund_id asc";
	  	  $_SESSION['ref_cond'] = $sqlcond;
		  $_SESSION['ref_qry'] = $sqlqry;
		  $_SESSION['title']=$title;
		  $_SESSION['counter']=$contr;
		  $_SESSION['shift']=$shift_sel; 
		  $_SESSION['fdate']=$f_date;
		  $_SESSION['tdate']=$t_date;
		  $_SESSION['pselect']=$rad_sel; 
		 // echo "aaaa".$_SESSION['pselect'];
		 
}		
?>
</body>
</form>
</html>

