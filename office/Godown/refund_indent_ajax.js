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
		var url="refund_indent_ajax.php";
		switch(condition)
		{
				case "Load_Refund_Intend_All" :
				{
						//alert(data);
						id = data;
						break;
				}
				case "LoadProducts" :
				{
						var prod_num = document.getElementById('product_num'); 
						var prod_arr = prod_num.value.split('~');
						prod_arr[0] = 1;
						var prod_arr_len = prod_arr.length;
						for (var i = 0; i<prod_arr_len;i++)
						{
								if( i>=1)
								document.getElementById("added"+prod_arr[i]).style.display = "none";
								
								document.getElementById("txt_product_code"+prod_arr[i]).value = "";
								document.getElementById("txt_product"+prod_arr[i]).value = "";
								document.getElementById("txt_type"+prod_arr[i]).value = "";
								document.getElementById("txt_batch"+prod_arr[i]).value = "";
								document.getElementById("txt_rate"+prod_arr[i]).value = "";
								document.getElementById("txt_expiry"+prod_arr[i]).value = "";
								document.getElementById("txt_intend_qty"+prod_arr[i]).value = "";
								
						}
						prod_num.value = "";
						if(data != 0)
						{
								id = data;
								//alert(data);
						}
						else 
						{
								alert("Please choose a Intend No!!");
								document.getElementById('cmb_intend_id').focus();
								return false;
						}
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
				//alert (newDataArr);
				if(newDataArr)
				{
						chk_case=newDataArr[0];
						array_len=newDataArr.length; 
						
						switch(chk_case)
						{
								case "Load_Refund_Intend_All" :
								{
										
										var btn_save = document.getElementById('butn_save');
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
												document.getElementById("txt_intend_qty"+prod_arr[i]).value = "";
										}
										prod_num.value = "";
										document.frm.reset();
										document.getElementById("txt_receipt_index").value = newDataArr[1][0];
										document.getElementById("txt_receipt_id").value = newDataArr[1][1];
										document.getElementById("txt_receipt_date").value = newDataArr[1][2];
										document.getElementById("cmb_intend_id").value = newDataArr[1][3];
										
										
										for(i = 2,j=1; i<array_len;i++,j++)
										{
												if(j>=2)
												{
														document.getElementById("added"+j).style.display = "";
														prod_num.value +="~"+j;
												}
												document.getElementById("txt_product_code"+j).value = newDataArr[i][0];
												document.getElementById("txt_product"+j).value = newDataArr[i][1];
												document.getElementById("txt_type"+j).value = newDataArr[i][2];
												document.getElementById("txt_batch"+j).value = newDataArr[i][3];
												document.getElementById("txt_rate"+j).value = newDataArr[i][4];
												document.getElementById("txt_expiry"+j).value = newDataArr[i][5];
												document.getElementById("txt_intend_qty"+j).value = newDataArr[i][6];
										}
										
												btn_save.style.display = 'none';
												btn_print.style.display = "";
										
										break;
								}
								case "LoadProducts" :
								{
									    var btn_save = document.getElementById('butn_save');
										var btn_print = document.getElementById('btn_print');
										var prod_num = document.getElementById('product_num');
										for(var i = 1; i<array_len;i++)
										{  //alert(i+newDataArr[i][0]) 
										
												if(i==1)
												{
												document.getElementById("txt_product_code1").value = newDataArr[i][0]; 
												document.getElementById("txt_product1").value = newDataArr[i][1];
												document.getElementById("txt_type1").value = newDataArr[i][2];
												document.getElementById("txt_batch1").value = newDataArr[i][3];
												document.getElementById("txt_rate1").value = newDataArr[i][4];
												document.getElementById("txt_expiry1").value = newDataArr[i][5];
												document.getElementById("txt_intend_qty1").value = newDataArr[i][6];
												}
												else
												{
												
												
												document.getElementById("added"+i).style.display =""; 
												prod_num.value +="~"+i; 
												document.getElementById("txt_product_code"+i).value = newDataArr[i][0]; 
												document.getElementById("txt_product"+i).value = newDataArr[i][1];
												document.getElementById("txt_type"+i).value = newDataArr[i][2];
												document.getElementById("txt_batch"+i).value = newDataArr[i][3];
												document.getElementById("txt_rate"+i).value = newDataArr[i][4];
												document.getElementById("txt_expiry"+i).value = newDataArr[i][5];
												document.getElementById("txt_intend_qty"+i).value = newDataArr[i][6];
												}
												btn_save.style.display = "";
												btn_print.style.display = "none";
										}
										
										
										break;
								}
								
								default : break ;
						}
				}
		}
}
</script>
