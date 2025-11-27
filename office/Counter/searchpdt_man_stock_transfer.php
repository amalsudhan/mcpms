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
		
		  $QRY= "SELECT description,product_index,ptype,chemical_name from parameter.product_m where (description like '$strup%' or description like '$strlw%' or description like '$strfir%') and product_index 
			in (SELECT product_index from counter.counter_receipt_d where expiry_date>='$db_cur' and creceipt_index in (select creceipt_index from counter.counter_receipt_m
			where counter_index='$counter_index')) order by description";
		}
		else if($search_id==2)
		{
			$QRY= "SELECT description,product_index,ptype,chemical_name from parameter.product_m where (chemical_name like '$strup%' or chemical_name like '$strlw%' or chemical_name like '$strfir%') and product_index 
			in (SELECT product_index from counter.counter_receipt_d where expiry_date>='$db_cur' and creceipt_index in (select creceipt_index from counter.counter_receipt_m
			where counter_index='$counter_index')) order by description";
		}
		else if($search_id==3)
		{
		
		$QRY= "SELECT description,product_index,ptype,chemical_name from parameter.product_m where (ptype like '$strup%' or ptype like '$strlw%' or ptype like '$strfir%') and product_index 
		in (SELECT product_index from counter.counter_receipt_d where expiry_date>='$db_cur' and creceipt_index in (select creceipt_index from counter.counter_receipt_m
		where counter_index='$counter_index')) order by description";
		}
		else
		{
		$QRY= "SELECT description,product_index,ptype,chemical_name from parameter.product_m where (comp_id like '$strup%' or comp_id like '$strlw%' or comp_id like '$strfir%') and product_index 
		in (SELECT product_index from counter.counter_receipt_d where expiry_date>='$db_cur' and creceipt_index in (select creceipt_index from counter.counter_receipt_m
		where counter_index='$counter_index')) order by description";
		}
		$execQRY = pg_query($conn, $QRY);
					
		if($execQRY)
		{
			//$return_arr[0]="--Already Existed--";
			$i=0;
			while($rows=pg_fetch_object($execQRY))
			{
				$product_index=$rows->product_index;
				$expiry_date=getAfield($conn,"expiry_date","godown.stock_godown_m","where product_index ='$product_index'");
				$month = date("m",strtotime($expiry_date));
				$year = date("Y",strtotime($expiry_date)); 
				$Exp_month =$month."/".$year; 
				$desc=$rows->description;
				$chem_name=$rows->chemical_name;
				$type=$rows->ptype;
				$mfgr=$rows->comp_id;
				$qty=$rows->counter_quantity;
				//$valu=$desc." ".$type." ".$mfgr;
				if($expiry_date > $date )
				{
				//$valu=$desc."-".$product_index;
				$valu=$desc."-".$type;
				}
				else
				{
				$valu="";
				}
				
				//$valu=$rows->description;
				$return_arr[$i]=trim($valu);
				/*$desc=$desc."-".$type.",".$chem_name;
				if($expiry_date > $date )
				{
				$tempArray = array(
                 'id' => $product_index,
                'value' => $desc
           			 );
				}
				else
				{
				$tempArray="";
				}
           		 $results[] = $tempArray;*/
				
				$i++;
			}
			
			 echo json_encode($return_arr);
			 // echo json_encode($results);
			
		}
	}
	
?>