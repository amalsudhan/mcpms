<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$term = trim($_GET['term']); 
	$date = date('Y-m-d');
	$comp_id=trim($_GET['funct']);
	$counter=trim($_GET['counter']);
	//$counter_index = $_SESSION['counter_id'];
	//if(!$counter_index)
	//$counter_index=8;
	
	if($term)
	{
		$strup = strtoupper($term);
		$strlw = strtolower($term);
		$strfir = ucfirst($term); 
		$return_arr = array();
		//$SQR=pg_query($conn,"select description,ptype,comp_id from parameter.product_m where description like '$strup%' or description like '$strlw%' or description like '$strfir%'");
		/*$QRY= "SELECT description,product_index from parameter.product_m where (description like '$strup%' or description like '$strlw%' or description like '$strfir%') and product_index 
				in (SELECT product_index from godown.stock_godown_m where stock_godown_m_index in 
				(SELECT stock_godown_m_index from godown.stock_godown_d where counter_index='$counter_index' and (counter_quantity-sales_quantity)  >0))";*/
		/*$QRY= "select godown.stock_godown_m.stock_godown_m_index,parameter.product_m.description  
				from parameter.product_m INNER JOIN godown.stock_godown_m ON parameter.product_m.product_index=godown.stock_godown_m.product_index
				where (parameter.product_m.description like '$strup%' or parameter.product_m.description 
				like '$strlw%' or parameter.product_m.description like '$strfir%')";*/
				/*$QRY= "select godown.stock_godown_m.stock_godown_m_index,parameter.product_m.product_index as index,parameter.product_m.description as description
						from parameter.product_m INNER JOIN godown.stock_godown_m ON parameter.product_m.product_index=godown.stock_godown_m.product_index
						where (parameter.product_m.description like '$strup%' or parameter.product_m.description 
						like '$strup%'  or parameter.product_m.description like '$strup%' )";*/
			/*$QRY= "select parameter.product_m.description as description,godown.stock_godown_d.counter_quantity,parameter.product_m.product_index as index from parameter.product_m INNER JOIN godown.stock_godown_m ON 
					parameter.product_m.product_index=godown.stock_godown_m.product_index
					INNER JOIN godown.stock_godown_d ON godown.stock_godown_m.stock_godown_m_index=godown.stock_godown_d.stock_godown_m_index
					where (parameter.product_m.description like 'strup%' or parameter.product_m.description 
					 like '$strlw%' or parameter.product_m.description like '$strfir%') and godown.stock_godown_d.counter_index='8' and (godown.stock_godown_d.counter_quantity - godown.stock_godown_d.sales_quantity) >0";*/
		/*$QRY= " select parameter.product_m.description as description,parameter.product_m.ptype as ptype,godown.stock_godown_d.stock_godown_m_index as order,(godown.stock_godown_d.counter_quantity-godown.stock_godown_d.sales_quantity) counter_quantity,godown.stock_godown_m.expiry_date,parameter.product_m.product_index as index from parameter.product_m INNER JOIN godown.stock_godown_m ON 
		parameter.product_m.product_index=godown.stock_godown_m.product_index
		INNER JOIN godown.stock_godown_d ON godown.stock_godown_m.stock_godown_m_index=godown.stock_godown_d.stock_godown_m_index
		where (parameter.product_m.description like '$strup%' or parameter.product_m.description 
		 like '$strlw%' or parameter.product_m.description like '$strfir%') and godown.stock_godown_d.counter_index='$counter_index' and (godown.stock_godown_d.counter_quantity - godown.stock_godown_d.sales_quantity) >0 and expiry_date>'$date'";
		*/
		// if($comp_id)
		// {
		// $QRY="select parameter.product_m.description as description,parameter.product_m.ptype as ptype,godown.stock_godown_m.quantity as qty,godown.stock_godown_m.stock_godown_m_index as order,godown.stock_godown_m.expiry_date,
		// parameter.product_m.product_index as index from parameter.product_m INNER JOIN godown.stock_godown_m ON 
		// parameter.product_m.product_index=godown.stock_godown_m.product_index
		// where ((parameter.product_m.description like '$strup%' or parameter.product_m.description 
		//  like '$strfir%' or parameter.product_m.description like '$strlw%') and parameter.product_m.comp_id='$comp_id') and godown.stock_godown_m.quantity  >0  and expiry_date>'$date' order by parameter.product_m.description";
		// }
		// else
		// {
		// $QRY="select parameter.product_m.description as description,parameter.product_m.ptype as ptype,godown.stock_godown_m.quantity as qty,godown.stock_godown_m.stock_godown_m_index as order,godown.stock_godown_m.expiry_date,
		// parameter.product_m.product_index as index from parameter.product_m INNER JOIN godown.stock_godown_m ON 
		// parameter.product_m.product_index=godown.stock_godown_m.product_index
		// where (parameter.product_m.description like '$strup%' or parameter.product_m.description 
		//  like '$strfir%' or parameter.product_m.description like '$strlw%') and godown.stock_godown_m.quantity  >0  and expiry_date>'$date' order by parameter.product_m.description";
		// }

		 if($comp_id)
		{
		    $QRY="SELECT DISTINCT ON (parameter.product_m.product_index)
		            parameter.product_m.description as description,
		            parameter.product_m.ptype as ptype,
		            godown.stock_godown_m.quantity as qty,
		            godown.stock_godown_m.stock_godown_m_index as order,
		            godown.stock_godown_m.expiry_date,
		            parameter.product_m.product_index as index
		        FROM parameter.product_m 
		        INNER JOIN godown.stock_godown_m 
		            ON parameter.product_m.product_index = godown.stock_godown_m.product_index
		        WHERE (
		                (parameter.product_m.description LIKE '$strup%' OR 
		                 parameter.product_m.description LIKE '$strfir%' OR 
		                 parameter.product_m.description LIKE '$strlw%')
		                AND parameter.product_m.comp_id = '$comp_id'
		              )
		              AND godown.stock_godown_m.quantity > 0  
		              AND godown.stock_godown_m.expiry_date > '$date'
		        ORDER BY parameter.product_m.product_index, godown.stock_godown_m.expiry_date ASC";
		}
		else
		{
		    $QRY="SELECT DISTINCT ON (parameter.product_m.product_index)
		            parameter.product_m.description as description,
		            parameter.product_m.ptype as ptype,
		            godown.stock_godown_m.quantity as qty,
		            godown.stock_godown_m.stock_godown_m_index as order,
		            godown.stock_godown_m.expiry_date,
		            parameter.product_m.product_index as index
		        FROM parameter.product_m 
		        INNER JOIN godown.stock_godown_m 
		            ON parameter.product_m.product_index = godown.stock_godown_m.product_index
		        WHERE (
		                parameter.product_m.description LIKE '$strup%' OR 
		                parameter.product_m.description LIKE '$strfir%' OR 
		                parameter.product_m.description LIKE '$strlw%'
		              )
		              AND godown.stock_godown_m.quantity > 0  
		              AND godown.stock_godown_m.expiry_date > '$date'
		        ORDER BY parameter.product_m.product_index, godown.stock_godown_m.expiry_date ASC";
		}


		// echo $QRY;
		
		$execQRY = pg_query($conn, $QRY);
					
		if($execQRY)
		{
			//$return_arr[0]="--Already Existed--";
			$i=0;
			while($rows=pg_fetch_object($execQRY))
			{
				//$product_index=$rows->product_index;
				$product_index=$rows->index;
				$chemical_name=getAfield($conn,"chemical_name","parameter.product_m","where product_index =$product_index");
				$stock_ind=$rows->order;
				$batch1=getAfield($conn,"batch_id","godown.stock_godown_m","where stock_godown_m_index =$stock_ind");
				$batch=trim($batch1);
				$expiry_date=getAfield($conn,"expiry_date","godown.stock_godown_m","where stock_godown_m_index =$stock_ind");
				//$cstock1=getAfield($conn,"counter_quantity-sales_quantity","godown.stock_godown_d","where stock_godown_m_index ='$stock_ind' and counter_index='$counter'");
				$cstock_tot=getAfield($conn,"sum(counter_quantity-sales_quantity)","godown.stock_godown_d","where counter_index='$counter'
				 and stock_godown_m_index in(select stock_godown_m_index from godown.stock_godown_m where 
				 product_index='$product_index')");
				 $cstock1=getAfield($conn,"sum(counter_quantity-sales_quantity)","godown.stock_godown_d","where counter_index='$counter'
				 and stock_godown_m_index in(select stock_godown_m_index from godown.stock_godown_m where 
				 product_index='$product_index' and batch_id='$batch' )");
				
				if($cstock1>0)
				$cstock=$cstock1;
				else
				$cstock=0;
				
				if($cstock_tot>0)
				$cstock=$cstock1;
				else
				$cstock_tot=0;
				
				$month = date("m",strtotime($expiry_date));
				$year = date("Y",strtotime($expiry_date)); 
				$Exp_month =$month."/".$year; 
				$type=$rows->ptype;
				$mfgr=$rows->comp_id;
				$qty=$rows->qty;
				$desc1=$rows->description;
				//$desc=$desc1.'***'.$type.'***'.$batch.'***'.$Exp_month.'***'.$cstock.'***'.$chemical_name;
				$desc=$desc1.'***'.$type.'***'.$chemical_name.'***'.$batch.'***'.$Exp_month.'***'.$cstock.'*** Total Counter Stock='.$cstock_tot;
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
				$tempArray = array('id' => $product_index,'id1' => $stock_ind,'value' => $desc );
				//}
				//else
				//{
				//$tempArray="";
				//}
           		 $results[] = $tempArray;
				
				$i++;
			}
			
			 echo json_encode($results);
			
			//$QRY
			
		}
	}
	
?>