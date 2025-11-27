<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");
$conn= dbconnect();
$i=0;$SlNo =0;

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
/*************************************************************************************************************/
	
    $FirstVal=isset($_REQUEST['txtEntVal']) && $_REQUEST['txtEntVal'] ? $_REQUEST['txtEntVal'] : 0;//For Pagination
	$GgloSel=isset($_REQUEST['gloSel']) && $_REQUEST['gloSel'] ? $_REQUEST['gloSel'] : "";//For Pagination
	$Lmt=100;//For Pagination
/*************************************************************************************************************/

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
/*************************************************************************************************************/

 $counter_index  = isset($_POST["cmb_stock"]) && $_POST["cmb_stock"] ? $_POST["cmb_stock"] : 0 ;
 if($counter_index)
 $_SESSION['co'] =$counter_index ;
/*************************************************************************************************************/
$fields_qry = "select counter_index, counter_id,counter_name, status from parameter.counter_m ";
if($counter_index )
$fields_qry .= "  where counter_index = $counter_index ";
$fields_qry .= " order by  status,counter_name  asc";

$_SESSION['fields_qry'] = $fields_qry;
$select_field =  isset($_POST['cmb_search_item'] ) && $_POST['cmb_search_item'] ? trim($_POST['cmb_search_item']) : 0;
$key_wrd =  isset($_POST['txt_keyword'] ) && $_POST['txt_keyword'] ? test_input($_POST['txt_keyword']) : "";
//$_SESSION['select_field'] = $select_field;
//$_SESSION['key_wrd'] = $key_wrd;
//echo $fields_qry;

/*************************************************************************************************************/
?>
<!doctype html>
 <html>
 <head>
		<title>MCPMS</title>
		<link rel="stylesheet" href="../css/jquery.css">
        <link type="text/css" rel="stylesheet" href="../css/extstyle.css">
        <link type="text/css"  rel="stylesheet" href="../css/mcpmsstyle.css">
        <link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
        <link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
        <link type="text/css"  rel="stylesheet" href="../js/jscalendar/calendar-win2k-cold-2.css">
        
		<script src="../js/jquery2.js"></script>
	    <script src="../js/jquery3.js"></script>
	    <script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	    <script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
        <script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	    <script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
        <script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
		<script type="text/javascript">
		
		function go_pdf(id)
		{
			window.open ('stock_all_pdf.php?counter_type='+id);
		}
		/*************************************************************************************************************/

		function go_excel(id)
		{
		var serch_val=document.getElementById("cmb_search_item").value ;
		var keywrd=document.getElementById("txt_keyword").value ;
		window.open ('stock_all_excel.php?=counter_index'+id+'&keywrd='+keywrd+'&search_val='+serch_val);
		}
		/*************************************************************************************************************/

		 function type_autocomplete()
	     {
				  
				  $(function()
				   {
					 $( "#txt_keyword" ).autocomplete({
					 source: function(request, response) {
					 $.getJSON
					 (

						"Select_type.php",
						{ term:request.term, type:$('#cmb_search_item').val() }, 
						 response
						);
					},
					minLength: 0
				});
			});
		  }
		/*************************************************************************************************************/
  
		function split_company(value)
		{
			var split_value=value.split('***');
			document.getElementById("txt_keyword").value=split_value[0];
		}
		/*************************************************************************************************************/
		function split_product(value)
		{
		  var split_value=value.split('**');
		  document.getElementById("txt_keyword").value=split_value[0];
		}
		/*************************************************************************************************************/
		</script>
	</head>
	
	<body>
	<form action=""  method="post"  id="frm"  name ="frm">
		<?php MasterPageHeader("../");?>
		<br><br><br><br>
		<table  class="tb_main1m" width="90%" cellpadding="3" cellspacing="3" border="0" align="center">
		 <tr class="headerrow"><td colspan="3">Current Stock Details</td></tr>
          <!-------------------------------------------------------------------------------->
           <tr>
               <td width="2%">&nbsp;</td>
                <td width="96%" class="labels">	<fieldset class="fieldsetnew1"  style="width:auto " >
   			 	 <table width = "89%">
    			   <tr>
                     <td colspan="2"><legend>Search </legend></td>
            </tr>
          <!-------------------------------------------------------------------------------->
                  <tr>
                     <td class="fontlabel">Stock at</td>
                      <td><select name="cmb_stock"  class="combo_small"  id="cmb_stock"  onChange="submit(this);">
                        <option value="0">All</option>
                         </select></td>
                 </tr>
        <!-------------------------------------------------------------------------------->
        <tr>
           <td width="29%" class="fontlabel">Search By </td>
              <td width="71%"><select name="cmb_search_item" class="combo_small" id="cmb_search_item">
		
		  	 <option value="0" <?php if($select_field == 0) print ("selected"); ?>>Select</option>
             <option value="2" <?php if($select_field == 2) print ("selected"); ?>>Item Name</option>
             <option value="3" <?php if($select_field == 3) print ("selected"); ?>>Type</option>
             <option value="4" <?php if($select_field == 4) print ("selected"); ?>>Chemical</option>
             <option value="5" <?php if($select_field == 5) print ("selected"); ?>>Company</option>
	         </select></td>
      </tr>
      <!-------------------------------------------------------------------------------->
      <tr>
        <td class="fontlabel">Keyword to find </td>
        <td><input name="txt_keyword" type="search" class="txtbox" id="txt_keyword"  style="width:300px; "
             value="<?php echo $key_wrd;?>"  onKeyPress="type_autocomplete();" onChange="split_company(this.value);"
             onBlur="split_product(this.value);"/>
            <input type="image" src="../images/search.png" id= "btn_search" name="btn_search" alt="Submit Form" width="20" height="20" />
        </td>
      </tr>
     <!-------------------------------------------------------------------------------->
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
       <!-------------------------------------------------------------------------------->
    </table>
    </fieldset></td>
    <td width="2%">&nbsp;</td>
  </tr>
