<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	//$batch=trim($_GET['batch']);
	$p_name=trim($_REQUEST['p_index']);
	$ptype=trim($_REQUEST['p_type']);
	$comp_id=trim($_REQUEST['comp_id']);
	$countarr=array();
	
	
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$db_cur=getdbdate($curnt_date);
	$row_id=$_REQUEST['row_id'];
	
	if($ptype=='')
	{
		$p_id=getAfield($conn,"product_index","parameter.product_m","where description='$p_name' and comp_id='$comp_id'");	
	} 
	else
	{			 
		$p_id=getAfield($conn,"product_index","parameter.product_m","where description='$p_name'  and ptype='$ptype' and comp_id='$comp_id'");	
	}
	
//	$order_qty=$_GET['order_qty'];
	//$prod_index=$_GET['prod_index'];
	
	if($p_id)
	{      $p_name=getAfield($conn,"description","parameter.product_m","where product_index='$p_id'");
			$str.="";
			$str="<table width='450' height='10' >";
			$str.=" <tr bgcolor=''>";
			$str.=" <td width='60' align='center' colspan='3'><font size='3' color='#d622d6'><b>$p_name</b></font></td>";
			$str.=" </tr>";
			
			$str.=" <tr bgcolor=''>";
			
			$str.=" <td width='60%'><font size='2' color='#dd4c04'>Counter Name</font></td>";
			$str.=" <td width='20%'><font size='2' color='#dd4c04'>Stock</font></td>";
			$str.=" <td width='20%'><font size='2' color='#dd4c04'>Reorder</font></td>";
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
				   $counter_name=getAfield($conn,"counter_name","parameter.counter_m","where counter_index='$countarr1' ");			
					
					$str1="<table width='450' height='10' >";
					$str1.="<tr bgcolor='' >";
					/*$qry=pg_query($conn,"SELECT sum(counter_quantity-sales_quantity) as total FROM godown.stock_godown_d where  counter_index='$countarr1' and stock_godown_m_index in
										 (SELECT stock_godown_m_index from godown.stock_godown_m where product_index='$p_id')");*/
					$Stock=getAfield($conn,"sum(counter_quantity-sales_quantity)","godown.stock_godown_d"," where counter_index='$countarr1' and counter_quantity>sales_quantity and stock_godown_m_index in
					 (select stock_godown_m_index from godown.stock_godown_m where product_index=$p_id)");
										 /*$row=pg_fetch_object($qry);
										 $Stock=$row->total; */
										 if(!$Stock)
										 $Stock=0;
										 else
										 $Stock=$Stock;
					$reorder_level=getAfield($conn,"reorder_level","parameter.reorder_level"," where counter_index='$countarr1' and product_id in
					 (select product_id from parameter.product_m where product_index=$p_id)");
					 
					
					$str1.=" <td width='60%'><font size='2' color='#720404'>$counter_name</font></td>";
					 if($Stock>$reorder_level)
					 {
					  $str1.=" <td width='20%'><font size='2'  color='#17e87c'><b>$Stock</font></td>";
					  $str1.=" <td width='20%'><font size='2'  color='#17e87c'><b>$reorder_level</font></td>";
					 }
					 else
					 {
					 $str1.=" <td width='20%'><font size='2'  color='#0a1f87'><b>$Stock</font></td>";
					 $str1.=" <td width='20%'><font size='2'  color='#0a1f87'><b>$reorder_level</font></td>";
					 }
		
					
					
					$str1.=" </tr>  ";
					$str1.="</table>";
					echo $str1;
					
					}
					$godown_stock=getAfield($conn,"sum(quantity)","godown.stock_godown_m"," where product_index=$p_id");
					
					
					$str1="<table width='450' height='10' >";
					$str1.="<tr bgcolor='' >";
					$str1.=" <td width='60%'><font size='2' color='#720404'>Godown</font></td>";
					$str1.=" <td width='20%'><font size='2'  color='#17e87c'><b>$godown_stock</font></td>";
					$str1.=" <td width='20%'><font size='2'  color='#17e87c'><b>&nbsp;</font></td>";
					$str1.=" </tr>  ";
					$str1.="</table>";
					echo $str1;
					
			}
			
		
		
		
			?>