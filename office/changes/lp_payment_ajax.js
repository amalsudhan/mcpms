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

////////////////////////////////////////////////////////for loading previous price details of product
function load_chqdetails(value)
{
	
	var val=document.getElementById('txt_billno').value; 
	if(val)
	{
		
		valid=val;
		
	}
	var url="load_cheque_details.php";
	url=url+"?funct="+valid;
	//alert(url);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	xmlHttp.onreadystatechange=load_prev_dtls_dat;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
	
}
function load_prev_dtls_dat()
{
	if (xmlHttp.readyState==4)
	{
		newDataArr=xmlHttp.responseText.split('|@|');
		
			/*if (xmlHttp.readyState==4)
		{ 
				newDataArr=xmlHttp.responseText;
				newDataArr= JSON.parse(newDataArr);*/
				//alert (newDataArr);
				if(newDataArr)
				{
						chk_case=newDataArr[0];
						var array_len=newDataArr.length;
						//alert(array_len);
						
						 document.getElementById("prev_det_box").innerHTML=newDataArr[1];
						

								
				}
	}
}

</script>
