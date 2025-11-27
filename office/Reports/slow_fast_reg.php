<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");
include("../js/snccjsfns.js");
$conn= dbconnect();
$today =  date('d/m/Y');
$frm_date_dflt=date("d/m/Y", strtotime("-1 month"));
/****************************************************************************************************/
$rad_sel=isset($_POST['rad_wise']) && trim($_POST['rad_wise'] )? $_POST['rad_wise'] :1; 

$frm_date  = isset($_POST["frm_date"]) && $_POST["frm_date"] ? test_input($_POST["frm_date"]) : '';

$to_date  = isset($_POST["to_date"]) && $_POST["to_date"] ? test_input($_POST["to_date"]) : '' ;

$product_index = isset($_POST["cmb_prdct"]) && $_POST["cmb_prdct"] ? $_POST["cmb_prdct"] : 0 ;
$distributor=isset($_POST['txt_distributor']) && htmlentities(pg_escape_string( trim($_POST['txt_distributor'])))? $_POST[ 
	 'txt_distributor'] :'';
$comp_index  = isset($_POST["cmb_cmpny1"]) &&  htmlentities(pg_escape_string($_POST["cmb_cmpny1"])) ? $_POST["cmb_cmpny1"] : 0 ;
$distributor=trim($distributor);
	$distributor_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_id='$distributor'");
