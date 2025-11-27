<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../MainCash/daily_expense_ajax.js");
    include("../MainCash/daily_ajax.js");
	include("../System/headermaster.php");
	include("../Counter/edit_color_change.js");

	$conn=dbconnect();
	$today=date("Y-m-d H:i:s");
	$cur_userid=getCurUserId();
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	$roleid=$_SESSION['user_role'];
   if($_REQUEST['pstr'])
	{
    $encripted_menuidies=$_REQUEST['pstr'];
	$_SESSION['menuidclose']=$encripted_menuidies;
	}
	else $encripted_menuidies=$_SESSION['menuidclose'];
	$flagfunc=check_permission($encripted_menuidies,$conn,$cur_userid,$roleid);
	$savefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,3);//update
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$cur_userid."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc; 
		$curnt_date=date('d/m/Y');
		$beg_wrk="BEGIN WORK";
		$ret_wrk="ROLLBACK WORK";
		$com_wrk="COMMIT WORK";
		if(isset($_POST['butn_save']) && $_POST['butn_save']=="Save")
		
		{
		//pg_query($conn,$beg_wrk);
		$d_date=isset($_POST['txt_date2']) && trim($_POST['txt_date2'] )? $_POST['txt_date2'] :$curnt_date;
		if($d_date) $d_date=getdbdate($d_date);
		
$qry="select * from accounts.daily_collection_d where cdate='$d_date'order by counter_id";
		 $rslt=pg_query($conn,$qry);
			if(pg_num_rows($rslt))
			{
			  print("<script>alert(' Already Closed');window.parent.location.href='dailyclose1.php';</script>");		
			}
		  else
		  {

				$csql="select * from parameter.counter_m where status='C' order by counter_id";
				$result=pg_query($conn,$csql);
				$total_amount=0;
						while($row=pg_fetch_object($result))
						{
							$counter_name=$row->counter_name;
							$counter_index=$row->counter_index;
							$counter_id=$row->counter_id;
							 
							$selqry="select * from accounts.daily_collection where collection_date='$d_date' and  counter_index='$counter_index' ";
							
							$amnt1=0.00;
							$amnt2=0.00;
							$amnt3=0.00;
							$amnt4=0.00;
							$res=pg_query($conn,$selqry);
							$numrows=pg_num_rows($res);
							
						if($numrows>0)
                 		   {
								while($rows=pg_fetch_object($res))
								{
								   $amnt=$rows->amount;
								   $indx=$rows->counter_index;
								   $id=$rows->counter_id;
								   $shiftind=$rows->shift_index;
								   
								   if($shiftind=='1')
								  $amnt1=$amnt; 
								  if($shiftind=='2')
								  $amnt2=$amnt; 
								  if($shiftind=='3')
								  $amnt3=$amnt; 
								  if($shiftind=='4')
								  $amnt4=$amnt; 
								}
							$mesgmain=InsertQry($conn,"accounts.daily_collection_d","cdate,counter_index,counter_id,shift1,shift2,shift3,shift4,userid,created,updateflg","'$d_date','$indx','$id','$amnt1','$amnt2','$amnt3','$amnt4','$cur_userid','$today',1");
				        } 
			       }
				   
				  if($mesgmain==true)
					{
						 pg_query($conn,$com_wrk);
						 $insertact=1;
						 
						 
						 
						 
						 
						 if($insertact==1)
							{
								  $sel_row="select * from accounts.opening_balance where c_date='$d_date' ";
								  $res_row=pg_query($conn,$sel_row);
								  $rowscount = pg_num_rows($res_row);//select the number of rows
											
											
											
									  if($rowscount<1)
									  {
										 $closing_bal=0;$opening_bal=0;$cash_recp_amount=0;$exp_tot_amount=0;
										 
												$selsales="SELECT sum(amount) as salestotal FROM accounts.daily_collection where collection_date='$d_date';";
												$res_sales=pg_query($conn,$selsales);
												$row_sales=pg_fetch_object($res_sales);
												$sales_tot_amount=$row_sales->salestotal;
									
												$date = new DateTime($d_date);
												$date->modify('-1 day');
												$prevedate=$date->format('Y-m-d');	
												
												 $sel_closing_row="select closing_bal from accounts.opening_balance where c_date='$prevedate' ";
												 $res_closing_row=pg_query($conn,$sel_closing_row);
												 $res_closing_row1=pg_fetch_object($res_closing_row);
												 $prev_closing_bal=$res_closing_row1->closing_bal;
												 if($prev_closing_bal>0)
												 {$opening_bal=$prev_closing_bal;}
												 else
												 {$opening_bal=0;}
												 
												 $closing_bal=($opening_bal+$sales_tot_amount+$cash_recp_amount)-($exp_tot_amount);
												 
											$insertopen=InsertQry($conn,"accounts.opening_balance","c_date,sales_tot_amount,exp_tot_amount,cash_recp_amount,closing_bal","'$d_date','$sales_tot_amount','$exp_tot_amount','$cash_recp_amount','$closing_bal' ");
									  }
									  else
									  {		     
									   
									   while($row=pg_fetch_object($res_row))
											{
													$c_date=$row->c_date;
													$opening_index=$row->opening_index;
													
													$selsales="SELECT sum(amount) as salestotal FROM accounts.daily_collection where collection_date='$d_date';";
													$res_sales=pg_query($conn,$selsales);
													$row_sales=pg_fetch_object($res_sales);
													$sales_tot_amount=$row_sales->salestotal;
													
													$new_sales_tot_amount=$row->sales_tot_amount;
													if($new_sales_tot_amount>0)
													{
													 $sales_tot_amount=$new_sales_tot_amount+$sales_tot_amount;
													}
													else
													{
													$sales_tot_amount=$sales_tot_amount;
													}
								
													$exp_tot_amount=$row->exp_tot_amount;
													if($exp_tot_amount>0)
													{
													 $exp_tot_amount=$exp_tot_amount;
													}
													else
													{
													$exp_tot_amount=0;
													}
													
													$cash_recp_amount=$row->cash_recp_amount;
													if($cash_recp_amount>0)
													{
													 $cash_recp_amount=$cash_recp_amount;
													}
													else
													{
													$cash_recp_amount=0;
													}
											
											}
									  
												$date = new DateTime($d_date);
												$date->modify('-1 day');
												$prevedate=$date->format('Y-m-d');	
												
												 $sel_closing_row="select closing_bal from accounts.opening_balance where c_date='$prevedate' ";
												 $res_closing_row=pg_query($conn,$sel_closing_row);
												 $res_closing_row1=pg_fetch_object($res_closing_row);
												 $prev_closing_bal=$res_closing_row1->closing_bal;
												 
												 $opening_bal=$prev_closing_bal;
												 $closing_bal=($opening_bal+$sales_tot_amount+$cash_recp_amount)-($exp_tot_amount);
												 
											$FieldValList="c_date='$d_date', sales_tot_amount='$sales_tot_amount',exp_tot_amount='$exp_tot_amount',cash_recp_amount='$cash_recp_amount',closing_bal='$closing_bal' ";
											$updateopen=UpdateQry($conn,"accounts.opening_balance",$FieldValList,"WHERE opening_index='$opening_index'");
									  }
								  
								}
								
						 
						 
						 
						 
						 
						 
						 
						 
						 
					     print("<script>alert('Added successfully');window.parent.location.href='dailyclose1.php';</script>");
					}
				 else 
				 {
				   $insertact=2;
				 print("<script>alert('Adding failed');</script>");
				 }
		

		
		
		
}		
}
		
	/*if(isset($_POST['butn_save']) && $_POST['butn_save']=="Update")
	{
		pg_query($conn,$beg_wrk);
	    $d_date=isset($_POST['txt_date2']) && trim($_POST['txt_date2'] )? $_POST['txt_date2'] :$curnt_date;
		if($d_date) $d_date=getdbdate($d_date);
    	$csql="select * from parameter.counter_m";
		$result=pg_query($conn,$csql);
				while($row=pg_fetch_object($result))
				{
				    $counter_name=$row->counter_name;
				    $counter_index=$row->counter_index;
				    $coll_index=getAfield($conn,"collection_index","accounts.daily_collection_d","where cdate='$d_date' and counter_index=$counter_index");
		        	$selqry="select * from accounts.daily_collection where collection_date='$d_date' and  counter_index= $counter_index";
			     	$res=pg_query($conn,$selqry);
				    $numrows=pg_num_rows($res);
				    //echo $numrows ;	
				    $amnt1=0.00;
	                $amnt2=0.00;
					$amnt3=0.00;
					$amnt4=0.00;
                    if($numrows>0)
                    {
					   while($rows=pg_fetch_object($res))
					  {
						   $amnt=$rows->amount;
						   $indx=$rows->counter_index;
						   $id=$rows->counter_id;
						   $shiftind=$rows->shift_index;
						   if($shiftind==1)
							  $amnt1=$amnt; 
						   if($shiftind==2)
							  $amnt2=$amnt; 
						   if($shiftind==3)
							  $amnt3=$amnt; 
						   if($shiftind==4)
							  $amnt4=$amnt; 
					 }  
					 					 
					 $qry="select * from accounts.daily_collection_d where cdate='$d_date'";
	                 echo $rslt=pg_query($conn,$qry);
	                if(pg_num_rows($rslt))
				    {
				      print("<script>alert(' Already Closed');window.parent.location.href='dailycollection.php';</script>");		
				    }
					else
					{
					$mesgmain=UpdateQry($conn,"accounts.daily_collection_d","cdate='$d_date',counter_index='$indx',counter_id='$id',shift1='$amnt1',shift2='$amnt2',shift3='$amnt3',shift4='$amnt4',updateflg=2","where collection_index='$coll_index'");
                    }
				    $activityflag=3;
					$activity_table_name='accounts.daily_collection_d';
					$activity_table_index1=getmaximumvalue('collection_index',$activity_table_name,'');
					$activity_table_index=$activity_table_index1-1;
					$activityqry=activity_log_keeping($cur_userid,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
				    if($mesgmain==true && $activityqry==1)
					{
  					    pg_query($conn,$com_wrk);
						print("<script>alert('Updated Sucessfully');window.parent.location.href='dailyclose.php';</script>");
					}
	                else print("<script>alert('Updating Failed');</script>");
	               }
	       }
	}*/
	?>
