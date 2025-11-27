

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

function ajaxcounter(loop,valuec)
{
		//alert(loop);
		//var supp=document.getElementById('supplier').value;
		
		xmlHttp=GetXmlHttpObject();
		
		if (xmlHttp==null)
		{
			alert ("Your browser does not support AJAX!");
			return;
		} 
		
		var url="mcpmsajaxcoun.php";
		url=url+"?funct="+loop+"&dat="+valuec;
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
			//alert(newDataArr);
			var len=newDataArr.length;
				
			if(len)
			{
				if(newDataArr[1]=="")
				{
					document.getElementById("txt_product"+newDataArr[0]).value="";
					alert("Please Enter A Valid Product");
				}
				else
				{
					document.getElementById("txt_mfg"+newDataArr[0]).value=newDataArr[1];
					document.getElementById("txt_type"+newDataArr[0]).value=newDataArr[2];
					document.getElementById("txt_bx_qty"+newDataArr[0]).value=newDataArr[3];
				}
				
					
			}
				
		
		}
	}
}

</script>