/****************************************************************************************************/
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
  <!----------------------------------------------------------------------------------------------->
   
	    <script src="../js/jquery2.js"></script>
	    <script src="../js/jquery3.js"></script>
	    <script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	    <script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
        <script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	    <script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
        <script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
		<script type="text/javascript">
		$(function() {
		$( "#txt_distributor" ).autocomplete({
			source: 'searchdistributor.php',
			minLength:0
			});
	     });
	
		function go_pdf()
		{
					window.open ('slow_fast_pdf.php');
		}
		function go_excel(id)
		{
					window.open ('slow_fast_excel.php');
		}
		function split_supplier(value)
		{
		var split_value=value.split('***');
		document.getElementById("txt_distributor").value=split_value[0];
		}
		
		/************************************************************/
		 function type_autocomplete()
	     {
				  $(function()
				   {
					 $( "#cmb_cmpny1" ).autocomplete({
					 source: function(request, response) {
					 $.getJSON
					 (
						"../Accounts/load_company.php",
						{ term:request.term, type:$('#txt_distributor').val() }, 
						 response
						);
					},
					minLength: 0
				});
			});
		  }
  
       function split_company(value)
	   {
		var split_value=value.split('***');
		document.getElementById("cmb_cmpny1").value=split_value[0];
	}
 		
 /********************************************************************/
        </script>
     <!---------------------------------------------------------------------------------->
	</head>
	<body>
    <!---------------------------------------------------------------------------------->
	 <form action=""  method="post"  id="frm"  name ="frm">
		<?php MasterPageHeader("../");?>
		<br><br><br><br>
   <!---------------------------------------------------------------------------------->
	<table  class="tb_main1m" width="90%" cellpadding="3" cellspacing="3" border="0" align="center">
		<tr class="headerrow">
		  <td colspan="3">Slow/Fast Moving Register </td>
		</tr>
   <!---------------------------------------------------------------------------------->
     <tr>
      <td width="2%">&nbsp;</td>
      <td width="96%" class="labels">	<fieldset class="fieldsetnew1"  style="width:auto " >
      <table width = "89%">
      <tr>
        <td colspan="2"><legend>Search </legend></td>
      </tr>
      <!---------------------------------------------------------------------------------->
	  <tr>
			<td width="18%" align="left">&nbsp;</td>
			<td colspan="3">
			<input type="radio" name="rad_wise" id="cmpany" <?php if($rad_sel==1) { ?>checked <?php } ?> 
             onClick="submit(this.frm);" value="1">Slow Moving	
             	
			<input type="radio" name="rad_wise" id="supplier" <?php if($rad_sel==2) { ?>checked <?php } ?> 
            onClick="submit(this.frm);" value="2">Fast Moving
            
			<input type="radio" name="rad_wise" id="nosale" <?php if($rad_sel==3) { ?>checked <?php } ?> 
            onClick="submit(this.frm);" value="3">No Sale			</td>
            <td></td>
			<td></td>
			<td width="10%"></td>
		</tr>
      <!---------------------------------------------------------------------------------->
      <tr>
        <td class="fontlabel">From Date </td>
        <td> <input type="text" name="frm_date" id="frm_date" value="<?php if($frm_date ) print($frm_date); 
		     else echo $frm_date_dflt;?>" onBlur="checkDate(this);">
		     <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
                <script type="text/javascript">
				Calendar.setup({
				inputField : "frm_date",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			    </script>       </td>
       </tr>
    <!---------------------------------------------------------------------------------->
      <tr>
        <td width="29%" class="fontlabel">To Date </td>
        <td width="71%">          <input type="text" name="to_date" id="to_date" value="<?php  if($to_date ) print($to_date); 
		 else echo $today;?>" onBlur="checkDate(this);">
		 <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal2"/>
                        <script type="text/javascript">
				Calendar.setup({
				inputField : "to_date",
				ifFormat : "%d/%m/%Y",
				button : "cal2"
				}); 
			    </script></td>
      </tr>
    <!---------------------------------------------------------------------------------->
         <tr>
			 <td align="left"  class="fontlabel">Distributor</td>
			 <td><input type="text" name="txt_distributor" id="txt_distributor" 
                 value="<?php if($distributor) echo $distributor; ?>" class="txtboxlarge1" onChange="split_supplier(this.value);"></td>
			 <td>&nbsp;</td>
		    <td width="23%">&nbsp;</td>
			<td width="21%"></td>
		</tr>
      <!--------------------------------------------------------------------------------------------->
      <tr id='cmb_cmpny_dis'>
          <td class="fontlabel">Company</td>
          <td>
           <input type="text" name="cmb_cmpny1" id="cmb_cmpny1" 
                 value="<?php if($comp_index) echo $comp_index; ?>" class="txtboxlarge1" 
                     onClick="type_autocomplete();" onChange="split_company(this.value);"/>
         
           <!-- <select name="cmb_cmpny1" class="combo_small" id="cmb_cmpny1"  onBlur="load_product(this.value);">
		     <option value="0">--Select--</option>
             </select>-->
        </td>
        
       </tr>
     <tr>
        <td>&nbsp;</td>
        <td><input name="show_report" type="submit" class="button" id="show_report" value="Show">
		 <input name="btn_clear" id="btn_clear"  type="reset" class="button" i value="Clear" onClick =
          "window.parent.location.href='slow_fast_reg.php';" ></td>
       </tr>
    </table>
    </fieldset></td>
    <td width="2%">&nbsp;</td>
  </tr>
</table>
</form>
<!---------------------------------------------------------------------------------->
<br><br>
<?php 
if(isset($_POST['show_report']) )
{
    if($rad_sel==1)
    $main_title="Slow Moving Product Register   From ".  $frm_date."  To  ".$to_date;
    else if($rad_sel==2)
    $main_title="Fast Moving Product Register From ". $frm_date."  To  ".$to_date;
    else
    $main_title="No Sale Product Register From ". $frm_date."  To  ".$to_date;
	
	if($distributor)
	{
		$main_title.="  Distributor Name : " .$distributor_name;
	}
?>
<!---------------------------------------------------------------------------------->
  <div style="width:100% " align="right"><img src="../images/pdf.png" alt="PDF"  
   title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
   onClick="go_pdf();">&nbsp;
   <img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"
     style="cursor:pointer " onClick="go_excel();">&nbsp;&nbsp;</div>
<!---------------------------------------------------------------------------------->
        <table width="93%" align="center">
		<tr>
		<td>
	    <table id="item_issue_grid" class="display"  cellspacing="0" width="100%" >
	     <thead>
	     <tr>
			<th align="left">Product Name</th>
			<th align="left">Company ID</th>
			<!--/*<th align="left">Selling Rate</th>*/-->
			<th align="left">Sales Quantity</th>
		</tr>
	    </thead>
	    <tfoot>
	       <tr>
              <tr>
              <th align="left">Product Name</th>
           <!--/*   <th align="left">Company ID</th>*/-->
              <th align="left">Selling Rate</th>
              <th align="left">Sales Quantity</th>
          </tr>
	</tfoot>
	</table>
  <!------------------------------------------------------------------------------------------------------>  
	<script type="text/javascript">
		$(document).ready(
		function(){
		
		   var id=1;
			  if (document.getElementById('cmpany').checked)
			  {
                 id = document.getElementById('cmpany').value;
               }
			   if (document.getElementById('supplier').checked)
			   {
                 id = document.getElementById('supplier').value;
               }
			   if (document.getElementById('nosale').checked)
			   {
                 id = document.getElementById('nosale').value;
               }
			   //alert(id);
			  if(id==1)
			  {
						$('#item_issue_grid').DataTable({
						 "order": [ 2, 'asc' ],
						 "processing": true,
						"serverSide": true,
						 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 2 }],
						"sAjaxSource": "slow_grid.php"
					});
					
					$('#item_issue_grid thead').css(
					{
					'cursor':'pointer',
					'font-size':'small'
					}
					);
					$('#item_issue_grid tbody,tfoot').css(
					{
					'font-size':'small'
					}
					
					);
				}
				else if(id==2)
				{
						 $('#item_issue_grid').DataTable({
						 "order": [ 2, 'desc' ],
						 "processing": true,
						"serverSide": true,
						 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 2 }],
						"sAjaxSource": "slow_grid.php"
					});
					
					$('#item_issue_grid thead').css(
					{
					'cursor':'pointer',
					'font-size':'small'
					}
					);
					$('#item_issue_grid tbody,tfoot').css(
					{
					'font-size':'small'
					}
					
					);
				}
				else
				{
					$('#item_issue_grid').DataTable({
						 "order": [ 1, 'descc' ],
						 "processing": true,
						"serverSide": true,
						 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 2 }],
						"sAjaxSource": "slow_grid.php"
					});
					
					$('#item_issue_grid thead').css(
					{
					'cursor':'pointer',
					'font-size':'small'
					}
					);
					$('#item_issue_grid tbody,tfoot').css(
					{
					'font-size':'small'
					}
					
					);
					
				}
				
		});
	</script>