</table>
</form>
<br><br>
<div style="width:100% " align="right">
<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel(<?php echo $counter_index?>);">&nbsp;&nbsp;</div>
<!-------------------------------------------------------------------------------->
  <?php 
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
       $data_qry.="where product_index in(select product_index from parameter.product_m where lower(description) like lower('$key_wrd%'))";
	   break;
	 }
	 case "3" :
	 {
		$data_qry.="where product_index in(select product_index from parameter.product_m where lower(ptype) like lower('$key_wrd%'))";
					break;
	 }
	 case "4" :
	 {
	  $data_qry.="where product_index in(select product_index from parameter.product_m where lower(chemical_name)like lower('$key_wrd%'))";
							break;
	 }
	 case "5" :
	 {
		$data_qry .="  where product_index in(select product_index from parameter.product_m where comp_index in 
		           (select comp_index from parameter.company_m where lower(comp_id) like lower('$key_wrd%' ))) ";
		break;
	 }
	 default : break;
	}//switch
  } //select field
	//echo $data_qry;
	
	$TotalRows=pg_num_rows(pg_query($conn,$data_qry));//gi
	$_SESSION['STotRows']=$TotalRows;//gi
	if(!isset($_SESSION['BalRows'])) $_SESSION['BalRows']=$TotalRows;//gi
	setOffSetAndBalanceRows4Off($GgloSel,$FirstVal,$Lmt,$Lmt,$TotalRows);//gi
	if($_SESSION['OffDet_OrderBy']) $_SESSION['OffDet_preOrdBy']=$_SESSION['OffDet_OrderBy'];//gi
	if($_SESSION['OffDet_Ord']) $_SESSION['OffDet_preOrd']=$_SESSION['OffDet_Ord'];//gi
	
    $data_qry=$data_qry."order by product_index,expiry_date"." offset ".$_SESSION['SOffset']." limit $Lmt ";	
	$_SESSION['main_qry'] = $data_qry;
	$rslt = pg_query($conn,$data_qry);
	$_SESSION['STotRows']=$TotalRows;//gi
	$FColor="#000000";//gi
/******************************************************************************************************/		                    
if($TotalRows)
{	
?>							
<table  border="1" cellpadding="1" width="100%" class ="search_result_tbl"  style="border-collapse:collapse" align="center">
  <caption ><h2>Search Result</h2></caption>
  <tr><th colspan="22" bgcolor="#004080" align="left">
  <?php
  displayRptButtons4Off($_SESSION['SOffset'],$TotalRows,$_SESSION['BalRows'],$_SESSION['STotRows'],"stock_all.php",$FColor,$Lmt,$offtype);
  ?>
  </th>
  </tr>
<!-------------------------------------------------------------------------------------------------------------------->		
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
        <th width="4%" scope="col"><?php echo $row2 -> counter_name ;?></th>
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
    <th width="4%" scope="col">CR</th>
    <th width="4%" scope="col">SR</th>
    <th width="4%" scope="col">MRP</th>
  </tr>
<!---------------------------------------------------------------------------->
 <?php							
 if(pg_num_rows($rslt))
 {
        $SlNo=$_SESSION['SOffset']+1;//gi
		
		while($rslt_row = pg_fetch_object($rslt))
		{	
			$product_index=$rslt_row -> product_index;
			$batch_id = $rslt_row -> batch_id;
			 $expiry_date1= $rslt_row -> expiry_date;
		    $expiry_date = getdisplayexpiry($rslt_row -> expiry_date);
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
					 batch_id='$batch_id' and expiry_date='$expiry_date1'");
					 if(!$counter_qty)$counter_qty=0;
					 $total=$total+$counter_qty;
				   }
				   else
				   {
					 $counter_qty=getAfield($conn,"sum(counter_quantity-sales_quantity)","godown.stock_godown_d",
					 "where counter_index =$cindex and stock_godown_m_index  IN( select stock_godown_m_index from  
					 godown.stock_godown_m  where product_index ='$product_index' and 
					 batch_id='$batch_id' and expiry_date='$expiry_date1')"); 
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
				  
				  
				  $sel_price = $rslt_row -> sel_price;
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
                    <td scope="col"><?php echo $cr;?></td>
			        <td scope="col"><?php echo $sel_price;?></td>
			        <td scope="col"><?php echo $mrp;?></td>
		            </tr>
<?php 
     $str="";
	  $SlNo++;
	//  $TotalRows=$_SESSION['STotRows'];//gi
	 $TotalRows= $SlNo;
	 $_SESSION['STotRows']=$TotalRows;//gi
	 if(!isset($_SESSION['BalRows'])) $_SESSION['BalRows']=$TotalRows;//gi
	 setOffSetAndBalanceRows4Off($GgloSel,$FirstVal,$Lmt,$Lmt,$TotalRows);//gi
	  
	}
  }
 
}//while
}
  else
  {?>
  <tr><td colspan ="50" align="center">Nothing to Display</td></tr><?php 
  }
}  
 /**************************************************************************************************/ 
  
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
  /**********************************************************************************************************************/
  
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
			//print("<input type='text' name='txtEntVal' id='txtEntVal' class='smalltxt' ");
			//print(" onKeyPress='return Numeric(event)' maxlength='10' ");
			//print("value='$fromnum'/>&nbsp;");
			//print("<font color='$FColor'>&nbsp;to <strong>$tonum</strong>");
			//print(" of <strong>&nbsp;$TotalRows</strong> &nbsp;&nbsp;</font>");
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
?>
</table>

</body>

</html>