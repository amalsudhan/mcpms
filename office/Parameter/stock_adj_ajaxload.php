<?php
    include("../Functions/commonfns.php");
	if(!isset($_SESSION))  session_start();

	$conn = dbconnect();
	$fn =	$_GET['funct'];
	$GloId = $_GET['dat'];
	$RetStr="$GloId|";
	$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	//$counter_indx=8;
	if($counter_indx)
	$counter_indx=$counter_indx;
	else
	$counter_indx=8;
	
	switch($GloId)
	{
		
		case 'Edit_stock_adj':
		 {  
		 	
			if($fn)
			{
				$SQR=pg_query($conn,"select * from godown.san_m where san_index=$fn");
					
					if($SQR)
					{
						if($rows=pg_fetch_object($SQR))
						{
							$san_index=$rows->san_index;
							$san_id=$rows->san_id;
							$san_date=$rows->san_date;
							$dis_san_dat=getdisplaydate($san_date);
							$cto_index=$rows->counter_index;
							$remarks=$rows->remarks;
														
							$loopm=$san_index."|~%|~".$san_id."|~%|~".$dis_san_dat."|~%|~".$cto_index."|~%|~".$remarks;
							$SQR_sub=pg_query($conn,"select * from godown.san_d  where san_index='$fn' order by san_dep_index");
							if($SQR_sub)
							{
								while($row_s=pg_fetch_object($SQR_sub))
								{
									$san_dep_index=$row_s->san_dep_index;
									$product_index=$row_s->product_index;
									$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
									$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
									$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
									$batch_id=trim($row_s->batch_id);
									$expiry_date=$row_s->expiry_date;
									$dis_expire=getdisplaydate($expiry_date);
									$srnew=$row_s->sr;
									$stock_godown_m_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch_id' and sel_price='$srnew'");
									//if($cto_index==1)
									//$stock=getAfield($conn,"quantity","godown.stock_godown_m","where stock_godown_m_index =$stock_godown_m_index");
									//else
									//$stock=getAfield($conn,"counter_quantity-sales_quantity","godown.stock_godown_d","where stock_godown_m_index =$stock_godown_m_index and counter_index='$cto_index'");
									$stock=$row_s->qty_recorded;
									$actaul_qty=$row_s->actual_qty;
									//$stock=$stock_godown_m_index;
									$loopd.=$description."|~%|~".$ptype."|~%|~".$comp_id."|~%|~".$batch_id."|~%|~".$dis_expire."|~%|~".$srnew."|~%|~".$stock."|~%|~".$actaul_qty."|~%|~".$san_dep_index."|*%|*";
								}
							}
							
						}
						
						
					}
				
				
			}
			print("$GloId|@|$loopm|@|$loopd");
			break;
	 	}
		
		
		default : break ;
	}		
	
	
?>
