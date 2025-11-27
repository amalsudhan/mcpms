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


function loadOrder_basic(element,id,extra)
{
		if(extra)
		{
				//alert(extra);
		
		}
	 var  value=element.value;
	//alert(value);
	FnHere=id;
	 var url="salaryajax.php";
	url=url+"?funct="+value+"&dat="+id+"&extra_data="+extra;
	//alert(url);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	xmlHttp.onreadystatechange=load_purchase_dat;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
	// alert(id);
}
function load_purchase_dat()
{
		if (xmlHttp.readyState==4)
		{ 
			newDataArr=xmlHttp.responseText.split('|@|');
		switch(FnHere)
		{
			case 'auto_basic':
			{
				//alert(newDataArr[1]);
				var len=newDataArr[1].length;
				if(len)
				{
					document.getElementById("basicpay").value=newDataArr[1];
					document.getElementById("gender").value=newDataArr[2];
					document.getElementById("blood").value=newDataArr[3];
					
			     }
				break;
			}

          }
		}
}
</script>