<html>
	<link rel="stylesheet" href="../css/jquery.css">
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
	<link type="text/css" rel="stylesheet" href="../css/default_style.css">
	<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
    <head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<script>
		function resetall()
		{
			window.parent.location.href='dailyclose1.php';
		}
		function fullvalid(btnid)
		{
            var btnvlue=document.getElementById(btnid).value;
			 if(!document.getElementById("txt_date2").value)
			{
				alert("Please Select a Date");
				document.getElementById("txt_date2").focus();
				return false;
			}
			else
			var  val = show_confirm(btnvlue);
			if(val==true)
			{
				return true;
			}
			else
			return false;
		}
		function show_confirm(button_name)
		{
			if(button_name == "Save")
				var r=confirm("Do you want to Save ..?");
			if(button_name == "Update")
				var r=confirm("Do you want to Update ..?");
			if (r==true)
				return true;
			else
				return false;
		}
		
		function go_print()
			{
					var collection_date=document.getElementById("txt_date2").value;
					if(collection_date)
					window.open ('dailyclose1pdf.php?collection_date='+collection_date);
			}
	</script>
	<style type="text/css">
	.mandatory
	{
		color:red;
	}
	</style>
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
    </head>
    <body>
    <?php
	MasterPageHeader("../");
	?>
	<br><br><br><br>
	<form id="frm" name="frm" method="post" action="" >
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
	 <input type="hidden" name="txtcurdate" id="txtcurdate" value="<?php  print($curnt_date);?>">
	<input type="hidden" name="txt_collection_index" id="txt_collection_index" value="">
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
    <input type="hidden" name="img_id" id="img_id" value="">
	<?php
