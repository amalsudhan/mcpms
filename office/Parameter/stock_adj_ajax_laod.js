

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
	
	if(dataser[1]=='Edit_stock_adj')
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
			document.getElementById("txt_stock"+k).value="";
			document.getElementById("txt_qty"+k).value="";
			if(j<50)
			document.getElementById('added'+j).style.display="none";
			j++;
		}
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
	
	var url="../Parameter/stock_adj_ajaxload.php";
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
			
			case 'Edit_stock_adj':
			{
				
				newDataArr1=newDataArr[1].split('|~%|~');
				document.getElementById("delt_hid").value="";
				var len=newDataArr1.length;
				//alert(newDataArr1);
				if(len)
				{
					
					document.getElementById("trnsfr_index").value=newDataArr1[0];
					document.getElementById("trans_num").value=newDataArr1[1];
					document.getElementById("dated").value=newDataArr1[2];
					document.getElementById("sel_from").value=newDataArr1[3];
					document.getElementById("remark").value=newDataArr1[4];
					
					newDataArr12=newDataArr[2].split('|*%|*');
					//alert(newDataArr);
					var len_lo=newDataArr12.length;
					len_lo=len_lo-1;
					//alert(len_lo);
					var k=1;
					var vlaid="";
					for(var i=0;i<len_lo;i++)
					{
							
						var product_ds=newDataArr12[i].split('|~%|~');
						//alert(product_ds);
						if(k==1)
						{
							
							
							document.getElementById("txt_product1").value=product_ds[0];
							document.getElementById("txt_type1").value=product_ds[1];
							document.getElementById("txt_mfg1").value=product_ds[2];
							document.getElementById("txt_batch1").value=product_ds[3];
							document.getElementById("txt_exp1").value=product_ds[4];
							document.getElementById("txt_sr1").value=product_ds[5];
							document.getElementById("txt_stock1").value=product_ds[6];
							document.getElementById("txt_qty1").value=product_ds[7];
							document.getElementById("txt_hid_id1").value=product_ds[8];
							
						}
						else
						{
								
							document.getElementById('added'+k).style.display="";
							document.getElementById("txt_product"+k).value=product_ds[0];
							document.getElementById("txt_type"+k).value=product_ds[1];
							document.getElementById("txt_mfg"+k).value=product_ds[2];
							document.getElementById("txt_batch"+k).value=product_ds[3];
							document.getElementById("txt_exp"+k).value=product_ds[4];
							document.getElementById("txt_sr"+k).value=product_ds[5];
							document.getElementById("txt_stock"+k).value=product_ds[6];
							document.getElementById("txt_qty"+k).value=product_ds[7];
							document.getElementById("txt_hid_id"+k).value=product_ds[8];
							
							vlaid=vlaid+'~'+k;
						}
						k++;
					}
					
					document.getElementById("product_num").value=vlaid;
					document.getElementById("butn_save").disabled=true;
					document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
					/*if(document.getElementById("updateval").value==0)
					{
						document.getElementById("butn_save").disabled=true;
						document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
					}
					else
					{
						document.getElementById("butn_save").disabled=false;
					}
					
					if(document.getElementById("hidaprvval").value==0)
					{
						document.getElementById("butn_appruv").disabled=true;
						document.getElementById("butn_appruv").style.backgroundColor="#EAEAEA";
					}
					else
					{
						document.getElementById("butn_appruv").disabled=false;
					}*/
					
				}
				break;
			}
			
			
			default : break ;
		}
		
	}
}
function load_pdt_details(condition,id,pdtname)
{	
		var index=document.getElementById("txt_product_code"+id).value; 
		var stock_index=document.getElementById("txt_stock_code"+id).value; 
		//var fields = pdtname.split(/-/);
		//var product_index =index;
		var counter=document.getElementById("sel_from").value;  
		var url="stock_adj_auto.php";
		switch(condition)
		{
				case "Pdt_details" :
				{
						//category=document.getElementById('cmb_category').value;
						//data = document.getElementById('search_string').value.trim();
						row_id=id;
						product_index=index;
						stock_index=stock_index;
						counter=counter;
						break;
				}
				
				default : break;
				
		}
		url=url+"?row_id="+row_id+"&condition="+condition+"&prdct_index="+product_index+"&stock_index="+stock_index+"&counter="+counter;
		//url=url+"?row_id="+row_id+"&condition="+condition+"&stock_index="+stock_index;
		//url=url+"?row_id="+row_id+"&condition="+condition+"&prdct_index="+index;
		xmlHttp=GetXmlHttpObject();
		if (xmlHttp==null)
		{
			alert ("Your browser does not support AJAX!");
			return;
		} 
		xmlHttp.onreadystatechange=return_pdt_details_ret; 
		xmlHttp.open("GET",url,true);
		xmlHttp.send(null);
		
}
function return_pdt_details_ret()
{ 
		if (xmlHttp.readyState==4)
		{
				newDataArr=xmlHttp.responseText;
				newDataArr= JSON.parse(newDataArr);
				//alert ("hi");
				if(newDataArr)
				{
						chk_case=newDataArr[0];
						var array_len=newDataArr.length;
						switch(chk_case)
						{
								
								case "Pdt_details" :
								{			
								var row_id=newDataArr[1];
								 //alert(field_id);
								document.getElementById('txt_type'+row_id).value=newDataArr[2][2];
								document.getElementById('txt_mfg'+row_id).value=newDataArr[2][1];
								document.getElementById('txt_batch'+row_id).value=newDataArr[2][3];
								document.getElementById('txt_exp'+row_id).value=newDataArr[2][5];
								document.getElementById('txt_sr'+row_id).value=newDataArr[2][6];
								document.getElementById('txt_stock'+row_id).value=newDataArr[2][4];
								document.getElementById('txt_qty'+row_id).focus();
								
								break;
							
								}
								default : break ;
						}
				}
		}
}
</script>
