<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");
include("../js/snccjsfns.js");
$conn= dbconnect();
/*******************************************************************************************************/
// ON CLICK TO SHOW BUTTON 
/*******************************************************************************************************/
if(isset($_POST['show_report']) )
{
  $today =  date('d/m/Y');

 $mode_sel=isset($_POST['rad_wise']) && htmlentities(pg_escape_string(trim($_POST['rad_wise'])))? $_POST['rad_wise'] :1;

 $frm_date  = isset($_POST["frm_date"]) && htmlentities(pg_escape_string( $_POST["frm_date"])) ? test_input($_POST["frm_date"]) : '';

 $to_date  = isset($_POST["to_date"]) && htmlentities(pg_escape_string($_POST["to_date"] ))? test_input($_POST["to_date"]) : '' ;

 $selectby = isset($_POST["sel_by"]) && htmlentities(pg_escape_string($_POST["sel_by"] ))? $_POST["sel_by"] : '' ;

 $selectvalue = isset($_POST["txt_value"]) && htmlentities(pg_escape_string($_POST["txt_value"] ))? $_POST["txt_value"] : '' ;

 $product_index = isset($_POST["cmb_prdct"]) && htmlentities(pg_escape_string($_POST["cmb_prdct"] ))? $_POST["cmb_prdct"] : 0 ;
 
 if($mode_sel==1)
 {
  $comp_index  = isset($_POST["cmb_cmpny"]) &&  htmlentities(pg_escape_string($_POST["cmb_cmpny"])) ? $_POST["cmb_cmpny"] : 0 ;
 }
 elseif($mode_sel==2)
 {
  $comp_index  = isset($_POST["cmb_cmpny1"]) &&  htmlentities(pg_escape_string($_POST["cmb_cmpny1"])) ? $_POST["cmb_cmpny1"] : 0 ;
 }
 $sup_index=isset($_POST["cmb_supplier"]) &&  htmlentities(pg_escape_string($_POST["cmb_supplier"])) ? $_POST["cmb_supplier"]:0 ;
 $show_type=isset($_POST["rdo_qty_cost"]) &&  htmlentities(pg_escape_string($_POST["rdo_qty_cost"])) ? $_POST["rdo_qty_cost"] : 0;
 $distributor=isset($_POST['txt_distributor']) && htmlentities(pg_escape_string( trim($_POST['txt_distributor'])))? $_POST[
	   'txt_distributor'] :'';
 $distributor=trim($distributor);
	
/****************************************************************************************************/

    $_SESSION['frm_date'] = $frm_date;
	$_SESSION['to_date'] = $to_date;
	$_SESSION['selectby'] = $selectby;
	$_SESSION['prod_index'] =$product_index;
	$_SESSION['show_type'] = $show_type;

	$invoice_index_qry ="select invoice_index from godown.purchase_invoice_m where invoice_date";
		
	$qry = "select  product_index,batch_id,sr,sum((qty + free +replaced)*cast(pack as integer)) as purchase 
		    from godown.purchase_invoice_d where  invoice_index IN ( select invoice_index from godown.purchase_invoice_m 
			where app_status =3";
	$god_qury="  where  invoice_index IN ( select invoice_index from godown.purchase_invoice_m where app_status =3";
			
	if($frm_date && $to_date)
	{
		$dbfrmdate = getdbdate($frm_date);
		$dbtodate = getdbdate($to_date);
		
		$qry .= "  and invoice_date between '$dbfrmdate' and '$dbtodate' ";
		$god_qury.= "  and invoice_date between '$dbfrmdate' and '$dbtodate'";
		$main_title = "Stock Register Between ".$frm_date." and ".$to_date;
				
	    if($frm_date <= $to_date )
		$ob_date = $frm_date;
		else
		$ob_date = $to_date;
	    //echo $ob_date;
	}
	if($sup_index)
	{
		$qry .= " and sup_index in( select  sup_index from parameter.supplier_d where sup_id ='$sup_index' )";
		$god_qury.=" and sup_index in( select  sup_index from parameter.supplier_d where sup_id ='$sup_index' )";
		//$comp_name = getAfield($conn,"comp_index","parameter.supplier_d","where sup_index = $sup_index ");
		//$sub_title = "Company :".$comp_name;
	}
	if($comp_index )
	{
	    if($mode_sel==1)
        {
		  $qry .= " and sup_index in( select  sup_index from parameter.supplier_d where comp_id ='$comp_index' )";
		  $god_qury.= " and sup_index in( select  sup_index from parameter.supplier_d where comp_id ='$comp_index' )";
		}
		elseif($mode_sel==2)
		{
			$qry .= " and sup_index in( select  sup_index from parameter.supplier_d where comp_index = $comp_index )";
		    $god_qury.= " and sup_index in( select  sup_index from parameter.supplier_d where comp_index = $comp_index )";
		}
		//$comp_name =  getAfield($conn,"comp_index","parameter.company_m","where comp_index = $comp_index ");
		//$sub_title = "Company :".$comp_name;
	}
	if($product_index!="--select--")
	{
	 // echo"================".$product_index;
	  $qry .= " and product_id ='$product_index' ";
	  $god_qury.=" and product_id ='$product_index' ";
	  //$prod_name =  getAfield($conn,"description","parameter.product_m","where product_index = $product_index ");
	 // $sub_title .= " ,Product Name : ". $prod_name;
	}
	
    $qry .= " )group By product_index, batch_id , sr,invoice_index";
	$god_qury.=" )group By product_index, batch_id , sr,invoice_index,invoice_dep_index";
    //echo $qry;
	$_SESSION['qry_gow_grid']=$god_qury;
}
?>
<!-----------------------------------------DESIGN PART -------------------------------------------------------->
<!doctype html>
<html >
 <head>
  <title>MCPMS</title>
  
    <link rel="stylesheet" href="../css/jquery.css">
	<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
	<link type="text/css"  rel="stylesheet" href="../css/mcpmsstyle.css">
    <link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
    <link type="text/css"  rel="stylesheet" href="../js/jscalendar/calendar-win2k-cold-2.css">
    
  <!-----------------------------------------DESIGN PART -------------------------------------------------------->
  
        <script src="../js/jquery2.js"></script>
	    <script src="../js/jquery3.js"></script>
		<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
		<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
		<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	    <script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	    <script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
        
        
	    <script type="text/javascript">
		
		  function go_pdf()
		  {
				window.open ('godown_current_stock_pdf.php');
		  }
		  function go_excel(id)
		  {
					window.open ('godown_current_stock_excel.php');
		  }
  /*********************************************************************************************************/
          $(function() {
		      
		     $( "#cmb_cmpny" ).autocomplete({
		     source: 'search_cmpany.php',
		     minLength: 1
		    });
			
			$( "#cmb_supplier" ).autocomplete({
			  source: 'searchdistributor.php',
			  minLength:0
			  });
			  $( "#txt_value" ).autocomplete({
			  source: 'search_product.php',
			  minLength:0
			  });
			  
			   var type=$( "#rad_wise" ).val();
		    	if(type==1)
			    {
				    document.getElementById('company').style.display='';
				    document.getElementById('distributor').style.display='none';
					document.getElementById('cmb_cmpny_dis').style.display ='none';
					document.getElementById('txt_value').style.display ='none';
					document.getElementById('cmb_prdct').style.display ='';
					
			    }
			   else if(type==2)
			   {
				     document.getElementById('company').style.display='none';
					 document.getElementById('cmb_prdct').style.display = '';
					 document.getElementById('txt_value').style.display = 'none';
					 document.getElementById('distributor').style.display='';
					 document.getElementById('cmb_cmpny_dis').style.display ='';
			   }
			   else if(type==3)
			   {
				     document.getElementById('company').style.display='none';
				     document.getElementById('distributor').style.display='none';
					 document.getElementById('cmb_cmpny_dis').style.display = 'none';
					 document.getElementById('cmb_prdct').style.display = 'none';
					 document.getElementById('txt_value').style.display = '';
			   }
	       });
 /*****************************************************************************/
		 function loadcompany()
		 {
		 	var distitributor=$( "#cmb_distributor" ).val();
			 
		 }
/*****************************************************************************/
		 function loaddesign()
		 {
		    //alert('ok');
			var type=$( "#rad_wise" ).val();
			  //alert(type);
			if(type==1)
			    {
				    document.getElementById('company').style.display='';
				    document.getElementById('distributor').style.display='none';
					document.getElementById('cmb_cmpny_dis').style.display ='none';
					document.getElementById('txt_value').style.display ='none';
					document.getElementById('cmb_prdct').style.display ='';
					
			    }
			   else if(type==2)
			   {
				     document.getElementById('company').style.display='none';
					 document.getElementById('cmb_prdct').style.display = '';
					 document.getElementById('txt_value').style.display = 'none';
					 document.getElementById('distributor').style.display='';
					 document.getElementById('cmb_cmpny_dis').style.display ='';
			   }
			   else if(type==3)
			   {
				     document.getElementById('company').style.display='none';
				     document.getElementById('distributor').style.display='none';
					 document.getElementById('cmb_cmpny_dis').style.display='none';
					 document.getElementById('cmb_prdct').style.display ='none';
					 document.getElementById('txt_value').style.display ='';
			   }
			
		 }
 /**************************************************************************************/
        function loadProduct(value,id)
        {
			switch(id)
			{
				case "Company":
				{  xmlHttp=GetXmlHttpObject();
				   if (xmlHttp==null)
				   {
				       alert ("Your browser does not support AJAX!");
				       return;
				   } 
					 var url="load_Design.php";
					 url=url+"?funct="+value+"&dat="+id;
					 xmlHttp.onreadystatechange=load_company_result;
					 xmlHttp.open("GET",url,true);
					 xmlHttp.send(null);
					 break;
				 }
				 case "Distributor":
				 {  
				        xmlHttp=GetXmlHttpObject();
				        if (xmlHttp==null)
				        {
				          alert ("Your browser does not support AJAX!");
				          return;
				        } 
						 var url="load_Design.php";
						 url=url+"?funct="+value+"&dat="+id;
						 xmlHttp.onreadystatechange=load_Distributor_result;
						 xmlHttp.open("GET",url,true);
						 xmlHttp.send(null);
						 
						 break;

				 }
				 case "Product":
				 {  
				    xmlHttp=GetXmlHttpObject();
				    if (xmlHttp==null)
				    {
				       alert ("Your browser does not support AJAX!");
				       return;
				    } 
					 var url="load_Design.php";
					 url=url+"?funct="+value+"&dat="+id;
					 //xmlHttp.onreadystatechange=loadresult;
					 xmlHttp.open("GET",url,true);
					 xmlHttp.send(null);
					 					 break;

				 }
				 default:break;

				 
			 }
		}
/**************************************************************************************/
        function load_company_result() 
        { 
	      if (xmlHttp.readyState==4)
	      {
		    newDataArr=xmlHttp.responseText;
			document.getElementById('cmb_prdct').innerHTML=newDataArr;
		  }
	    }
/**************************************************************************************/
      function load_Distributor_result()
      {
	    if (xmlHttp.readyState==4)
	    {
	    //alert('ok');
	     newDataArr=xmlHttp.responseText;
	    //alert(newDataArr);
	    document.getElementById('cmb_cmpny1').innerHTML=newDataArr;
      }
}
/***************************************************************************************/
function load_product(value)
{
		//alert('ok'+value);
		xmlHttp=GetXmlHttpObject();
		if (xmlHttp==null)
		{
		   alert ("Your browser does not support AJAX!");
		   return;
		} 
		 var url="load_Product.php";
		 url=url+"?funct="+value;
		 xmlHttp.onreadystatechange=display;
		 xmlHttp.open("GET",url,true);
		 xmlHttp.send(null);
}
/***************************************************************************************/
   function display()
   {
   	    if (xmlHttp.readyState==4)
	    {
	    //alert('ok');
	     newDataArr=xmlHttp.responseText;
	    //alert(newDataArr);
	    document.getElementById('cmb_prdct').innerHTML=newDataArr;
         }
   }
/***************************************************************************************/

var xmlHttp;
var Gstr;
var FnHere;
var type;
var newDataArr=Array();
function GetXmlHttpObject()
{
	var xmlHttp=null;
	try
	{
		// Firefox, Opera 8.0+, Safari
		xmlHttp=new XMLHttpRequest();
	}
	catch (e)
	{
		// Internet Explorer
		try
		{
			xmlHttp=new ActiveXObject("Msxml2.XMLHTTP");
		}
		catch (e)
		{
			xmlHttp=new ActiveXObject("Microsoft.XMLHTTP");
		}
	}
	return xmlHttp;
}
/**************************************************************************************/
 </script>
  </head>
  <body>
<!-----------------------------------------FORM START-------------------------------------------------------->
 <form action=""  method="post"  id="frm"  name ="frm">
	<?php MasterPageHeader("../");?>
	<br><br><br><br>
	 <table  class="tb_main1m" width="90%" cellpadding="3" cellspacing="3" border="0" align="center">
	   <tr class="headerrow">
		 <td colspan="3">Stock Register </td>
	   </tr>
     <!---------------------------------------------------------------->
      <tr>
         <td width="2%">&nbsp;</td>
         <td width="96%" class="labels">	<fieldset class="fieldsetnew1"  style="width:auto " >
          <table width = "89%">
             <tr>
              <td colspan="2"><legend>Search </legend></td>
            </tr>
         <!---------------------------------------------------------------->
         <tr>
			<td class="fontlabel">Select Choose</td>
			<td colspan="3">
            <select name="rad_wise" id="rad_wise" onChange="loaddesign();">
            <option value="1" <?php if($mode_sel==1) print("selected"); ?>>Company Wise</option>
			<option value="2" <?php if($mode_sel==2) print("selected"); ?>>Distributor Wise</option>
            <option value="3" <?php if($mode_sel==3) print("selected"); ?>>Product Wise</option>
			</select>  
			</td>
            <td></td>
			<td></td>
			<td width="10%"></td>
		</tr>
     <!---------------------------------------------------------------->
           <tr>
             <td class="fontlabel">From Date </td>
             <td><input type="text" name="frm_date" id="frm_date" value="<?php if($frm_date ) print($frm_date); else echo $today;?>" 
             onBlur="checkDate(this);">
		      <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
              <script type="text/javascript">
		      Calendar.setup({ inputField : "frm_date",ifFormat : "%d/%m/%Y",button : "cal1"}); 
		      </script>
            </td>
           </tr>
    <!----------------------------------------------------------------------------------------------->
         <tr>
           <td width="29%" class="fontlabel">To Date </td>
           <td width="71%"><input type="text" name="to_date" id="to_date" value="<?php  if($to_date ) print($to_date);
	           else echo $today;?>" onBlur="checkDate(this);">
		     <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal2"/>
           <script type="text/javascript">
	       Calendar.setup({inputField : "to_date",ifFormat : "%d/%m/%Y",button : "cal2"}); 
		    </script>
          </td>
       </tr>
    <!------------------------------------------------------------------------------------------>
	      <tr  id='company'>  
            <td class="fontlabel">Company name</td>
            <td><input type="text" name="cmb_cmpny" id="cmb_cmpny" class="txtboxlarge1" onChange="loadProduct(this.value,'Company');" 
            value="<?php if($comp_index) echo $comp_index; ?>" />
            </td>
        </tr>
   <!------------------------------------------------------------------------------------------>
		 <tr  id='distributor'>
            <td class="fontlabel">Distributor</td>
             <td>
                
                <input type="text" name="cmb_supplier" id="cmb_supplier" 
                 value="<?php if($distributor) echo $distributor; ?>" class="txtboxlarge1" 
                     onChange="loadProduct(this.value,'Distributor');">
              </td>
        </tr>
   <!------------------------------------------------------------------------------------------>
	    <tr id='cmb_cmpny_dis'>
          <td class="fontlabel">Company</td>
          <td>
            <select name="cmb_cmpny1" class="combo_small" id="cmb_cmpny1"  onBlur="load_product(this.value);">
		     <option value="0">--Select--</option>
             </select>
        </td>
        
       </tr>
   <!------------------------------------------------------------------------------------------>
	   <tr>
        <td class="fontlabel" id='product'>product name:</td>
        <td>
            <select name="cmb_prdct" class="combo_small" id="cmb_prdct">
             <option value="0">--Select --</option>
		    </select>
            <input type="text" name="txt_value" id="txt_value" value="<?php if($search_value) echo $search_value; ?>" 
              class="txtboxlarge1">
      </td>
      </tr>
  <!------------------------------------------------------------------------------------------------------>  
      <tr>
         <td>&nbsp;</td>
         <td><input name="rdo_qty_cost"  id="rdo_qty_cost" type="radio"  value="1"  <?php if($show_type == 1 ) print("checked "); ?> >
         Show in Quantity
        <!-- <input name="rdo_qty_cost" id="rdo_qty_cost"  type="radio" value="2" <?php if($show_type == 2 ) print("checked = true; "); ?>  >
          Show in Cost--> </td>
      </tr>
    <!------------------------------------------------------------------------------------------------------>  
      <tr>
         <td>&nbsp;</td>
         <td><input name="show_report" type="submit" class="button" id="show_report" value="Show">
		 <input name="btn_clear" id="btn_clear"  type="reset" class="button"   value="Clear" onClick =	
            "window.parent.location.href='godown_stock_reg.php';" ></td>
      </tr>
   <!------------------------------------------------------------------------------------------------------>  
    </table>
    </fieldset></td>
    <td width="2%">&nbsp;</td>
    </tr>
<!------------------------------------------------------------------------------------------------------>  
    </table>
</table>
<!------------------------------------------------------------------------------------------------------>  
<table width="95%">
<?php
if(isset($_POST['show_report']))
{
?>
<!------------------------------------------------------------------------------------------------------>  

		<tr>
			<td width="73%"></td>
			<td width="19%"></td>
			<td><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" 
                style="cursor:pointer " onClick="go_pdf();">&nbsp;
               <img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"
               style="cursor:pointer " onClick="go_excel();">&nbsp;&nbsp;</div>
          </td>
     </tr>
	 </table>
  <!------------------------------------------------------------------------------------------------------>  
        <table width="93%" align="center">
		<tr>
		<td>
	    <table id="cheque_grid" class="display"  cellspacing="0" width="100%" >
	     <thead>
	        <tr>
              <th>Item Name</th>
              <th>Batch ID</th>
              <th>OB</th>
              <th>Purchase</th>
              <th >Sales</th>
              <th>Bad Stock </th>
              <th>CB</th>
	       </tr>
	    </thead>
	    <tfoot>
	       <tr>
              <th>Item Name</th>
              <th>Batch ID</th>
              <th>OB</th>
              <th>Purchase</th>
              <th >Sales</th>
              <th>Bad Stock</th>
              <th>CB</th>
             </tr>
	</tfoot>
	</table>
  <!------------------------------------------------------------------------------------------------------>  
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#cheque_grid').DataTable({
					 "order": [0,'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": true, "targets": 5 }],
					"sAjaxSource": "godown_stock_grid.php"
				});
				
		  		$('#cheque_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#cheque_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
		});
   </script>
<!------------------------------------------------------------------------------------------------------>  

	</td>
	</tr>
	</table>
     <?php 
	 }
	?>
</form>
<!-----------------------------------------END FORM--------------------------------------------------------->
</body>
</html>

