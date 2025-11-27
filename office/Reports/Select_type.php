<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$term = trim($_GET['term']); 
	$type=$_GET['type'];
	if($term)
	{
		
		$strup = strtoupper($term);
		$strlw = strtolower($term);
		$strfir = ucfirst($term);
		//echo $strup;
		//echo"type==".$type;
		$return_arr = array();
		if($type==1)
		{
			$SQR=pg_query($conn,"select product_id from parameter.product_m where product_id like '$strup%' or 
		                  product_id like '$strlw%' or product_id like '$strfir%' order by product_id desc limit 100 ");
		    if($SQR)
		    {
				$i=0;
				while($rows=pg_fetch_object($SQR))
				{
					$valu=$rows->product_id;
					$return_arr[$i]=trim($valu);
					$i++;
				}
				 echo json_encode($return_arr);
		    }
		}
		
		else if($type==2)
		{
		   $SQl="select distinct description,ptype,comp_id from parameter.product_m where description  like '$strup%' or 
		                  description like '$strlw%' or description like '$strfir%' ORDER BY description asc limit 100"; //
		   // echo $SQl;
		   $SQR=pg_query($conn,$SQl);
		    if($SQR)
		    {
				$i=0;
				while($obj=pg_fetch_object($SQR))
				{
					$valu1=$obj->description;
					$valu2=$obj->ptype;
					$valu3=$obj->comp_id;
					// if($valu2==''){
					// 	echo "1=".$product_index=getAfield($conn,"product_index","parameter.product_m","where description ='$valu1' and ptype='' and comp_id='$valu3' order by product_index limit 1");
					// }
					// else
					if($valu2==NULL){
						$product_index=getAfield($conn,"product_index","parameter.product_m","where description ='$valu1' and 
					ptype is null and comp_id='$valu3' order by product_index limit 1");
					}
					else{
						$product_index=getAfield($conn,"product_index","parameter.product_m","where description ='$valu1' and 
					ptype='$valu2' and comp_id='$valu3' order by product_index limit 1");
					}
					
					 $godown_qty=getAfield($conn,"sum(quantity)","godown.stock_godown_m","where product_index ='$product_index'");
					 if(!$godown_qty) $godown_qty=0; 					  
					 $counter_qty=getAfield($conn,"sum(counter_quantity-sales_quantity)","godown.stock_godown_d",
					 "where stock_godown_m_index  IN( select stock_godown_m_index from  
					 godown.stock_godown_m  where product_index ='$product_index')"); 
					 if(!$counter_qty) $counter_qty=0; 					
					 
					 $tot_stock=$godown_qty+$counter_qty;
					 
					$valu=$valu1."***".$valu2."***".$valu3."***".$tot_stock;
					//echo "value=".$rows->Description;
					$return_arr[$i]=trim($valu);
					//$return_arr[$i]="ddddgg";
					$i++;
				}
				 echo json_encode($return_arr);
		    }
		}
		elseif($type==3)
		{
		    $SQR=pg_query($conn,"select distinct ptype from parameter.product_m where ptype like '$strup%' or 
		                  ptype like '$strlw%' or ptype like '$strfir%' ORDER BY ptype asc limit 100");
		    if($SQR)
		    {
				$i=0;
				while($rows=pg_fetch_object($SQR))
				{
					$valu=$rows->ptype;
					$return_arr[$i]=trim($valu);
					$i++;
				}
				 echo json_encode($return_arr);
		    }
		}
		elseif($type==4)
		{
		   $SQR=pg_query($conn,"select distinct chemical_name from parameter.product_m where chemical_name like '$strup%' or 
		                 chemical_name like '$strlw%' or chemical_name like '$strfir%'  ORDER BY chemical_name asc limit 100");
		    if($SQR)
		    {
				$i=0;
				while($rows=pg_fetch_object($SQR))
				{
					$valu=$rows->chemical_name;
					$return_arr[$i]=trim($valu);
					$i++;
				}
				 echo json_encode($return_arr);
		    }
		}
		elseif($type==5)
		{
		   $SQR=pg_query($conn,"select comp_id,company_name from parameter.company_m where comp_id like '$strup%' or comp_id like '$strlw%' or comp_id like '$strfir%'  order by  comp_id asc limit 100");
		    if($SQR)
		    {
				$i=0;
				while($rows=pg_fetch_object($SQR))
				{
					$valu1=$rows->comp_id;
					$valu2=$rows->company_name;
					$valu=$valu1."***".$valu2;
					$return_arr[$i]=trim($valu);
					$i++;
				}
				 echo json_encode($return_arr);
		    }
		}
		elseif($type==6)
		{
		    $SQR=pg_query($conn,"select distinct sup_id,supplier_name from parameter.supplier_m where sup_id like '$strup%' or sup_id like '$strlw%' 
			                    or sup_id  like '$strfir%' order by sup_id asc  limit 100");
		    if($SQR)
		    {
				$i=0;
				while($rows=pg_fetch_object($SQR))
				{
					$valu1=trim($rows->sup_id);
					$valu2=trim($rows->supplier_name);
					$valu=$valu1."***".$valu2;
					$return_arr[$i]=trim($valu);
					$i++;
				}
				 echo json_encode($return_arr);
		    }
		}
		
		
	}
?>