<!------------------------------------------------------------------------------------------------------>  
	</td>
	</tr>
	</table>
	<?php
         $_SESSION['frm_date'] = $frm_date;
         $_SESSION['to_date'] = $to_date;
         $_SESSION['comp_index'] = $comp_index;
         $_SESSION['sup_index'] = $sup_index; 
         $_SESSION['prod_index'] = $product_index;
         $_SESSION['show_type'] = $show_type;
         $_SESSION['rad_sel'] = $rad_sel;
		 $_SESSION['title'] =$main_title;
		  $_SESSION['distributor'] =$distributor;
		   
		 
		if($frm_date && $to_date)
		{
				$dbfrmdate = getdbdate($frm_date); 
				$dbtodate = getdbdate($to_date);
				if( $distributor)
				{
						$strup = strtoupper($distributor);
			            $strlw = strtolower($distributor);
			            $strfir = ucfirst($distributor);
				}
				$qry="select distinct(product_index),product_index as compid,sum(quantity) as total from counter.sales_d
					  where DATE(created) >'$dbfrmdate' and  DATE(created) < '$dbtodate'";	
					  
				$slowqry_grid=" where  DATE(created) >'$dbfrmdate' and  DATE(created) < '$dbtodate'";		  	
				if($rad_sel==1)
				{
				     if($distributor && $comp_index  )
					 {
					   $qry.=" AND  product_index IN(select product_index FROM parameter.product_m 
			                  WHERE  comp_id IN(select a.comp_id FROM parameter.product_m  as a, parameter.supplier_d as b
		                     ,parameter.supplier_m as c
		                    WHERE a.comp_id=b.comp_id and b.sup_id=c.sup_id and c.sup_id = '$strup' and  a.comp_id='$comp_index')) ";
							  
					  $slowqry_grid.=" AND  product_index IN(select product_index FROM parameter.product_m 
			                  WHERE  comp_id IN(select a.comp_id FROM
			                  parameter.product_m  as a, parameter.supplier_d as b
		                     ,parameter.supplier_m as c
		                    WHERE a.comp_id=b.comp_id and b.sup_id=c.sup_id and c.sup_id = '$strup' and  a.comp_id='$comp_index')) ";	  					}
					else if($distributor && !$comp_index )
					{
					
					  $qry.=" AND  product_index IN(select product_index FROM parameter.product_m 
			                  WHERE  comp_id IN(select a.comp_id FROM parameter.product_m  as a, parameter.supplier_d as b
		                     ,parameter.supplier_m as c
		                    WHERE a.comp_id=b.comp_id and b.sup_id=c.sup_id and c.sup_id = '$strup')) ";
							  
					  $slowqry_grid.=" AND  product_index IN(select product_index FROM parameter.product_m 
			                  WHERE  comp_id IN(select a.comp_id FROM
			                  parameter.product_m  as a, parameter.supplier_d as b
		                     ,parameter.supplier_m as c
		                    WHERE a.comp_id=b.comp_id and b.sup_id=c.sup_id and c.sup_id = '$strup' )) ";	
					}
					else if(!$distributor && $comp_index )
					{
					   $qry.=" AND  product_index IN(select product_index FROM parameter.product_m 
			                  WHERE  comp_id IN(select comp_id FROM parameter.product_m 
		                      WHERE  comp_id='$comp_index')) ";
							  
					  $slowqry_grid.=" AND  product_index IN(select product_index FROM parameter.product_m 
			                  WHERE  comp_id IN(select comp_id FROM parameter.product_m 
		                      WHERE  comp_id='$comp_index')) ";	
					
					}
					 $qry.="group by product_index order by total asc";	
					 $slowqry_grid1=" group by  product_index";	
					/***********************************************************************************************/
				 }
				 else if($rad_sel==2)
				 {
				 	if($distributor && $comp_index  )
					 {
					   $qry.=" AND  product_index IN(select product_index FROM parameter.product_m 
			                  WHERE  comp_id IN(select a.comp_id FROM parameter.product_m  as a, parameter.supplier_d as b
		                     ,parameter.supplier_m as c
		                    WHERE a.comp_id=b.comp_id and b.sup_id=c.sup_id and c.sup_id = '$strup' and  a.comp_id='$comp_index')) ";
							  
					  $slowqry_grid.=" AND  product_index IN(select product_index FROM parameter.product_m 
			                  WHERE  comp_id IN(select a.comp_id FROM
			                  parameter.product_m  as a, parameter.supplier_d as b
		                     ,parameter.supplier_m as c
		                    WHERE a.comp_id=b.comp_id and b.sup_id=c.sup_id and c.sup_id = '$strup' and  a.comp_id='$comp_index')) ";	  					}
					else if($distributor && !$comp_index )
					{
					
					  $qry.=" AND  product_index IN(select product_index FROM parameter.product_m 
			                  WHERE  comp_id IN(select a.comp_id FROM parameter.product_m  as a, parameter.supplier_d as b
		                     ,parameter.supplier_m as c
		                    WHERE a.comp_id=b.comp_id and b.sup_id=c.sup_id and c.sup_id = '$strup')) ";
							  
					  $slowqry_grid.=" AND  product_index IN(select product_index FROM parameter.product_m 
			                  WHERE  comp_id IN(select a.comp_id FROM
			                  parameter.product_m  as a, parameter.supplier_d as b
		                     ,parameter.supplier_m as c
		                    WHERE a.comp_id=b.comp_id and b.sup_id=c.sup_id and c.sup_id = '$strup' )) ";	
					}
					else if(!$distributor && $comp_index )
					{
					   $qry.=" AND  product_index IN(select product_index FROM parameter.product_m 
			                  WHERE  comp_id IN(select comp_id FROM parameter.product_m 
		                      WHERE  comp_id='$comp_index')) ";
							  
					  $slowqry_grid.=" AND  product_index IN(select product_index FROM parameter.product_m 
			                  WHERE  comp_id IN(select comp_id FROM parameter.product_m 
		                      WHERE  comp_id='$comp_index')) ";	
					
					}
							  
					 $qry.=" group by product_index,mrp order by total desc";	
					 $slowqry_grid1=" group by product_index";	
			    }
				else
				{
				    $qry="SELECT distinct(product_index),product_index as compid 
					     FROM godown.stock_godown_m WHERE product_index NOT IN 
				         (SELECT product_index FROM counter.sales_d where DATE(created) >'$dbfrmdate' and 
					     DATE(created) <'$dbtodate') and stock_godown_m_index
					     IN(select stock_godown_m_index from godown.stock_godown_d
					     where (counter_quantity-sales_quantity>0)group by stock_godown_m_index)";
						 
				    $slowqry_grid="WHERE product_index NOT IN 
				         (SELECT product_index FROM counter.sales_d where DATE(created) >'$dbfrmdate' and 
					     DATE(created) <'$dbtodate') and stock_godown_m_index
					     IN(select stock_godown_m_index from godown.stock_godown_d
					     where (counter_quantity-sales_quantity>0)group by stock_godown_m_index)";	
						 
						 
					if($distributor && $comp_index  )
					 {
					   $qry.=" AND  product_index IN(select product_index FROM parameter.product_m 
			                  WHERE  comp_id IN(select a.comp_id FROM parameter.product_m  as a, parameter.supplier_d as b
		                     ,parameter.supplier_m as c
		                    WHERE a.comp_id=b.comp_id and b.sup_id=c.sup_id and c.sup_id = '$strup' and  a.comp_id='$comp_index')) ";
							  
					  $slowqry_grid.=" AND  product_index IN(select product_index FROM parameter.product_m 
			                  WHERE  comp_id IN(select a.comp_id FROM
			                  parameter.product_m  as a, parameter.supplier_d as b
		                     ,parameter.supplier_m as c
		                    WHERE a.comp_id=b.comp_id and b.sup_id=c.sup_id and c.sup_id = '$strup' and  a.comp_id='$comp_index')) ";	  					
					}
					else if($distributor && !$comp_index )
					{
					
					  $qry.=" AND  product_index IN(select product_index FROM parameter.product_m 
			                  WHERE  comp_id IN(select a.comp_id FROM parameter.product_m  as a, parameter.supplier_d as b
		                     ,parameter.supplier_m as c
		                    WHERE a.comp_id=b.comp_id and b.sup_id=c.sup_id and c.sup_id = '$strup')) ";
							  
					  $slowqry_grid.=" AND  product_index IN(select product_index FROM parameter.product_m 
			                  WHERE  comp_id IN(select a.comp_id FROM
			                  parameter.product_m  as a, parameter.supplier_d as b
		                     ,parameter.supplier_m as c
		                    WHERE a.comp_id=b.comp_id and b.sup_id=c.sup_id and c.sup_id = '$strup' )) ";	
					}
					else if(!$distributor && $comp_index )
					{
					   $qry.=" AND  product_index IN(select product_index FROM parameter.product_m 
			                  WHERE  comp_id IN(select comp_id FROM parameter.product_m 
		                      WHERE  comp_id='$comp_index')) ";
							  
					  $slowqry_grid.=" AND  product_index IN(select product_index FROM parameter.product_m 
			                  WHERE  comp_id IN(select comp_id FROM parameter.product_m 
		                      WHERE  comp_id='$comp_index')) ";	
					
					}
					$slowqry_grid1=" group by  product_index,stock_godown_m_index";	  
				}
				 //$qry.=" group by  product_index,stock_godown_m_index,batch_id  ";
			}	
			
			$_SESSION['slowquery_grid']=$slowqry_grid;
			$_SESSION['groupquery_grid']=$slowqry_grid1;
			//echo $slowqry_grid;
			//echo $slowqry_grid1;
			//echo $qry;
			$_SESSION['slowquery']=$qry;
		}
		
		?>
</table>
</body>
</html>