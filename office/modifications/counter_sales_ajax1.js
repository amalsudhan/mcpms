<script>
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
function load_pdt_details(condition,id,pdtname)
{	
		var index=document.getElementById("txt_product_code"+id).value; 
		var stock_index=document.getElementById("txt_index"+id).value; 
		//var fields = pdtname.split(/-/);
		var prdct_name=pdtname; 
		var product_index =index;
		var counter_index=document.getElementById("txt_counter_index").value; //alert(counter_index);
		document.getElementById('txt_qty'+id).value=""; 
		document.getElementById('txt_amount'+id).value=""; 
		var url="counter_sales_ajax1.php";
		switch(condition)
		{
				case "Pdt_details" :
				{
						//category=document.getElementById('cmb_category').value;
						//data = document.getElementById('search_string').value.trim();
						row_id=id;
						//alert("hai"+row_id);
						//alert(prdct_name);
						product_nameexst=prdct_name.split('***');
						product_nameexstnew=product_nameexst[0]; 
						//product_nameexstnew=urlencode(product_nameexstnew);
						//alert(product_nameexstnew);
						product_index=product_index;
						stock_index=stock_index;
						break;
				}
				
				default : break;
				
		}
		url=url+"?row_id="+row_id+"&condition="+condition+"&prdct_index="+product_index+"&product_name="+""+"&stock_index="+stock_index+"&counter_index="+counter_index;
		//url=url+"?row_id="+row_id+"&condition="+condition+"&stock_index="+stock_index;
		//url=url+"?row_id="+row_id+"&condition="+condition+"&prdct_index="+index;
		//alert(url);
		xmlHttp=GetXmlHttpObject();
		if (xmlHttp==null)
		{
			alert ("Your browser does not support AJAX!");
			return;
		} 
		xmlHttp.onreadystatechange=return_pdt_details; 
		xmlHttp.open("GET",url,true);
		xmlHttp.send(null);
		
}
function return_pdt_details()
{
		if (xmlHttp.readyState==4)
		{ 
				newDataArr=xmlHttp.responseText;
				newDataArr= JSON.parse(newDataArr);
				//alert (newDataArr);
				if(newDataArr)
				{
						chk_case=newDataArr[0];
						var array_len=newDataArr.length;
						switch(chk_case)
						{
								
								case "Pdt_details" :
								{			
								if(array_len>2)
								{
									var field_id=newDataArr[1];
								 //alert(field_id);
								document.getElementById("txt_product_code"+field_id).value=newDataArr[2][0];
								document.getElementById("txt_type"+field_id).value=newDataArr[2][1];
								document.getElementById("txt_mfg"+field_id).value=newDataArr[2][2];
								document.getElementById("txt_batch"+field_id).value=newDataArr[2][3];
								document.getElementById("txt_expiry"+field_id).value=newDataArr[2][4];
								document.getElementById("txt_mrp"+field_id).value=newDataArr[2][5];
								document.getElementById("txt_rate"+field_id).value=newDataArr[2][6];
								document.getElementById("txt_avail"+field_id).value=newDataArr[2][7];
								document.getElementById("txt_index"+field_id).value=newDataArr[2][8];
								document.getElementById("txt_rack"+field_id).value=newDataArr[2][9];
								document.getElementById("txt_product"+field_id).value=newDataArr[2][10];
								document.getElementById("txt_gst"+field_id).value=newDataArr[2][11];
								
								document.getElementById("txt_cgst"+field_id).value=newDataArr[2][12];
								document.getElementById("txt_sgst"+field_id).value=newDataArr[2][13];
								document.getElementById("txt_igst"+field_id).value=newDataArr[2][14];
								document.getElementById("txt_ugst"+field_id).value=newDataArr[2][15];
								
								document.getElementById('txt_qty'+field_id).focus();
								}
								else
								{
								//alert("Product not available");
								var field_id=newDataArr[1];
								document.getElementById("txt_product_code"+field_id).value="";
								document.getElementById("txt_type"+field_id).value="";
								document.getElementById("txt_mfg"+field_id).value="";
								document.getElementById("txt_batch"+field_id).value="";
								document.getElementById("txt_expiry"+field_id).value="";
								document.getElementById("txt_mrp"+field_id).value="";
								document.getElementById("txt_rate"+field_id).value="";
								document.getElementById("txt_avail"+field_id).value="";
								document.getElementById("txt_index"+field_id).value="";
								document.getElementById("txt_rack"+field_id).value="";
								document.getElementById("txt_product"+field_id).value="";
								document.getElementById("txt_gst"+field_id).value="";
								
								document.getElementById("txt_cgst"+field_id).value="";
								document.getElementById("txt_sgst"+field_id).value="";
								document.getElementById("txt_igst"+field_id).value="";
								document.getElementById("txt_ugst"+field_id).value="";
								
								document.getElementById('txt_product'+field_id).focus();
								}
								break;
							
								}
								default : break ;
						}
				}
		}
}

function loadbillno(value,index)
{
	//alert(value+index);
	var url="load_billno.php";
	url=url+"?funct="+value+"&index="+index;
	alert(url);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	xmlHttp.onreadystatechange=load_data;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
	
}

function load_data()
{
	
	if (xmlHttp.readyState==4)
	{
		newDataArr=xmlHttp.responseText.split('|$$$|');
		
			if(newDataArr)
				{
						chk_case=newDataArr[0];
						document.getElementById("txt_bill_no").value=newDataArr[1];
				}
				
	}
}
function load_scheme_billno(index)
{
	//alert(value+index);
	var url="load_scheme_billno.php";
	url=url+"?index="+index;
	//alert(url);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	xmlHttp.onreadystatechange=load_scheme_data;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
	
}

function load_scheme_data()
{
	
	if (xmlHttp.readyState==4)
	{
		newDataArr=xmlHttp.responseText.split('|$$$|');
		
			if(newDataArr)
				{
						chk_case=newDataArr[0];
						document.getElementById("txt_bill_no").value=newDataArr[1];
				}
				
	}
}

</script>
