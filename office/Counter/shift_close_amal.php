<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	//include("../js/snccjsfns.js");
	
	include("../System/headermaster.php");
	$conn=dbconnect();
	$UsrOffiId=$_SESSION['office_type'];
	//$_SESSION['counter_id'];
	//print "id===".  $UsrOffiId= getcurrentofficeid();
	
	
if($UsrOffiId==3)
	{
		$counter_index=$_SESSION['counter_id'];
		
	}
	if($counter_index)
	$counter_index=$counter_index;
	else
	$counter_index=8;
	
	
	//$counter_index=$_SESSION['counter_id'];
	$today=date("Y-m-d H:i:s");
	$cur_userid=getCurUserId();
	$roleid=$_SESSION['user_role'];
	 $current_shiftid = $_SESSION['shift_id_sess'];
	if($current_shiftid)  $Shiftval=getAfield($conn,"shift_value","parameter.shifttime","where shift_id=$current_shiftid");
	$CurUsId=getCurUserId();
	$curnt_datedb=date('Y-m-d');
	$curnt_date=date('d/m/Y');
	
	$splitdate=explode('/',$curnt_date);
 	$newdate=$splitdate[0].'-'.$splitdate[1].'-'.$splitdate[2];
	  $date = new DateTime($newdate);
			  $date->modify('-1 day');
			  $prev_date=$date->format('Y-m-d');	
   if($_REQUEST['pstr'])
	{
    $encripted_menuidies=$_REQUEST['pstr'];
	$_SESSION['menuid']=$encripted_menuidies;
	}
	else $encripted_menuidies=$_SESSION['menuid'];
	$flagfunc=check_permission($encripted_menuidies,$conn,$cur_userid,$roleid);
	$savefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,3);//update 
		$curnt_date=date('d/m/Y');
		//Counter Close
			if(isset($_POST['counterclose']))
					{
					//if logstaus=2 --counter close
					if($current_shiftid==3)
					{
					 $mes=UpdateQry($conn,"parameter.shiftlogstatus","logstatus=2,userdate=' $prev_date'","where  shift_id=$current_shiftid and logstatus=1 and userdate between '$prev_date' and '$curnt_datedb' and counter_index=$counter_index" );
					 $mes_close_status=UpdateQry($conn,"parameter.shiftlogstatus","close_status=1","where userid=$CurUsId and shift_id=$current_shiftid and logstatus=2 and userdate='$prev_date' and counter_index=$counter_index" );
					 }
					 else
					 {
					  $mes=UpdateQry($conn,"parameter.shiftlogstatus","logstatus=2","where  shift_id=$current_shiftid and logstatus=1 and userdate='$curnt_datedb' and counter_index=$counter_index" );
					   $mes_close_status=UpdateQry($conn,"parameter.shiftlogstatus","close_status=1","where userid=$CurUsId and shift_id=$current_shiftid and logstatus=2 and userdate='$curnt_datedb' and counter_index=$counter_index" );

					  }
					 if($mes)
					 {
					 
					    echo "<script> alert('Shift Closed!!'); 
						  window.open('../Reports/shift_counter_close_html.php?shiftid=$current_shiftid&userdat=$curnt_date&counter_index=$counter_index'); </script>";
						  print("<script> window.parent.location.href='../Security/logout.php';</script>");
						
					 }
					 
					}
