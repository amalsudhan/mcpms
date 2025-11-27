<?php
    include("../Functions/commonfns.php");

	$conn = dbconnect();
	
	$fn =$_GET['funct'];
	$GloId =$_GET['dat'];
	$str="<option  value='0' selected>--select--</option>";
	switch($GloId)
	{
		 case 'Company':
		 {
					  $sql=pg_query($conn,"select product_index,description,ptype from parameter.product_m where
					   comp_index IN(select comp_index from parameter.company_m where comp_id='$fn')
					   order by description  asc ");
					   while($row=pg_fetch_object($sql))
					   {
					   		$id=$row->product_index;
							$des1=$row->description;
							$type=$row->ptype;
							$des=$des1."***".$type;
							$str.="<option value='$id'>$des</option>";
					   }
					   print $str;
		 	break ;
		 }
		 case 'Distributor':
		 {
				  
		 		 $sql=pg_query($conn,"select comp_index,comp_id from parameter.supplier_d where sup_id='$fn' order by comp_id  asc");
					   while($row=pg_fetch_object($sql))
					   {
					   		$id=$row->comp_index;
							$name=getAfield($conn,"company_name","parameter.company_m","where comp_index=$id");
							$des=$row->comp_id;
							$str.="<option value='$id' >$name</option>";
					   }
					   print $str;
		    break ;
		 }
		case 'Product':
		 {
		 	 $company=getAfield($conn,"comp_id","parameter.company_m","where comp_index=$comp_index");
			 $product_display=$description."  ".$ptype."(Company :".$company.")";
			 break ;
		 }
					
		default : break ;
	}
	
?>
