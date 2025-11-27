<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$batch=trim($_GET['batch']);
	$p_id=trim($_GET['pid']);
	$countarr=array();
	
	
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$db_cur=getdbdate($curnt_date);
	$row_id=$_REQUEST['row_id'];
//	$order_qty=$_GET['order_qty'];
	//$prod_index=$_GET['prod_index'];
	
	if($p_id)
	{      $p_name=getAfield($conn,"description","parameter.product_m","where product_index='$p_id'");
			$str.="";
			$str="<table width='350' height='10' >";
			$str.=" <tr bgcolor='#87CEFA'>";
			$str.=" <td width='60' align='center' colspan='3'><font size='3'><b>$p_name</b></font></td>";
			$str.=" </tr>";
			
			$str.=" <tr bgcolor='#87CEFA'>";
			
			$str.=" <td width='60%'><font size='2'>Counter Name</font></td>";
			$str.=" <td width='20%'><font size='2'>Stock</font></td>";
			$str.=" <td width='20%'><font size='2'>R.Order</font></td>";
			$str.=" </tr>";
			$str.="</table>";
			echo $str;
			$c_index=pg_query($conn,"select counter_index from parameter.counter_m where status='C' order by counter_name asc");
			
			$s=0;
			
			while($cot=pg_fetch_object($c_index))
			{  $str1="";
			   $countarr1=$cot->counter_index;
			   //array_push($countarr,$countarr1);
			
			
			 $s++;
				   $counter_name=getAfield($conn,"counter_name","parameter.counter_m","where counter_index='$countarr1' order by counter_name asc");			
					
					$str1="<table width='350' height='10' >";
					$str1.="<tr bgcolor='#ADD8E6' >";
					$qry=pg_query($conn,"SELECT sum((counter_quantity-sales_quantity)) as total FROM godown.stock_godown_d where  counter_index='$countarr1' and stock_godown_m_index in
										 (SELECT stock_godown_m_index from godown.stock_godown_m where product_index='$p_id')");
										 
					$row=pg_fetch_object($qry);
					$Stock=$row->total; 
					if(!$Stock)
					$Stock=0;
					
					$rorder=getAfield($conn,"reorder_level","parameter.reorder_level","where counter_index='$countarr1' and product_id in
					(select product_id from parameter.product_m where product_index='$p_id')");
					
					$str1.=" <td width='60%'><font size='2'>$counter_name</font></td>";
					$str1.=" <td width='20%'><font size='2'>$Stock</font></td>";
					$str1.=" <td width='20%'><font size='2'>$rorder</font></td>";
					$str1.=" </tr>  ";
					$str1.="</table>";
					echo $str1;
					
					}
					
			}
			/*for($i=0;$i<count($countarr);$i++)
			{
			    
					
		}*/
		
	
					
				/*$qry=pg_query($conn," SELECT  product_index ,
								case when product_index is not null then (select  description from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as product,
								case when product_index is not null then (select  comp_id from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as company,
								case when product_index is not null then (select  ptype from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as ptype,
								batch_id, expiry_date, 
								quantity, sel_price,packet
								FROM godown.stock_godown_m where product_index='$p_id'  and  quantity  > 0 and  expiry_date > '$db_cur' order by  expiry_date asc ";
												
							
						$rows=pg_fetch_object($qry);
						$batch_id=$rows->batch_id;
						$product_index=$rows->product_index;
						$product_name=$rows->product;
						$product_type=$rows->ptype;
						$comp_id=$rows->company;
						$expiry_date=getdisplayexpiry($rows->expiry_date);
						$pack=$rows->packet;
						$stock=$rows->quantity;
						$sr=$rows->sel_price;
						*/
						
					
				   
			
			
							
							
							
							
							
							
							
							
			/* $qry=pg_query($conn,"select max(issue_dep_index) as issuid from godown.counter_issue_d where  product_index='$p_id' and 
			 batch_id='$batch' and  issue_index IN (select issue_index  from godown.counter_issue_m where counter_index='$countarr[$i]') ");*/s  
			/* $row=pg_fetch_object($qry);
			 $isueid=$row->issuid; 
			 if($isueid)
			 {
				 $qunty=getAfield($conn,"qty_issued","godown.counter_issue_d","where issue_dep_index='$isueid'");
				 if($qunty)
			     {
			        $s++;
			  	    $counter_name=getAfield($conn,"counter_name","parameter.counter_m","where counter_index='$countarr[$i]' 
				                   order by counter_name asc");
								   
				    $str.="<tr bgcolor='#ADD8E6' >";
					$str.=" <td><font size='3'>$s</font></td>";
					$str.="<td><font size='3'>$counter_name</font></td>";
					$str.=" <td><font size='3'>$qunty</font></td>";
					$str.=" </tr>  ";			
			   }
			 }// if($isueid)
		}		*/
		
		
		
			?>