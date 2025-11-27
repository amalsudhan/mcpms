<?php
    include("../Functions/commonfns.php");
	if(!isset($_SESSION))  session_start();

	$conn = dbconnect();
	$fn =	$_GET['funct'];
	$GloId = $_GET['dat'];
	$RetStr="$GloId|";
	
	switch($GloId)
	{
		/*case 'Load_Ord_Prod':
		 {   
		 	$push_array=array('Load_Ord_Prod');
			//$comp_id_sel="SELECT distinct(comp_index) from parameter.supplier_d where sup_id='$fn'"
		 	//where supplier_index=625 and status='Pending' 
			$qry=pg_query($conn,"select product_index,description from parameter.product_m where product_index in
			(SELECT distinct(product_index) from godown.godown_order_d where order_index='$fn')   ");
			while($row=pg_fetch_object($qry))
			{
					$product_index=$row->product_index;
					$product_index.=",".$fn;
					$description=$row->description; 
					$dat_array=array($product_index,$description);
					//echo $dat_array[1];
					 array_push($push_array,$dat_array);
			}
			
			//print_r( $push_array);
			//echo $push_array[1][0];
			echo json_encode($push_array);
			//return ($ret);
			break;
	 	}*/
		case 'Load_Supplier':
		 {   
		 	$push_array=array('Load_Supplier');
			$qry=pg_query($conn,"select invoice_index,invoiceno from godown.purchase_invoice_m where comp_id='$fn'  and chqstatus='P'");
			while($row=pg_fetch_object($qry))
			{
					$invoice_index=$row->invoice_index;
					$invoiceno=$row->invoiceno; 
					$dat_array=array($invoice_index,$invoiceno);
					 array_push($push_array,$dat_array);
			}
			echo json_encode($push_array);
			break;
	 	}
		
		case 'Load_Ord_Det':
		 {   
		 
			$str="";
			$str="<table width='100%' height='75' border='0' >";
			$str.=" <tr width='100%'  bgcolor='	#B0E0E6'>";
			//$str.=" <td  colspan='4'>&nbsp; </td>";
			$str.=" </tr>";
			$str.=" <tr bgcolor='#DDDDDD'>";
			$str.=" <td width='100'>Invoice No</td>";
			$str.=" <td width='25'>Invoice Date</td>";
			$str.=" <td width='50'>Amount</td>";
			$str.=" </tr>";
			$qry=pg_query($conn,"select invoice_date,invoiceno,amount from godown.purchase_invoice_m where invoice_index=$fn");
			 $s1=1;
			while($row=pg_fetch_object($qry))
			{
					$invno=$row->invoiceno;
					$inv_date=$row->invoice_date;
					$inv_date=getdisplaydate($inv_date);
					$amnt=$row->amount;
					$str.="<tr bgcolor='#66CCFF' >";
					$str.="<td>$invno</td>";
					$str.=" <td>$inv_date</td>";
					$str.=" <td>$amnt</td>";
					$str.="  </tr>  ";			
					$s1++;
					
			}
			  $str.="</table>";
			  print("$str");
			break;

		}
		
		

		default : break ;
	}
	
?>
