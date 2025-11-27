// JavaScript Document

var xmlHttp;
var WayOfCallHere;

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

/*function doRefresh(mess,sender,wayofcall)
{
}*/

function ShowChatWindow(mess,sender,radio,wayofcall)
{
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	WayOfCallHere=wayofcall;
	var url="Ajax4Chat.php";
	url+="?Chatmes="+mess+"&ChatSender="+sender+"&CallWay="+wayofcall+"&preMess="+preMessages;
	url+="&mlimit="+pLimit+"&moffs="+pOffset+"&mTrows="+pTotRows+"&BtName="+pBtnName+"&mBrows="+pBalRows+"&cStatus="+pCStatus;
	url+="&HC="+HomeClick+"&sel="+radio;
	//alert('hhhh'+radio);
	if(wayofcall!="by send" || (mess && sender))
	{
		xmlHttp.onreadystatechange=PrintChatWindow;
		xmlHttp.open("GET",url,true);
		xmlHttp.send(null);
	}	
}

function PrintChatWindow()
{
	if(xmlHttp.readyState==4)
	{
		if(xmlHttp.responseText)
		{
			DataArr=xmlHttp.responseText.split('~');
			if(DataArr[0]) document.getElementById("ChatWindow").innerHTML=DataArr[0];
			preMessages=DataArr[1];
			pOffset=DataArr[2];
			pBalRows=DataArr[3];
			if(DataArr[4]) pCStatus=DataArr[4];
			pTotRows=DataArr[5];
			
			if(WayOfCallHere=="by send")
			{ 
				document.getElementById("txtmessage").value="";
				document.getElementById("txtmessage").focus();
			}

			FocusBottomOfDiv();
		}
	}
}
