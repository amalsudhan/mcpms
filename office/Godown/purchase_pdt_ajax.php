<?php
    include("../Functions/commonfns.php");
	if(!isset($_SESSION))  session_start();

	$conn = dbconnect();
	$fn =	$_GET['funct'];
	$GloId = $_GET['dat'];
	$order_index= $_GET['order_index'];
	$RetStr="$GloId|";
	$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	$counter_indx=8;
	switch($GloId)
	{
		
		case 'Search_text':
		 {   
			if($fn)
			{
				$serch=explode('~',$fn); 
				$strup = strtoupper($serch[1]);
				$strlw = strtolower($serch[1]);
				$strfir = ucfirst($serch[1]);
				$curnt_date=date('d/m/Y');
				$db_cur=getdbdate($curnt_date);
				if($serch[0]==1 && $serch[1])
				{
					//$SQR=pg_query($conn,"select description,product_index from parameter.product_m where (description like '$strup%' or description like '$strlw%' or description like '$strfir%') and comp_index=582 order by description limit 1"); 
					$SQR=pg_query($conn,"select description,product_index from parameter.product_m where (description like '$strup%' or description like '$strlw%' or description like '$strfir%') and product_index in
								(select distinct(product_index) from godown.godown_order_d where order_index='$order_index')order by description limit 1"); 
				}
				else
				if($serch[0]==2 && $serch[1])
				{
					$SQR=pg_query($conn,"select description,product_index from parameter.product_m where (ptype like '$strup%' or ptype like '$strlw%' or ptype like '$strfir%') and product_index in
								(select distinct(product_index) from godown.godown_order_d where order_index='$order_index')order by description limit 1"); 
				}
				/*else
				if($serch[0]==3 && $serch[1])
				{
					$SQR=pg_query($conn,"select description,product_index from parameter.product_m where (comp_id like '$strup%' or comp_id like '$strlw%' or comp_id like '$strfir%') and comp_index in 
					(select comp_index from parameter.supplier_d where sup_index=$sup_index) order by description limit 1"); 
					/*$SQR=pg_query($conn,"select description,prd.product_index from parameter.product_m as prd join
					godown.stock_godown_m as godow
					on prd.product_index=godow.product_index where prd.comp_id like '$strup%' or prd.comp_id like '$strlw%' or prd.comp_id like '$strfir%' and godow.expiry_date>'$db_cur' order by description");
				}*/
				/*else
				if($serch[0]==4 && $serch[1])
				{
					/*$SQR=pg_query($conn,"select description,prd.product_index from parameter.product_m as prd join
					godown.stock_godown_m as godow
					on prd.product_index=godow.product_index where prd.chemical_name like '$strup%' or prd.chemical_name like '$strlw%' or prd.chemical_name like '$strfir%' and godow.expiry_date>'$db_cur' order by description");
					$SQR=pg_query($conn,"select description,product_index from parameter.product_m where (chemical_name like '$strup%' or chemical_name like '$strlw%' or chemical_name like '$strfir%') and comp_index in 
					(select comp_index from parameter.supplier_d where sup_index=$sup_index) order by description limit 1"); 
				}*/
				if($SQR)
				{
					while($rows=pg_fetch_object($SQR))
					{
						$description=$rows->description;
						$product_index=$rows->product_index;
						$loop.=$product_index."|~%|~";
					}
					
				}
				
			}
			print("$GloId|@|$loop");
			break;
	 	}
		
			
		default : break ;
	}		
	
	
?>
