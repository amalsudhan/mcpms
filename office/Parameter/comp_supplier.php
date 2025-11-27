<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	                                                                                                                                                      
	//////////////Save Company/////////////////////////////////////////////////////////////////////////////////////////////////	
	
	if(1==1)
	{
	    $sel_comp="select * from parameter.company_m where comp_id not in (select comp_id from parameter.supplier_d)";
		$res_comp=pg_query($conn,$sel_comp);
		if(pg_num_rows($res_comp))
		{
		while($row_comp=pg_fetch_object($res_comp))
		{
		$comp_index=$row_comp->comp_index;
		$comp_id=$row_comp->comp_id;
	$sup_id=$row_comp->comp_id;
	$supplier_name=$row_comp->company_name;
	$address=$row_comp->address;
	$city=$row_comp->city;
	$state_ndex=$row_comp->state_id;
	$phone=$row_comp->phone;
	$pincode=$row_comp->pincode;
	$email=$row_comp->email;
	$web=$row_comp->web;
	$license=$row_comp->license;
	$ast_no=$row_comp->ast_no;
	$cst_no=$row_comp->cst_no;
	$dbdate=$row_comp->dated;
	//$dbdate=dated);
	$faxno=$row_comp->faxno;
	$rep_name=$row_comp->rep_name;
	$rep_address=$row_comp->rep_address;
	$rep_phone=$row_comp->rep_phone;
	$rep_mobile=$row_comp->rep_mobile;
	$area_man_name=$row_comp->area_man_name;
	$area_address=$row_comp->area_address;
	$area_phone=$row_comp->area_phone;
	$area_mobile=$row_comp->area_mobile;
	$zonal_man_name=$row_comp->zonal_man_name;
	$zonal_address=$row_comp->zonal_address;
	$zonal_phone=$row_comp->zonal_phone;
	$zonal_mobile=$row_comp->zonal_mobile;
	$depo_address=$row_comp->depo_address;
		
		$chkrowexist=getAfield($conn,"sup_id","parameter.supplier_m","where  sup_id='$sup_id' or supplier_name='$supplier_name'");
		if($chkrowexist)
		{
			print("<script>alert('The Supplier is Existed with The Same Supplier Id');</script>");
		}
		else
		{
			$qry_insert="INSERT INTO parameter.supplier_m(sup_id,supplier_name,address";
			$values="VALUES('$sup_id','$supplier_name','$address'";
			if($city)
			{
				$qry_insert.=",city";
				$values.=",'$city'";
			}
			if($state_ndex)
			{
				$qry_insert.=",state_ndex";
				$values.=",'$state_ndex'";
			}
			if($phone)
			{
				$qry_insert.=",phone";
				$values.=",'$phone'";
			}
			if($pincode)
			{
				$qry_insert.=",pincode";
				$values.=",'$pincode'";
			}
			if($email)
			{
				$qry_insert.=",email";
				$values.=",'$email'";
			}
			if($web)
			{
				$qry_insert.=",web";
				$values.=",'$web'";
			}
			if($license)
			{
				$qry_insert.=",license";
				$values.=",'$license'";
			}
			if($ast_no)
			{
				$qry_insert.=",ast_no";
				$values.=",'$ast_no'";
			}
			if($cst_no)
			{
				$qry_insert.=",cst_no";
				$values.=",'$cst_no'";
			}
			if($dated)
			{
				$qry_insert.=",dated";
				$values.=",'$dbdate'";
			}
			if($faxno)
			{
				$qry_insert.=",faxno";
				$values.=",'$faxno'";
			}
			if($rep_name)
			{
				$qry_insert.=",rep_name";
				$values.=",'$rep_name'";
			}
			if($rep_address)
			{
				$qry_insert.=",rep_address";
				$values.=",'$rep_address'";
			}
			if($rep_phone)
			{
				$qry_insert.=",rep_phone";
				$values.=",'$rep_phone'";
			}
			if($rep_mobile)
			{
				$qry_insert.=",rep_mobile";
				$values.=",'$rep_mobile'";
			}
			if($area_man_name)
			{
				$qry_insert.=",area_man_name";
				$values.=",'$area_man_name'";
			}
			if($area_address)
			{
				$qry_insert.=",area_address";
				$values.=",'$area_address'";
			}
			if($area_phone)
			{
				$qry_insert.=",area_phone";
				$values.=",'$area_phone'";
			}
			if($area_mobile)
			{
				$qry_insert.=",area_mobile";
				$values.=",'$area_mobile'";
			}
			if($zonal_man_name)
			{
				$qry_insert.=",zonal_man_name";
				$values.=",'$zonal_man_name'";
			}
			if($zonal_address)
			{
				$qry_insert.=",zonal_address";
				$values.=",'$zonal_address'";
			}
			if($zonal_phone)
			{
				$qry_insert.=",zonal_phone";
				$values.=",'$zonal_phone'";
			}
			if($zonal_mobile)
			{
				$qry_insert.=",zonal_mobile";
				$values.=",'$zonal_mobile'";
			}
			if($depo_address)
			{
				$qry_insert.=",depo_address";
				$values.=",'$depo_address'";
			}
			$qry_insert.=")";
			$values.=")";
			$qry_insert.="$values";
			//echo $qry_insert;
			$sql_result=pg_query($conn,$qry_insert);
			
			if($sql_result)
			{
				$added++;
						if($comp_index)
						{
							$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where  sup_id='$sup_id'");
							$chkrowexist=getAfield($conn,"comp_id","parameter.supplier_d","where  sup_index='$sup_index' and comp_index='$comp_index'");
							if($chkrowexist)
							{
								print("<script>alert('The Company is Already Assign To The Supplier');</script>");
							}
							else
							{
								$inser_as=InsertQry($conn,"parameter.supplier_d","sup_index,comp_index,sup_id,comp_id","'$sup_index','$comp_index','$sup_id','$comp_id'");
							
							}
						}
			}
			else
			{
				$error++;
			}
			
		}
		
		}
}
echo '<br>inserted'.$added;
echo '<br>error'.$error;
}


?>
