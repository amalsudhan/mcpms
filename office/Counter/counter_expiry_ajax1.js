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
		var counter=document.getElementById("counter").value; 
		//var fields = pdtname.split(/-/);
		//var product_index =index;
		
		var url="counter_expiry_ajax1.php";
		switch(condition)
		{
				case "Pdt_details" :
				{
						//category=document.getElementById('cmb_category').value;
						//data = document.getElementById('search_string').value.trim();
						row_id=id;
						product_index=index;
						stock_index=stock_index;
						counter=counter;
						break;
				}
				
				default : break;
				
		}
		url=url+"?row_id="+row_id+"&condition="+condition+"&prdct_index="+product_index+"&stock_index="+stock_index+"&counter="+counter;
		//url=url+"?row_id="+row_id+"&condition="+condition+"&stock_index="+stock_index;
		//url=url+"?row_id="+row_id+"&condition="+condition+"&prdct_index="+index;
		//alert(url);
		xmlHttp=GetXmlHttpObject();
		if (xmlHttp==null)
		{
			alert ("Your browser does not support AJAX!");
			return;
		} 
		xmlHttp.onreadystatechange=return_pdt_details_ret; 
		xmlHttp.open("GET",url,true);
		xmlHttp.send(null);
		
}
function return_pdt_details_ret()
{ 
		if (xmlHttp.readyState==4)
		{
				newDataArr=xmlHttp.responseText;
				//alert (newDataArr);
				newDataArr= JSON.parse(newDataArr);
				//alert ("hi");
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
								document.getElementById("txt_mfgr"+field_id).value=newDataArr[2][2];
								document.getElementById("txt_batch"+field_id).value=newDataArr[2][3];
								document.getElementById("txt_expiry"+field_id).value=newDataArr[2][4];
								document.getElementById('txt_stock'+field_id).value=newDataArr[2][5];
								document.getElementById('txt_sr'+field_id).value=newDataArr[2][6];
								document.getElementById('txt_iqty'+field_id).focus();
								}
								else
								{
								alert("Product not available");
								var field_id=newDataArr[1];
								document.getElementById("txt_product_code"+field_id).value=newDataArr[2][0];
								document.getElementById("txt_type"+field_id).value=newDataArr[2][1];
								document.getElementById("txt_mfgr"+field_id).value=newDataArr[2][2];
								document.getElementById("txt_batch"+field_id).value=newDataArr[2][3];
								document.getElementById("txt_expiry"+field_id).value=newDataArr[2][4];
								document.getElementById('txt_stock'+field_id).value=newDataArr[2][5];
								document.getElementById('txt_sr'+field_id).value=newDataArr[2][6];
								document.getElementById('txt_iqty'+field_id).focus();
								}
								break;
							
								}
								default : break ;
						}
				}
		}
}
</script>
