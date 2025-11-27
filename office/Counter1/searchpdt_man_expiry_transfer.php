<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$term = trim($_GET['term']); 
	$search_id=$_GET['search_id'];
	$date = date('m/Y');
	//$counter_index=8;
	$CurUsId=getCurUserId();
	$CurUserName=$_SESSION['kelerpuser'];
	$user_offtype_id=$_SESSION['office_type'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$seltype=$_GET['seltype'];
	$curnt_date=date('d/m/Y');
	$db_cur=getdbdate($curnt_date);
	if($UsrOffiId==3)
	{
		$counter_index=$_SESSION['counter_id'];
		
	}
	if($counter_index)
	$counter_index=$counter_index;
	else
	$counter_index=8;
	if($term)
	{
		$strup = strtoupper($term);
		$strlw = strtolower($term);
		$strfir = ucfirst($term); 
		$return_arr = array();
		//$SQR=pg_query($conn,"select description,ptype,comp_id from parameter.product_m where description like '$strup%' or description like '$strlw%' or description like '$strfir%'");
		if($search_id==1)
		{
				if($seltype=='E')
				{
				$end_dt = date('Y-m-d', strtotime('+3 month'));
				$QRY="SELECT description,product_index,ptype from parameter.product_m where (description like '$strup%' or description like '$strlw%' or 
				description like '$strfir%') and product_index 
				in (SELECT product_index from godown.stock_godown_m where expiry_date>='$end_dt' and stock_godown_m_index IN
				(select stock_godown_m_index from godown.stock_godown_d where (counter_quantity -sales_quantity>0) and counter_index='$counter_index') order by expiry_date asc)";
				}
				else
				
				$QRY= "select description,product_index,ptype from parameter.product_m where (description like '$strup%' or description like '$strlw%' or 
				description like '$strfir%') and product_index in(select product_index from godown.stock_godown_m where stock_godown_m_index in(select stock_godown_m_index from godown.stock_godown_d 
				where (counter_quantity-sales_quantity >0) and counter_index='$counter_index') ) order by description";
		}
		else if($search_id==2)
		{
			
				if($seltype=='E')
				{
				$end_dt = date('Y-m-d', strtotime('+3 month'));
				$QRY="SELECT description,product_index,ptype from parameter.product_m where (chemical_name like '$strup%' or chemical_name like '$strlw%' or 
				chemical_name like '$strfir%') and product_index 
				in (SELECT product_index from godown.stock_godown_m where expiry_date>='$end_dt' and stock_godown_m_index IN
				(select stock_godown_m_index from godown.stock_godown_d where (counter_quantity -sales_quantity>0) and counter_index='$counter_index') order by expiry_date asc)";
				}
				else
				
				$QRY= "select description,product_index,ptype from parameter.product_m where (chemical_name like '$strup%' or chemical_name like '$strlw%' or 
				chemical_name like '$strfir%') and product_index in(select product_index from godown.stock_godown_m where stock_godown_m_index in(select stock_godown_m_index from godown.stock_godown_d 
				where (counter_quantity-sales_quantity >0) and counter_index='$counter_index') ) order by description";
		}
		else if($search_id==3)
		{
				if($seltype=='E')
				{
				$end_dt = date('Y-m-d', strtotime('+3 month'));
				$QRY="SELECT description,product_index,ptype from parameter.product_m where (ptype like '$strup%' or ptype like '$strlw%' or 
				ptype like '$strfir%') and product_index 
				in (SELECT product_index from godown.stock_godown_m where expiry_date>='$end_dt' and stock_godown_m_index IN
				(select stock_godown_m_index from godown.stock_godown_d where (counter_quantity -sales_quantity>0) and counter_index='$counter_index') order by expiry_date asc)";
				}
				else
				
				$QRY= "select description,product_index,ptype from parameter.product_m where (ptype like '$strup%' or ptype like '$strlw%' or 
				ptype like '$strfir%') and product_index in(select product_index from godown.stock_godown_m where stock_godown_m_index in(select stock_godown_m_index from godown.stock_godown_d 
				where (counter_quantity-sales_quantity >0) and counter_index='$counter_index') ) order by description";
		}
		else
		{
				if($seltype=='E')
				{
				$end_dt = date('Y-m-d', strtotime('+3 month'));
				$QRY="SELECT description,product_index,ptype from parameter.product_m where (comp_id like '$strup%' or comp_id like '$strlw%' or 
				comp_id like '$strfir%') and product_index 
				in (SELECT product_index from godown.stock_godown_m where expiry_date>='$end_dt' and stock_godown_m_index IN
				(select stock_godown_m_index from godown.stock_godown_d where (counter_quantity -sales_quantity>0) and counter_index='$counter_index') order by expiry_date asc)";
				}
				else
				
				$QRY= "select description,product_index,ptype from parameter.product_m where (comp_id like '$strup%' or comp_id like '$strlw%' or 
				comp_id like '$strfir%') and product_index in(select product_index from godown.stock_godown_m where stock_godown_m_index in(select stock_godown_m_index from godown.stock_godown_d 
				where (counter_quantity-sales_quantity >0) and counter_index='$counter_index') ) order by description";
		}
		$execQRY = pg_query($conn, $QRY);
					
		if($execQRY)
		{
			//$return_arr[0]="--Already Existed--";
			$i=0;
			while($rows=pg_fetch_object($execQRY))
			{
				$product_index=$rows->product_index;
				$month = date("m",strtotime($expiry_date));
				$year = date("Y",strtotime($expiry_date)); 
				$Exp_month =$month."/".$year; 
				$desc=$rows->description;
				$chem_name=$rows->chemical_name;
				$type=$rows->ptype;
				$mfgr=$rows->comp_id;
				$qty=$rows->counter_quantity;
				
				$valu=$desc."-".$type;
				
				$return_arr[$i]=trim($valu);
				
				$i++;
			}
			
			 echo json_encode($return_arr);
			 // echo json_encode($results);
			
		}
	}
	
?>