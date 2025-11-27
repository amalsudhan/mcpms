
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
					/*$QRY="SELECT stock_godown_m_index , product_index , batch_id ,sel_price , expiry_date ,mrp,
					case when stock_godown_m_index is not null then 
					(SELECT counter_quantity-sales_quantity from godown.stock_godown_d where stock_godown_m_index = godown.stock_godown_m.stock_godown_m_index and counter_index = '$counter_index') end as prod_qty,
					case when stock_godown_m_index is not null then 
					(SELECT rack_id from godown.stock_godown_d where stock_godown_m_index = godown.stock_godown_m.stock_godown_m_index and counter_index = '$counter_index') end as rack_id,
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
					(SELECT stock_godown_m_index  from  godown.stock_godown_d where counter_index='$counter_index')";*/
					$QRY="SELECT stock_godown_m_index , product_index , batch_id ,sel_price , expiry_date ,mrp, packet,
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
					
					
					
					
					 /////////case of product name////////////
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
					$QRY .=" order by product,batch_id,sel_price asc";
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
							$packet=$row->packet;
							//$expiry_date=getdisplayexpiry($row->expiry_date);
							$expiry_date=$row->expiry_date;
							$expiry_dateYM=getdisplayexpiry($row->expiry_date);
							$mrp1=$row->mrp;
							$mrp=round($mrp1/$packet,2);
							$prod_qty=$row->prod_qty;
							$product=$row->product;
							$ptype=$row->ptype;
							$chemical_name=$row->chemical_name;
							$costly=$row->costly;
							$comp_id=$row->comp_id;
							$narcotic=$row->narcotic;
							$rack_id=$row->rack_id;
							if(!$rack_id) $rack_id="";
							$index=$row->stock_godown_m_index;
							$new_sr=$sel_price*$packet;
							
							$cgst = getAfield($conn,"cgst","godown.purchase_invoice_d","where  product_index = $product_index and batch_id = '$batch_id' order by invoice_index desc");
								if(!$cgst)
								$cgst=0;
								$sgst = getAfield($conn,"sgst","godown.purchase_invoice_d","where  product_index = $product_index and batch_id = '$batch_id' order by invoice_index desc");
								if(!$sgst)
								$sgst=0;
								$igst = getAfield($conn,"igst","godown.purchase_invoice_d","where  product_index = $product_index and batch_id = '$batch_id' order by invoice_index desc");
								if(!$igst)
								$igst=0;
								$ugst = getAfield($conn,"ugst","godown.purchase_invoice_d","where  product_index = $product_index and batch_id = '$batch_id' order by invoice_index desc");
								if(!$ugst)
								$ugst=0;
								
								$gst_rate=$cgst+$sgst+$igst+$ugst;
							//$gst_rate=getAfield($conn,"(cgst::float+sgst::float+igst::float+ugst::float)","godown.purchase_invoice_d","where  product_index = $product_index and batch_id = '$batch_id' " );	

							//if($counter_qy = pg_fetch_object($qry2))
							//$saledqty = $counter_qy -> sum;
							//$prod_qty = $prod_qty -$saledqty; 
							if(($expiry_date>$date) && ($prod_qty>0))
								{
									$array=array($product_index,$product,$ptype,$comp_id,$chemical_name,$prod_qty,$costly,$narcotic,$batch_id,$expiry_dateYM ,$sel_price,$mrp,$rack_id,$index,$gst_rate,$cgst,$sgst,$igst,$ugst);
									array_push($push_array,$array);
								}
							
						
					}
					}
					
					break;
		}
		case 'PRODUCT_SEARCHC':
		{
		$push_array=array("PRODUCT_SEARCHC");
		array_push($push_array,$row_id);
		
					$QrYC="SELECT a.stock_godown_m_index , a.product_index , a.batch_id ,a.sel_price , a.expiry_date ,a.mrp,b.counter_index from   godown.stock_godown_m as a,godown.stock_godown_d as b where a.stock_godown_m_index=b.stock_godown_m_index  ";
					  /////////case of product name////////////
					if($id==1)
					{
							$QrYC.= " and product_index in (select product_index from parameter.product_m where lower(description) like lower('$extra%'))";
					}
					
					else if($id ==2) /////////case of chemical name////////////
					{
							$QrYC.= " and product_index in (select product_index from parameter.product_m where lower(chemical_name) like lower('%$extra%'))";
					}
					else if($id ==3) /////////case of type////////////
					{
							$QrYC.= " and product_index in (select product_index from parameter.product_m where lower(ptype) like lower('$extra%'))";
					}
					else if($id ==4) /////////Mfr////////////
					{
							$QrYC.= " and product_index in (select product_index from parameter.product_m where lower(comp_id) like lower('$extra%'))";
					}
					else 
					{
							$QrYC.= " and product_index in (select product_index from parameter.product_m where lower(description) like lower('$extra%'))";
					}
					$execQRYC = pg_query($conn, $QrYC);
					$NumRowsC=pg_num_rows($execQRYC);
					while($rowC=pg_fetch_object($execQRYC))
					{
					       $flagc=1;
							$product_index=$rowC->product_index;
							if($product_index)
							{
							 $PQ="SELECT description,ptype,chemical_name,costly,narcotic,comp_id from parameter.product_m where product_index=$product_index";
							 $Exc=pg_query($conn,$PQ);
							 $RslP=pg_fetch_object($Exc);
							 $product=$RslP->description;
							 $ptypet=$RslP->ptype;
							 $chemical_name=$RslP->chemical_name;
							 $costly=$RslP->costly;
							 $narcotic=$RslP->narcotic;
							 $comp_id=$RslP->comp_id;
							 
							 }
							$batch_id=$rowC->batch_id;
							$batch_id=trim($batch_id);
							$sel_price=$rowC->sel_price;
							//$expiry_date=getdisplayexpiry($row->expiry_date);
							$expiry_date=$rowC->expiry_date;
							$expiry_dateYM=getdisplayexpiry($expiry_date);
							$mrp=$rowC->mrp;
							$Counterindesx=$rowC->counter_index;
							$index=$rowC->stock_godown_m_index;
							$new_sr=$sel_price*$packet;
							$gst_rate=getAfield($conn,"(cgst::float+sgst::float+igst::float+ugst::float)","godown.purchase_invoice_d","where  product_index = $product_index and batch_id = '$batch_id' " );	

							if($Counterindesx)
							{
							$CounterName=getAfield($conn,"counter_id","parameter.counter_m"," where counter_index=$Counterindesx");
							$qry2 = pg_query($conn,"select (counter_quantity-sales_quantity) as qty from godown.stock_godown_d where stock_godown_m_index =$index and counter_index = '$Counterindesx' ");
                            $rwsqty=pg_fetch_object($qry2);
							$prod_qty=$rwsqty->qty;
							if(!$prod_qty) $prod_qty=0;
							}
							$RackQ="SELECT rack_name from parameter.rack_details where rack_id in (select rack_id from godown.stock_godown_d where stock_godown_m_index =$index and counter_index = '$Counterindesx')";
							$ExcQRack=pg_query($conn,$RackQ);
							$RsRack=pg_fetch_object($ExcQRack);
							$rack_id=$RsRack->rack_name;
							
							//$prod_qty=1;
							//$rack_id=0;
							/*$prod_qty=$row->prod_qty;
							$product=$row->product;
							$ptype=$row->ptype;
							$chemical_name=$row->chemical_name;
							$costly=$row->costly;
							$comp_id=$row->comp_id;
							$narcotic=$row->narcotic;
							$rack_id=$row->rack_id;
							if(!$rack_id) $rack_id="";
							$index=$row->stock_godown_m_index;*/
							//$qry2 = pg_query($conn,"select sum(quantity) from counter.sales_d where product_index ='$product_index' and batch_id ='$batch_id' and counter_index = '$counter_index' and mrp='$sel_price'  ");
							//if($counter_qy = pg_fetch_object($qry2))
							//$saledqty = $counter_qy -> sum;
							//$prod_qty = $prod_qty -$saledqty; 
							if(($expiry_date>$date) && ($prod_qty>0))
								{
									$array=array($product_index,$product,$ptypet,$comp_id,$chemical_name,$costly,$narcotic,$batch_id,$expiry_dateYM,$sel_price,$mrp,$prod_qty,$rack_id,$index,$CounterName,$gst_rate);
									array_push($push_array,$array);
								}
							
						
					}
					
					break ;
		}
		
		
		
		
		default : break ;
	}
		
	echo json_encode($push_array);
	
?>

