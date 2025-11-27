<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$term = trim($_GET['term']); 
	$search_id=$_GET['search_id'];
	$date = date('m/Y');
	$counter_index=8;
	$sup_id=$_REQUEST['sup_id'];
	/*if($term)
	{
		$strup = strtoupper($term);
		$strlw = strtolower($term);
		$strfir = ucfirst($term); 
		$return_arr = array();
		//$SQR=pg_query($conn,"select description,ptype,comp_id from parameter.product_m where description like '$strup%' or description like '$strlw%' or description like '$strfir%'");
		//if($search_id==1)
		//{
		//$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$sup_id'");
		 $QRY= "select * from parameter.product_m where (description like 'A%' or description like 'A%' or description  like 'A%') and comp_index in 
					(select comp_index from parameter.supplier_d where sup_index in 
					(select sup_index from parameter.supplier_m where sup_id='FDC'))"
		//}
		/*else if($search_id==2)
		{
		 $QRY= "select * from parameter.product_m where (chemical_name like '$strup%' or chemical_name like '$strlw%' or chemical_name  like '$strfir%') and comp_index in 
					(select comp_index from parameter.supplier_d where sup_index in 
					(select sup_index from parameter.supplier_m where sup_id='$sup_id'))"
		}
		else if($search_id==3)
		{
		 $QRY= "SELECT description,product_index,ptype,chemical_name from parameter.product_m where (ptype like '$strup%' or ptype like '$strlw%' or  ptype like '$strfir%') and product_index 
				in (SELECT product_index from godown.stock_godown_m where stock_godown_m_index in 
				(SELECT stock_godown_m_index from godown.stock_godown_d where counter_index='$counter_index' and (counter_quantity - sales_quantity)>0))";
		}
		else
		{
		 $QRY= "SELECT description,product_index,ptype,chemical_name from parameter.product_m where (comp_id like '$strup%' or comp_id like '$strlw%' or comp_id like '$strfir%') and product_index 
		in (SELECT product_index from godown.stock_godown_m where stock_godown_m_index in 
		(SELECT stock_godown_m_index from godown.stock_godown_d where counter_index='$counter_index' and (counter_quantity - sales_quantity)>0))";
		}*/
		/*$execQRY = pg_query($conn, $QRY);
					
		if($execQRY)
		{
			//$return_arr[0]="--Already Existed--";
			$i=0;
			while($rows=pg_fetch_object($execQRY))
			{
				
				$valu=$rows->description;
				$return_arr[$i]=trim($valu);
				//$return_arr[] =$chemical_name;
				$i++;
			}
			 echo json_encode($return_arr);
			
		}
	}*/
	
	if($term)
	{
		$strup = strtoupper($term);
		$strlw = strtolower($term);
		$strfir = ucfirst($term); 
		$return_arr = array();
		if($search_id==1)
		{
		$SQR=pg_query($conn,"select * from parameter.product_m where (description like '$strup%' or description like '$strlw%' or description like '$strfir%') and 
		comp_index in (select comp_index from parameter.supplier_d where sup_index in (select sup_index from parameter.supplier_m where sup_id='$sup_id'))");
		}
		else if($search_id==2)
		{
		$SQR=pg_query($conn,"select * from parameter.product_m where (chemical_name like '$strup%' or chemical_name like '$strlw%' or chemical_name like '$strfir%') and 
		comp_index in (select comp_index from parameter.supplier_d where sup_index in (select sup_index from parameter.supplier_m where sup_id='$sup_id'))");
		}
		else 
		{
		$SQR=pg_query($conn,"select * from parameter.product_m where (ptype like '$strup%' or ptype like '$strlw%' or ptype like '$strfir%') and 
		comp_index in (select comp_index from parameter.supplier_d where sup_index in (select sup_index from parameter.supplier_m where sup_id='$sup_id'))");
		}
		if($SQR)
		{
			//$return_arr[0]="--Already Existed--";
			$i=0;
			while($rows=pg_fetch_object($SQR))
			{
				$valu=$rows->description;
				
				$return_arr[$i]=trim($valu);
				//$return_arr[] =$chemical_name;
				$i++;
			}
			 echo json_encode($return_arr);
		}
	}
	
?>