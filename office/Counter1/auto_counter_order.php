<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Godown/mcpmscost.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurDatedb=date('Y-m-d');
	$CurUsId=getCurUserId(); 
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
	}
	if($counter_indx)
	$counter_indx=$counter_indx;
	else
	$counter_indx=8;
	
	///////////////////////////////////////////////////////for privilage/////////////////////////
	$roleid=$_SESSION['user_role']; 
	//$encripted_menuidies=$_REQUEST['pstr'];
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_cntr'];
	$_SESSION['pster_cntr']=$encripted_menuidies; 
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	//$flagfunc=1;
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	//echo $approvfunc;
	$intend_code=getnextintend($conn);
	$sup_id=isset($_POST['HdnSupIndex']) && trim($_POST['HdnSupIndex'] )? $_POST['HdnSupIndex'] :'0';
	$pstr=isset($_POST['Hdnpstr']) && trim($_POST['Hdnpstr'] )? $_POST['Hdnpstr'] :'0';
	$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$sup_id'");
	//$sup_id=getAfield($conn,"sup_id","parameter.supplier_m","where sup_index=$sup_index");
	//echo $sup_index;
	//echo $today = date("Y-m-d H:i:s");
	
		
		//LOCK TABLE films IN SHARE MODE; for lock
		if($_POST['pogen']=="Create CO")
		{
				//print $encripted_menuidies;
				/*print("<script>alert('Product Ordering Success');  </script>");*/
				$_SESSION['supid']=$sup_id;
				/*print("<script> window.parent.location.href='auto_purchase_order.php?pastr='$encripted_menuidies;</script>");*/
				//$pstr=111;
				print("<meta http-equiv='refresh' content='0;url=auto_counter_indent.php?pstr=$pstr'".$pstr.">");
				/*print("<meta http-equiv='refresh' content='0';url='auto_purchase_order.php?pstr='1>");	
				print("<script> document.frm.action=auto_purchase_order.php</script>");*/
			
		}
		
////////////////////for pagination////////////////////////////////////////////////////////////////////////////////////////
	$FromSelVal=isset($_REQUEST['hidFromSel']) && $_REQUEST['hidFromSel'] ? $_REQUEST['hidFromSel'] : 0; 
	$GgloSel=isset($_REQUEST['gloSel']) && $_REQUEST['gloSel'] ? $_REQUEST['gloSel'] : ""; 
	$FirstReg=isset($_REQUEST['txtEntVal']) && $_REQUEST['txtEntVal'] ? $_REQUEST['txtEntVal'] : 0;
	
	
	$ActType=isset($_REQUEST['radioacttype']) && $_REQUEST['radioacttype'] ? $_REQUEST['radioacttype'] : "";
	
	if(isset($_REQUEST['cmbmaxrowdisplay']))
	{
		$_SESSION['maxrowdisplay']=$_REQUEST['cmbmaxrowdisplay'];
	}
	else
	{
	  $_SESSION['maxrowdisplay']=10;
	}
	
	$Lmt=$_SESSION['maxrowdisplay'];
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

?>
<html>
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<head>
	<title>Govt.Medical College Hospital</title>
	
	<script>
		
		function gotopo(supindex)
		{    //alert('haiii');
		     //alert(supindex);
		     var pstr=document.getElementById("pstr").value;
			 document.getElementById("HdnSupIndex").value=supindex;
			 return true;
		}
		
	</script>
	
	
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
	<style type="text/css">
	.mandatory
	{
		color:red;
	}
	.fontsup
	{
	font:Arial, Helvetica, sans-serif;
	color:#990000;
	size:12px;
		
		
	}
	</style>
</head>
<body>
	<form id="frm" name="frm" method="post" action="">
	<div id="loading" align="center" style=" 
		   width: 100%;
		   height: 100%;
		   top: 0px;
		   left: 0px;
		   position: fixed;
		   display: none;
		   opacity: 0.7;
		   background-color: #fff;
		   z-index: 100;
		   text-align: center;" > 
	  <p align="center" style="font-size: large; top:50px; left:30px;">
	
		<img align="" src="../images/processing.gif" width="5%" height="5%" style="position: absolute;
  top: 350px;
  left: 520px;
  z-index: 100; ">
		
	  </p>
