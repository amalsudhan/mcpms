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
	$counter_index = $_SESSION['counter_id'];
	if(!$counter_index)  $counter_index=0;
	///////////////////////////////////////////////////////for privilage/////////////////////////
	$roleid=$_SESSION['user_role']; 
	$encripted_menuidies=$_REQUEST['pstr']; 
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	//$flagfunc=0;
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
		if($_POST['pogen']=="Create PO")
		{
				//print $encripted_menuidies;
				/*print("<script>alert('Product Ordering Success');  </script>");*/
				$_SESSION['supid']=$sup_id;
				/*print("<script> window.parent.location.href='auto_purchase_order.php?pastr='$encripted_menuidies;</script>");*/
				//$pstr=111;
				print("<meta http-equiv='refresh' content='0;url=auto_purchase_order.php?pstr=$pstr'".$pstr.">");
				/*print("<meta http-equiv='refresh' content='0';url='auto_purchase_order.php?pstr='1>");	
				print("<script> document.frm.action=auto_purchase_order.php</script>");*/
			
		}
		if($_POST['po_go']=="GO")
		{
				
				print("<meta http-equiv='refresh' content='0;url=auto_purchase_order.php");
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
		{
			// alert(supindex);
		     var pstr=document.getElementById("pstr").value;
			 document.getElementById("HdnSupIndex").value=supindex;
			 return true;
			//document.frm.action='auto_purchase_order.php?supindex='+supindex+'&pstr='+pstr;
			//window.open('add_company_pdf.php?categ='+categ+'&type='+type+'&svalue='+svalue);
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
			<td colspan="3" align="center"><b>AUTOMATIC PURCHASE ORDER GENERATION </b></td>
			<td colspan="5" ><legend>Purchase Details</legend><a href=<?php print("auto_purchase_order.php?pstr=$encripted_menuidies");?>><img src="../images/images_right_arrow.jpeg" width="20" border="0" title="go to purchase order details"></a></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<div id="date_div" style="display:block; ">
		<table width="100%" height="49" border="0">
		<tr bgcolor="#F6F6F6">
		 <!-- <td colspan="6" align="left"  class="font2m">&nbsp;&nbsp;&nbsp;<?php print("<img width=\"10\" style=\"cursor:pointer\" src=\"../images/tick.png\"  border=0 />");?>     Intend Created</td>-->
		  </tr>
		<tr bgcolor="#F6F6F6">
			<td width="23%" align="center" class="tdtr1s">Product Description </td>
			<!--<td width="19%" align="center" class="tdtr1s">Godown Re-Order Level </td>
			<td width="14%" align="center" class="tdtr1s">Godown Stock </td>
			<td width="14%" align="center" class="tdtr1s">Counter Re-Order Level </td>
			<td width="22%" align="center" class="tdtr1s">Counter Stock</td>-->
			<?php
						$fields_qry = "select counter_short,counter_index from parameter.counter_short ";
						$fields_qry .= "  where counter_index  in (select counter_index from parameter.counter_m where  counter_index!=1) ";
						$fields_qry .= " order by  counter_index asc";			
						$dis_fields = pg_query($conn,$fields_qry);
						while($row2 = pg_fetch_object($dis_fields))
							{
								?>
								<td width="10" class="tdtr1s" align="center"><?php echo $row2 -> counter_short ;?></td>	
								<?php
							 }
		                 pg_free_result( $dis_fields);
		   
		   
			?>
			<td width="22%" align="center" class="tdtr1s">Total</td>
			<td width="22%" align="center" class="tdtr1s">&nbsp;</td>
			</tr>
			<?php //select supplier_name,sup_index from parameter.supplier_m order by supplier_name ascand reorder_godown>=(select sum(quantity) from godown.stock_godown_m where product_index=(select product_index from parameter.product_m) and expiry_date>'$CurDatedb') 
			/* $SelSupp="select a.sup_index,a.comp_index,b.supplier_name from parameter.supplier_d a, parameter.supplier_m b 
								where a.sup_index=b.sup_index and a.comp_index in(select comp_index from parameter.product_m where product_index in(select product_index from counter.counter_order_d 
								where autopostatus=1 and corder_index in(select corder_index from counter.counter_order_m where app_status=3) )) 
								group by a.sup_index,a.comp_index,b.supplier_name order by b.supplier_name asc";*/
								
			$SelSupp="SELECT sup_index, sup_id, supplier_name 
			FROM parameter.supplier_m order by sup_id";
			$ExcSup=pg_query($conn,$SelSupp);
			while($supRows=pg_fetch_object($ExcSup))
			{
			   	$Supname=$supRows->supplier_name;
				$sup_index=$supRows->sup_index;
				
				
		 
			   /* $sql_pro="select a.product_index,a.description from parameter.product_m a,counter.counter_order_d b 
								where a.product_index=b.product_index and autopostatus=1 and corder_index in(select corder_index from counter.counter_order_m where app_status=3)
								and a.comp_index=$Comp_index order by a.description asc";*/
				 $sql_pro="select a.product_index as product_index,a.description from parameter.product_m a,counter.counter_order_d b 
				where a.product_index=b.product_index and b.autopostatus=1 and corder_index in(select corder_index from counter.counter_order_m where app_status=3)
				and a.comp_index in (select comp_index from parameter.supplier_d where sup_index=$sup_index) order by a.description asc";
			   $ExcQ=pg_query($conn,$sql_pro);
			    $NumRows=pg_num_rows($ExcQ);
			   print("<tr  bgcolor=\"#FFEEEE\">");
		       print("<td colspan=\"9\" align=\"left\" class=\"tdtr1s\"><font class=\"fontsup\">Supplier: $Supname</font></td><td  align=\"left\" class=\"tdtr1s\"><input type='submit' name='pogen' id='pogen' value='Create PO'  onClick=\"return gotopo($sup_index);\"> </td>"); print(" </tr>");

			   if($NumRows>0)
			   {
			 //print $sql_pro;
			//   print("<tr  bgcolor=\"#FFEEEE\">");
		      //  print("<td colspan=\"9\" align=\"left\" class=\"tdtr1s\"><font class=\"fontsup\">Supplier: $Supname</font></td><td  align=\"left\" class=\"tdtr1s\"><input type='submit' name='pogen' id='pogen' value='Create PO'  onClick=\"return gotopo($sup_index);\"> </td>"); print(" </tr>");
						while($prodct=pg_fetch_array($ExcQ))
						{
							$product_index=$prodct['product_index'];
							
							if($product_index)
							{
							//"godown.godown_order_d"where stock_godown_m_index IN(select stock_godown_m_index from godown.stock_godown_m where product_index=a.product_index)
							//print "stat==<br>".$q="select autopo_status from godown.godown_order_d where product_index=$product_index";order_index in(select order_index from godown.godown_order_m where autopo_status=1
							$poStatus=getAfield($conn,"autopo_status","godown.godown_order_d","where product_index=$product_index and autopo_status=1 and order_index IN(select order_index from godown.godown_order_m where product_index=$product_index )");
							$po_order=getAfield($conn,"order_id","godown.godown_order_m","where order_index in(select order_index from godown.godown_order_d where product_index=$product_index) and autopo_status=1");
							$po_orderdate=getAfield($conn,"intend_date","godown.godown_order_m","where order_index in(select order_index from godown.godown_order_d where product_index=$product_index) and autopo_status=1");
							if($po_orderdate)
							{
							$po_dateisp=getdisplaydate($po_orderdate);
							}
							$cstock=get_Counter_stock_All($conn,$product_index);
							}
							//if($cstock<0) $cstock=0;
							
							$description=$prodct['description'];
							
							//$reorder_godown=$prodct['reorder_godown'];
							//$reorder_counter=$prodct['reorder_counter'];
							//select * from godown.stock_godown_m  where product_index=14630 and expiry_date>'2017-01-28' and quantity>0
							$quantity=getAfield($conn,"sum(quantity)","godown.stock_godown_m","where product_index=$product_index and expiry_date>'$CurDatedb'");//$prodct['quantity'];
							/*if($poStatus==1)
							{
							  $Postr="$po_order $po_dateisp";
							 $strstatus="<img width=\"10\" style=\"cursor:pointer\" src=\"../images/tick.png\"  border='0' title=\"$Postr\" />";
							}
							else
							{
							$strstatus="";
							}*/
						
							$reorder_tot=getAfield($conn,"sum(reorder_level)","parameter.reorder_level","where product_id  in (select product_id from parameter.product_m where  product_index='$product_index' ) ");
					if($reorder_tot>0)
						{
			?>
			
		<tr>
		  <td align="left" class="tdtr1"><?php print($description);?>&nbsp;&nbsp;&nbsp;&nbsp;</td>
		  <?php
		  		//$reorder_qry = "select reorder_level from parameter.reorder_level where product_id  in (select product_id from parameter.product_m where  product_index='$product_index' ) order by counter_index asc";
				
		 $sel_counter="select counter_index from parameter.counter_m where counter_index!='1' and counter_index!='15' order by counter_index asc";
		$res_counter = pg_query($conn,$sel_counter);
		while($row_counter = pg_fetch_object($res_counter))
					{
						$counter_index=$row_counter -> counter_index;
						$reorder_qry = "select reorder_level,counter_index from parameter.reorder_level where product_id  in (select product_id from parameter.product_m 
where  product_index='$product_index') and counter_index='$counter_index' and cast(counter_index as integer) in (select counter_index from counter.counter_order_m where autopostatus=1)";
						$reorder_fields = pg_query($conn,$reorder_qry);
						$rowcount=pg_num_rows($reorder_fields);
						if($rowcount>0)
						{
							while($row_reorder = pg_fetch_object($reorder_fields))
							{
							 $row_reorder=$row_reorder -> reorder_level;
							 $sum_order=$sum_order+$row_reorder;
							 if($row_reorder>0)
							  $row_reorder=$row_reorder;
							  else
							   $row_reorder=0;
								?>
								<td width="10" class="tdtr1s" align="center"><?php echo $row_reorder;?></td>	
								<?php
							}
						}
						else
						{
						 $row_reorder=0;
								?>
								<td width="10" class="tdtr1s" align="center"><?php echo $row_reorder;?></td>	
								<?php
						}
						  pg_free_result( $reorder_fields);
				    }
					?>

		  <td width="10" class="tdtr1s" align="center"><?php echo $sum_order ;?></td>	
		  <td align="center">&nbsp;</td>
		  </tr>
		  <?php 
		  $sum_order=0;
		  }
		  }}}?>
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
	print("<script>alert('Not Sufficient Previlege!!');</script>");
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