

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

function ajaxpagemcpms(fn)
{ //alert("hai");
	if(fn=='Load_shift')
	{
		//alert("hai");
		var i;
		var combo=document.getElementById("sel_shift");
		for(i=combo.options.length;i>=1;i--)
		{
			combo.remove(i);
		}
		var sel=document.getElementById("sel_counter").value;
		valid=sel;
		str=fn;
		
	}
	
	/*if(fn=='Load_scheme')
	{
		var i;
		var combo=document.getElementById("sel_scheme");
		for(i=combo.options.length;i>=1;i--)
		{
			combo.remove(i);
		}
		var sel=document.getElementById("sel_counter").value;
		valid=sel;
		str=fn;
		
	}*/
	
	xmlHttp=GetXmlHttpObject();
	FnHere=str;
	Gstr=valid;
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	
	var url="../changes/shiftajaxphp.php";
	url=url+"?funct="+valid+"&dat="+str;
	xmlHttp.onreadystatechange=ajaxdataprocess;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
	
}

function ajaxdataprocess() 
{ 
	if (xmlHttp.readyState==4)
	{
		
		newDataArr=xmlHttp.responseText.split('|@|');
		switch(FnHere)
		{
			
			
			case 'Load_shift':
			{
				newDataArr1=newDataArr[1].split('|*%|*');
				var len=newDataArr1.length;
				//alert(len);
				if(len)
				{
					for(var j=0;j<len-1;j++)
					{
						newDataArr11=newDataArr1[j].split('|~%|~');
						
							var optn = document.createElement("OPTION"); 
							optn.text = newDataArr11[1]; 
							optn.value = newDataArr11[0];
							document.getElementById("sel_shift").options.add(optn);
							
					}
				}
				break;
			}
			
			
			default : break ;
		}
		
	}
}

</script>
