
<?php
    include("../Functions/commonfns.php");
	if(!isset($_SESSION))  session_start();

	$conn = dbconnect();
	$fn =$_GET['funct'];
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
	/*	case 'Edit_cheque':
		 {   
		 	$push_array=array('Edit_cheque');
			$qry=pg_query($conn,"select * from accounts.cheque_d where refno_index='$fn''");
			while($row=pg_fetch_object($qry))
			{
					$refno_index=$row->refno_index;
					$refno=$row->refno; 
					$sup_id=$row->comp_id; 
					$cheqno=$row->chq_no; 
					$ch_date=$row->chq_date; 
					$ddno=$row->dd_no; 
					$ddcom=$row->commission; 
					$bank=$row->bank; 
					$is_date=$row->issue_date; 
					$amnt=$row->amount; 
					$remarks=$row->remarks; 
					$dat_array=array($refno_index,$refno,$sup_id,$cheqno,$ch_date,$ddno,$ddcom,$bank,$is_date,$amnt,$remarks);
					 array_push($push_array,$dat_array);
			}
			echo json_encode($push_array);
			// print("$GloId|@|$str|@|$totamount|@|$fn");
			break;
	 	}
	*/	
		
		case 'Load_Ord_Det':
		 {   
		     
			$str="";
			/*$str="<table width='100%' height='75' border='0' >";
			$str.=" <tr width='100%'  bgcolor='	#B0E0E6'>";
			//$str.=" <td  colspan='4'>&nbsp; </td>";
			$str.=" </tr>";
			$str.=" <tr bgcolor='#DDDDDD'>";
			$str.=" <td width='100'>Invoice No</td>";
			$str.=" <td width='25'>Invoice Date</td>";
			$str.=" <td width='50'>Amount</td>";
			$str.=" </tr>";*/
			$qry="select invoice_date,invoiceno,amount,remarks,rec_date,lrno from godown.purchase_invoice_m where invoice_index=$fn";
			$qryrslt=pg_query($conn,$qry);
			 $s1=1;
			while($row=pg_fetch_object($qryrslt))
			{
					$invno=$row->invoiceno;
					$lrno=$row->lrno;
					$inv_date=$row->invoice_date;
					$inv_date=getdisplaydate($inv_date);
					$remarks=$row->remarks;
					$recp_date=$row->rec_date;
					$recp_date=getdisplaydate($recp_date);
					$amnt=$row->amount;
					
							  
					$str="<div id='det$fn' style='height=5px;'> <table width='100%' height='75' border='0'  >";
					$str.=" <tr bgcolor='#66CCFF' hight='3'>";
					$str.=" <td width='13%'>$invno</td>";
					$str.=" <td width='10.4%'>$lrno</td>";
					$str.=" <td width='11%'>$recp_date</td>";
					$str.=" <td width='10.9%'>$inv_date</td>";
					$str.=" <td width='10.9%'>$amnt</td>";
					$str.=" <td width='21.5%'><input type='text' name='txt_payamount$fn' id='txt_payamount$fn'  onKeyPress='return FloatChecknew(event,this.value)' onchange='checkamount($amnt)'/></td>";
					//$str.=" <td width='28%'>$remarks</td>";
					$str.=" <td width='35%'><textarea name='txt_remarks$fn' id='txt_remarks$fn' cols='10' rows='1'></textarea></td>";
					$str.="  </tr>  ";			
					$s1++;
					
			}
                 
			  $str.="</table></div>";
			  //$totamount=1;
			 $totamount=$totamount+$amnt;
			  print("$GloId|@|$str|@|$totamount|@|$fn");
			break;

		}
		
		

		default : break ;
	}
	
?>
