<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$fn =	$_GET['funct'];
	$GloId = $_GET['dat'];
	$invoice_d_id=$_GET['invoice_d_id'];
	$RetStr="$GloId|";
	$extra_data=$_GET['extra_data'];
	//$GloId='Load_Invoice_D';
	switch($GloId)
	{
		
		case 'Load_Ord_Det':
		 {   
		 	/*$push_array=array('Load_Ord_Det');
			$qry=pg_query($conn,"select product_index,description,ptype,comp_id from parameter.product_m where product_index in
			(SELECT distinct(product_index) from godown.godown_order_d where order_index='$fn')");
			while($row=pg_fetch_object($qry))
			{
					$product_index=$row->product_index;
					//$product_index.=",".$fn;
					$description=$row->description; 
					$ptype=$row->ptype;
					$comp_id=$row->comp_id;
					$ord_date1=getAfield($conn,"ord_date","godown.godown_order_m","where order_index='$fn'");
					$ord_date=getdisplaydate($ord_date1);
					$quantity=getAfield($conn,"quantity","godown.godown_order_d","where product_index='$product_index'");
					$dat_array=array($product_index,$fn,$description,$ptype,$comp_id,$ord_date,$quantity);
				    array_push($push_array,$dat_array);
			}
			
			//print_r( $push_array);
			//echo $push_array[1][0];
			echo json_encode($push_array);
			//return ($ret);
			break;*/
			//$push_array=array('Load_Ord_Det');
			$gst=getAfield($conn,"gst_number","parameter.supplier_m","where  sup_index in (select supplier_index from godown.godown_order_m where order_index='27412')");
			$ord_date1=getAfield($conn,"ord_date","godown.godown_order_m","where order_index='$fn'");
			$ord_date=getdisplaydate($ord_date1);
			$ord_no=getAfield($conn,"order_id","godown.godown_order_m","where order_index='$fn'");
			$str="";
			$str="<table width='100%' height='75' border='0' >";
			$str.=" <tr width='100%'  bgcolor='	#B0E0E6'>";
			$str.=" <td  colspan='5'>&nbsp;Order date: $ord_date &nbsp;Order No:$ord_no</td>";
			//$str.=" <td >$ord_date</td>";
			//$str.=" <td >Order No:</td>";
			//$str.=" <td >$ord_no</td>";
			$str.=" </tr>";
			$str.=" <tr bgcolor='#DDDDDD'>";
			//$str.=" <td width='35'>Order date</td>";
			$str.=" <td width='100'>Product Name</td>";
			$str.=" <td width='25'>Type</td>";
			$str.=" <td width='50'>Manufacturer</td>";
			$str.=" <td width='15'>Quantity</td>";
			$str.=" <td width='15'>Quantity Recvd</td>";
			$str.=" </tr>";
			
			$qry=pg_query($conn,"select product_index,description,ptype,comp_id from parameter.product_m where product_index in
			(SELECT distinct(product_index) from godown.godown_order_d where order_index='$fn') order by description asc ");
			 $s1=1;
			while($row=pg_fetch_object($qry))
			{
					$product_index=$row->product_index;
					//$product_index.=",".$fn;
					$description=$row->description; 
					$ptype=$row->ptype;
					$comp_id=$row->comp_id;
					//$ord_date1=getAfield($conn,"ord_date","godown.godown_order_m","where order_index='$fn'");
					//$ord_date=getdisplaydate($ord_date1);
					$quantity=getAfield($conn,"quantity","godown.godown_order_d","where product_index='$product_index' and order_index='$fn'");
					$pack_qty=getAfield($conn,"pack","godown.purchase_invoice_d","where order_index='$fn' and product_index = $product_index ");
					$quantity_recvd=getAfield($conn,"sum(qty)","godown.purchase_invoice_d","where order_index='$fn' and product_index = $product_index ");
					$totquantity_recvd=$quantity_recvd*$pack_qty;
					//$qty_received=getAfield($conn,"qty","godown.purchase_invoice_d","where product_index='$product_index' and order_index='$fn'");
					$str.="<tr bgcolor='#66CCFF' >";
					//$str.=" <td>$ord_date</td>";
					$str.="<td>$description</td>";
					$str.=" <td>$ptype</td>";
					$str.=" <td>$comp_id</td>";
					$str.=" <td>$quantity</td>";
					$str.=" <td>$totquantity_recvd</td>";
					$str.="  </tr>  ";			
					$s1++;
					
			}
			  $str.="</table>";
			  print("$GloId|@|$str");
			break;

			 // $dat_array=array($product_index,$fn,$str);
		    //  array_push($push_array,$dat_array);
	 	}
		default : break ;
	}		
	
	
?>
