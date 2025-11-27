<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();

$search_value=$_REQUEST['search_value'];
$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$search_value'");
$curnt_date=date('d/m/Y');
$supplier_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_index='$sup_index'");

$title_stock=$_SESSION['title_stock_diff'];
$cuntr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_index");
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'Reorder set all'.".xls");

?>
<table border=1>
		<tr><td  align="center"colspan="15"><h2>HDS Paying Counter</h2></td></tr>
		<tr><td colspan="15"><h3>Reorder Set Of <?php echo $supplier_name;?></h2></td></tr>
		<tr><td colspan="15"><h6><?php echo "Printed on ".$curnt_date; ?></h2></td></tr>
		<tr >
				<th>Sl.No</th>
				<th  colspan="3">Product Name</th>				 
				 <th>Type</th>
				<th  colspan="3">Company</th>				 
				 <th>C1</th>
				 <th>C2</th>
				 <th>SSB</th>
				 <th>C4</th>
				 <th>Emrgncy</th>
				 <th>Extnsn</th>
				 <th>Staff</th>
				
				
		</tr>
		<?php
		$serch_val=$_REQUEST['search_value'];
		


					 
					 $qry_sale="select distinct(product_id),description,ptype,comp_id   from parameter.reorder_level where product_id is not null and comp_id='$serch_val'  order by description ";
					// echo "<br>".$qry_sale;
					 $i=0;
					 $sql_pro=pg_query($conn,$qry_sale);
					 $numrows=pg_num_rows($sql_pro);					
	while($Rows=pg_fetch_object($sql_pro))
		{
							    
								  $desc = $Rows ->description;
								  $product_id = $Rows ->product_id;
								 $ptype = $Rows ->ptype;
								 $comp_id = $Rows ->comp_id;
								 
								 if($ptype=='')
									{
									 $product_id=getAfield($conn,"product_id","parameter.product_m","where product_id='$product_id' ");	
									} 
									else
									{			 
									 $product_id=getAfield($conn,"product_id","parameter.product_m","where product_id='$product_id' and ptype='$ptype'");
									}
									//echo "<br>Product". $product_id;
									$reorder_level_c1=getAfield($conn,"reorder_level","parameter.reorder_level","where counter_index='8' and product_id='$product_id'");														
										if($reorder_level_c1 >0)
										$reorder_level_c1=$reorder_level_c1 ;
										else												
										$reorder_level_c1 =0;
										
										$reorder_level_c2=getAfield($conn,"reorder_level","parameter.reorder_level","where counter_index='10' and product_id='$product_id'");														
										if($reorder_level_c2 >0)
										$reorder_level_c2=$reorder_level_c2 ;
										else												
										$reorder_level_c2 =0;
										
										$reorder_level_c3=getAfield($conn,"reorder_level","parameter.reorder_level","where counter_index='11' and product_id='$product_id'");														
										if($reorder_level_c3 >0)
										$reorder_level_c3=$reorder_level_c3 ;
										else												
										$reorder_level_c3 =0;
										
										$reorder_level_c4=getAfield($conn,"reorder_level","parameter.reorder_level","where counter_index='12' and product_id='$product_id'");														
										if($reorder_level_c4 >0)
										$reorder_level_c4=$reorder_level_c4 ;
										else												
										$reorder_level_c4 =0;
										
										$reorder_level_emer=getAfield($conn,"reorder_level","parameter.reorder_level","where counter_index='13' and product_id='$product_id'");														
										if($reorder_level_emer >0)
										$reorder_level_emer=$reorder_level_emer ;
										else												
										$reorder_level_emer =0;
										
										$reorder_level_ext=getAfield($conn,"reorder_level","parameter.reorder_level","where counter_index='14'  and product_id='$product_id'");														
										if($reorder_level_ext >0)
										$reorder_level_ext=$reorder_level_ext ;
										else												
										$reorder_level_ext =0;
										
										$reorder_level_staff=getAfield($conn,"reorder_level","parameter.reorder_level","where counter_index='9' and product_id='$product_id'");														
										if($reorder_level_staff>0)
										$reorder_level_staff=$reorder_level_staff;
										else												
										$reorder_level_staff =0;
										
										?>
										
		<tr>
		<td align="left"><?php echo $i ?></td>
		<td align="left" colspan="3"><?php echo $desc ?></td>
		<td align="left"><?php echo $ptype ?></td>
		<td align="left"  colspan="3"><?php echo $comp_id ?></td>
		<td align="left"><?php echo $reorder_level_c1 ?></td>
		<td align="left"><?php echo $reorder_level_c2 ?></td>
		<td align="left"><?php echo $reorder_level_c3 ?></td>
		<td align="left"><?php echo $reorder_level_c4 ?></td>
		<td align="left"><?php echo $reorder_level_emer ?></td>
		<td align="left"><?php echo $reorder_level_ext ?></td>

		<td align="left"><?php echo $reorder_level_staff ?></td>
		</tr>	
				<?php					
    $i=$i+1;
       }

		?>
	</table>