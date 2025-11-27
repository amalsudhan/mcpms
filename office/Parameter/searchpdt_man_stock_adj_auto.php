<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$term = trim($_GET['term']); 
	$date = date('Y-m-d');
	$id=trim($_GET['funct']);
	$counter_index=trim($_GET['counter']);
	//$counter_index = $_SESSION['counter_id'];
	//if(!$counter_index)
	//$counter_index=8;
	
	if($term)
	{
		$strup = strtoupper($term);
		$strlw = strtolower($term);
		$strfir = ucfirst($term); 
		$return_arr = array();
		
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
							$QRY.= " and product_index in (select product_index from parameter.product_m where lower(description) like lower('$strup%'))";
					}
		
		$execQRY = pg_query($conn, $QRY);
					
		if($execQRY)
		{
			//$return_arr[0]="--Already Existed--";
			$i=0;
			while($row=pg_fetch_object($execQRY))
			{
				//$product_index=$rows->product_index;
				$product_index=$row->product_index;
							$batch_id=$row->batch_id;
							$batch_id=trim($batch_id);
							$sel_price=$row->sel_price;
							//$expiry_date=getdisplayexpiry($row->expiry_date);
							$expiry_date=$row->expiry_date;
							$expiry_dateYM=getdisplayexpiry($row->expiry_date);
							$month = date("m",strtotime($expiry_date));
							$year = date("Y",strtotime($expiry_date)); 
							$Exp_month =$month."/".$year; 
							$mrp=$row->mrp;
							//$prod_qty=$row->prod_qty;
							$product=$row->product;
							$ptype=$row->ptype;
							$chemical_name=$row->chemical_name;
							$costly=$row->costly;
							$comp_id=$row->comp_id;
							$desc1=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
							$stock_godown_m_index=$row->stock_godown_m_index;
							if($counter_index==1)
							{
							$prod_qty=getAfield($conn,"quantity","godown.stock_godown_m","where stock_godown_m_index='$stock_godown_m_index'");
							}
							else
							{
							$selqry="SELECT counter_quantity,sales_quantity FROM godown.stock_godown_d where stock_godown_m_index='$stock_godown_m_index' and counter_index='$counter_index' ";
							$res1=pg_query($conn,$selqry);
							$row1=pg_fetch_object($res1);
							$cntr_qty=$row1->counter_quantity;
							$sales_qty=$row1->sales_quantity;
							$prod_qty=$cntr_qty-$sales_qty;
							}
							if($prod_qty>0)
							{
							 $prod_qty=$prod_qty;
							}
							else
							{
							 $prod_qty=0;
							}
							
						$desc=$desc1.'***'.$ptype.'***'.$batch_id.'***'.$Exp_month.'***'.$prod_qty;
				//$valu=$desc." ".$type." ".$mfgr;
				/*if($expiry_date > $date )
				{
				$valu=$desc."-".$product_index;
				//$valu=$desc;
				}
				else
				$valu="";
				
				//$valu=$rows->description;
				$return_arr[$i]=trim($valu);*/
				//if($expiry_date > $date  && $qty >0)
				//{
				
				
				/*if($expiry_date > $date )
				{
				 $tempArray = array('id' => $product_index,'id1' => $stock_godown_m_index,'value' => $desc );
				 $results[] = $tempArray;
				}*/
				
				if($expiry_date && $date )
				{
				 $tempArray = array('id' => $product_index,'id1' => $stock_godown_m_index,'value' => $desc );
				 $results[] = $tempArray;
				}
				
				
				
				//}
				//else
				//{
				//$tempArray="";
				//}
           		
				
				$i++;
			}
			
			 echo json_encode($results);
			
			//$QRY
			
		}
	}
	
?>