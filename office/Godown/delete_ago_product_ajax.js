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
		var url="delete_ago_product_ajax.php";
		extra=0;
		switch(condition)
		{
				case "Load_product" :
				{   
						corder_id=document.getElementById('cmb_order').value;
						id=corder_id;
						//alert(id);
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
						//alert(chk_case);
						
						switch(chk_case)
						{
								case "Load_product" :
								{
										for(i=1;i<=350;i++)
										{		
												document.getElementById('added'+i).style.display="none";
										}
										prod_num="";
										for(var i=1;i<array_len;i++)
										{
													if(i>=1)
													{
														prod_num+='~'+i;
													}
													
												var data=newDataArr[i][14];
												var val=data.split(',');
												var pdt_name=val[0];
												var pdt_index=val[1];

												document.getElementById('added'+i).style.display="";
												document.getElementById('pdtindex').value+=','+pdt_index; 
												document.getElementById("product_sel"+i).value=pdt_name;
												document.getElementById("txt_prod_code"+i).value=pdt_index;
							
												document.getElementById("txt_type"+i).value=newDataArr[i][10];
												document.getElementById("txt_bx"+i).value=newDataArr[i][12];
												document.getElementById("txt_qty"+i).value=newDataArr[i][1];
												document.getElementById("txt_bx_qty"+i).value=newDataArr[i][11];
												document.getElementById("txt_inv_no"+i).value=newDataArr[i][5];
												document.getElementById("txt_dat"+i).value=newDataArr[i][6];
												document.getElementById("txt_mnt"+i).value=newDataArr[i][2];
												document.getElementById("txt_avg_sal"+i).value=newDataArr[i][3];
												document.getElementById("txt_cost"+i).value=newDataArr[i][8];
												document.getElementById("txt_lp_qty"+i).value=newDataArr[i][7];
												document.getElementById("txt_stck"+i).value=newDataArr[i][4];
												document.getElementById("txt_cstk"+i).value=newDataArr[i][9];
												document.getElementById("txt_hid_id"+i).value=newDataArr[i][13];
												document.getElementById("txt_airstk"+i).value=newDataArr[i][15];
												
												
												//document.getElementById('txt_product_code'+i).value=newDataArr[i][0];
												/*document.getElementById('txt_product'+i).value=newDataArr[i][1];
												document.getElementById('txt_type'+i).value=newDataArr[i][2];
												document.getElementById('txt_mfg'+i).value=newDataArr[i][3];
												document.getElementById('txt_batch'+i).value=newDataArr[i][4];
												document.getElementById('txt_ord_qty'+i).value=newDataArr[i][5];
												document.getElementById('txt_rack'+i).value=newDataArr[i][7];
												document.getElementById('txt_expiry'+i).value='';
												document.getElementById('txt_sr'+i).value='';
												document.getElementById('txt_issu_qty'+i).value='';*/
										}
										document.getElementById('product_num').value=prod_num;
										
										break;
								}
								default : break ;
						}
				}
		}
}






</script>


