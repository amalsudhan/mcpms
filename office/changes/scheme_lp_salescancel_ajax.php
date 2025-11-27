<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =	$_GET['condition'];
	$id=$_GET['id'];
	$extra = $_GET['extra'];
	$lp_billno=$id;
	$billname=explode("/",$lp_billno);

	$push_array=array();
	switch($condition)
	{
		case 'Load_Refund_Items':
		{   
					break;
		}
		case 'LoadBillDate':
		{   
					$push_array=array("LoadBillDate");
					/*$QRY =pg_query($conn,"SELECT product_index, batch_id ,mrp, quantity,bill_date,amount,
					case when product_index is not null then 
					(SELECT description from parameter.product_m where product_index = counter.sales_d.product_index) end as product,
					case when product_index is not null then 
					(SELECT ptype from parameter.product_m where product_index = counter.sales_d.product_index ) end as ptype,
					case when product_index is not null then 
					(SELECT comp_id from parameter.product_m where product_index = counter.sales_d.product_index) end as comp_id
					 from counter.sales_d,counter.sales_m 
					where counter.sales_m.billno = counter.sales_d.billno and counter.sales_m.billno = '$id' and counter.sales_d.counter_index = '$extra' and counter.sales_m.cancel_flag!=3
					order by listorder asc");*/
					$scheme_prefix=getAfield($conn,"scheme_prefix","counter.lp_sales_countup","where scheme_index=$billname[1]");

					$id="LP".'/'.$scheme_prefix.'/'.$billname[2];
					
					$QRY =pg_query($conn,"SELECT product_index, batch_id ,mrp, quantity,bill_date,amount,
					case when product_index is not null then 
					(SELECT description from parameter.product_m where product_index = counter.sales_d.product_index) end as product,
					case when product_index is not null then 
					(SELECT ptype from parameter.product_m where product_index = counter.sales_d.product_index ) end as ptype,
					case when product_index is not null then 
					(SELECT comp_id from parameter.product_m where product_index = counter.sales_d.product_index) end as comp_id
					 from counter.sales_d,counter.sales_m 
					where counter.sales_m.billno = counter.sales_d.billno and counter.sales_m.billno = '$id' and counter.sales_m.cancel_flag!=3 
					and (counter.sales_m.counter_sale_holdstatus is null or counter.sales_m.counter_sale_holdstatus=0)
					order by listorder asc");
					
					/* $QRY=pg_query($conn,"SELECT bill_index,bill_date,
				   FROM counter.sales_m where counter_index = '$extra'  and  billno = '$id'  "); */
				   if(pg_num_rows($QRY))
					{
							while($row=pg_fetch_object($QRY))
							{
									
									$product_index = $row ->product_index;
									$batch_id = trim($row -> batch_id);
									$mrp = trim($row -> mrp);
									$quantity = $row ->quantity;
									/*$refund_qty_qry = pg_query($conn, "select sum (qty_returned) as qty_ret from counter.refund_d where refund_index  in
									 (select refund_index from counter.refund_m where billno = '$id' ) and product_index = $product_index and batch_id ='$batch_id' and  sr = '$mrp'  ");
									 if($ret_qty_row = pg_fetch_object($refund_qty_qry))
									 $ret_qty = $ret_qty_row ->qty_ret;
									 $quantity =  $quantity - $ret_qty; */
									$bill_date=getdisplaydate($row->bill_date);
									$product = $row -> product;
									$ptype = $row -> ptype;
									$comp_id = $row->comp_id;
									$amount = $row ->amount;
									$patient=getAfield($conn,"patient","counter.sales_m","where billno='$id'");
									$doctor=getAfield($conn,"doctor","counter.sales_m","where billno='$id'");
									$total=getAfield($conn,"total","counter.sales_m","where billno='$id'");
									$userid=getAfield($conn,"userid","counter.sales_m","where billno='$id'");
									$select_user="SELECT employeename from security.userdetails where userid=$userid";
									$result=pg_query($conn,$select_user);
									while($Rows=pg_fetch_object($result))
										{
											 $employ_name=$Rows->employeename;
										}
									$qry2= pg_query($conn, "SELECT mrp as max_price, expiry_date from godown.stock_godown_m where
									product_index ='$product_index'  and batch_id = '$batch_id' and sel_price='$mrp'");
									if ($row2 = pg_fetch_object ($qry2))
									{
											$expiry_date = getdisplayexpiry($row2 -> expiry_date);
											$max_price = $row2 -> max_price;
									}
									
									$array =  array($bill_date,$product_index, $product , $ptype , $comp_id , $batch_id ,$expiry_date,$max_price,$mrp ,$quantity,$amount,$patient,$doctor,$employ_name,$total);
									array_push($push_array,$array);
							}
					}
					else
					{
							$array = array ("EMPTY");
							array_push($push_array,$array);
					}
					break;
		}
		
		default : break ;
	}		
	echo json_encode($push_array);
	
?>
