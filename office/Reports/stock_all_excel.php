<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();
$select_field=$_REQUEST['search_val']; 
$CRate_permission=$_REQUEST['CRate_permission']; 
$key_wrd=$_REQUEST['keywrd'];
$qry_newprd=$_SESSION['main_qry'];
$title_stock=$_SESSION['title_exhast'];
//$counter_index=$_REQUEST['counter_index'];
$fields_qry=$_SESSION['fields_qry'] ;
$counter_index=$_SESSION['co'] ;
//$select_field=$_SESSION['select_field'] ;
//$key_wrd=$_SESSION['key_wrd'];

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'current_stock'.".xls");

 
?>
<table border=1><tr><td scope="col"><table border=1><tr><td scope="col"><table border=1>
  <tr>
    <td colspan="21"><h2>HDS Paying Counter</h2></td>
  </tr>
  <tr>
    <td colspan="21"><h3>Stock At All Locations</h3></td>
  </tr>
  <tr>
    <td colspan="21"><h3><?php echo $title_stock ?></h3></td>
  </tr>
  <tr  class ="search_result_tbl" >
  	<th width="6%" scope="col">SL.No.</th>
    <th width="18%" scope="col">Item Name</th>
    <th width="4%" scope="col">Type</th>
    <th width="20%" scope="col">Chemical</th>
    <th width="11%" scope="col">Mfgr</th>
    <th width="5%" scope="col">Batch</th>
    <th width="6%" scope="col">Expiry</th>
    <?php
		if(!$counter_index)
		{
			$dis_fields = pg_query($conn,$fields_qry);
			while($row2 = pg_fetch_object($dis_fields))
			{
	?>
        <th width="4%" scope="col"><?php echo $row2 -> counter_short ;?></th>
	<?php
		   }///while
		   pg_free_result( $dis_fields);
    ?>
	<th width="4%" scope="col">Total</th>
	<th width="10%" scope="col">Gdn.Re.Ord.</th>
	<th width="11%" scope="col">Count.Re.Ord.</th>
	<?php 
	}
	?>
		<?php 
		if($CRate_permission==1)
		{
		?>
    <th width="4%" scope="col">CR</th>
    <?php 
  	}
  	?>
    <th width="4%" scope="col">SR</th>
    <th width="4%" scope="col">MRP</th>
  </tr>
    <?php 
				
		
	/* if($counter_index )
	  {
	  $data_qry = "SELECT stock_godown_m_index, product_index, 
  							case when product_index is not null then
							(select description from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as product , 
  							case when product_index is not null then
							(select ptype from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as ptype, 
  							case when product_index is not null then
							(select chemical_name from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as chemical_name, 
  							case when product_index is not null then
							(select comp_index from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as comp_index,
							batch_id, expiry_date,
							sel_price,  cr, mrp";
							
							
							if($counter_index && $counter_index == 1) ////case of godown
							{
									$data_qry .= " ,quantity ,case when product_index is not null then
									(select reorder_godown from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
									end as reorder_godown";
							}
							else  //////////////////case of counters
							{
									$data_qry .= " ,case when stock_godown_m_index is not null then
									(SELECT  counter_quantity from godown.stock_godown_d where stock_godown_m_index = godown.stock_godown_m.stock_godown_m_index and counter_index = $counter_index )
									 end as counter_quantity,case when product_index is not null then
									(select reorder_counter from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
									end as reorder_counter";
							}
							$data_qry .=" FROM godown.stock_godown_m ";
		}
		else
		{
				$data_qry = "SELECT stock_godown_m_index, product_index, 
  							case when product_index is not null then
							(select description from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as product , 
  							case when product_index is not null then
							(select ptype from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as ptype, 
  							case when product_index is not null then
							(select chemical_name from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as chemical_name, 
  							case when product_index is not null then
							(select comp_index from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as comp_index,
							batch_id, expiry_date,
							sel_price,  cr, mrp,
							case when product_index is not null then
									(select reorder_godown from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
									end as reorder_godown,case when product_index is not null then
									(select reorder_counter from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
									end as reorder_counter ,tot_quantity
									 ";
									 $dis_fields = pg_query($conn,$fields_qry);
							while($row3 = pg_fetch_object($dis_fields))
							{
									$counter_index2 = $row3 -> counter_index;
									$counter_id = $row3 -> counter_id;
									if($counter_index2 == 1)
									{
											$data_qry .= " ,quantity as  $counter_id";
									}
									else
									{
									$data_qry .= "  ,case when stock_godown_m_index is not null then
									(SELECT  counter_quantity from godown.stock_godown_d where stock_godown_m_index = godown.stock_godown_m.stock_godown_m_index and counter_index = $counter_index2 )
									 end as $counter_id ";
									 }
							}
							pg_free_result( $dis_fields);
							 $data_qry .=" FROM godown.stock_godown_m  ";
		}*/
		if(!$counter_index )
 		 {
   			 $data_qry = "SELECT  distinct product_index,batch_id, expiry_date,sel_price,cr, mrp FROM godown.stock_godown_m   ";
 		 }
		 if($select_field)
		{
				switch($select_field)
				{
						case "2" :
						{
							$data_qry .="  where product_index in(select product_index from parameter.product_m where lower(description) like lower('$key_wrd' )) ";
							break;
						}
						case "3" :
						{
							$data_qry .="  where product_index in(select product_index from parameter.product_m where lower(ptype) like lower('$key_wrd' )) ";
							break;
						}
						case "4" :
						{
							$data_qry .="  where product_index in(select product_index from parameter.product_m where lower(chemical_name) like lower('$key_wrd' )) ";
							break;
						}
						/*case "5" :
						{
							$data_qry .="  where product_index in(select product_index from parameter.product_m where comp_index in ( select comp_index from parameter.company_m where lower(comp_id) like lower('$key_wrd' ))) ";
							break;
						}*/
						 case "5" :
						 {
								$data_qry="SELECT 
						product_index,
						case when product_index is not null then (select description from parameter.product_m as a where a.product_index=godown.stock_godown_m.product_index)end as product,
						batch_id, expiry_date,sel_price,packet,cr, mrp FROM  godown.stock_godown_m where product_index in(select product_index from parameter.product_m where comp_index in
						 (select comp_index from parameter.company_m where lower(comp_id) like lower('$key_wrd' ) ) ) order by product";
								$flag=5;
								break;
						 }
						 
						/*case "batch" :
						{
							$data_qry .="  where batch_id  lower(batch_id) like lower('$key_wrd%' ) ";
							break;
						}
						case "exp" :
						{
							$data_qry .="  where to_char(expiry_date,'mm/yyyy')  like lower('$key_wrd%' ) ";
							break;
						}
						*/
						
						default : break;
				}
				
		} 
	$TotalRows=pg_num_rows(pg_query($conn,$data_qry));//gi     
	
  if($flag!=5)
	{
     $data_qry=$data_qry."order by product_index,expiry_date";	
   }
	
	$rslt = pg_query($conn,$data_qry);
