<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");
$conn= dbconnect();

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'stock details'.".xls");  

$frm_date = $_SESSION['frm_date'] ; 
 $to_date = $_SESSION['to_date']; 
 $counter_sel=$_SESSION['sel_counter'];
  $counter_name=getAfield($conn,"counter_name","parameter.counter_m"," where counter_index='$counter_sel' ");

 $rad_sel = $_SESSION['rad_sel']; 
if($rad_sel==1)
 $main_title = "Slow Moving Register in ".$counter_name." Between ".$frm_date." and ".$to_date ;
 if($rad_sel==2)
 $main_title = "Fast Moving Register in ".$counter_name. " Between ".$frm_date." and ".$to_date;
 else
 $main_title = "No Sale Register in ".$counter_name." Between  ".$frm_date." and ".$to_date;
?>
<tr><td colspan="7"><h2><center><?php echo "HDS Paying Counter"; ?></center></h2></td></tr>
<div  ><p><h3><?php echo $main_title;  ?> </h1></p></div>
<table  border="1" cellpadding="1" width="100%" class ="search_result_tbl"  style="border-collapse:collapse" align="center">
  <tr  class ="search_result_tbl" >
  <th scope="col">SL.No.</th>
  <th scope="col">Product Name</th>
  <!--<th scope="col">Batch ID</th>
  <th scope="col">Selling Rate</th>-->
  <th scope="col">Sales Quantity</th>	
  </tr>
<?php 
$sl =0;
 if($frm_date && $to_date)
		{
				$dbfrmdate = getdbdate($frm_date); 
				$dbtodate = getdbdate($to_date);
				if($frm_date <= $to_date )
				$ob_date = $frm_date;
				else
				$ob_date = $to_date;
				
				//$qry="select distinct(product_index),batch_id,mrp from counter.sales_d where DATE(created) >'$dbfrmdate' and DATE(created) < '$dbtodate'";
				if($rad_sel==1)
				$qry="select product_index,sum(quantity) as total from counter.sales_d where counter_index='$counter_sel'and  DATE(created) >'$dbfrmdate' and 
					  DATE(created) < '$dbtodate' group by product_index order by  total asc";
				else if($rad_sel==2)
				$qry="select product_index,sum(quantity) as total from counter.sales_d where counter_index='$counter_sel'and DATE(created) >'$dbfrmdate' and 
					  DATE(created) < '$dbtodate' group by product_index order by  total desc";
				else
				$qry="SELECT product_index,stock_godown_m_index,sel_price as mrp,batch_id FROM godown.stock_godown_m WHERE product_index NOT IN (SELECT product_index FROM counter.sales_d where DATE(created) >'$dbfrmdate' and 
					  DATE(created) < '$dbtodate') and stock_godown_m_index in(select stock_godown_m_index from godown.stock_godown_d
					  where (counter_quantity-sales_quantity>0 and counter_index='$counter_sel')group by stock_godown_m_index)";
				$rslt = pg_query($conn,$qry);
				while($rows=pg_fetch_object($rslt))
				{
				$sl++;
				$product_index=$rows->product_index; 
				$desc=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
				//$batch_id=$rows->batch_id; 
				//$sr=$rows->mrp; 
				$sale_qty=$rows->total; 
		
 ?>
		  <tr>
		  <td scope="col"><?php echo $sl;?></td>
			<td scope="col"><?php echo $desc;?></td>
			<!--<td scope="col"><?php echo $batch_id;?></td>
			<td scope="col"><?php echo $sr; ?></td>-->
			<td scope="col"><?php echo (int)$sale_qty; ?></td>
					
		  </tr><?php
		  }
 }
  else
  {?>
  <tr><td colspan ="50" align="center">Nothing to Display</td></tr><?php 
  		
  }
?>
</table>
