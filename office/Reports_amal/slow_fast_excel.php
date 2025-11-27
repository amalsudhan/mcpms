<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");
$conn= dbconnect();

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'stock details'.".xls");  

$frm_date = $_SESSION['frm_date'] ; 
$to_date = $_SESSION['to_date']; 
$rad_sel = $_SESSION['rad_sel']; 
if($rad_sel==1)
 $main_title = "Slow Moving Register Between ".$frm_date." and ".$to_date;
 if($rad_sel==2)
 $main_title = "Fast Moving Register Between ".$frm_date." and ".$to_date;
 else
 $main_title= "No Sale Register Between ".$frm_date." and ".$to_date;
 $main_title=$_SESSION['title']; 
 $qry=$_SESSION['slowquery'];

/**************************************************************************/
?>
<table  border="1" cellpadding="1" width="100%" >
<tr><td colspan="4"><center><h3>HDS Paying Counter</h3> </center></td></tr>
<tr><td colspan="4"><center><h3>Medical College Hospital, Trivandrum</h3> </center></td></tr>
<tr><td colspan="4"><h4><?php echo $main_title;?></h4></td></tr>
  <tr>
  <th align="left" >SL.No.</th>
  <th align="left">Product Name</th>
  <th align="left">Company ID</th>
  <th align="left">Sales Quantity</th>	
  </tr>
<?php 
$sl =0;
 if($frm_date && $to_date)
		{
				$dbfrmdate = getdbdate($frm_date); 
				$dbtodate = getdbdate($to_date);
				if($frm_date <= $to_date )
				$ob_date = $frm_date;
				else
				$ob_date = $to_date;
				$rslt = pg_query($conn,$qry);
				while($rows=pg_fetch_object($rslt))
				{
				$sl++;
				$product_index=$rows->product_index; 
				$desc=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
				
				$compid=getAfield($conn,"comp_id","parameter.product_m","where product_index=$product_index  order by comp_id asc ");
				$batch_id=$rows->batch_id; 
				$sr=$rows->mrp; 
				$sale_qty=$rows->total; 
		
 ?>
		  <tr>
		  <td align="left"><?php echo $sl;?></td>
			<td align="left"><?php echo $desc;?></td>
			<td align="left"><?php echo $compid;?></td>
			<td align="left"><?php echo (int)$sale_qty; ?></td>
		  </tr><?php
		  }
 }
  else
  {?>
  <tr><td colspan ="50" align="center">Nothing to Display</td></tr><?php 
  		
  }
?>
</table>