if($TotalRows)
{								                    
	 if(pg_num_rows($rslt))
 {
        $SlNo=1;//gi
		
		while($rslt_row = pg_fetch_object($rslt))
		{	
			$product_index=$rslt_row -> product_index;
			$batch_id = trim($rslt_row -> batch_id);
			 $expiry_date1= $rslt_row -> expiry_date;
		    $expiry_date = getdisplayexpiry($rslt_row -> expiry_date);
			 $sel_price_act = $rslt_row -> sel_price;
		    if(!$counter_index)
			{
				$total=0;
				$dis_fields = pg_query($conn,$fields_qry);
				 $str="";
				while($row4 = pg_fetch_object($dis_fields))
				{   
				  
				   $counter_id=strtolower( $row4 ->counter_id );
				   $cindex=$row4 ->counter_index;
				   if($cindex==1)
				   {
					 $counter_qty=getAfield($conn,"sum(quantity)","godown.stock_godown_m","where product_index ='$product_index' and 
					 batch_id='$batch_id' and expiry_date='$expiry_date1' and sel_price='$sel_price_act' ");
					 if(!$counter_qty)$counter_qty=0;
					 $total=$total+$counter_qty;
				   }
				   else
				   {
					 $counter_qty=getAfield($conn,"sum(counter_quantity-sales_quantity)","godown.stock_godown_d",
					 "where counter_index =$cindex and stock_godown_m_index  IN( select stock_godown_m_index from  
					 godown.stock_godown_m  where product_index ='$product_index' and 
					 batch_id='$batch_id' and expiry_date='$expiry_date1' and sel_price='$sel_price_act')"); 
					 if(!$counter_qty)$counter_qty=0;
					 $total=$total+$counter_qty;
				   }
				  
					  $str.="<td scope='col'>$counter_qty</td>";
				  
				}//while
				
				pg_free_result( $dis_fields); 
				if( $total>0)
				{
				  $sql=pg_query($conn," select * from parameter.product_m where  product_index='$product_index'");
				  $re=pg_fetch_object($sql);
				  
					$product=$re->description;
				  $ptype = $re -> ptype;
				  $chemical_name = $re -> chemical_name;
				  $comp_index = $re -> comp_index;
				  $comp_name = getAfield($conn,"comp_id","parameter.company_m","where comp_index = $comp_index ");
				  $reorder_godown =$re ->reorder_godown;
				  $reorder_counter =$re ->reorder_counter;
					$gst_rate=getAfield($conn,"(cgst::float+sgst::float+igst::float+ugst::float)","godown.purchase_invoice_d","where  product_index = $product_index and batch_id = '$batch_id'  " );	
				  $sel_price = $rslt_row -> sel_price;
				    $sel_price_gst1= $sel_price+( $sel_price * $gst_rate/100);
				  $sel_price_gst=round($sel_price_gst1,2);
				  $cr = $rslt_row -> cr;
				  $mrp = $rslt_row -> mrp;
				
				
          ?>  
		
						<tr>
							<td scope="col"><?php echo $SlNo;?></td>
							<td scope="col"><?php echo $product;?></td>
							<td scope="col"><?php echo $ptype; ?></td>
							<td scope="col"><?php echo $chemical_name;?></td>
							<td scope="col"><?php echo $comp_name;?></td>
							<td scope="col"><?php echo $batch_id;?></td>
							<td scope="col"><?php echo $expiry_date;?></td>
							<?php  echo $str; ?>
							<td scope="col"><?php echo $total;?></td>
							<td scope="col"><?php echo $reorder_godown;?></td>
							<td scope="col"><?php echo $reorder_counter;?></td>
							<?php 
							if($CRate_permission==1)
							{
							?>
							<td scope="col"><?php echo $cr;?></td>
							<?php
							}
							?>
							<td scope="col"><?php echo $sel_price_gst;?></td>
							<td scope="col"><?php echo $mrp;?></td>
						</tr>
<?php 
     $str="";
	  $SlNo++;
	  
	}
  }
 
}//while
}
  else
  {?>
  <tr>
    <td colspan ="50" align="center">Nothing to Display</td>
  </tr>
  <?php 
  		
  }
}
		?>
  <?php
		

		?>
</table></td>
    </tr>
</table></td>
</table>
