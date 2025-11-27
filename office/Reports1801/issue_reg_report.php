<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Godown/mcpmscost.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId(); 
	$index=$_REQUEST['index'];
	$sup_id=$_REQUEST['sup_id'];
	$pdt_name=$_REQUEST['pdt_name'];
?>
<html>
<link rel="stylesheet" href="../css/jquery.css">
<meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
<head>
<style type="text/css">
.table4trial
{
	border-collapse:collapse;
	backGround-color:#FFFFFF;
	border-color:#000000;
	border-width:thin;
	outline-color:#000000;
	font-style:inherit;
}

</style>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	</head>
<body topmargin="0" rightmargin="0" leftmargin="0">
<form id="frm" name="frm" method="post" action="">
<table width="92%" align="center" border="0" cellpadding="0" cellspacing="0">
		<tr>
		<td colspan="4">
	<table width="100%" border="0" align="center"  cellpadding="0" cellspacing="0">
	<tr>
		<td height="29" colspan="5">&nbsp;</td>
	</tr>
	<tr>
		<td width="100%" align="center"><strong><font size="$px" face="Arial">ISSUE REGISTER REPORT</font></strong></td>
	    <td width="4%" align="left"></td>
	    <td width="12%" align="center">&nbsp;</td>
	</tr>
	</table>
	</td>
	</tr>
	<tr>
	<td height="97" colspan="4" valign="middle">
	<table width="101%" border="1" align="center" cellpadding="0" cellspacing="0" class="table4trial">
	<tr>
		<td colspan="6" align="center"></td>
	</tr>
	<tr>
		<td colspan="22" align="left"><font size="2"><b>Name of Product: <?php echo $pdt_name ?></b></font></td>
	</tr>
	
	<tr>
		<th width="5%" rowspan="2" ><font color="#000000" size="3">Date</font></th>
		<th width="6%" rowspan="2" ><font color="#000000" size="3">Invoice No </font></th>
		<th width="6%" rowspan="2"><font color="#000000" size="3">Invoice Date </font></th>
		<th width="6%" rowspan="2" ><font color="#000000" size="3">Invoice Amount </font></th>
		<th colspan="2"><font color="#000000" size="3">Refund </font></th>
		<th width="5%" rowspan="2"><font color="#000000" size="3">Batch No</font></th>
		<th width="6%" rowspan="2"><font color="#000000" size="3">Exp.Date </font></th>
		<th width="3%" rowspan="2"><font color="#000000" size="3">MRP </font></th>
		<th width="3%" rowspan="2"><font color="#000000" size="3">CR</font></th>
		<th width="4%" rowspan="2"><font color="#000000" size="3">SR</font></th>
		<?php
		//$count=getAfield($conn,"count(counter_name)","parameter.counter_m","where status='C'");
		//for($i=;$i<=$count,$i++)
		$SQRY="select counter_name,counter_index from parameter.counter_m where status='C'";
		$execSQRY = pg_query($conn,$SQRY);
		while($rows=pg_fetch_object($execSQRY))
		{
		$counter_name=$rows->counter_name;
		$tbl_counter_index=$rows->counter_index;
		?>		
		<th width="3%" rowspan="2"><font color="#000000" size="3"><?php echo $counter_name ?></font></th>
		<?php
		}
		?>
		<th width="3%" rowspan="2"><font color="#000000" size="3">&nbsp;&nbsp;&nbsp;&nbsp;</font></th>
		<th width="8%" rowspan="2"><font color="#000000" size="3">Exp/Slow moving return</font></th>
		<th width="5%" rowspan="2"><font color="#000000" size="3">Balance</font></th>
		<th width="6%" rowspan="2"><font color="#000000" size="3">Remarks</font></th>
	</tr>
	<tr>
	  <th width="5%" >Invoice</th>
	  <th width="5%" >Refund</th>
	</tr>
	<tr>
	</tr>
	<tr>
		<td colspan="22"></td>
	</tr>
	<?php
	if($index)
	{
	$QRY="select product_index,invoice_index,invoiceno,batch_id,expiry_date,mrp,cr,sr from godown.purchase_invoice_d where product_index='$index' order by invoice_index desc";
	$execQRY = pg_query($conn,$QRY);
	while($rows=pg_fetch_object($execQRY))
	{
	$product_index=$rows->product_index;
	$invoiceno=$rows->invoiceno;
	$invoice_index=$rows->invoice_index;
	$batch_id=$rows->batch_id;
	$expiry_date=getdisplaydate($rows->expiry_date);
	$mrp=$rows->mrp;
	$cr=$rows->cr;
	$sr=$rows->sr;
	$stock_m_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch_id' and sel_price='$sr' "); 
	$invoice_date=getdisplaydate(getAfield($conn,"invoice_date","godown.purchase_invoice_m","where invoiceno='$invoiceno'"));
	$invoiceAmt=getAfield($conn,"amount","godown.purchase_invoice_m","where invoiceno='$invoiceno'");
	if($stock_m_index)
	{
	$tot_quantity=getAfield($conn,"sum(tot_quantity)","godown.stock_godown_m","where product_index='$product_index'and stock_godown_m_index='$stock_m_index'"); 
	$balance=getAfield($conn,"quantity","godown.stock_godown_m","where product_index='$product_index' and stock_godown_m_index='$stock_m_index'");
	}
	
		print("<tr bgcolor='FFFFFF'>");
		print("<td align='left'><font size='2' color='$FFFFFF'></font></td>");
		print("<td align='right'><font size='2' color='$FFFFFF'>$invoiceno</font></td>");
		print("<td align='right'><font size='2' color='$FFFFFF'>$invoice_date</font></td>");
		print("<td align='right'><font size='2' color='$FFFFFF'>$invoiceAmt</font></td>");
		
		print("<td align='right'><font size='2' color='$FFFFFF'>&nbsp;&nbsp;</font></td>");
		print("<td align='right'><font size='2' color='$FFFFFF'>&nbsp;&nbsp;</font></td>");
		print("<td align='right'><font size='2' color='$FFFFFF'>$batch_id</font></td>");
		print("<td align='right'><font size='2' color='$FFFFFF'>$expiry_date</font></td>");
		print("<td align='right'><font size='2' color='$FFFFFF'>$mrp</font></td>");
		print("<td align='right'><font size='2' color='$FFFFFF'>$cr</font></td>");
		print("<td align='right'><font size='2' color='$FFFFFF'>$sr</font></td>");
		//print($stock_m_index);
		$SQRY="select counter_name,counter_index from parameter.counter_m where status='C'";
		$execSQRY = pg_query($conn,$SQRY);
		while($rows=pg_fetch_object($execSQRY))
		{
		$counter_name=$rows->counter_name; 
		$tbl_counter_index=$rows->counter_index;
		//$counter_index=getAfield($conn,"counter_index","godown.stock_godown_d","where stock_godown_m_index='$stock_m_index'"); 
		if($stock_m_index)
		$counter_quantity=getAfield($conn,"counter_quantity","godown.stock_godown_d","where stock_godown_m_index='$stock_m_index' and counter_index='$tbl_counter_index'");
		print("<td align='right'><font size='2' color='$FFFFFF'>$counter_quantity</font></td>");
		}
		print("<td align='right'><font size='2' color='$FFFFFF'></font></td>");
		print("<td align='right'><font size='2' color='$FFFFFF'></font></td>");
		print("<td align='right'><font size='2' color='$FFFFFF'>$balance</font></td>");
		print("<td align='right'><font size='2' color='$FFFFFF'></font></td>");
	print("</tr>");
	}
	}
	?>
	
	</table>
</td>
</tr>
</table>