</div>
	<?php
	MasterPageHeader("../");

	?>
	<br><br><br><br>
	<?php
	if($flagfunc)
	{
	?>
	<input type="hidden" name="order_index" id="order_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="cost_hid" id="cost_hid" value="">
	<input type="hidden" name="delt_hid" id="delt_hid" value="">
	<input type="hidden" name="pstr" id="pstr" value="<?php print($encripted_menuidies)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="hiddeleteval" id="hiddeleteval" value="<?php print($deletefunc)?>">
	<input type="hidden" name="hidaprvval" id="hidaprvval" value="<?php print($approvfunc)?>">
	<input type="hidden" name="pdtindex" id="pdtindex" value="">
	
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>AUTOMATIC COUNTER INDENT DETAILS</b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<div id="date_div" style="display:block; ">
		<table width="100%" height="49" border="0">
		<tr bgcolor="#F6F6F6">
		<!--<td colspan="4" align="left"  class="font2m">&nbsp;&nbsp;&nbsp;<?php print("<img width=\"10\" style=\"cursor:pointer\" src=\"../images/tick.png\"  border=0 />");?>Intend Created</td>-->
		  </tr>
		  <tr>
				
		<!--<td colspan="3" align="right"><a href=<?php print("auto_counter_indent.php?pstr=$encripted_menuidies");?>><img src="../images/green_rightarrow.gif" width="20" border="0" title="go to automatic po list"></a></td>-->
		 		 <td></td>
		  	</tr>
		<tr bgcolor="#F6F6F6">
			<td width="23%" align="center" class="tdtr1s">Product Name </td>
			<td width="19%" align="center" class="tdtr1s">Counter Re-Order Level </td>
			<td width="14%" align="center" class="tdtr1s">Counter Stock </td>
			<td width="14%" align="center" class="tdtr1s"></td>
			
		</tr>
        
		<?php
		
		
		$SelSupp="select comp_index,company_name from parameter.company_m 
                  where comp_index in(select comp_index from parameter.product_m 
                  where reorder_counter>0 and 
                  product_index in(SELECT a.product_index from   godown.stock_godown_m as 
				  a,godown.stock_godown_d as b,parameter.product_m as c
				  where a.stock_godown_m_index=b.stock_godown_m_index and  a.product_index=c.product_index and 
				  a.expiry_date>'$CurDatedb' and a.product_index not in(select product_index from 
				  counter.counter_order_d where autopostatus=1)))";
				  //and  	(b.counter_quantity-b.sales_quantity)>0  and c.reorder_counter>=(b.counter_quantity-b.sales_quantity) 
				 // and b.counter_index=$counter_indx)
				  
			$ExcSup=pg_query($conn,$SelSupp);
			while($supRows=pg_fetch_object($ExcSup))
			{
			    $Comp_index=$supRows->comp_index;
				$Supname=$supRows->company_name;
				$sup_index=$supRows->sup_index;
		 
				   
					/*echo  $qry_pro="SELECT a.product_index from   godown.stock_godown_m as a,godown.stock_godown_d as b,parameter.product_m as c 
					 where a.stock_godown_m_index=b.stock_godown_m_index and  a.product_index=c.product_index and  a.expiry_date>
					 '$CurDatedb' and a.product_index not in(select product_index from counter.counter_order_d where autopostatus=1) 
					 and (b.counter_quantity-b.sales_quantity)>0 and c.reorder_counter>=(b.counter_quantity-b.sales_quantity) 
					 and b.counter_index=$counter_indx  and c.comp_index=$Comp_index group by a.product_index order by a.product_index";
					 */
					/*$qry_pro=" SELECT a.product_index from godown.stock_godown_m as a,godown.stock_godown_d as b,parameter.product_m as 
					c where a.stock_godown_m_index=b.stock_godown_m_index and a.product_index=c.product_index and a.expiry_date> '$CurDatedb' 
					and a.product_index not in(select product_index from counter.counter_order_d where autopostatus=1) and (b.counter_quantity-b.sales_quantity)>0 and 
					c.reorder_counter>(select sum(counter_quantity-sales_quantity) 
					from godown.stock_godown_d where stock_godown_m_index IN(select stock_godown_m_index from godown.stock_godown_m where 
					product_index=a.product_index)) and b.counter_index=$counter_indx and c.comp_index=$Comp_index group by a.product_index order by a.product_index";/ *//////////////commented on 20-07-2017

					 $qry_pro=" SELECT a.product_index from godown.stock_godown_m as a,godown.stock_godown_d as b,parameter.product_m as 
					c where a.stock_godown_m_index=b.stock_godown_m_index and a.product_index=c.product_index and a.expiry_date> '$CurDatedb' 
					and a.product_index not in(select product_index from counter.counter_order_d where autopostatus=1) and (b.counter_quantity-b.sales_quantity)>0 and 
					c.reorder_counter>(select sum(counter_quantity-sales_quantity) 
					from godown.stock_godown_d where counter_index= $counter_indx and stock_godown_m_index IN(select stock_godown_m_index from godown.stock_godown_m where 
					product_index=a.product_index)) and b.counter_index=$counter_indx and c.comp_index=$Comp_index group by a.product_index order by a.product_index";
					 $sql_pro=pg_query($conn,$qry_pro);
					 $numRows=pg_num_rows($sql_pro);
					 if($numRows)
					 {
						 $im=1;
						$vlaid="";
					print("<tr  bgcolor=\"#FFEEEE\">");
		        	print("<td colspan=\"3\" align=\"left\" class=\"tdtr1s\"><font class=\"fontsup\">Company: $Supname</font></td><td  align=\"left\" class=\"tdtr1s\"><input type='submit' name='pogen' id='pogen' value='Create CO'  onClick=\"return gotopo($Comp_index);\"> </td>");print(" </tr>");
					  
					while($prodct=pg_fetch_object($sql_pro))
					{
					 $product_index=$prodct->product_index;
					 $description=$prodct->description;
					 $reorder_counter=$prodct->reorder_counter;
							
					//$CounterStock=get_Counter_stock_new($conn,$product_index,$counter_indx);
					//  if($CounterStock<0 || !$CounterStock || $CounterStock==0) $CounterStock=0;
					$CounterStock=getAfield($conn,"sum(counter_quantity-sales_quantity)","godown.stock_godown_d"," where counter_index='$counter_indx' and stock_godown_m_index in (select stock_godown_m_index from godown.stock_godown_m where product_index=$product_index)");
					if($product_index)
				    {
							
							//$poStatus=getAfield($conn,"autopostatus","counter.counter_order_d","where product_index=$product_index
							 //and autopostatus=1");
							
							/*$poStatus=getAfield($conn,"autopostatus","counter.counter_order_d","where product_index=$product_index
							 and autopostatus=1 and corder_index in (select corder_index from counter.counter_order_m where autopostatus=1)");
							 $po_order=getAfield($conn,"corder_id","counter.counter_order_m","where corder_index in(select corder_index from counter.counter_order_d where product_index=$product_index) and autopostatus=1");
							$po_orderdate=getAfield($conn,"corder_date","counter.counter_order_m","where corder_index in(select corder_index from counter.counter_order_d where product_index=$product_index) and autopostatus=1");
							if($po_orderdate)
							{
							$po_dateisp=getdisplaydate($po_orderdate);
							}
							if($poStatus==1)
							{
							  $Postr="$po_order $po_dateisp";
							  $strstatus="<img width=\"10\" style=\"cursor:pointer\" src=\"../images/tick.png\" 
							   border='0' title=\"$Postr\" />";
							}
							else
							{
							 $strstatus="";
							}
						*/
						  $SelQ="select reorder_counter,description,ptype,comp_id,sum(case_qty) as case_qty from parameter.product_m where product_index=$product_index group by product_index order by product_index";
						  $ExcQ=pg_query($conn,$SelQ);
						  $Res=pg_fetch_object($ExcQ);
						  $description=trim($Res->description);
						  $ptype=$Res->ptype;
						  $company=$Res->comp_id;
						  $case_qty=$Res->case_qty;
						  $reorder_counter=$Res->reorder_counter;
						  $MaxExpQ="select max(expiry_date) as expdate from godown.stock_godown_m where product_index=$product_index group by product_index";
						  $ExcQ=pg_query($conn,$MaxExpQ);
						  $ExpRows=pg_fetch_object($ExcQ);
						  $Expdatedb=$ExpRows->expdate;
						  if($Expdatedb)
						  $batch=trim(getAfield($conn,"batch_id","godown.stock_godown_m","where product_index=$product_index and expiry_date='$Expdatedb'"));
						  
						//  $batch=$Res->batch_id;
						
					}
						
						//if($reorder_counter>$CounterStock)  $Qty=$reorder_counter-$CounterStock;
						//else $Qty=0;
						 $Qty=$CounterStock;
			
						/*if($poStatus==1)
							{
							  $Postr="$po_order $po_dateisp";
							 $strstatus="<img width=\"10\" style=\"cursor:pointer\" src=\"../images/tick.png\"  border='0' title=\"$Postr\" />";
							}
							else
							{
							$strstatus="";
							}*/
			?>
			
		<tr>
		  <td align="left" class="tdtr1"><?php print($description);?>&nbsp;&nbsp;&nbsp;&nbsp;<?php print($strstatus);?></td>
		  <td align="center"><?php print($reorder_counter); ?></td>
		  <td align="center"><?php print($Qty); ?></td>
		  <td align="center">&nbsp;</td>
		  
		</tr>
		  <?php 
		  $i++;
		 }////while($prodct=pg_fetch_array($ExcQ))
		}//if($NumRows>0)
	}///while($supRows=pg_fetch_object($ExcSup))
	?>
		</table>
		</div>
		
    </fieldset></td>
   <td width="2%" colspan="2"><input type="hidden" id="HdnSupIndex" name="HdnSupIndex" value="<?php print($sup_id);?>"><input type="hidden" id="Hdnpstr" name="Hdnpstr" value="<?php print($encripted_menuidies);?>"></td>
  </tr>
  
	  <tr>
		<td class="labels">&nbsp;</td>
    <td colspan="2"></td>
  	</tr>
	  </table>
		</form>
	<?php 
	}
	else
	{
	print("<script>alert('Not Sufficient Privilege!!');</script>");
	}
	?>
</body>
</html>
<?php
	///////////////Get Next Intend Number/////////////////////////////////////////////////////////////////////////////////////////
	function getnextintend($conn)
	{
		$cryr=date('y');
		$rslt=pg_query($conn,"select max(order_index) as order from godown.godown_order_m where created=(select max(created) from godown.godown_order_m)");
		$myRow=pg_fetch_object($rslt);
		if($myRow)
		{
			$order_indx=$myRow->order;
			if($order_indx)
			{
				$order_id=getAfield($conn,"order_id","godown.godown_order_m","where order_index=$order_indx");
				$id=explode("/", $order_id);
				if($cryr==$id[3])
				{
					$nxtid=$id[0]+1;
					$nxt_intnt_id=$nxtid.'/CP/MCH/'.$cryr;
				}
				else
				{
					$nxtid=1;
					$nxt_intnt_id=$nxtid.'/CP/MCH/'.$cryr;
				}
			}
			else
			{
				$nxtid=1;
				$nxt_intnt_id=$nxtid.'/CP/MCH/'.$cryr;
			}
		}
		
		return($nxt_intnt_id);
	}
	
?>