if($flagfunc)
{
?>
	<table width="89%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
		<td align="center"><b>Daily Close Details </b></td>
		</tr>
		<tr>
    	<td >
			<fieldset class="fieldsetnew">
			<table width="772" height="205" >
				<tr>
				   <td colspan="6" ><legend>Daily CLOSE Details</legend>                        </td>
				</tr>
				<tr>
				   <td width="154" align="left">Date <span class="mandatory">*</span></td>
				   <td width="17">:</td>
				   <td width="206" >
				<input type="text" name="txt_date2" id="txt_date2"  class="textboxsmall1" onChange="checkDate(this),cmpdates(this, document.frm.txtcurdate.value),loadClose_details(this,'Load_close_Det');" 
				value="<?php echo $curnt_date; ?>"  autofocus="autofocus" maxlength="10" >
				
				<img src="../images/cal.gif" name="cal1" width="27" height="16" border="0" align="absmiddle" id="cal1"/>
				<script type="text/javascript">
					Calendar.setup({

					inputField : "txt_date2",
					ifFormat : "%d/%m/%Y",
					button : "cal1"
					}); 
				</script></td>
				   <td width="128" align="left"><!--<input type="submit" onClick="loadClose_details(document.frm.txt_date2.value,'Load_close_Det')">--></td>
				   <td width="3" ></td>
				   <td width="224" >&nbsp;</td>
				</tr>
				<tr>
				<td colspan="6"  align="left"><input type="hidden" name="order_no" id="order_no">
                    <div id="close_det_box" style="display:block; 
					padding: 8px 20px 5px 
					border: 1px #dadada solid;
					background-color:#FFFFFF;
					overflow: auto;
					height:200px;  
					width: 102%;'" ></div>					  </td>
                  </tr>
                  <tr>
                    <td align="left">&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td  align="left">&nbsp;</td>
                    <td >&nbsp;</td>
                    <td >&nbsp;</td>
                    </tr>
                    <tr>
                    <td>&nbsp;</td>
                  </tr></table>
			</fieldset></td></tr><tr>
			<td align="center"><input type="submit" name="butn_save" id="butn_save" value="Save" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?> onClick="return fullvalid(this.id);"/>
			<input type="submit" name="btn_print" id="btn_print" class="button1m" value="Print" onClick="go_print();" />
			<input type="submit" name="butn_clear" id="butn_clear" value="Clear" class="button1m" onClick="return resetall();"/></td>
			<td>&nbsp;</td>
			<td >&nbsp;</td>
			</tr>
	      </table>
		  		<?php 
	}
	else
	{
	print("<script>alert('Not Sufficient Previlege!!');</script>");
	}
	?>

</form>
		<!--<table width="93%" align="center">
		<tr>
		<td >
		<table id="dailycollection_grid" class="display compact"  cellspacing="0" width="100%" >
	    <thead>
	    <tr >
		<th width="15%" >Date</th>
		<th width="11%" >Counter</th>
		<th width="12%" >Shift1</th>
		<th width="12%" >Shift2</th>
		<th width="12%" >Shift3</th>
		<th width="10%">Edit</th>
	   </tr>
	    </thead>
	   <tfoot>
	    <tr >
		<th >Date</th>
		<th >Counter</th>
		<th >Shift1</th>
		<th >Shift2</th>
		<th >Shift3</th>
		<th>Edit</th>
	</tr>
	</tfoot>
	</table>
		
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#dailycollection_grid').DataTable({
					 "order": [5, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 5 }],
					"sAjaxSource": "dailycollection_grid.php"
				});
				
		  		$('#dailycollection_grid thead').css(
				{
				cursor':'pointer',
				font-size':'small'
				}
				);
				$('#dailycollection_grid tbody,tfoot').css(
				{
				
				font-size':'small'
				}
				
				);
				
		});
   </script>
	</td>
	</tr>
	</table>-->
	</form>
</body>
</html>
