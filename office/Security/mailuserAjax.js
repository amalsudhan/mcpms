// JavaScript Document
var xmlHttp;
var FnHere;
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
function getuser(fn,str)
{

	//alert('inside'+fn+"     "+str);
	xmlHttp=GetXmlHttpObject();
	FnHere=fn;
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="mailuserAjax.php";
	url=url+"?funct="+fn+"&dat="+str;
	//alert(url);
	xmlHttp.onreadystatechange=printuser;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);	
}
function getajaxdata(fn,str)
{

	//alert('inside');
	xmlHttp=GetXmlHttpObject();
	FnHere=fn;
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="mailuserAjax.php";
	url=url+"?funct="+fn+"&dat="+str;
	//alert(url);
	xmlHttp.onreadystatechange=printmail;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);	
}

function printmail() 
{ 
	
	if (xmlHttp.readyState==4)
	{ 
		var datastr=xmlHttp.responseText.trim();
		if(!document.frm.txtto.value)
		document.frm.txtto.value=datastr;
		else
		document.frm.txtto.value=document.frm.txtto.value+','+datastr;
		//newDataArr=xmlHttp.responseText.split('~');
	}
}
function printuser() 
{ 
	
	if (xmlHttp.readyState==4)
	{ 
		//alert(xmlHttp.responseText);
		newDataArr=xmlHttp.responseText.split('||@||');
		
		var len=newDataArr.length;
		var chLen=len;
		//alert('chLen '+chLen);
		if(chLen)
		{
			//alert('inside user');
			var elSel = document.getElementById('cbouser');
			for(var i=elSel.options.length-1;i>=0;i--)
			{
				elSel.remove(i);
				document.getElementById('cbouser').options[0] = new Option("");
			}
			/*alert('inside user 2');*/
			var j=1;
			for(var i=0;i<len;i++)
			{
				//alert('values '+i+len);
				var user=newDataArr[i].split('~');
				//alert(user);
				var code=user[0];
				var des=user[1];
				//alert(code+des+i);
				if(code && des)
				{
					document.getElementById('cbouser').options[j] = new Option(des,code);
					j=j+1;
				}
			}
		}
		/*if(!document.frm.txtto.value)
		document.frm.txtto.value=xmlHttp.responseText;
		else
		document.frm.txtto.value=document.frm.txtto.value+','+xmlHttp.responseText;*/
		//
	}
}
