<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();
$reportQry=$_SESSION['che_qry'];
$main_title=$_SESSION['title'];
$fromdate  =$_SESSION['fdate'];
$todate=$_SESSION['tdate'];
$name =$_SESSION['name'];
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'cheque_excel'.".xls");

?>
<table border=1>

		
        <tr><td colspan="9" align="center"><h2><?php echo "PHARMACY MANAGEMENT SYSTEM"; ?></h2></td></tr>
        <tr><td colspan="9" align="center"><h3><?php echo $main_title; ?></h3></td></tr>
		<tr><td colspan="9"  height="40" align="Left"><B><?php echo "Distributor  : ".$name;?></B></td></tr>
        <tr>
        <th align="left">SL.No.</th>
		<th align="left">Issue Date</th>
        <th align="left">Cheque No</th>
        <th align="left">Invoice No</th>
        <th align="left">Invoice Date</th>
     	<th align="left">Deduction</th>
		<th align="left">Remarks</th>
		 <th align="left">Status</th>
        <th align="left">Cheque Amount</th> 
       
        </tr>
		<?php
		$che_qry=pg_query($conn,$reportQry);
		$sl=1;
		while($row=pg_fetch_object($che_qry))
		{
				$c_index=$row->supplier_index;
			    $iss_date=$row->issue_date;
			    $iss_date=getdisplaydate($iss_date);
			    $chqno=$row->chq_no;
				$amount=$row->amount;
				$total=$total+$amount;
				$status=$row->status;
				$refno_index=$row->refno_index;
				$sup_index=$row->supplier_index;
				$sq=pg_query($conn,"select invoiceno,deduction,remarks From accounts.cheque_d WHERE refno_index='$refno_index'");
				$invStr="";
				$invDt="";
				$rem="";
				$ded="";
				 while($row=pg_fetch_object($sq))
				 {
					$innum=$row->invoiceno;
					$deduction=$row->deduction;
					$remarks=$row->remarks;
					if($invStr) $invStr.="<br>".$innum;
					else $invStr=$innum;
					
					$in=$row->invoiceno;
					//$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id ='$name'");
					$qry=pg_query($conn,"select invoice_date from godown.purchase_invoice_m where invoiceno='$in'
					 and sup_index='$sup_index'");
					$re=pg_fetch_object($qry);
					$invoicedate=getdisplaydate($re->invoice_date);
					if($invDt) $invDt.="<br>".$invoicedate;
					else $invDt=$invoicedate;
					if($ded) $ded.="<br>".$deduction;
					else $ded=$deduction;
					if($rem) $rem.="<br>".$remarks;
					else $rem=$remarks;
				 }
		?>
        <tr>
        <td align="Left"><?php echo $sl;?></td>
        <td align="Left"><?php echo $iss_date;?></td>
        <td align="Left"><?php echo $chqno; ?></td>
        <td align="Left"><?php echo $invStr; ?></td>
        <td align="Left"><?php echo $invDt; ?></td>
		<td align="Left"><?php echo $ded; ?></td>
		<td align="Left"><?php echo $rem; ?></td>
		 <td align="Left"><?php echo $status;?></td>
        <td align="Right"><?php echo $amount;?></td>	
       
        </tr>
        <?php
		$sl++;
		$innum="";
		$invoicedate="";
		$deduction="";
		$remarks="";
	  }
		?>	 
		<tr><td colspan="8" align="center">Total Amount</td><td align="right"><?php echo $total; ?></td></td></tr>
	</table>