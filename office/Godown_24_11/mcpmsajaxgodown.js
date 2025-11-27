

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
{
	
	
	
	if(fn=='Search_text')
	{
		var cnd=document.getElementById("hid_ser").value;
		var ser=document.getElementById("txtsearch").value;
		
		valid=cnd+'~'+ser;
		str=fn;
		
	}
	else
	if(fn=='Search_text_new')
	{
		var cnd=document.getElementById("hid_ser").value;
		var ser=document.getElementById("txtsearch").value;
		
		valid=cnd+'~'+ser;
		str=fn;
		
	}
	xmlHttp=GetXmlHttpObject();
	FnHere=str;
	Gstr=valid;
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	
	var url="../Godown/mcpmsajaxgophp.php";
	url=url+"?funct="+valid+"&dat="+str;
	//alert(url);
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
			
			case 'Search_text':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				//alert(newDataArr1[0]);
				var len=newDataArr1.length;
				//alert(len);
				if(len)
				{
					var i=document.getElementById("txthidi").value;
					//alert(i);
					for(k=1;k<=i-1;k++)
					{
						var cmpany_name=document.getElementById("prdct_indx"+k).value;
							document.getElementById("rowida"+k).style.color="#000000";
							document.getElementById("type"+k).style.color="#000000";
							document.getElementById("cmpid"+k).style.color="#000000";
							document.getElementById("cst"+k).style.color="#000000";
						//document.getElementById("rowid"+k).style.backgroundColor="#99CCFF";
						if(newDataArr1[0]==cmpany_name)
						{
								
							
							window.location.hash = '#rowida'+k;
							document.getElementById("rowida"+k).style.color="#990000";
							document.getElementById("type"+k).style.color="#990000";
							document.getElementById("cmpid"+k).style.color="#990000";
							document.getElementById("cst"+k).style.color="#990000";
							//document.getElementById("rowid"+k).style.backgroundColor ="#ffb3d9";
							document.getElementById("txtsearch").focus();
							
						}
						
					}
					
					
				}
				break;
			}
			
			case 'Search_text_new':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				//alert(newDataArr1);
				var len=newDataArr1.length;
				//alert(len);
				if(len)
				{
					var i=document.getElementById("txthidi").value;
					//alert(i);
					for(k=1;k<=i-1;k++)
					{
							var cmpany_name=document.getElementById("prdct_indx"+k).value;
							document.getElementById("slno"+k).style.color="#000000";
							document.getElementById("rowida"+k).style.color="#000000";
							document.getElementById("type"+k).style.color="#000000";
							document.getElementById("cmpid"+k).style.color="#000000";
							document.getElementById("batch"+k).style.color="#000000";
							document.getElementById("exp"+k).style.color="#000000";
							document.getElementById("sr"+k).style.color="#000000";
							document.getElementById("stock"+k).style.color="#000000";
							
							
							
						//document.getElementById("rowid"+k).style.backgroundColor="#99CCFF";
						
						if(newDataArr1[0]==cmpany_name)
						{
								
							//alert(newDataArr1[0]);
							//alert(cmpany_name);
							window.location.hash = '#rowida'+k;
							document.getElementById("slno"+k).style.color="#990000";
							document.getElementById("rowida"+k).style.color="#990000";
							document.getElementById("type"+k).style.color="#990000";
							document.getElementById("cmpid"+k).style.color="#990000";
							document.getElementById("batch"+k).style.color="#990000";
							document.getElementById("exp"+k).style.color="#990000";
							document.getElementById("sr"+k).style.color="#990000";
							document.getElementById("stock"+k).style.color="#990000";
							
							document.getElementById("txtsearch").focus();
							
						}
					}
					
					
				}
				break;
			}
			
			
			default : break ;
		}
		
	}
}

</script>
