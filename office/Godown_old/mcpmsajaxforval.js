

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

function ajaxpagemcpmsval(loop,valuec)
{
	//alert(loop +"  "+valuec)
		
		/*var fields = valuec.split(/-/);
		var prdct_name=fields[0]; 
		var product_index = fields[1]; */
		var product_index=document.getElementById('txt_prod_code'+loop).value; 
		//if(loop==1)
		//document.getElementById('pdtindex').value=product_index;
		document.getElementById('pdtindex').value+=','+product_index; 
		/*var newval=document.getElementById('pdtindex').value;
		var spltvalue=newval.split(',');
		for(var i=1;i<loop;i++)
		{
			
			if(product_index==spltvalue[i]) 
			{
			alert("Already exist");
			document.getElementById('txt_prod_code'+loop).value=""; 
			document.getElementById('product_sel'+loop).value="";
			return false;
			}
		}*/
		var supp=document.getElementById('supplier').value;
		var flag=0;
		if(product_index=="")
		{
			//alert("No such product");
			document.getElementById('txt_prod_code'+loop).value="";
			document.getElementById('order_index'+loop).value="";
			return false;
		}
		if(valuec!=0)
		{
			var times=document.getElementById("product_num").value;
			if(times)
			{
				var pdt_name=document.getElementById('product_sel1').value; 
				var fields = pdt_name.split(/,/); 
				var prdct_name=fields[0]; 
				//chk_vlu1=document.getElementById('product_sel1').value;
				chk_vlu1=prdct_name;
				var order_index=document.getElementById('order_index').value;
				if(order_index && loop==1)
				{
					flag=0;
					var sp_vlu=times.split('~')
					var len=sp_vlu.length;
					for(var l=1;l<=len-1;l++)
					{
						var valuel=sp_vlu[l];
						var pdt_nameloop=document.getElementById('product_sel'+valuel).value;
						var fieldsloop = pdt_nameloop.split(/,/);
						var prdct_nameloop=fieldsloop[0]; 
						chk_vlu=prdct_nameloop;
						
						if(chk_vlu==valuec)
						{
							flag=1;
						}
						
					}
				}
				else
				{
				if(chk_vlu1==valuec)
				{
					flag=1;
				}
				var sp_vlu=times.split('~')
				var len=sp_vlu.length;
				
				
				for(var l=1;l<len-1;l++)
				{
					var valuel=sp_vlu[l];
					chk_vlu=document.getElementById('product_sel'+valuel).value;
					
					if(chk_vlu==valuec)
					{
						flag=1;
					}
					
				}
				}
				if(flag==0)
				document.getElementById('loading').style.display="";
			}
			else
			{
				document.getElementById('loading').style.display="";
			}
			
		}
		else 
		{
				
				document.getElementById("txt_type"+loop).value="";
				document.getElementById("txt_bx_qty"+loop).value="";
				document.getElementById("txt_inv_no"+loop).value="";
				document.getElementById("txt_dat"+loop).value="";
				document.getElementById("txt_mnt"+loop).value="";
				document.getElementById("txt_avg_sal"+loop).value="";
				document.getElementById("txt_cost"+loop).value="";
				document.getElementById("txt_lp_qty"+loop).value="";
				document.getElementById("txt_stck"+loop).value="";
				document.getElementById("txt_cstk"+loop).value="";
				document.getElementById("txt_bx"+loop).value="";
				document.getElementById("txt_qty"+loop).value="";
			
		}
		if(flag==1)
		{
			document.getElementById('product_sel'+loop).value="";
			alert("The Product Is Already Selected");
			document.getElementById('product_sel'+loop).focus();
			return false;
		}
		else
		{
			xmlHttp=GetXmlHttpObject();
			
			if (xmlHttp==null)
			{
				alert ("Your browser does not support AJAX!");
				return;
			} 
			
			var url="mcpmsajaxforvalphp.php";
			url=url+"?funct="+loop+"&dat="+product_index+"&suppl="+supp;
			//alert(url);
			xmlHttp.onreadystatechange=ajaxdataprocessval;
			xmlHttp.open("GET",url,true);
			xmlHttp.send(null);
		}
	
	
}

function ajaxdataprocessval() 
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
				document.getElementById("product_sel"+newDataArr[0]).value=newDataArr[11];
				document.getElementById("txt_type"+newDataArr[0]).value=newDataArr[1];
				document.getElementById("txt_bx_qty"+newDataArr[0]).value=newDataArr[2];
				document.getElementById("txt_inv_no"+newDataArr[0]).value=newDataArr[3];
				document.getElementById("txt_dat"+newDataArr[0]).value=newDataArr[4];
				document.getElementById("txt_mnt"+newDataArr[0]).value=newDataArr[5];
				document.getElementById("txt_avg_sal"+newDataArr[0]).value=newDataArr[6];
				document.getElementById("txt_lp_qty"+newDataArr[0]).value=newDataArr[7];
				document.getElementById("cost_hid").value=newDataArr[8];
				document.getElementById("txt_stck"+newDataArr[0]).value=newDataArr[9];
				document.getElementById("txt_cstk"+newDataArr[0]).value=newDataArr[10];
				document.getElementById('loading').style.display="none";
				document.getElementById("txt_bx"+newDataArr[0]).focus();
					
			}
				
		
		}
	}
}
</script>
