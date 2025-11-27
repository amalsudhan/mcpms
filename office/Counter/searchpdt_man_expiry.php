<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$term = trim($_GET['term']); 
	//$date = date('Y-m-d');
	$stype=$_GET['stype'];
	$counter=$_GET['counter'];
	$date =date('Y/m/d');
	$curnt_date=date('d/m/Y');
	if($curnt_date) $timestampDate=BeDateToTimeStamp($curnt_date);
	$db_cur=getdbdate($curnt_date);
	
	if($term)
	{
		$strup = strtoupper($term);
		$strlw = strtolower($term);
		$strfir = ucfirst($term); 
		$return_arr = array();
		if($stype=='E')
		{
		  $dbCurdated=dateadd($timestampDate,"D",90);
		 if($dbCurdated) $dbCurdate=getdbdate($dbCurdated);
		  $datecond=" and godown.stock_godown_m.expiry_date <= '$dbCurdate'";
		}
		else $datecond=" and godown.stock_godown_m.expiry_date > '$db_cur'";
		$QRY= " select parameter.product_m.description as description,parameter.product_m.ptype as ptype,godown.stock_godown_d.stock_godown_m_index as order,(godown.stock_godown_d.counter_quantity-godown.stock_godown_d.sales_quantity) counter_quantity,godown.stock_godown_m.expiry_date,parameter.product_m.product_index as index from parameter.product_m INNER JOIN godown.stock_godown_m ON 
		parameter.product_m.product_index=godown.stock_godown_m.product_index
		INNER JOIN godown.stock_godown_d ON godown.stock_godown_m.stock_godown_m_index=godown.stock_godown_d.stock_godown_m_index
		where (parameter.product_m.description like '$strup%' or parameter.product_m.description 
		 like '$strlw%' or parameter.product_m.description like '$strfir%') and godown.stock_godown_d.counter_index='$counter' and (godown.stock_godown_d.counter_quantity - godown.stock_godown_d.sales_quantity) >0 $datecond "; 
		//}
		/*else
		{					
		$QRY= " select parameter.product_m.description as description,parameter.product_m.ptype as ptype,godown.stock_godown_d.stock_godown_m_index as order,(godown.stock_godown_d.counter_quantity-godown.stock_godown_d.sales_quantity) counter_quantity,godown.stock_godown_m.expiry_date,parameter.product_m.product_index as index from parameter.product_m INNER JOIN godown.stock_godown_m ON 
		parameter.product_m.product_index=godown.stock_godown_m.product_index
		INNER JOIN godown.stock_godown_d ON godown.stock_godown_m.stock_godown_m_index=godown.stock_godown_d.stock_godown_m_index
		where (parameter.product_m.description like '$strup%' or parameter.product_m.description 
		 like '$strlw%' or parameter.product_m.description like '$strfir%') and godown.stock_godown_d.counter_index='8' and (godown.stock_godown_d.counter_quantity - godown.stock_godown_d.sales_quantity) >0 and expiry_date>='$date'";
		}
		*/
		
		$execQRY = pg_query($conn, $QRY);
					
		if($execQRY)
		{
			//$return_arr[0]="--Already Existed--";
			$i=0;
			while($rows=pg_fetch_object($execQRY))
			{
				//$product_index=$rows->product_index;
				$product_index=$rows->index;
				$stock_ind=$rows->order;
				$expiry_date=getAfield($conn,"expiry_date","godown.stock_godown_m","where stock_godown_m_index =$stock_ind");
				$month = date("m",strtotime($expiry_date));
				$year = date("Y",strtotime($expiry_date)); 
				$Exp_month =$month."/".$year; 
				$desc1=$rows->description;
				$type=$rows->ptype;				
				$mfgr=$rows->comp_id;
				$qty=$rows->counter_quantity;
				$qty1=$rows->sales_quantity;
				$batch=getAfield($conn,"batch_id","godown.stock_godown_m","where stock_godown_m_index =$stock_ind and product_index='$product_index' and expiry_date='$expiry_date' ");
				$desc=$desc1.'***'.$type.'***'.$batch.'***'.$mfgr.'***'.$Exp_month;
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
				if(($qty - $qty1) >0)
					{
					$tempArray = array('id' => $product_index,'id1' => $stock_ind,'value' => $desc );
					}
				
				else
				{
				$tempArray="";
				}
           		 $results[] = $tempArray;
				
				$i++;
			}
			
			 echo json_encode($results);
			
			//$QRY
			
		}
	}
	
?>