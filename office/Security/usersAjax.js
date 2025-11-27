// JavaScript Document
var xmlHttp;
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

function CallFn(pStr)
{
	//alert(pStr);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="usersAjax.php";
	url=url+"?data="+pStr;

	xmlHttp.onreadystatechange=ChangePwd;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);	

}

function ChangePwd()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			alert(xmlHttp.responseText);
			document.getElementById("txtNewPwd").value="";
			document.getElementById("txtReNewPwd").value="";
			document.getElementById("txtCurPwd").value="";
		}
	}
}

