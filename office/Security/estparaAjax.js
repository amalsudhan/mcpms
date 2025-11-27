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

function LoadValues(pStr)
{
	//alert(pStr);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="estparaAjax.php";
	url=url+"?data="+pStr;
	xmlHttp.onreadystatechange=LoadDet;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);	

}

function LoadDet()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			newDataArr=xmlHttp.responseText.split('~');
			var len=newDataArr.length;
			if(len)
			{
			 	var myOption=newDataArr[0];
				switch(myOption)
				{
					
				 case "designation":
						document.getElementById('txtdesignation').value="";
						document.getElementById('txtdesiglevel').value="";
						document.getElementById('hidnId').value=newDataArr[1];
						document.getElementById('txtdesignation').value=newDataArr[2];
						document.getElementById('txtdesiglevel').value=newDataArr[3];
						
						var editval=document.getElementById('edithidden').value;
						//alert("hai"+editval);
						var deleteval=document.getElementById('deletehidden').value;
						//alert("hai"+deleteval);
						if(editval==0 && deleteval==0)
						{
						document.getElementById("editdel").innerHTML="<input name=\"btnedit\" type=\"submit\" id=\"btnedit\" value=\"Edit\"  onclick=\"return check('edit');\"> <input name=\"btndelete\" type=\"submit\" id=\"btndelete\" value=\"Delete\" /> <input name=\"btncancel\" type=\"submit\" id=\"btncancel\" value=\"Clear\" class=\"btnstyle\"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
						document.getElementById("btnedit").disabled=true;
						document.getElementById("btndelete").disabled=true;
						}
						if(editval==1 && deleteval==0)
						{
						document.getElementById("editdel").innerHTML="<input name=\"btnedit\" type=\"submit\" id=\"btnedit\" value=\"Edit\" class=\"btnstyle\" onclick=\"return check('edit');\"> <input name=\"btndelete\" type=\"submit\" id=\"btndelete\" value=\"Delete\" /> <input name=\"btncancel\" type=\"submit\" id=\"btncancel\" value=\"Clear\" class=\"btnstyle\"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
						document.getElementById("btnedit").disabled=false;
						document.getElementById("btndelete").disabled=true;
						}
						if(editval==0 && deleteval==1)
						{
						document.getElementById("editdel").innerHTML="<input name=\"btnedit\" type=\"submit\" id=\"btnedit\" value=\"Edit\"  onclick=\"return check('edit');\"> <input name=\"btndelete\" type=\"submit\" id=\"btndelete\" value=\"Delete\" class=\"btnstyle\" /> <input name=\"btncancel\" type=\"submit\" id=\"btncancel\" value=\"Clear\" class=\"btnstyle\"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
						document.getElementById("btnedit").disabled=true;
						document.getElementById("btndelete").disabled=false;
						}
						if(editval==1 && deleteval==1)
						{
						document.getElementById("editdel").innerHTML="<input name=\"btnedit\" type=\"submit\" id=\"btnedit\" value=\"Edit\" class=\"btnstyle\" onclick=\"return check('edit');\"> <input name=\"btndelete\" type=\"submit\" id=\"btndelete\" value=\"Delete\" class=\"btnstyle\" /> <input name=\"btncancel\" type=\"submit\" id=\"btncancel\" value=\"Clear\" class=\"btnstyle\"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
						document.getElementById("btnedit").disabled=false;
						document.getElementById("btndelete").disabled=false;
						}

//document.getElementById("editdel").innerHTML="<input name=\"btnedit\" type=\"submit\" id=\"btnedit\" value=\"Edit\" class=\"btnstyle\" onclick=\"return check('edit');\"> <input name=\"btndelete\" type=\"submit\" id=\"btndelete\" value=\"Delete\" class=\"btnstyle\"/> <input name=\"btncancel\" type=\"submit\" id=\"btncancel\" value=\"Clear\" class=\"btnstyle\"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
						break;
				
			default:break;
				}
			}
		}
	}
}
