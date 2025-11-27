<script>
var xmlHttp;
var Gstr;
var FnHere;
var type;
var newDataArr=Array();
function GetXmlHttpObject()
{ 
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
function loadcheque(condition,data)
{
		//alert("in...");
		//alert(data);
		//alert(condition);
		var url="cheque_load.php";
		switch(condition)
		{
				case "Edit_cheque":						//alert(data);
						id = data;
						break;
						
						
				}
				default : break;
				
		}
			url=url+"?id="+id+"&condition="+condition;
		alert(url);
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
				//alert(newDataArr);
				if(newDataArr)
				{
						chk_case=newDataArr[0];
						array_len=newDataArr.length;
						
					//alert(newDataArr);
						switch(chk_case)
						{
								case "Edit_cheque":
						{
								/*var value=newDataArr[1][0];
								var datas=value.split(',');
								valid=datas[0];
								index=datas[1];*/
								        document.getElementById('txt_refno_index').value=newDataArr[1][0];
										document.getElementById('ref_num').value=newDataArr[1][1];
										document.getElementById('supplier').value=newDataArr[1][2];
										document.getElementById('sel_type').value=newDataArr[1][3];
										document.getElementById('chq_nmbr').value=newDataArr[1][4];
										document.getElementById('ddno').value=newDataArr[1][5];
										document.getElementById('cheque_date').value=newDataArr[1][6];
										document.getElementById('dd_comm').value=newDataArr[1][7];
										document.getElementById('bank').value=newDataArr[1][8];
										document.getElementById('iss_date').value=newDataArr[1][9];
										document.getElementById('amount').value=newDataArr[1][10];
										document.getElementById('amnt_pay').value=newDataArr[1][11];
										document.getElementById('txt_remarks').value=newDataArr[1][12];
										document.getElementById('txt_app_stat').value=newDataArr[1][12];
										//alert(newDataArr[1][1]);
										
										if(newDataArr[1][12] =='Cleared')
										{
											    document.getElementById('butn_save').style.display='';
												document.getElementById('butn_save').value="Update";
												document.getElementById('btn_approve').style.display='';
												
										}
										else
										{
												 document.getElementById('butn_save').style.display='';
												document.getElementById('butn_save').value="Update";
												document.getElementById('btn_approve').style.display='';
										//load_details('Load_product',newDataArr[1][5]);
								        }
								}
						}
						break;
				        }
                     default : break ;
						}
				}
</script>
