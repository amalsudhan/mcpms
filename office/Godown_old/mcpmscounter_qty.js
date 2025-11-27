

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

function ajaxqtycheck(loop)
{		
		var pdt_index=document.getElementById('txt_product_code'+loop).value;
		var batch_id=document.getElementById('txt_batch'+loop).value;
		var counter_index=document.getElementById('cmb_counter').value;
		
		xmlHttp=GetXmlHttpObject();
		
		if (xmlHttp==null)
		{
			alert ("Your browser does not support AJAX!");
			return;
		} 
		
		var url="mcpmsajaxcounter_qty.php";
		url=url+"?funct="+loop+"&dat="+pdt_index+"&counter_index="+counter_index;
		//alert(url);
		xmlHttp.onreadystatechange=ajaxdataprocessval;
		xmlHttp.open("GET",url,true);
		xmlHttp.send(null);
			
}

function ajaxdataprocessval() 
{ 
	if (xmlHttp.readyState==4)
	{ 
		if(xmlHttp.responseText)
		{
			newDataArr=xmlHttp.responseText.split('|~%|~'); 
			var len=newDataArr.length; 
			if(len)
			{
			if(newDataArr[2] && !newDataArr[3])
			alert("Already an Order,Pending in Godown ");
			if(newDataArr[3])
			alert("Already issued,Pending in counter");
			}
								
		}
	}
}

</script>
