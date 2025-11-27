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
	
		$counter_indx=$_SESSION['counter_id'];
	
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
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
<link rel="stylesheet" type="text/css" href="../css/model.css">
<head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<script type="text/javascript" charset="utf8" src="../js/model.js"></script>
	<script>
		
		function gotopo(supindex)
		{    //alert('haiii');
		     //alert(supindex);
		     var pstr=document.getElementById("pstr").value;
			 document.getElementById("HdnSupIndex").value=supindex;
			 return true;
		}
		function load_all_pdt()
		{
		document.getElementById('loading').style.display="";
		}
		
		function dashboard(id)	
		{  
		 //alert("haii"+id);
	     //alert(id)

				var p_index=id;
				
						$.ajax ({
									type: "POST",
									url: "model_counter_stock.php",
									data: {p_index:p_index},
									success: function(result)
									{
										$("#myModal").modal('show');
										$(".modal-body").html(result);
									}	// end success
						});	// end ajax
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
	
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css">
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>
	 
</head>
<body>
<!-- <body  onLoad=" return load_all_pdt();"> -->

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
	
		<img align="" src="../images/loading2.gif" width="25%" height="50%" style="position: absolute;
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
			<td colspan="4" align="center"><b>AUTOMATIC COUNTER INDENT DETAILS</b></td>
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
			<td width="10%" align="center" class="tdtr1s">Type </td>
			<td width="19%" align="center" class="tdtr1s">Current Stock</td>
			<td width="14%" align="center" class="tdtr1s"> Re-Order Qty</td>
			
		</tr>
        
		<?php
		
		
		         $selcomp="select distinct(comp_id),comp_index from parameter.reorder_level where counter_index='$counter_indx' and comp_id is not null order by comp_id";
				 $exccomp=pg_query($conn,$selcomp);
						while($comprows=pg_fetch_object($exccomp))
						{
							 $comp_id=$comprows->comp_id;
							 $comp_index=$comprows->comp_index;
				
							 print("<tr  bgcolor=\"#FFEEEE\">");
							 print("<td colspan=\"3\" align=\"left\" class=\"tdtr1s\"><font class=\"fontsup\">Company: $comp_id</font></td><td  align=\"left\" class=\"tdtr1s\" </td>");print(" </tr>");
					
							$qry_pro="select product_index,description,ptype from parameter.product_m where
							product_index is not null and  
							product_index not in(select product_index from counter.counter_order_d where autopostatus=1 and 
							corder_index in (select corder_index from counter.counter_order_m where counter_index=$counter_indx))  
							and comp_index=$comp_index order by description";
							$sql_pro=pg_query($conn,$qry_pro);
							$numRows=pg_num_rows($sql_pro);
							
					        if($numRows>0)
								{
									while($prod_row=pg_fetch_object($sql_pro))
									{
									 $product_index=$prod_row->product_index;
									 $ptype=$prod_row->ptype;
									 $CounterStock=getAfield($conn,"sum(counter_quantity-sales_quantity)","godown.stock_godown_d"," where counter_index='$counter_indx' and stock_godown_m_index in (select stock_godown_m_index from godown.stock_godown_m where product_index=$product_index)");
									 if($CounterStock<0 || !$CounterStock) $CounterStock=0;
									 $reorder_level=getAfield($conn,"reorder_level","parameter.reorder_level"," where counter_index='$counter_indx' and product_id in (select product_id from parameter.product_m where product_index=$product_index)");
                                     
									 if($reorder_level > $CounterStock)
									   {	
										   $corder_index=trim(getAfield($conn,"corder_index","counter.counter_order_m","where  counter_index=$counter_indx and autopostatus='1'  and corder_id in
											(select corder_id from counter.counter_order_d where product_index='$product_index' )order by corder_date desc limit 1"));	
											  if($corder_index)
												{
												$qry_pro1="select creceipt_index from counter.counter_receipt_d where product_index='$product_index' and creceipt_index in
																(select creceipt_index from counter.counter_receipt_m  where counter_index=$counter_indx and corder_index in 
																( select issue_index from godown.counter_issue_m where counter_index=$counter_indx and app_status=3 and status='C' and corder_index=$corder_index 
																and issue_index in(select issue_index from godown.counter_issue_d where product_index='$product_index')
																)and  receiptid is not null )";
												$qry_del_count="select count(*) as delete_count from counter.counter_order_d where corder_index=$corder_index and product_index='$product_index' and delete_flag=1 and autopostatus=0";
												}
												
												if($qry_pro1 && $qry_del_count)
													{
														$sql_pro1=pg_query($conn,$qry_pro1);
														$numRow=pg_num_rows($sql_pro1);
														
														$res_del_count=pg_query($conn,$qry_del_count);
														$Rows=pg_fetch_object($res_del_count);
														$del_count=$Rows->delete_count;
													}
													
												if($numRow>0) 
													{
													 $description=$prod_row->description;
													 //echo "<br>".$description."===".$CounterStock."===".$reorder_level;
													?>
														<tr id="<?php echo $product_index;?>" onClick="return dashboard(this.id);">
														<td align="left" class="tdtr1"><?php print($description);?></td>
														<td align="left" class="tdtr1"><?php print($ptype);?></td>
														<td align="center"><?php print($CounterStock); ?></td>
														<td align="center"><?php print($reorder_level);?></td>
														</tr>
													<?php 
													
													}
													
												else if(!$corder_index)
													{
													 $description=$prod_row->description;
													 //echo "<br>".$description."===".$CounterStock."===".$reorder_level;
													?>
														<tr id="<?php echo $product_index;?>" onClick="return dashboard(this.id);">
														<td align="left" class="tdtr1"><?php print($description);?></td>
														<td align="left" class="tdtr1"><?php print($ptype);?></td>
														<td align="center"><?php print($CounterStock); ?></td>
														<td align="center"><?php print($reorder_level);?></td>
														</tr>
													<?php 
													}
													else if($del_count>0)
													{
													 $description=$prod_row->description;
													 //echo "<br>".$description."===".$CounterStock."===".$reorder_level;
													?>
														<tr id="<?php echo $product_index;?>" onClick="return dashboard(this.id);">
														<td align="left" class="tdtr1"><?php print($description);?></td>
														<td align="left" class="tdtr1"><?php print($ptype);?></td>
														<td align="center"><?php print($CounterStock); ?></td>
														<td align="center"><?php print($reorder_level);?></td>
														</tr>
													<?php 
													}
										}
									}
								}
						  }
	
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
<!--*---------------------------------------MODEL POP-UP-----------------------------------------------------*-->
<!--*--------------------------------------------------------------------------------------------------------*-->
    <div id="myModal" class="modal fade">
    	<div class="modal-dialog" style="width:70%;">
    		<div class="modal-content">
    			<div class="modal-header"   >
    				
    					<h3 class="modal-title" align="center"><font color="#9966ff"><i><b><center>Counter Stocks</center></b></i></font></h3>
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
    			</div><!--div class="modal-header"-->
    			<div class="modal-body" style="width:100%;">
    				<!--MODEL BODY-->
    				<div class="box-body">
    
    				</div><!--<div class="box-body">--->
    			</div><!--<div class="modal-body" style="width:100%;">-->
    		</div><!--<div class="modal-content">-->
    	</div><!--<div class="modal-dialog" style="width:90%;">-->
    </div><!-- <div id="myModal" class="modal fade">-->
<!--*---------------------------------------MODEL POP-UP-----------------------------------------------------*-->
<!--*--------------------------------------------------------------------------------------------------------*-->	  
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