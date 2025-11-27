<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");
$conn=dbconnect();
$frm_date=$_REQUEST['frmdate'];
$to_date=$_REQUEST['todate'] ;
$comp_index=$_REQUEST['company'] ;
$frm_date=$_SESSION['frm_date'];
 $to_date=$_SESSION['to_date'];
$comp_index=$_SESSION['comp_index']; 
$sup_index=$_REQUEST['sup_index']; 
$qry=$_SESSION['qry_unsav_issu'];
if($frm_date)
	$db_from=getdbdate($frm_date);
if($to_date)
		$db_to=getdbdate($to_date);
$titleee=$_SESSION['title_issue'];
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'expiry_excel'.".xls");
  $comp=getAfield($conn,"comp_id","parameter.company_m","where comp_index='$comp_index'");
 $sup_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_id='$sup_index'");
			$comp_name=getAfield($conn,"company_name","parameter.company_m","where comp_index='$comp_index'");
?>
<table border=1>

	
    <tr><td colspan="6" align="center"><h2><?php echo "HDS Paying Counter"; ?></h2></td></tr>
		
  <?php
  if($comp_index && !$sup_index)
  {
 
   ?>
      <tr><td colspan="6" align="center"><h3><?php echo "Despatched Item Details Of Company ".$comp_name." From $frm_date To $to_date"?></h3></td></tr>
	<?php 
	}
	else if(!$comp_index && $sup_index)
	{ ?>
	 <tr><td colspan="6" align="center"><h3><?php echo "Despatched Item Details Of Distributor ".$sup_name." From $frm_date To $to_date"?></h3></td></tr>
	 <?php }
	 else if($comp_index && $sup_index) {
	 ?>
	  <tr><td colspan="6" align="center"><h3><?php echo "Despatched Item Details Of Distributor ".$sup_name. " And Company ".$comp_name." From $frm_date To $to_date"?></h3></td></tr>
	  <?php }
	else {  ?> <tr><td colspan="6" align="center"><h3><?php echo "Despatched Item Details From $frm_date To $to_date" ?></h3></td></tr><?php } ?>
		<tr >
   <!-- <tr  class ="search_result_tbl" >
  </tr>
        <tr  class ="search_result_tbl" >-->
        <th width="6%" height="32" scope="col" align="left">SL.No.</th>
        <th width="8%" scope="col" align="left">Reference No</th>
        <th width="6%" scope="col" align="left">Product</th>
		<th width="6%" scope="col" align="left">Despatch Date</th>
        <th width="7%" scope="col" align="left">Batch Id</th> 
        <th width="8%" scope="col" align="left">Expiry Date</th>
        <th width="6%" scope="col" align="left">Type</th> 
		<th width="6%" scope="col" align="left">Quantity</th>
        <th width="6%" scope="col" align="right">Amount</th> 
		
		 </tr>

		</tr>
		<?php
		$excel_qry=pg_query($conn,$qry);
		$sl=1;
	while($rows=pg_fetch_object($excel_qry))
	{
	
				$despatch_id = $rows -> despatch_id;
				$despatch_date= $rows -> despatch_date;
				$desp_date=getdisplaydate($despatch_date);
				//$amount =$rows -> amount;
				$ra="select product_id,batch_id,sr,quantity,dtype from godown.despatch_d where despatch_id='$despatch_id'";
			   	$off=pg_query($ra);
				while($obj = pg_fetch_object($off))
		    	{
					$product_id=$obj->product_id;
					$batch_id=$obj->batch_id;
					//$sr=$obj->sr;
					$sr=getAfield($conn,"cr","godown.stock_godown_m","where  product_id='$product_id' and batch_id='$batch_id'");
					$quantity=$obj->quantity;
					$amount=$sr*$quantity;
					$tot_amnt=$tot_amnt+$amount;
					$dtype=$obj->dtype;
					$productname=getAfield($conn,"description","parameter.product_m","where  product_id='$product_id'");
					if($dtype==D) $type="Damaged";
					else if ($dtype==B) $type="Banned";
					else if ($dtype==S) $type="Slow Moving";
					else if ($dtype==E) $type="Expired";
					else $type=$dtype;
					$dateqry="select expiry_date from godown.stock_godown_m where product_id='$product_id' and   batch_id='$batch_id'";
				$off1=pg_query($dateqry);
				while($obj1 = pg_fetch_object($off1))
				{
					$expiry_date = $obj1->expiry_date;
				}
				//$date = getdisplayexpiry($expiry_date);
				$date=getdisplaydate($expiry_date);
		?>
					<tr>
					<td  height="33" scope="col" align="left" ><?php echo $sl;?> </td >
					<td  scope="col" align="left" ><?php echo $despatch_id  ;?></td>
					<td   scope="col" align="left "><?php echo $productname; ?></td>
					<td   scope="col" align="left "><?php echo $desp_date; ?></td>
					<td   scope="col" align="left" ><?php echo $batch_id;?></td>	
                    <td  scope="col" align="left" ><?php echo  $date;?></td>
					<td  scope="col" align="left" ><?php echo $type; ?></td>
					<td   scope="col" align="left" ><?php echo $quantity; ?></td>
					<td   scope="col" align="right" ><?php echo $amount; ?></td>
					
					</tr>
<?php

			$sl++;
		}}
		?>
		<tr>
			<td align="center" colspan="8">Total Amount</td>
			<td align="right"><?php echo $tot_amnt ?></td>
			
		</tr>
		?>
