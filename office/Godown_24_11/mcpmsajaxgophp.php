<?php
    include("../Functions/commonfns.php");
	

	$conn = dbconnect();
	$fn =	$_GET['funct'];
	$GloId = $_GET['dat'];
	$RetStr="$GloId|";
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
				if($serch[0]==1)
				{
					$SQR=pg_query($conn,"select * from parameter.product_m where description like '$strup%' or description like '$strlw%' or description like '$strfir%' order by description");
				}
				else
				if($serch[0]==2)
				{
					$SQR=pg_query($conn,"select * from parameter.product_m where ptype like '$strup%' or ptype like '$strlw%' or ptype like '$strfir%' order by ptype");
				}
				else
				if($serch[0]==3)
				{
					$SQR=pg_query($conn,"select * from parameter.product_m where comp_id like '$strup%' or comp_id like '$strlw%' or comp_id like '$strfir%' order by comp_id");
				}
				else
				if($serch[0]==4)
				{
					$SQR=pg_query($conn,"select * from parameter.product_m where chemical_name like '%$strup%' or chemical_name like '%$strlw%' or chemical_name like '%$strfir%' order by chemical_name");
				}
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
		
		case 'Search_text_new':
		 {   
			if($fn)
			{
				$serch=explode('~',$fn); 
				
				if($serch[1])
				{
					$strup = strtoupper($serch[1]);
					$strlw = strtolower($serch[1]);
					$strfir = ucfirst($serch[1]);
					$curnt_date=date('d/m/Y');
					$db_cur=getdbdate($curnt_date);
					if($serch[0]==1)
					{
						$sql="select prd.product_index from parameter.product_m as prd 
						join godown.solution_receipt_d as res on prd.product_index=res.product_index where res.expiry_date>='$db_cur' and prd.description like '$strup%' or prd.description like '$strlw%' or prd.description like '$strfir%' order by description";
						$SQR=pg_query($conn,"select prd.product_index from parameter.product_m as prd 
						join godown.solution_receipt_d as res on prd.product_index=res.product_index where res.expiry_date>='$db_cur' and prd.description like '$strup%' or prd.description like '$strlw%' or prd.description like '$strfir%' order by description");
					}
					else
					if($serch[0]==2)
					{
						$SQR=pg_query($conn,"select * from parameter.product_m where ptype like '$strup%' or ptype like '$strlw%' or ptype like '$strfir%' order by ptype");
					}
					else
					if($serch[0]==3)
					{
						$SQR=pg_query($conn,"select * from parameter.product_m where comp_id like '$strup%' or comp_id like '$strlw%' or comp_id like '$strfir%' order by comp_id");
					}
					else
					if($serch[0]==4)
					{
						$SQR=pg_query($conn,"select * from parameter.product_m where chemical_name like '%$strup%' or chemical_name like '%$strlw%' or chemical_name like '%$strfir%' order by chemical_name");
					}
				}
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
