<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");
include("../js/snccjsfns.js");
$conn= dbconnect();
$today =  date('d/m/Y');
$frm_date_dflt=date("d/m/Y", strtotime("-1 month"));
$rad_sel=isset($_POST['rad_wise']) && trim($_POST['rad_wise'] )? $_POST['rad_wise'] :1; 

$frm_date  = isset($_POST["frm_date"]) && $_POST["frm_date"] ? test_input($_POST["frm_date"]) : '';

$to_date  = isset($_POST["to_date"]) && $_POST["to_date"] ? test_input($_POST["to_date"]) : '' ;

$product_index = isset($_POST["cmb_prdct"]) && $_POST["cmb_prdct"] ? $_POST["cmb_prdct"] : 0 ;
$counter_sel=isset($_POST['sel_counter']) && trim($_POST['sel_counter'] )? $_POST['sel_counter'] :'';
$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
if($counter_indx)
	$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_indx");
?>

<!doctype html>
<html >
	<head>
		<title>MCPMS</title>
		<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
		<link type="text/css"  rel="stylesheet" href="../css/mcpmsstyle.css">
		
		<link type="text/css"  rel="stylesheet" href="../js/jscalendar/calendar-win2k-cold-2.css">
		<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
		<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
		<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
		<script type="text/javascript">
		function go_pdf()
		{
					window.open ('counter_slow_fast_pdf.php');
		}
		function go_excel(id)
		{
					window.open ('counter_slow_fast_excel.php');
		}</script>
	</head>
	
	<body>
	<form action=""  method="post"  id="frm"  name ="frm">
		<?php MasterPageHeader("../");?>
		<br><br><br><br>
		<table  class="tb_main1m" width="90%" cellpadding="3" cellspacing="3" border="0" align="center">
		<tr class="headerrow">
		<td colspan="3">Slow/Fast Moving Register </td>
		</tr>
  <tr>
    <td width="2%">&nbsp;</td>
    <td width="96%" class="labels">	<fieldset class="fieldsetnew1"  style="width:auto " >
    <table width = "89%">
      <tr>
        <td colspan="2"><legend>Search </legend></td>
      </tr>
	  <tr>
			<td width="18%" align="left">&nbsp;</td>
			<td colspan="3">
			<input type="radio" name="rad_wise" id="cmpany" <?php if($rad_sel==1) { ?>checked <?php } ?> onClick="submit(this.frm);" value="1">Slow Moving		
			<input type="radio" name="rad_wise" id="supplier" <?php if($rad_sel==2) { ?>checked <?php } ?> onClick="submit(this.frm);" value="2">Fast Moving
			<input type="radio" name="rad_wise" id="supplier" <?php if($rad_sel==3) { ?>checked <?php } ?> onClick="submit(this.frm);" value="3">No Sale
			</td>
            <td></td>
			<td></td>
			<td width="10%"></td>
		</tr>
		<tr>
			<td width="18%" align="left"><strong>Counter Id </strong></td>
			<td width="19%" align="left"><select name="sel_counter" id="sel_counter" onChange="return ajaxpagemcpms('Load_shift');">
              <option value=0>select</option>
              <?php
			if($counter_indx)
			{
			?>
              <option value="<?php echo $counter_indx ?>" selected><?php echo $counter_id ?></option>
              <?php
			}
			else
			{
			?>
              <?php  LoadCombo($conn,"parameter.counter_m","counter_index","counter_id",$counter_sel,"where status='C' order by counter_id asc"); ?>
              <?php
			}
			?>
            </select></td>
			<td width="1%">:</td>
			<td width="15%">&nbsp;</td>
			<td width="8%"></td>
			<td width="39%"></td>
		</tr>
      <tr>
        <td class="fontlabel">From Date </td>
        <td> <input type="text" name="frm_date" id="frm_date" value="<?php if($frm_date ) print($frm_date); else echo $frm_date_dflt;?>" onBlur="checkDate(this);">
		  <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
                        <script type="text/javascript">
				Calendar.setup({
				inputField : "frm_date",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			    </script></td>
      </tr>
      <tr>
        <td width="29%" class="fontlabel">To Date </td>
        <td width="71%">          <input type="text" name="to_date" id="to_date" value="<?php  if($to_date ) print($to_date); else echo $today;?>" onBlur="checkDate(this);">
		 <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal2"/>
                        <script type="text/javascript">
				Calendar.setup({
				inputField : "to_date",
				ifFormat : "%d/%m/%Y",
				button : "cal2"
				}); 
			    </script></td>
      </tr>
     <tr>
        <td>&nbsp;</td>
        <td><input name="show_report" type="submit" class="button" id="show_report" value="Show">
		<input name="btn_clear" id="btn_clear"  type="reset" class="button" i value="Clear" onClick ="window.parent.location.href='slow_fast_reg.php';" ></td>
      </tr>
    </table>
    </fieldset></td>
    <td width="2%">&nbsp;</td>
  </tr>
</table>
</form>
<br><br>
<!--<div style="width:100% " align="right"><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
onClick="go_pdf();">&nbsp;
<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel();">&nbsp;&nbsp;</div>
<div  ><p><h1><?php echo $main_title;  ?> </h1></p></div>
<!--<table  border="1" cellpadding="1" width="100%" class ="search_result_tbl"  style="border-collapse:collapse" align="center">
  <tr  class ="search_result_tbl" >
  	  <th scope="col">SL.No.</th>
    <th scope="col">Product Name</th>
	 <th scope="col">Batch ID</th>
	<th scope="col">Selling Rate</th>
	 <th scope="col">Sales Quantity</th>
    </tr>-->
  <?php 
 if(isset($_POST['show_report']) )
{
if($rad_sel==1)
$main_title="Slow Moving Product Register between". $frm_date."and".$to_date;
else if($rad_sel==2)
$main_title="Fast Moving Product Register between". $frm_date."and".$to_date;
else
$main_title="No Sale Product Register between". $frm_date."and".$to_date;
?>
<div style="width:100% " align="right"><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
onClick="go_pdf();">&nbsp;
<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel();">&nbsp;&nbsp;</div>

<table  border="1" cellpadding="1" width="100%" class ="search_result_tbl"  style="border-collapse:collapse" align="center">
<div style="width:90%"align="center"><p><h2><?php echo $main_title;  ?> </h2></p></div>
<tr  class ="search_result_tbl" >
<th scope="col">SL.No.</th>
<th scope="col">Product Name</th>
 <!--<th scope="col">Batch ID</th>
<th scope="col">Selling Rate</th>-->
<th scope="col">Sales Quantity</th>
</tr>
	<?php
$_SESSION['frm_date'] = $frm_date;
$_SESSION['sel_counter'] = $counter_sel;
$_SESSION['to_date'] = $to_date;
$_SESSION['comp_index'] = $comp_index;
$_SESSION['sup_index'] = $sup_index; 
$_SESSION['prod_index'] = $product_index;
$_SESSION['show_type'] = $show_type;
$_SESSION['rad_sel'] = $rad_sel;

		if($frm_date && $to_date && $counter_sel)
		{
				$dbfrmdate = getdbdate($frm_date); 
				$dbtodate = getdbdate($to_date);
				//if($frm_date <= $to_date )
				//$ob_date = $frm_date;
				//else
				//$ob_date = $to_date;
				//$qry="select distinct(product_index),batch_id,mrp from counter.sales_d where DATE(created) >'$dbfrmdate' and DATE(created) < '$dbtodate'";
				if($rad_sel==1)
				/*$qry="select product_index,sum(quantity) as total from counter.sales_d where counter_index='$counter_sel' and DATE(created) >'$dbfrmdate' and 
					  DATE(created) < '$dbtodate' group by product_index order by  total asc";*/
					  $qry="select product_index,sum(quantity) as total from counter.sales_d where 
 counter_index='$counter_sel' and bill_index in
 (select bill_index from counter.sales_m where bill_date between '$dbfrmdate' and '$dbtodate' and cancel_flag!=3)
  group by product_index order by total asc";
					  
				else if($rad_sel==2)
				/*echo $qry="select product_index,sum(quantity) as total from counter.sales_d where counter_index='$counter_sel' and DATE(created) >'$dbfrmdate' and 
					  DATE(created) < '$dbtodate' group by product_index order by  total desc";*/
					    $qry="select product_index,sum(quantity) as total from counter.sales_d where 
 counter_index='$counter_sel' and bill_index in
 (select bill_index from counter.sales_m where bill_date between '$dbfrmdate' and '$dbtodate' and cancel_flag!=3)
  group by product_index order by total desc";
  
				else
				
					  $qry="SELECT product_index,stock_godown_m_index,sel_price as mrp,batch_id FROM godown.stock_godown_m WHERE product_index NOT IN 
(SELECT product_index FROM counter.sales_d where bill_index in
 (select bill_index from counter.sales_m where bill_date between '$dbfrmdate' and '$dbtodate' and cancel_flag!=3)) 
 and stock_godown_m_index in(select stock_godown_m_index from godown.stock_godown_d
where (counter_quantity-sales_quantity>0 and counter_index='$counter_sel')group by stock_godown_m_index)";
					  
				$rslt = pg_query($conn,$qry);
				while($rows=pg_fetch_object($rslt))
				{
				$product_index=$rows->product_index; 
				$desc=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
				//$batch_id=$rows->batch_id; 
				//$sr=$rows->mrp; 
				$sale_qty=$rows->total; 
				$sale_qty=$sale_qty;
				
				
	?>
	
		 <tr>
		  <td scope="col"><?php echo ++$sl;?></td>
			<td scope="col"><?php echo $desc;?></td>
			<!--<td scope="col"><?php echo $batch_id;?></td>
			<td scope="col"><?php echo $sr; ?></td>-->
			<td scope="col"><?php echo (int)$sale_qty; ?></td>
		</tr><?php 
		}
		if(pg_num_rows($rslt)==0)
		{
		?>
		 <tr>
		  <td scope="col" colspan="5" align="center"><?php echo "Nothing to display"?></td></tr>
		  <?php
		  }
		}
		}
		?>
</table>

	</body>

</html>