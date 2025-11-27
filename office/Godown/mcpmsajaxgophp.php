<?php
    include("../Functions/commonfns.php");
	
if(!isset($_SESSION))  session_start();
	$conn = dbconnect();
	$fn =	$_GET['funct'];
	$GloId = $_GET['dat'];
	$row_id =$_SESSION['rowid'];
	$push_array=array();
	$RetStr="$GloId|";
	switch($GloId)
	{
		
		case 'Search_text':
		 {   
			if($fn)
			{
				$push_array=array("Search_text");
				array_push($push_array,$row_id);
				$serch=explode('~',$fn);
				if($serch[1])
				{
				    $extra=$serch[1];
					$curnt_date=date('d/m/Y');
					$db_cur=getdbdate($curnt_date);
					$sqlselect="select product_index,description, comp_id,ptype,chemical_name,case_qty from parameter.product_m where product_index is not null";
					if($serch[0]==1)
					{
					
					  $sqlselect.=" and  lower(description) like lower('$extra%')";
						/*$sql="select prd.product_index from parameter.product_m as prd 
						join godown.solution_receipt_d as res on prd.product_index=res.product_index where res.expiry_date>='$db_cur' and (prd.description like '$strup%' or prd.description like '$strlw%' or prd.description like '$strfir%') order by description";
						$SQR=pg_query($conn,"select prd.product_index from parameter.product_m as prd 
						join godown.solution_receipt_d as res on prd.product_index=res.product_index where res.expiry_date>='$db_cur' and (prd.description like '$strup%' or prd.description like '$strlw%' or prd.description like '$strfir%') order by description");*/
					}
					else
					if($serch[0]==4)
					{
					  $sqlselect.=" and lower(chemical_name) like lower('%$extra%')";
						//$q1="select * from parameter.product_m where (ptype like '$strup%' or ptype like '$strlw%' or ptype like '$strfir%') order by ptype";
						//$SQR=pg_query($conn,"select * from parameter.product_m where (ptype like '$strup%' or ptype like '$strlw%' or ptype like '$strfir%') order by ptype");
					}
					else
					if($serch[0]==2)
					{
					
					$sqlselect.= " and  lower(ptype) like lower('$extra%')";
						//$SQR=pg_query($conn,"select * from parameter.product_m where (comp_id like '$strup%' or comp_id like '$strlw%' or comp_id like '$strfir%') order by comp_id");
					}
					else
					if($serch[0]==3)
					{
						$sqlselect.= " and lower(comp_id) like lower('$extra%')";

						//$SQR=pg_query($conn,"select * from parameter.product_m where (chemical_name like '%$strup%' or chemical_name like '%$strlw%' or chemical_name like '%$strfir%') order by chemical_name");
					}
					else
					{
					 $sqlselect.=" and lower(description) like lower('$extra%')";

					}
					
				}
				$sqlselect .=" order by product_index asc";
				$execQRY = pg_query($conn, $sqlselect);
				if($execQRY)
				{
					
					while($rows=pg_fetch_object($execQRY))
					{
						//$description=$rows->description;
						$product_index=$rows->product_index;
						$batch_id=$rows->batch_id;
						$product_name=$rows->description;//getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
						$ptype=$rows->ptype;//getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
						$comp_id=$rows->comp_id;//getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
						$case_qty=$rows->case_qty;//getAfield($conn,"case_qty","parameter.product_m","where product_index='$product_index'");
						//$expiry_date=getAfield($conn,"expiry_date","godown.solution_receipt_d","where batch_id='$batch_id' and product_index='$product_index'");
						//$sr=getAfield($conn,"sr","godown.solution_receipt_d","where batch_id='$batch_id' and product_index='$product_index'");
						//$dis_expire=getdisplaydate($expiry_date);
						$stock=$case_qty;//getrawstock($conn,$product_index);
						//$stock=1000;
						$array=array($product_index,$product_name,$ptype,$comp_id,$stock);
						array_push($push_array,$array);
						
						//$loop.=$product_index."|~%|~";
					}
					
				}//if
				
				
			}
			
			break;
	 	}
		
		case 'Search_text_new':
		 {   
			if($fn)
			{
			$push_array=array("Search_text_new");
			array_push($push_array,$row_id);
			$serch=explode('~',$fn); 
				
				
				
				if($serch[1])
				{
				    $extra=$serch[1];
					$strup = strtoupper($serch[1]);
					$strlw = strtolower($serch[1]);
					$strfir = ucfirst($serch[1]);
					$curnt_date=date('d/m/Y');
					$db_cur=getdbdate($curnt_date);
					
					//$sql="select distinct batch_id,product_index from godown.solution_receipt_d where expiry_date>='$db_cur' order by product_index ";
					$sqlselect="select distinct batch_id,product_index from godown.solution_receipt_d where product_index is not null";
					
					
					if($serch[0]==1)
					{
					
					  $sqlselect.=" and product_index in (select product_index from parameter.product_m where lower(description) like lower('$extra%'))";
						/*$sql="select prd.product_index from parameter.product_m as prd 
						join godown.solution_receipt_d as res on prd.product_index=res.product_index where res.expiry_date>='$db_cur' and (prd.description like '$strup%' or prd.description like '$strlw%' or prd.description like '$strfir%') order by description";
						$SQR=pg_query($conn,"select prd.product_index from parameter.product_m as prd 
						join godown.solution_receipt_d as res on prd.product_index=res.product_index where res.expiry_date>='$db_cur' and (prd.description like '$strup%' or prd.description like '$strlw%' or prd.description like '$strfir%') order by description");*/
					}
					else
					if($serch[0]==4)
					{
					  $sqlselect.=" and product_index in (select product_index from parameter.product_m where lower(chemical_name) like lower('%$extra%'))";
						//$q1="select * from parameter.product_m where (ptype like '$strup%' or ptype like '$strlw%' or ptype like '$strfir%') order by ptype";
						//$SQR=pg_query($conn,"select * from parameter.product_m where (ptype like '$strup%' or ptype like '$strlw%' or ptype like '$strfir%') order by ptype");
					}
					else
					if($serch[0]==2)
					{
					
					$sqlselect.= " and product_index in (select product_index from parameter.product_m where lower(ptype) like lower('$extra%'))";
						//$SQR=pg_query($conn,"select * from parameter.product_m where (comp_id like '$strup%' or comp_id like '$strlw%' or comp_id like '$strfir%') order by comp_id");
					}
					else
					if($serch[0]==3)
					{
						$sqlselect.= " and product_index in (select product_index from parameter.product_m where lower(comp_id) like lower('$extra%'))";

						//$SQR=pg_query($conn,"select * from parameter.product_m where (chemical_name like '%$strup%' or chemical_name like '%$strlw%' or chemical_name like '%$strfir%') order by chemical_name");
					}
					else
					{
					 $sqlselect.=" and product_index in (select product_index from parameter.product_m where lower(description) like lower('$extra%'))";

					}
				}
				$sqlselect .=" order by product_index asc";
				$execQRY = pg_query($conn, $sqlselect);
				if($execQRY)
				{
					
					while($rows=pg_fetch_object($execQRY))
					{
						//$description=$rows->description;
						$product_index=$rows->product_index;
						$batch_id=$rows->batch_id;
						$product_name=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
						$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
						$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
						$case_qty=getAfield($conn,"case_qty","parameter.product_m","where product_index='$product_index'");
						$expiry_date=getAfield($conn,"expiry_date","godown.solution_receipt_d","where batch_id='$batch_id' and product_index='$product_index'");
						$sr=getAfield($conn,"sr","godown.solution_receipt_d","where batch_id='$batch_id' and product_index='$product_index'");
						$dis_expire=getdisplaydate($expiry_date);
						$stock=getAfield($conn,"quantity","godown.stock_godown_m","where batch_id='$batch_id' and product_index='$product_index' and sel_price='$sr'");
						//$stock=getrawstock($conn,$product_index);
						//$stock=100000;
						
						$array=array($product_index,$product_name,$ptype,$comp_id,$batch_id,$dis_expire,$sr,$stock);
						array_push($push_array,$array);
						
						//$loop.=$product_index."|~%|~";
					}
					
				}
				
			}
			//print("$GloId|@|$loop");
			break;
	 	}
		
		
		
		default : break ;
	}		
	echo json_encode($push_array);
	
?>
