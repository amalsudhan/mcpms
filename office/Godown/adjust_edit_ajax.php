<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =$_GET['condition'];
	$id=$_GET['id'];
	//$extra = $_GET['extra'];

	$push_array=array();
	switch($condition)
	{
		case 'Load_Refund_Items':
		{   
					break;
		}
		case 'LoadBillDate':
		{   
					$push_array=array("LoadBillDate");
					
					
					
				   $QRY =pg_query($conn,"SELECT invoice_index, invoiceno, invoice_date,sup_index, supplier, adj_amount,amount
						                 FROM godown.purchase_invoice_m where invoiceno='$id'");
				   if(pg_num_rows($QRY))
					{
							while($row=pg_fetch_object($QRY))
							{
									
									$invoiceno = $row ->invoiceno;
									$invoice_index = $row -> invoice_index;
									//$invoice_date = $row -> invoice_date;
									//$sup_index = $row ->invoice_date;
									//$supplier = trim$row -> supplier;
									$adj_amount = $row ->adj_amount;
									$amount = $row ->amount;									
									$Payable_amount=$amount-$adj_amount;
									$Payable_amount=round(($Payable_amount),2);
									
									
									$array =  array($invoiceno, $adj_amount,$invoice_index,$amount,$Payable_amount);
									array_push($push_array,$array);
							}
					}
					else
					{
							$array = array ("EMPTY");
							array_push($push_array,$array);
					}
					
									
					break;
		}
		
		default : break ;
	}		
	echo json_encode($push_array);
	
?>
