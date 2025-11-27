<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId(); 
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if(!$counter_index) $counter_index =8;
	///////////////////////////////////////////////////////for privilage/////////////////////////
	$roleid=$_SESSION['user_role']; 
	//$encripted_menuidies=$_REQUEST['pstr']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_assign'];
	$_SESSION['pster_assign']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	//$flagfunc=0;
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	//$sup_index=isset($_POST['supplier']) && trim($_POST['supplier'] )? $_POST['supplier'] :'0';
	$sup_index=isset($_POST['supindex']) && trim($_POST['supindex'] )? $_POST['supindex'] :'0';
	if($sup_index) $sup_Name=getAfield($conn,"supplier_name","parameter.supplier_m","where  sup_index='$sup_index'");
	if(isset($_POST['btn_assign']))
	{
		if($_POST['btn_assign']=="Assign Company")
		{
			if($sup_index && $sup_index!=0)
			{
				$sup_id=getAfield($conn,"sup_id","parameter.supplier_m","where  sup_index='$sup_index'");
				$si=isset($_POST['txthidi']) && trim($_POST['txthidi'] )? $_POST['txthidi'] :'';
				$at_chk=0;
				for($k=1;$k<=$si-1;$k++)
				{
					$comp_chk=isset($_POST['chkcompany'.$k]) && trim($_POST['chkcompany'.$k] )? $_POST['chkcompany'.$k] :'';
					if($comp_chk)
					{
						$at_chk=1;
						$comp_index=isset($_POST['cmpany_indx'.$k]) && trim($_POST['cmpany_indx'.$k] )? $_POST['cmpany_indx'.$k] :'';
						if($comp_index)
						{
							$comp_id=getAfield($conn,"comp_id","parameter.company_m","where  comp_index='$comp_index'");
							$chkrowexist=getAfield($conn,"comp_id","parameter.supplier_d","where  sup_index='$sup_index' and comp_index='$comp_index'");
							if($chkrowexist)
							{
								print("<script>alert('The Company is Already Assign To The Supplier');</script>");
							}
							else
							{
								$inser_as=InsertQry($conn,"parameter.supplier_d","sup_index,comp_index,sup_id,comp_id","'$sup_index','$comp_index','$sup_id','$comp_id'");
							
							}
						}
					}
				
				}
				if($at_chk==0)
					print("<script>alert('Please Check Atleast One Company');</script>");
				else
				if($inser_as==true)
					print("<script>alert('Successfully Assigned'); window.parent.location.href='assign_comp_supp.php';</script>");
				else
					print("<script>alert('Assignation Failed');</script>");
				
			}
			$activityflag=2;
			$activity_table_name='parameter.supplier_d';
			$activity_table_index1=getmaximumvalue('sup_comp_index',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
		}
////////////////////////////////////Update////////////////////////////////////////////////////////////////////////////////
		
		if($_POST['btn_assign']=="Update")
		{
			if($sup_index && $sup_index!=0)
			{
			
				$cmpany=isset($_POST['cmpany']) && trim($_POST['cmpany'] )? $_POST['cmpany'] :'';
				if($cmpany)
				{
					$cmp_id = explode("~", $cmpany);
					$n1=sizeof($cmp_id);
					
					for($ti=1;$ti<$n1;$ti++)
					{
						$c_id=$cmp_id[$ti];
						$deltqry=pg_query($conn,"delete from parameter.supplier_d where sup_index='$sup_index' and comp_index=$c_id");
					
					}
							
				}
				
				$sup_id=getAfield($conn,"sup_id","parameter.supplier_m","where  sup_index='$sup_index'");
				$si=isset($_POST['txthidi']) && trim($_POST['txthidi'] )? $_POST['txthidi'] :'';
				$at_chk=0;
				for($k=1;$k<=$si-1;$k++)
				{
					$comp_chk=isset($_POST['chkcompany'.$k]) && trim($_POST['chkcompany'.$k] )? $_POST['chkcompany'.$k] :'';
					if($comp_chk)
					{
						$at_chk=1;
						$comp_index=isset($_POST['cmpany_indx'.$k]) && trim($_POST['cmpany_indx'.$k] )? $_POST['cmpany_indx'.$k] :'';
						if($comp_index)
						{
							$comp_id=getAfield($conn,"comp_id","parameter.company_m","where  comp_index='$comp_index'");
							$chkrowexist=getAfield($conn,"comp_id","parameter.supplier_d","where  sup_index='$sup_index' and comp_index='$comp_index'");
							//echo $chkrowexist;
							if($chkrowexist)
							{
								$mes=UpdateQry($conn,"parameter.supplier_d","sup_index='$sup_index',comp_index='$comp_index',sup_id='$sup_id',comp_id='$comp_id'","where sup_index='$sup_index' and comp_index='$comp_index'");
		
							}
							else
							{
								$inser_as=InsertQry($conn,"parameter.supplier_d","sup_index,comp_index,sup_id,comp_id","'$sup_index','$comp_index','$sup_id','$comp_id'");
							
							}
						}
					}
				}
			}
			if($mes==true || $inser_as==true || $deltqry==true)
			{
				print("<script>alert('Successfully Updated');</script>");
			}
			else
				print("<script>alert('Updation Failed');</script>");
		}
		    $activityflag=3;
			$activity_table_name='parameter.supplier_d';
			$activity_table_index1=getmaximumvalue('sup_comp_index',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
	}
?>
<html>
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extst1.css">
<head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<script>
	function fullvalid()
	{
		if(document.getElementById("supplier").value==0)
		{
			alert("Please Select Supplier");
			document.getElementById("supplier").focus();
			return false;
		}
		var proceed=confirm("Do you want to Save");
					if(proceed==true)
					{
							return true;
					}
					else
					return false;
		
		
		//else
		//return true;
	}
	function checkunchk(chkid,cmpany_id)
	{
	 //alert(cmpany_id);
		if(document.getElementById(chkid).checked==false)
		{
			
			var cmpany_hid=document.getElementById("cmpany").value;
			cmpany_hid=cmpany_hid+"~"+cmpany_id;
			//alert(cmpany_hid);
			document.getElementById('cmpany').value=cmpany_hid;
			//document.getElementById('pdctdet').style.display='none';
			//document.getElementById('pdctdet').value="";
			
		}
	}
	function gotoclear()
	{
		window.parent.location.href='assign_comp_supp.php';
		//document.getElementById('supplier').value=0;
	}
	function searchlabel(value1)
	{
		alert(value1);
	}
	
	
/*$(function() {
	$( "#supplier" ).autocomplete({
	source: 'searchsupl_man.php',
	minLength: 1
	});
	
});*/

function supautocomplete(val,str)
{

// clear_row(val);
//var supp_id=document.frm.supplier.value;
document.getElementById("supplier").value=="";
	//var func=document.getElementById("order_index").value;
	
	//if(supp_id)
	{
  $(document).ready(function(){
  $("#supplier").autocomplete({
        source:  'searchsupl_man.php', // The source of the AJAX results
        minLength: 1, // The minimum amount of characters that must be typed before the autocomplete is triggered
        focus: function( event, ui ) { // What happens when an autocomplete result is focused on
		
            $("#supplier").val( ui.item.value );
            return false;
      },
      select: function ( event, ui ) { // What happens when an autocomplete result is selected
	
          $("#supplier").val( ui.item.value );
          $('#supindex').val( ui.item.id );
		  
      }
  });
});
if(document.getElementById("supplier").value=="")
document.getElementById("supindex").value=="";
//clear_row(val);
}
}

	</script>
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
</head>
<form id="frm" name="frm" method="post" action="">
	<?php
	MasterPageHeader("../");

	?>
	<?php
	if($flagfunc)
	{
	?>
	<input type="hidden" name="supplier_index" id="supplier_index" value="">
	<input type="hidden" name="cmpany" id="cmpany" value="">
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<table width="100%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="5" align="center"><b>ASSIGN COMPANY TO SUPPLIER</b></td>
		</tr>
		<tr>
		<td colspan="3" class="labels"><fieldset class="fieldsetlarg">
		<table width="80%">
			<tr>
				
		  		<td colspan="5" ><legend>Assign Company</legend></td>
		 		 <td></td>
		  	</tr>
		    <tr>
		      <td width="18%">&nbsp;</td>
		      <td colspan="3" align="left">Supplier Name:<input type="text" name="supplier" id="supplier" class="txtboxlarge1"  maxlength="20" onKeyPress="return supautocomplete(1,this.value);" onChange="submit(this.form);" value="<?php if($sup_Name) print(trim($sup_Name));?>"> <input name="supindex" id="supindex" type="hidden" value="<?php if($sup_index) print($sup_index);?>"></td>
		      <td></td>
		      <td></td>
	      </tr>
	       <!--<tr>
			<td width="18%"></td>
			<td colspan="3" align="left">Supplier Name:
			 <select name="supplier" id="supplier" class="combo_smallm" onChange="submit(this.form);">
	 		<option value="0" selected='selected'>--Select supplier--</option>
			<?php 
			
			/*$sql_sup=pg_query($conn,"select * from parameter.supplier_m order by supplier_name");
			while($medc=pg_fetch_array($sql_sup))
			{
				$sup_indexs=$medc['sup_index'];
				$supplier_names=$medc['supplier_name'];
				if($sup_index==$sup_indexs)
				{
					echo "<option value=$sup_indexs selected='selected'>$supplier_names</option>";
				}
				else
				{
					echo "<option value=$sup_indexs >$supplier_names</option>";
				}
			}*/
			
			 ?>
			  </select></td>
			<td width="4%"></td>
			<td width="7%"></td>
		</tr>-->
		<?php
		
			if($sup_index)
			{
		?>
		<tr>
			<td width="18%"></td>
			<td colspan="3" align="center"><label class="headlabel">Company Details</label></td>
			<td width="4%"></td>
			<td width="7%"></td>
		</tr>
		<tr>
			
			<td width="18%"></td>
			<td colspan="3" align="left">Search Company Name : 
				<input type="text" name="txtsearch" id="txtsearch" onKeyUp="return ajaxpagemcpms('Search_text');" class="txtboxlargem1" placeholder="Company Name">
			</td>
			<td width="4%"></td>
			<td width="7%"></td>
		</tr>
		<tr>
			<td width="18%"></td>
			<td colspan="4">
			<table width="100%">
			<tr bgcolor="#CCCCFF">
				<td width="70%" align="center">Name Of Company</td>
				<td align="left" width="20%">Company ID</td>
				<td align="right" width="10%">Assign</td>
			</tr>
			</table>
			<div id="disp" style="overflow-y:scroll; height:400; background-color:#FFFFFF; width:800px">
			<table width="100%">
			
				<?php
					$i=1;
					$sqlselect="select comp_index,company_name,comp_id from parameter.company_m order by company_name";
					$qury_row=pg_query($conn,$sqlselect);
					while($rows=pg_fetch_object($qury_row))
					{
						$comp_index=$rows->comp_index;
						$company_name=$rows->company_name;
						$comp_id=$rows->comp_id;
				?>
					<tr>
					  
					<td width="70%" align="left"><label class="smallabel" id="label<?php echo $i ?>" ><?php echo $company_name; ?></label></td>
					<td width="20%" align="left">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label class="smallabel" id="label<?php echo $i ?>" ><?php echo $comp_id; ?></label></td>
					<td width="10%" align="center"><input type="checkbox" name="chkcompany<?php echo $i ?>" id="chkcompany<?php echo $i ?>" onClick="return checkunchk(this.id,<?php echo $comp_index ?>),Load_compprdct(this.id,<?php echo $comp_index ?>,'Load_compprdct');" ></td>
					<input type="hidden" name="cmpany_indx<?php echo $i ?>" id="cmpany_indx<?php echo $i ?>" value="<?php echo $comp_index ?>">
					</tr>
				<?php
						$i++;
					}
				?>
				
			</table>
			<input type="hidden" name="txthidi" id="txthidi" value="<?php echo $i ?>">
			</div>
			</td>
			<td width="7%" valign="top"><div id="pdctdet" style="overflow:scroll; width:200; height:250px; font-family:Arial, Helvetica, sans-serif; font-size:12px; display:none; color:#993300;" ></div></td>
		</tr>
		</table>
    </fieldset></td>
    <td colspan="2"></td>
  	</tr>
	
		<tr>
			<td width="14%"></td>
			<td width="36%" align="right"><input type="submit" name="btn_assign" id="btn_assign" value="Assign Company" onClick="return fullvalid();" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>></td>
			<td width="39%">
			<input type="reset" name="btn_clear" id="btn_clear" value="Clear" class="button1m" onClick="return gotoclear();">		  </td>
			<td width="1%"></td>
			<td width="10%"></td>
		</tr>
		
	</table>
	<br><br>
	<?php
		$table_quey="select * from parameter.supplier_d where sup_index='$sup_index' order by comp_index";
		$qury_reslt=pg_query($conn,$table_quey);
	?>
	<table width="80%" cellpadding="3" cellspacing="3" border="1" align="center" class="tableclass">
	
	<tr bgcolor="#99CCFF">
		<th class="tdth1" width="10%">Supplier Name</th>
		<th class="tdth1" width="25%">Company Name & Id</th>
		<th class="tdth1" width="6%">Edit</th>
	</tr>
	<?php
		$supplier_name=getAfield($conn,"supplier_name","parameter.supplier_m","where  sup_index='$sup_index'");
		$color="#C0D5DA";
		$passstr="$sup_index,Edit_assign";
	?>
		<tr bgcolor="<?php echo $color ?>">
		<td class="tdtr1"><?php echo $supplier_name ?></td>
		<td class="tdtr1" align="left" style="font-size:10px ">
	<?php
		
		while($table=pg_fetch_object($qury_reslt))
		{
			$sup_comp_index=$table->sup_comp_index;
			$sup_index=$table->sup_index;
			$comp_index=$table->comp_index;
			
			$company_name=getAfield($conn,"company_name","parameter.company_m","where  comp_index='$comp_index'");
			$comp_id=getAfield($conn,"comp_id","parameter.company_m","where  comp_index='$comp_index'");
			if($color=="#C0D5DA")
			{
				$color="#A6B9D0";
			}
			else
			{
				$color="#C0D5DA";
			}
			
			
	 		echo $company_name."*********************************".$comp_id ?><br>
		
		
	<?php
			
		}
	?>
	</td>
	<td class="tdtr1" align="center"><img src="../images/bedit.png" title="Click for Edit" <?php print(" onclick=\"ajaxpagemcpms('$passstr')\"");?>/></td>
	</tr>
	</table>
<?php
	}
		
?>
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