?>
<html>
	
	<link type="text/css" rel="stylesheet" href="../css/default_style.css">
	<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
    <head>
	<title>Govt.Medical College Hospital</title>
	
	
	<script>
		function resetall()
		{
			window.parent.location.href='dailyclose.php';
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
		
		/*function go_print()
			{
					var collection_index=document.getElementById("txt_collection_index").value;
					if(collection_index)
					window.open ('daily_collection_pdf.php?collection_index='+collection_index);
			}*/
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
	<?php
if($flagfunc)
{
?>
	<table width="89%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
		<td align="center"><b>Shift Close Details </b></td>
		</tr>
		<tr>
    	<td >
			<fieldset class="fieldsetnew">
			<table width="100%" height="205" border="1"  cellpadding="0" cellspacing="0">
				<tr>
				   <td colspan="3" ><legend><b>Shift CLOSE Details<b>-<?php print($Shiftval);?></legend>                        </td>
				</tr>
				<tr>
				  <td align="left">Date</td>
				  <td >Sales Count </td>
				  <td >Amount</td>
				  <td >Holded Bills</td>
			  </tr>
			  <?php
			  //$prev_date='2017-09-24';
			  $bill_details="";
			  
				//echo  $qry="select count(bill_index) as tota,sum(amount) as amount from counter.sales_d where bill_index IN (select bill_index from counter.sales_m where shift='$current_shiftid' and counter_index=$counter_index  
				//  and  (counter_sale_holdstatus is null or counter_sale_holdstatus=0) and created between '2017-09-24 19:00:00'::timestamp and  '2017-09-25 13:00:00'::timestamp) group by bill_index";
				if($current_shiftid==3)
				{
				$qry="select count(bill_index) as tota,sum(total) as sumant
						from counter.sales_m where shift='$current_shiftid' and counter_index=$counter_index 
				 		 and  (counter_sale_holdstatus is null or counter_sale_holdstatus=0) and created between 
						  '$prev_date 18:00:00'::timestamp and  now()::timestamp and scheme_type is null and cancel_flag!='3'";
				$hold_qry="select billno from counter.sales_m where shift='$current_shiftid' and counter_index=$counter_index 
				 		 and  (counter_sale_holdstatus=1) and created between 
						  '$prev_date 18:00:00'::timestamp and  now()::timestamp and scheme_type is null and cancel_flag!='3'";
				}
				else
				{
				$qry="select count(bill_index) as tota,sum(total) as sumant
						from counter.sales_m where shift='$current_shiftid' and counter_index=$counter_index 
				 		 and  (counter_sale_holdstatus is null or counter_sale_holdstatus=0) and bill_date='$curnt_datedb' and scheme_type is null and cancel_flag!='3'";
				$hold_qry="select billno from counter.sales_m where shift='$current_shiftid' and counter_index=$counter_index 
				 		 and  ( counter_sale_holdstatus=1) and bill_date='$curnt_datedb' and scheme_type is null and cancel_flag!='3'";
				}

				$pdf_qry=pg_query($conn,$qry);
				$hold_qry_exe=pg_query($conn,$hold_qry);
				while($Rows=pg_fetch_object($hold_qry_exe))
				{
					$billno=$Rows->billno;
				echo"======================".$bill_details.="$billno<br>";
				}

				$numrows=pg_num_rows($pdf_qry);
				$sumc=0;
				$sumant=0;
				if($numrows>0)
				{
			    while($Rows=pg_fetch_object($pdf_qry))
				{
				$sumant=$Rows->sumant;
				 $count=$Rows->tota;
				// $sumc+=$count;
			// $sumant+=$amount;
					//$sumant=getAfield($conn,"sum(total)","counter.sales_m"," where shift='$current_shiftid' and counter_index=$counter_index and 
		 			//(counter_sale_holdstatus is null or counter_sale_holdstatus=0) and created between '2017-09-24 19:00:00'::timestamp and  '2017-09-25 13:00:00'::timestamp)";
				}
				}?>
			  
				<tr>
				   <td width="154" align="left"><?php print($curnt_date."   "."($Shiftval)");?>&nbsp;</td>
				   <td width="206" ><?php print($count);?></td>
				   <td width="206" > <?php print($sumant);?></td>
				   <td width="206" > <?php print($bill_details);?></td>
		        </tr>
				
                   
				</table>
			</fieldset></td></tr><tr>
			  <td align="center"> <input type="submit" name="counterclose"   id="counterclose" value="Shift Close" class='button1'></td>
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
	<?php
	//unset($_SESSION['shift_id_sess']);
	?>
</body>
</html>
