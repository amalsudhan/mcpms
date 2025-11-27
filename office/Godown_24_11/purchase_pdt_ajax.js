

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
	
	var dataser=fn.split(',');
	
	if(fn=='Search_text_expirc')
	{
		var cnd=document.getElementById("hid_ser").value;
		var ser=document.getElementById("txtsearch").value;
		
		valid=cnd+'~'+ser;
		str=fn;
		
	}
	else
	if(dataser[1]=='Edit_transfrnote')
	{
		var j=2;
		for(var k=1;k<=50;k++)
		{
			
			document.getElementById("txt_hid_id"+k).value="";
			document.getElementById("txt_product"+k).value="";
			document.getElementById("txt_type"+k).value="";
			document.getElementById("txt_mfg"+k).value="";
			document.getElementById("txt_batch"+k).value="";
			document.getElementById("txt_exp"+k).value="";
			document.getElementById("txt_sr"+k).value="";
			document.getElementById("txt_qty"+k).value="";
			if(j<50)
			document.getElementById('added'+j).style.display="none";
			j++;
		}
		var datas=fn.split(',');
		valid=datas[0];
		str=datas[1];
	}
	else
	if(dataser[1]=='Edit_recipt_reg')
	{
		
		var i;
		var combo=document.getElementById("issueid");
		for(i=combo.options.length;i>=1;i--)
		{
			combo.remove(i);
		}
		document.getElementById("product_num").value="";
		var j=2;
		for(var k=1;k<=50;k++)
		{
			
			document.getElementById("txt_hid_id"+k).value="";
			document.getElementById("txt_product"+k).value="";
			document.getElementById("txt_type"+k).value="";
			document.getElementById("txt_cmp"+k).value="";
			document.getElementById("txt_qty_ord"+k).value="";
			document.getElementById("txt_batch"+k).value="";
			document.getElementById("txt_exp"+k).value="";
			document.getElementById("txt_sr"+k).value="";
			document.getElementById("txt_recived"+k).value="";
			if(j<50)
			document.getElementById('added'+j).style.display="none";
			j++;
		}
		var datas=fn.split(',');
		valid=datas[0];
		str=datas[1];
		
	}
	else
	if(fn=='Load_prdct_detail')
	{
		document.getElementById("product_num").value="";
		var j=2;
		for(var k=1;k<=50;k++)
		{
			
			document.getElementById("txt_hid_id"+k).value="";
			document.getElementById("txt_product"+k).value="";
			document.getElementById("txt_type"+k).value="";
			document.getElementById("txt_cmp"+k).value="";
			document.getElementById("txt_qty_ord"+k).value="";
			document.getElementById("txt_batch"+k).value="";
			document.getElementById("txt_exp"+k).value="";
			document.getElementById("txt_sr"+k).value="";
			document.getElementById("txt_recived"+k).value="";
			if(j<50)
			document.getElementById('added'+j).style.display="none";
			j++;
		}
		var sel=document.getElementById("sel_from").value;
		var issue=document.getElementById("issueid").value;
		valid=sel+'~'+issue;
		str=fn;
		
	}
	else
	if(fn=='Load_issue')
	{
		var i;
		var combo=document.getElementById("issueid");
		for(i=combo.options.length;i>=1;i--)
		{
			combo.remove(i);
		}
		var sel=document.getElementById("sel_from").value;
		valid=sel;
		str=fn;
		
	}
	else
	if(fn=='Search_text')
	{
		
		var cnd=document.getElementById("hid_ser").value;
		var ser=document.getElementById("txtsearch").value;
		//var supp_id=document.getElementById('supp_id').value.trim();
		var func=document.getElementById("order_index").value;
		
		//alert(ser);
		valid=cnd+'~'+ser;
		str=fn;
		
	}
	else
	if(fn=='Search_text_res')
	{
		var cnd=document.getElementById("hid_ser").value;
		var ser=document.getElementById("txtsearch").value;
		
		valid=cnd+'~'+ser;
		str=fn;
		
	}
	else
	if(dataser[1]=='Edit_counter_order')
	{
		
		var j=2;
		for(var k=1;k<=50;k++)
		{
			
			document.getElementById("txt_product"+k).value="";
			document.getElementById("txt_mfg"+k).value="";
			document.getElementById("txt_type"+k).value="";
			document.getElementById("txt_batch"+k).value="";
			document.getElementById("txt_bx_qty"+k).value="";
			document.getElementById("txt_qty"+k).value="";
			if(j<50)
			document.getElementById('added'+j).style.display="none";
			j++;
		}
		var datas=fn.split(',');
		valid=datas[0];
		str=datas[1];
	}
	else
	{
		var datas=fn.split(',');
		valid=datas[0];
		str=datas[1];
		
	}
	
	xmlHttp=GetXmlHttpObject();
	FnHere=str;
	Gstr=valid;
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	
	var url="../Godown/purchase_pdt_ajax.php";
	url=url+"?funct="+valid+"&dat="+str+"&order_index="+func;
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
				//alert(newDataArr1);
				var len=newDataArr1.length;
				
				if(len)
				{
					var i=document.getElementById("txthidi").value;
					//alert(i);
					for(k=1;k<=i-1;k++)
					{
							//alert(k);
						var cmpany_name=document.getElementById("prdct_indx"+k).value; 
							document.getElementById("rowida"+k).style.color="#000000";
							document.getElementById("type"+k).style.color="#000000";
							document.getElementById("comp"+k).style.color="#000000";
							document.getElementById("bxqt"+k).style.color="#000000";
							
						//document.getElementById("rowid"+k).style.backgroundColor="#99CCFF";
						//alert(newDataArr1[0]);
						//alert(newDataArr1[0]);
						//alert(cmpany_name);
						if(newDataArr1[0]==cmpany_name)
						{

							window.location.hash = '#rowida'+k;
							document.getElementById("rowida"+k).style.color="#990000";
							document.getElementById("type"+k).style.color="#990000";
							document.getElementById("comp"+k).style.color="#990000";
							document.getElementById("bxqt"+k).style.color="#990000";
							//document.getElementById("rowid"+k).style.backgroundColor ="#ffb3d9";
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
