<?php
if(!isset($_SESSION)) session_start();

include("../Functions/commonfns.php");
include("../System/headermaster.php");
include("../js/snccjsfns.js");
$conn= dbconnect();
$today =  date('d/m/Y');
$frm_date=$_REQUEST['fdate'];
$to_date=$_REQUEST['tdate'];
$comp_index=$_REQUEST['company'];
//////////////////////Pagination///////////////////
   	if(isset($_SESSION['BalRows'])) $_SESSION['BalRows']=$_SESSION['mybalrows'];
    $gloSortBy=isset($_REQUEST['SortBy']) && $_REQUEST['SortBy'] ? $_REQUEST['SortBy'] : "";
	$gloOrd=isset($_REQUEST['ord']) && $_REQUEST['ord'] ? $_REQUEST['ord'] : "";
	if($gloSortBy && $gloOrd)
	{
		unset($_SESSION['SOffset']);
		unset($_SESSION['BalRows']);
		unset($_SESSION['STotRows']);
		unset($_SESSION['mysec']);
		unset($_SESSION['mybalrows']);
						
	}
   $FirstVal=isset($_REQUEST['txtEntVal']) && $_REQUEST['txtEntVal'] ? $_REQUEST['txtEntVal'] : 0;//For Pagination
	$GgloSel=isset($_REQUEST['gloSel']) && $_REQUEST['gloSel'] ? $_REQUEST['gloSel'] : "";//For Pagination
	$Lmt=100;//For Pagination
	if($gloSortBy && $gloOrd) 
	{
		$_SESSION['OffDet_OrderBy']=$gloSortBy;
		$_SESSION['OffDet_Ord']=$gloOrd;
		if($gloSortBy==$_SESSION['OffDet_preOrdBy'])
		{
			if($_SESSION['OffDet_preOrd']=="asc") $_SESSION['OffDet_Ord']="desc";
			else $_SESSION['OffDet_Ord']="asc";
		}
	}

///////////////////////////////////////////////////////////

//
$_SESSION['frm_date'] = $frm_date;
$_SESSION['to_date'] = $to_date;
$_SESSION['comp_index'] = $comp_index;
	
		if($frm_date && $to_date)
		{
				$dbfrmdate = getdbdate($frm_date);
				$dbtodate = getdbdate($to_date);
				$qry .= " $qry  select  despatch_id, amount,despatch_date from godown.despatch_m where despatch_id is not null and despatch_date between '$dbfrmdate' and '$dbtodate' ";
				$main_title = "Despatched items Between ".$frm_date." and ".$to_date;
				
				if($frm_date <= $to_date )
				$ob_date = $frm_date;
				else
				$ob_date = $to_date;
		}
		if($comp_index )
		{
				$qry .= " and comp_index=$comp_index ";
				$comp_name =  getAfield($conn,"comp_index","parameter.company_m","where comp_index = $comp_index ");
				$sub_title = "Company :".$comp_name;
		}
    $title="Despatched Items For the Period From: ".getDateIn_DMY($frm_date)." To: ".getDateIn_DMY($to_date);

 $_SESSION['title']=$title;
		//print $qry .= " and select  amount from godown.despatch_m";
		//echo $qry;

?>

<!doctype html>
<html >
	<head>
		<title>MCPMS</title>
		<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
		<link type="text/css"  rel="stylesheet" href="../css/mcpmsstyle.css">
		<link type="text/css"  rel="stylesheet" href="../js/jscalendar/calendar-win2k-cold-2.css">
		<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
		<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
		<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
		<script type="text/javascript">
		function go_pdf()
		{
				window.open ('expiry_pdf.php');
		}
		function go_excel()
		{
					window.open ('expiry_excel.php');
		}
		</script>
	</head>
	<body>
	<form action=""  method="post"  id="frm"  name ="frm">
