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
function load_details(condition,data)
{
		//alert(condition);
		var url="intend_godown_ajax.php";
		switch(condition)
		{
				case "Load_Intend_All" :
				{
						id = data;
						break;
				}
				default : break;
				
		}
		url=url+"?id="+id+"&condition="+condition;
		//alert(url);
		xmlHttp=GetXmlHttpObject();
		if (xmlHttp==null)
		{
			alert ("Your browser does not support AJAX!");
			return;
		} 
		xmlHttp.onreadystatechange=return_details;
		xmlHttp.open("GET",url,true);
		xmlHttp.send(null);
}

function return_details()
{
		if (xmlHttp.readyState==4)
		{ 
				newDataArr=xmlHttp.responseText;
				newDataArr= JSON.parse(newDataArr);
				if(newDataArr)
				{
						chk_case=newDataArr[0];
						array_len=newDataArr.length;
						//alert(chk_case);
						switch(chk_case)
						{
								case "Load_Intend_All" :
								{
										var btn_save = document.getElementById('butn_save');
										var btn_approve = document.getElementById('btn_approve');
										var btn_print = document.getElementById('btn_print');
										var prod_num = document.getElementById('product_num');
										var prod_arr = prod_num.value.split('~');
										prod_arr[0] = 1;
										var prod_arr_len = prod_arr.length;
										for ( i = 1; i<prod_arr_len;i++)
										{
												document.getElementById("added"+prod_arr[i]).style.display = "none";
												document.getElementById("txt_product_code"+prod_arr[i]).value = "";
												document.getElementById("txt_product"+prod_arr[i]).value = "";
												document.getElementById("txt_type"+prod_arr[i]).value = "";
												document.getElementById("txt_batch"+prod_arr[i]).value = "";
												document.getElementById("txt_rate"+prod_arr[i]).value = "";
												document.getElementById("txt_expiry"+prod_arr[i]).value = "";
												document.getElementById("txt_qty"+prod_arr[i]).value = "";
												document.getElementById("txt_stock"+prod_arr[i]).value = "";
										}
										prod_num.value = "";
										document.frm.reset();
										document.getElementById("txt_intend_index").value = newDataArr[1][0];
										document.getElementById("txt_intend_id").value = newDataArr[1][1];
										document.getElementById("txt_intend_date").value = newDataArr[1][2];
										document.getElementById("txt_app_stat").value = newDataArr[1][3];
										
										/*if(newDataArr[1][3] == 3)
										{
												btn_save.value = "Update"; 
												btn_save.disabled = true;
												btn_approve.style.display = "";
												btn_approve.disabled = true;
												btn_print.style.display = "";
												
												
										}*/
										if(newDataArr[1][3] == 3 )
										{
												btn_save.value = "Update"; 
												btn_save.disabled = true;
												btn_approve.style.display = "";
												btn_approve.disabled = true;
												btn_print.style.display = "";
												
												
										}
										else
										{
												btn_save.disabled = false;
												btn_save.value = "Update";
												btn_approve.disabled = false;
												btn_approve.style.display = "";
												btn_print.style.display = "";
										}
										
										for(i = 2,j=1; i<array_len;i++,j++)
										{
												if(j>=2)
												{
														document.getElementById("added"+j).style.display = "";
														prod_num.value +="~"+j;
												}
												//alert( newDataArr[i][7]);
												document.getElementById("txt_product_code"+j).value = newDataArr[i][0];
												document.getElementById("txt_product"+j).value = newDataArr[i][1];
												document.getElementById("txt_type"+j).value = newDataArr[i][2];
												document.getElementById("txt_batch"+j).value = newDataArr[i][3];
												document.getElementById("txt_rate"+j).value = newDataArr[i][4];
												document.getElementById("txt_expiry"+j).value = newDataArr[i][5];
												document.getElementById("txt_qty"+j).value = newDataArr[i][6];
												document.getElementById("txt_stock"+j).value = newDataArr[i][7];
										}
										break;
								}
								
								default : break ;
						}
				}
		}
}
</script>
