
<?php
	if(!isset($_SESSION))  session_start();
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =	$_GET['condition'];
	$id=$_GET['id'];
	$extra=0;
	$extra=$_GET['extra_data'];
	$row_id =$_SESSION['row_id'];
	$counter_index = $_GET['counter_index']; 
		//$counter = $_GET['counter']; 
	//$counter_index = 8;
	$push_array=array();
	//$date =date('m/Y');
	$date =date('Y-m-d');
	switch($condition)
	{
		case 'PRODUCT_SEARCH':
		{  
					$push_array=array("PRODUCT_SEARCH");
					array_push($push_array,$row_id);
					
					/*if($counter_index==1)
					$QRY="SELECT stock_godown_m_index , product_index , batch_id ,sel_price , expiry_date ,mrp,quantity as prod_qty,
						case when product_index is not null then 
						(SELECT description from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as product,
						case when product_index is not null then 
						(SELECT ptype from parameter.product_m where product_index = godown.stock_godown_m.product_index ) end as ptype,
						case when product_index is not null then 
						(SELECT chemical_name from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as chemical_name,
						case when product_index is not null then 
						(SELECT costly from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as costly,
						case when product_index is not null then 
						(SELECT comp_id from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as comp_id,
						case when product_index is not null then 
						(SELECT narcotic from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as narcotic
						from godown.stock_godown_m 
						where stock_godown_m_index in 
						(SELECT stock_godown_m_index  from  godown.stock_godown_m where stock_godown_m_index is not null)";
					else
					$QRY="SELECT stock_godown_m_index , product_index , batch_id ,sel_price , expiry_date ,mrp,
					case when stock_godown_m_index is not null then 
					(SELECT counter_quantity-sales_quantity from godown.stock_godown_d where stock_godown_m_index = godown.stock_godown_m.stock_godown_m_index and counter_index = '$counter_index') end as prod_qty,
					case when stock_godown_m_index is not null then 
					(SELECT rack_name from parameter.rack_details where rack_id in (select rack_id from godown.stock_godown_d where stock_godown_m_index = godown.stock_godown_m.stock_godown_m_index and 
					counter_index = '$counter_index')) end as rack_id,
					case when product_index is not null then 
					(SELECT description from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as product,
					case when product_index is not null then 
					(SELECT ptype from parameter.product_m where product_index = godown.stock_godown_m.product_index ) end as ptype,
					case when product_index is not null then 
					(SELECT chemical_name from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as chemical_name,
					case when product_index is not null then 
					(SELECT costly from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as costly,
					case when product_index is not null then 
					(SELECT comp_id from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as comp_id,
					case when product_index is not null then 
					(SELECT narcotic from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as narcotic
					from godown.stock_godown_m 
					where stock_godown_m_index in 
					(SELECT stock_godown_m_index  from  godown.stock_godown_d where counter_index='$counter_index')";
					
					*/
					
					
					 /////////case of product name////////////
					 
					//if($counter_index==1)
					$QRY="SELECT stock_godown_m_index , product_index , batch_id ,sel_price , expiry_date ,mrp,
						case when product_index is not null then 
						(SELECT description from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as product,
						case when product_index is not null then 
						(SELECT ptype from parameter.product_m where product_index = godown.stock_godown_m.product_index ) end as ptype,
						case when product_index is not null then 
						(SELECT chemical_name from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as chemical_name,
						case when product_index is not null then 
						(SELECT costly from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as costly,
						case when product_index is not null then 
						(SELECT comp_id from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as comp_id,
						case when product_index is not null then 
						(SELECT narcotic from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as narcotic
						from godown.stock_godown_m 
						where stock_godown_m_index in 
						(SELECT stock_godown_m_index  from  godown.stock_godown_m where stock_godown_m_index is not null)"; 
					 
					 
					 
					if($id==1)
					{
							$QRY.= " and product_index in (select product_index from parameter.product_m where lower(description) like lower('$extra%'))";
					}
					
					else if($id ==2) /////////case of chemical name////////////
					{
							$QRY.= " and product_index in (select product_index from parameter.product_m where lower(chemical_name) like lower('%$extra%'))";
					}
					else if($id ==3) /////////case of type////////////
					{
							$QRY.= " and product_index in (select product_index from parameter.product_m where lower(ptype) like lower('$extra%'))";
					}
					else if($id ==4) /////////Mfr////////////
					{
							$QRY.= " and product_index in (select product_index from parameter.product_m where lower(comp_id) like lower('$extra%'))";
					}
					else 
					{
							$QRY.= " and product_index in (select product_index from parameter.product_m where lower(description) like lower('$extra%'))";
					}
					$QRY .=" order by product,batch_id asc";
					$execQRY = pg_query($conn, $QRY);
					$NumRows=pg_num_rows($execQRY);
					if($NumRows)
					{
					while($row=pg_fetch_object($execQRY))
					{
							$product_index=$row->product_index;
							$batch_id=$row->batch_id;
							$batch_id=trim($batch_id);
							$sel_price=$row->sel_price;
							//$expiry_date=getdisplayexpiry($row->expiry_date);
							$expiry_date=$row->expiry_date;
							$expiry_dateYM=getdisplayexpiry($row->expiry_date);
							$mrp=$row->mrp;
							//$prod_qty=$row->prod_qty;
							$product=$row->product;
							$ptype=$row->ptype;
							$chemical_name=$row->chemical_name;
							$costly=$row->costly;
							$comp_id=$row->comp_id;
							$narcotic=$row->narcotic;
							$rack_id=$row->rack_id;
							if(!$rack_id) $rack_id="";
							$index=$row->stock_godown_m_index;
							
							/*$selcntrqnty="SELECT sum(quantity) as cntr_qnty  FROM godown.stock_godown_m where product_index='$product_index' and batch_id='$batch_id' and sel_price='$sel_price' and stock_godown_m_index='$index' " ;
							$res1=pg_query($conn,$selcntrqnty);
							$row1=pg_fetch_object($res1);
							$prod_qty=$row1->cntr_qnty;*/

							
							/*$selsalesqnty="SELECT sum(sales_quantity) as sales_qnty FROM godown.stock_godown_d where stock_godown_m_index='$index''";
							$res2=pg_query($conn,$selsalesqnty);
							$row2=pg_fetch_object($res2);
							$sales_qnty=$row2->sales_qnty;
							
							$prod_qty =$cntr_qnty-$sales_qnty;*/
							
							//if($counter_qy = pg_fetch_object($qry2))
							//$saledqty = $counter_qy -> sum;
							//$prod_qty = $prod_qty -$saledqty; 
							
							$selqry="SELECT counter_quantity,sales_quantity FROM godown.stock_godown_d where stock_godown_m_index='$index' and counter_index='$counter_index' ";
							$res1=pg_query($conn,$selqry);
							$row1=pg_fetch_object($res1);
							$cntr_qty=$row1->counter_quantity;
							$sales_qty=$row1->sales_quantity;
							$prod_qty=$cntr_qty-$sales_qty;
							if($prod_qty>0)
							{
							 $prod_qty=$prod_qty;
							}
							else
							{
							 $prod_qty=0;
							}
							
  
							if(($expiry_date>$date))
								{
									$array=array($product_index,$product,$ptype,$comp_id,$chemical_name,$costly,$narcotic,$batch_id,$expiry_dateYM ,$sel_price,$mrp,$prod_qty,$rack_id,$prod_qty);
									array_push($push_array,$array);
								}
							
						
					}
					}
					
					break;
		}
		
		
		
		
		default : break ;
	}
		
	echo json_encode($push_array);
	
?>