<br><br>
<h3><?php echo $main_title;  ?></h3>
<?php
if(!$qry && !$_REQUEST['pstr'])
$qry=$_SESSION['main_qry'] ;
//$TotalRows=pg_num_rows(pg_query($conn,$qry));
if($qry )
{  

 //echo $main_title; 
	$_SESSION['main_qry'] = $qry;
	$TotalRows=pg_num_rows(pg_query($conn,$qry));//gi
	$_SESSION['STotRows']=$TotalRows;//gi
	if(!isset($_SESSION['BalRows'])) $_SESSION['BalRows']=$TotalRows;//gi
    setOffSetAndBalanceRows4Off($GgloSel,$FirstVal,$Lmt,$Lmt,$TotalRows);//gi
	if($_SESSION['OffDet_OrderBy']) $_SESSION['OffDet_preOrdBy']=$_SESSION['OffDet_OrderBy'];//gi
	if($_SESSION['OffDet_Ord']) $_SESSION['OffDet_preOrd']=$_SESSION['OffDet_Ord'];//gi
	$qry=$qry."order by despatch_id"." offset ".$_SESSION['SOffset']." limit $Lmt ";	
	$rslt = pg_query($qry);
	$_SESSION['STotRows']=$TotalRows;//gi
	$FColor="#000000";//gi
	$SlNo=$_SESSION['SOffset']+1;//gi
		
if($TotalRows)
{				
		
?>	
 <table>
		<tr>
			<td width="70%"></td>
			<td width="19%"></td>
			<td>
<img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "onClick="go_pdf();">&nbsp;
<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel();">&nbsp;</div>
</td></tr>
		</table>
						
<!------------------------------------------------------------------------------------------------------------------>		
<table  border="1" cellpadding="1" width="100%" class ="search_result_tbl"  style="border-collapse:collapse" align="center">
  <tr  class ="search_result_tbl" >
    <caption >
  		<h1> Search Result</h1>
		
  </caption>
  <tr>
		<th colspan="22" bgcolor="#004080" align="left">
			<?php
				displayRptButtons4Off($_SESSION['SOffset'],$TotalRows,$_SESSION['BalRows'],$_SESSION['STotRows'],"expiry.php",$FColor,$Lmt,$offtype);
				//$_SESSION['SOffset']=100;
			?>
		</th>
	</tr>
  	  <th scope="col">SL.No.</th>
	  <th scope="col">Reference No</th>
      <th scope="col">Product</th>
      <th scope="col">Batch Id</th>
      <th scope="col">Expiry Date</th>
      <th scope="col">Quantity</th>
      <th scope="col">Amount </th>
	  <th scope="col">Type</th>
  </tr>
  <?php 
  $sl=0;
		if(pg_num_rows($rslt))
		{
		while($rslt_row = pg_fetch_object($rslt))
		{
				$despatch_id = $rslt_row -> despatch_id;
				$product_index = getAfield($conn,"product_index","godown.despatch_d","where despatch_id='$despatch_id'");
				$product =getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
				$product_type=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
				$batch_id = getAfield($conn,"batch_id","godown.despatch_d","where despatch_id='$despatch_id'");
				$quantity = getAfield($conn,"quantity","godown.despatch_d","where despatch_id='$despatch_id'");
				$dbobdate=$rslt_row -> despatch_date;
				$amount =$rslt_row -> amount;
				$date = getDateIn_DMY($dbobdate);
				
		  ?>
		  <tr>
		  <td scope="col"><?php echo ++$sl;?></td>
		  <td scope="col"><?php echo $despatch_id;?></td>
			<td scope="col"><?php echo $product;?></td>
			<td scope="col"><?php echo $batch_id; ?></td>
			<td scope="col"><?php echo $date;?></td>
			<td scope="col"><?php echo $quantity;?></td>
			<td scope="col"><?php echo $amount;?></td>
			<td scope="col"><?php echo $product_type;?></td>
		  </tr>
			<?php }
		}
}
  else
  {?>
  <tr><td colspan ="50" align="center">Nothing to Display</td></tr><?php 
  		
  }
  		
}
 ////////////////////////////////////////////////////////////////////////////
 	function setOffSetAndBalanceRows4Off($GgloSel,$FirstCase,$Lmt,$RecLmt,$TotalRows)
	{
		if($GgloSel=="pre")
		{	
			$_SESSION['SOffset']-=$Lmt;
			$_SESSION['BalRows']+=$Lmt;
			
			if($_SESSION['SOffset']<0)
			{
				$_SESSION['SOffset']=0;
				$_SESSION['BalRows']=$_SESSION['STotRows'];
			}
		}
		else if($GgloSel=="next")
		{	
			$cuoffset=$_SESSION['SOffset']+1;
			
			if($cuoffset==$FirstCase)
			{	
				if(isset($_SESSION['BalRows']) && $_SESSION['BalRows'])
				{	
					if($_SESSION['BalRows']>$Lmt)
					{		
						$_SESSION['SOffset']+=$Lmt;
						$_SESSION['BalRows']-=$Lmt;
					}
					else
					{
						$_SESSION['SOffset']+=$_SESSION['BalRows'];
						$_SESSION['BalRows']=0;
					}
				}
				//else msgprint("IN 1st ELSE");
			}
			else
			{
				if($FirstCase)  
				{
					if($FirstCase<=$Lmt)
					{
						$_SESSION['SOffset']=0;
						$_SESSION['BalRows']=$_SESSION['STotRows'];
					}
					else
					{
						$_SESSION['SOffset']=$FirstCase-1;
						$_SESSION['BalRows']=$_SESSION['STotRows']-$_SESSION['SOffset'];
					}
				}
				//else msgprint("IN 2nd ELSE");
			}
		}
		else if($GgloSel=="first")
		{
			$_SESSION['SOffset']=0;
			$_SESSION['BalRows']=$_SESSION['STotRows'];
		}
		else if($GgloSel=="last")
		{
			if($TotalRows>$Lmt)
				$_SESSION['SOffset']=$TotalRows-$Lmt;
			else $_SESSION['SOffset']=0;
			$_SESSION['BalRows']=0;
		}
		else $_SESSION['SOffset']=0;
		
		$_SESSION['mysec']=$_SESSION['SOffset'];
		$_SESSION['mybalrows']=$_SESSION['BalRows'];
	}
  
  
  function displayRptButtons4Off($secOffset,$TotalRows,$secBalRows,$secTotRows,$spage,$FColor,$Lmt,$OffType)
	{
		if($TotalRows)
		{
		
		    //echo $TotalRows;//10
			$blnctotal=$secOffset+$secBalRows;//0
			
			$sval="next";
			$fromnum=$secOffset+1;//1
			$tonum=$fromnum+$Lmt-1;//5
			if($tonum>$TotalRows) $tonum=$TotalRows;
			print("<table border='0' width='100%' cellpadding='0' cellspacing='0'>");
			print("<tr>");
			print("<td align='left' width='10%' valign='middle' height='30' nowrap>&nbsp;&nbsp;");
			print("<a href=\"$spage?gloSel=first&cbooffcat=$OffType\" title='First'>");
			print("<font color='$FColor'>");
			print("<img src='../images/first.gif' border='0'title='First'/>");
			print("</font></a>&nbsp;&nbsp;");
			if($secBalRows==$secTotRows)
			{
				print("<font color='$FColor'>");
				print("<img src='../images/previous.gif' border='0' title='Previous'/>");
				print("</font>&nbsp;&nbsp;");
			}
			else
			{
				print("<a href=\"$spage?gloSel=pre&cbooffcat=$OffType\">");
				print("<font color='$FColor'>");
				print("<img src='../images/previous.gif' border='0' title='Previous'/>");
				print("</font></a>&nbsp;&nbsp;");
			}
			print("</td>");
			print("<td align='left' width='20%' valign='middle' nowrap nowrap>");
			print("<input type='text' name='txtEntVal' id='txtEntVal' class='smalltxt' ");
			print(" onKeyPress='return Numeric(event)' maxlength='10' ");
			print("value='$fromnum'/>&nbsp;");
			print("<font color='$FColor'>&nbsp;to <strong>$tonum</strong>");
			print(" of <strong>&nbsp;$TotalRows</strong> &nbsp;&nbsp;</font>");
			print("<input type=\"hidden\" name=\"hidTotDisp\" id=\"hidTotDisp\" value=\"$tonum\"/></td>");
			print("<td align='left' width='70%' valign='middle' nowrap>");
			print("<font color='$FColor'>");
			print("<img src='../images/next.gif' border='0' class='btncur' title='Next' ");
			
			print("onClick=\"sbtForm('$spage','$sval',$TotalRows)\"");
			
			print("/>");
			print("</font>");
			print("&nbsp;&nbsp;<a href=\"$spage?gloSel=last&cbooffcat=$OffType\">");//,
			print("<font color='$FColor'>");
			print("<img src='../images/last.gif' border='0' title='Last'/>");
			print("</font></a>");
			print("</td>");
			
			print("</tr>");
			print("</table>");
		} else print("&nbsp;");
	}
//////////////////////////////////////////////////////////////////////////////////////////
?>
</table>
</form>
	</body>

</html>