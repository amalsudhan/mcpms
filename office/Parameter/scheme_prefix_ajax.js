<script>
var xmlHttp;
var newDataArr=Array();
var id = 0;
var extra = '';
var condition = '';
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
function load_billno(index)
{
			
		var url="scheme_prefix_ajax.php";
		url=url+"?index="+index;
		xmlHttp=GetXmlHttpObject();
		if (xmlHttp==null)
		{
			alert ("Your browser does not support AJAX!");
			return;
		} 
		xmlHttp.onreadystatechange=return_details;
		xmlHttp.open("GET",url,true);
		xmlHttp.send(null);
}

function return_details()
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
