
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
function color_change(val)
{
	var prev=document.getElementById("img_id").value;
	if(prev=="")
	{
		var myframe = document.getElementById('img'+val);
	     myframe.style.backgroundColor = "green";
		document.getElementById("img_id").value=val;
		
    }
	else
	{
		//alert(val);
		var prev=document.getElementById("img_id").value;
		//alert(prev);
		var myframe1= document.getElementById('img'+prev);
		//alert(myframe1);
      	myframe1.style.backgroundColor = "";
		var myframe= document.getElementById('img'+val);
		//alert(myframe);
		myframe.style.backgroundColor = "green";
		document.getElementById("img_id").value=val;
	}
	document.getElementById("img_id").value=val;
 	var prev=document.getElementById("img_id").value;
}
</script>