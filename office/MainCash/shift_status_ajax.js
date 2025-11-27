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
////////////////////////////////load order//////////////////////////

function loadClose_details(element,id)
{
	var  value=element.value;
	var url="shift_status_ajax.php";
	url=url+"?funct="+value+"&dat="+id;
	//alert(url);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	xmlHttp.onreadystatechange=loadClose_details_dat;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
}
function loadClose_details_dat()
{
	if (xmlHttp.readyState==4)
	{
		newDataArr=xmlHttp.responseText.split('|@|');
		//alert(newDataArr);
		if(newDataArr)
		{
			chk_case=newDataArr[0];
			{
			document.getElementById("close_det_box").innerHTML=newDataArr[1];
			//alert(newDataArr[2]);
				if(newDataArr[2]>=1)
					{   
						document.getElementById("butn_save").value="Update";
						document.getElementById("butn_save").style.display="";
						
						if(document.getElementById("updateval").value==0)
						{
							document.getElementById("butn_save").disabled=true;
							document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
						}
						else
						{
							document.getElementById("butn_save").disabled=false;
							document.getElementById("butn_save").style.backgroundColor="#dfbf9f";
						}
					}
				else if(newDataArr[2]=="")
					{   
					
						
						document.getElementById("butn_save").value="Save";
						document.getElementById("butn_save").style.display = "";
					}
			}
		}
			
	}
}


</script>
