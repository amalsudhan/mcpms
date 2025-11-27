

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

function ajaxpagemcpmscost(loop,box)
{
		//alert(box);
		if(box=="")
		{
			alert ("Please Enter No.Of Boxes");
			return false;
		}
		else
		{
		var bx_qty=document.getElementById('txt_bx_qty'+loop).value; 
		//var valuec=document.getElementById('product_sel'+loop).value;
		//var fields = valuec.split(/-/);
		//var prdct_name=fields[0]; 
		//var prdct_indx = fields[1]; 
		var prdct_indx=document.getElementById('txt_prod_code'+loop).value;
		var invoice_num=document.getElementById('txt_inv_no'+loop).value;
		xmlHttp=GetXmlHttpObject();
		
		if (xmlHttp==null)
		{
			alert ("Your browser does not support AJAX!");
			return;
		} 
		
		var url="mcpmscostphp.php";
		url=url+"?funct="+loop+"&dat="+box+"&bx_qty="+bx_qty+"&prdct_indx="+prdct_indx+"&invoice_num="+invoice_num;
		//alert(url);
		xmlHttp.onreadystatechange=ajaxdataprocesscost;
		xmlHttp.open("GET",url,true);
		xmlHttp.send(null);
		}
	
	
}

function ajaxdataprocesscost() 
{ 
	if (xmlHttp.readyState==4)
	{ 
		if(xmlHttp.responseText)
		{
			newDataArr=xmlHttp.responseText.split('|~%|~');
			//alert(newDataArr);
			var len=newDataArr.length;
				
			if(len)
			{
				document.getElementById("txt_qty"+newDataArr[0]).value=newDataArr[1];
				document.getElementById("txt_cost"+newDataArr[0]).value=newDataArr[2];
					
			}
				
		
		}
	}
}
/**********************************************************/
function loadmanufacture(manufact)
{
	xmlHttp=GetXmlHttpObject();
		
		if (xmlHttp==null)
		{
			alert ("Your browser does not support AJAX!");
			return;
		} 
		
		var url="../Reports/load_manufacture.php";
		url=url+"?man="+manufact;
		//alert(url);
		xmlHttp.onreadystatechange=ajax_loadmanufact;
		xmlHttp.open("GET",url,true);
		xmlHttp.send(null);
}
/***********************************************************/
function ajax_loadmanufact() 
{ 
	if (xmlHttp.readyState==4)
	{ 
		if(xmlHttp.responseText)
		{
			newDataArr=xmlHttp.responseText;
			document.getElementById('sel_manfctr').innerHTML=newDataArr;
	    }
	}
}
</script>
