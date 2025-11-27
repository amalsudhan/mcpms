
<?php
	if(!isset($_SESSION))  session_start();
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =	$_GET['condition'];
	//$id=$_GET['id'];
	//$extra=0;
	//$counter_index = $_SESSION['counter_id'];
	$product_index=$_GET['prdct_index'];
	$stock=$_GET['stock_index'];
	$product_name=$_GET['product_name'];
	$row_id =$_GET['row_id'];
	$counter_index = $_GET['counter_index'];
	//$counter_index = 8;
	$push_array=array();
	$date =date('Y/m/d');
	switch($condition)
	{
		case 'Pdt_details':
		{  						
					$push_array=array("Pdt_details"); 
					array_push($push_array,$row_id); 
					//$QRY="select ptype,comp_id from parameter.product_m where product_index='$product_index' and description='$product_name'";
					//$QRY="select description,ptype,comp_id from parameter.product_m where description='$product_name' and product_index in (select product_index from godown.stock_godown_m where stock_godown_m_index='$stock')";//commented for soda&mint product
					$QRY="select description,ptype,comp_id from parameter.product_m where product_index in (select product_index from godown.stock_godown_m where stock_godown_m_index='$stock')";
					//array_push($push_array,$QRY);
					$execQRY = pg_query($conn, $QRY);
					while($row=pg_fetch_object($execQRY))
					{
							//$product_index=$row->product_index;
							$ptype=$row->ptype;
							$comp_id=$row->comp_id;
							$description=$row->description;
							//$stock_godown_m_index = getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index ='$product_index'");
							/*$qry2 = pg_query($conn,"select batch_id,expiry_date,sel_price,mrp, case when stock_godown_m_index is not null then 
							(select counter_quantity-sales_quantity from godown.stock_godown_d where stock_godown_m_index='$stock' and counter_index=$counter_index ) 
							end as counter_quantity,case when stock_godown_m_index is not null then 
							(select rack_id from godown.stock_godown_d where stock_godown_m_index='$stock' and counter_index=$counter_index ) 
							end as rack_id from godown.stock_godown_m where stock_godown_m_index='$stock'");*/
							$qry2=pg_query($conn,"select batch_id,expiry_date,packet,sel_price,mrp, case when stock_godown_m_index is not null then 
							(select (counter_quantity-sales_quantity) from godown.stock_godown_d where stock_godown_m_index='$stock' and counter_index='$counter_index') 
							end as counter_quantity,case when stock_godown_m_index is not null then 
							(select rack_name from parameter.rack_details where rack_id in (select rack_id from godown.stock_godown_d where stock_godown_m_index='$stock' and counter_index='$counter_index')) 
							end as rack_id from godown.stock_godown_m where stock_godown_m_index='$stock'");
							while($rows=pg_fetch_object($qry2))
							{
							$rack_id=$rows->rack_id;
							if(!$rack_id) $rack_id="";
							$counter_quantity=$rows->counter_quantity;
							$batch_id=$rows->batch_id;
							$batch_id=trim($batch_id);
							$expiry_date1=$rows->expiry_date;
							$expiry_date=trim($expiry_date1);
							$sel_price=$rows->sel_price;
							$packet=$rows->packet;
							$new_sr=$sel_price*$packet;
							$mrp1=$rows->mrp;
							//$gst_rate=getAfield($conn,"(cgst::float+sgst::float+igst::float+ugst::float)","godown.purchase_invoice_d","where  product_index = $product_index and batch_id = '$batch_id' " );	
							$cgst = getAfield($conn,"cgst","godown.purchase_invoice_d","where product_index = '$product_index'  and batch_id='$batch_id' order by invoice_index desc");
								if(!$cgst)
								$cgst=0;
								$sgst = getAfield($conn,"sgst","godown.purchase_invoice_d","where product_index = '$product_index'  and batch_id='$batch_id' order by invoice_index desc");
								if(!$sgst)
								$sgst=0;
								$igst = getAfield($conn,"igst","godown.purchase_invoice_d","where product_index = '$product_index'  and batch_id='$batch_id' order by invoice_index desc");
								if(!$igst)
								$igst=0;
								$ugst = getAfield($conn,"ugst","godown.purchase_invoice_d","where product_index = '$product_index'  and batch_id='$batch_id' order by invoice_index desc");
								if(!$ugst)
								$ugst=0;


							//////////////
								
						    if ($cgst == 6) 
						    {
						        $cgst = 2.5;
						    }
						    if ($sgst == 6) 
						    {
						        $sgst = 2.5;
						    }
						    if ($igst == 12) 
						    {
						        $cgst = 0;
						        $sgst = 0;
						        $igst = 5;
						    }								
							/////////////////////////////

						$invoice_date = getAfield(
											    $conn,
											    "invoice_date",
											    "godown.purchase_invoice_m",
											    "WHERE invoice_index IN (
											        SELECT invoice_index 
											        FROM godown.purchase_invoice_d 
											        WHERE product_index = '$product_index'  
											        AND batch_id = '$batch_id' 
											        ORDER BY invoice_index DESC 
											        LIMIT 1
											    )"
											);

							if($invoice_date<'2025-09-22')
							{

									$manual_flag = getAfield($conn,"mauval_flag","parameter.product_m","where product_index = '$product_index'  and mauval_flag='1'");
									if($manual_flag==1)
									{
										$sgst = getAfield($conn,"sgst","parameter.product_m","where product_index = '$product_index'  and mauval_flag='1'");
										$cgst = getAfield($conn,"cgst","parameter.product_m","where product_index = '$product_index'  and mauval_flag='1'");
										$igst = 0;
								    }

							}


								
								// if($product_index==23720 && $cgst == 9 )
								// {
								// 	 $sgst = 2.5;
								// 	 $cgst = 2.5;
								// }
								// if($product_index==22549 && $cgst == 9 )
								// {
								// 	 $sgst = 2.5;
								// 	 $cgst = 2.5;
								// }
								// if($product_index==12231 && $cgst == 9 )
								// {
								// 	 $sgst = 2.5;
								// 	 $cgst = 2.5;
								// }
								// if($product_index==16020 && $cgst == 9 )
								// {
								// 	 $sgst = 2.5;
								// 	 $cgst = 2.5;
								// }



								////////////////
								
								$gst_rate=$cgst+$sgst+$igst+$ugst;
								
							$mrp=round(($mrp1/$packet),2);
							$month = date("m",strtotime($expiry_date));
							$year = date("Y",strtotime($expiry_date)); 
							$Exp_month =$month."/".$year; 
							}
							//$rack_id=getAfield($conn,"max(rack_id)","counter.counter_receipt_d","where product_index='$product_index' and batch_id='$batch_id' and sr='$sel_price'"); 
							//if($counter_quantity > 0)
							//if($expiry_date > $date)
							//{
									$array=array($product_index,$ptype,$comp_id,$batch_id,$Exp_month,$mrp,$sel_price,$counter_quantity,$stock,$rack_id,$description,$gst_rate,$cgst,$sgst,$igst,$ugst);
									
									array_push($push_array,$array);
							//}
					 }
					
					break;
		}
		default : break ;
	}
		
	echo json_encode($push_array);
	
?>

