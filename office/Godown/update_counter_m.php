<?php
    //$start = microtime(true);
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	//include("../Godown/delete_aco_product_ajax.js");
	include("../Godown/mcpmscounter_qty.js");
	include("../Counter/edit_color_change.js");
	include("../Godown/load_counter_stock.js");

	
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	$delete_time=date("Y-m-d h:i:s");
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	$roleid=$_SESSION['user_role']; 
	//$encripted_menuidies=$_REQUEST['pstr']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_cntrissue'];
	$_SESSION['pster_cntrissue']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	//$flagfunc=0;
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	//$issue_id=getnextdeleteACO($conn);
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;

	if($_SERVER['REQUEST_METHOD']=="POST")
	{
			$beg_wrk="BEGIN WORK";
			$ret_wrk="ROLLBACK WORK";
			$com_wrk="COMMIT WORK";
			
			
				
			if(isset($_POST['butn_save']))
			{
			  // echo "innnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnn";
			   $chkQRY=pg_query($conn,"select * from counter.delete_aco where delete_index is not null");
						while($row=pg_fetch_object($chkQRY))
					    {
							    $corder_index=$row->corder_index;
							
								$dep_insr=UpdateQry($conn,"counter.counter_order_m","delete_flag=1","where 
								corder_index=$corder_index");
								if($dep_insr )
								{
								$error=0;
								}
								else
								{
								 $error=1;
								 echo "<br>error in counter index=".$corder_index;
								}
						}
				}
			
			
	}////////////($_SERVER method if//////////
?>
<html>
<head>
	<title>Govt.Medical College Hospital</title>
	<link rel="stylesheet" href="../css/jquery.css">
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">

	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
	<style type="text/css">
	.error
	{
			color:red;
	}
	</style>
	
	<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
	



	
	
</head>
<body>
	<?php MasterPageHeader("../");?>
	
	<form id="frm" name="frm" method="post" action=""  >
	<br><br><br><br>
	<?php
	if($flagfunc)
	{
	?>
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="hiddeleteval" id="hiddeleteval" value="<?php print($deletefunc)?>">
	<input type="hidden" name="hidaprvval" id="hidaprvval" value="<?php print($approvfunc)?>">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="pdtindex" id="pdtindex" value="">
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="6" align="center"><b>DELETE AUTOMATIC COUNTER PRODUCTS</b></td>
		</tr>
		<tr>
		<td colspan="4" class="labels">
		<fieldset class="fieldsetnew">
					<td width="38%" align="right"><input type="submit" name="butn_save" id="butn_save" value="Delete" onClick="return fullvalid(this.id);"  <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>>

		<table align="left">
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
function getnextdeleteACO($conn)
	{
		
		$issue_id=getAfield($conn,"delete_id","counter.delete_aco","order by to_number(delete_id,'9999999999999999999999999') desc limit 1");
		$id=explode("/", $issue_id);
		
		$nxtid=$id[1]+1;
		
		$nxt_isu_id='DACO/'.$nxtid;
		
		return($nxt_isu_id);
	}
//echo 	$time_elapsed_secs = microtime(true) - $start;?>