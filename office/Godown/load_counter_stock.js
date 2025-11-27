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

function load_counter_stock(id)
{
	//alert("haiiiiiiiiiiiiiiiiiiiii");
	var pid=document.getElementById('txt_product_code'+id).value;
	var batch=document.getElementById('txt_batch'+id).value;
	if(batch&& pid)
	{
		var url="load_counter_stock_ajax.php";
		url=url+"?batch="+batch+"&pid="+pid;
		//alert(url);
		xmlHttp=GetXmlHttpObject();
		if (xmlHttp==null)
		{
			alert ("Your browser does not support AJAX!");
			return;
		} 
		xmlHttp.onreadystatechange=load_prev_dtls_dat1;
		xmlHttp.open("GET",url,true);
		xmlHttp.send(null);
	}
	else alert("Please select product");
}

function load_prev_dtls_dat1()
{
	if (xmlHttp.readyState==4)
	{
		newDataArr=xmlHttp.responseText.split('|@|');
		//alert(newDataArr);
		if(newDataArr)
		{
		   document.getElementById("issue_qty_box").innerHTML=newDataArr;
		}
	}
}
</script>