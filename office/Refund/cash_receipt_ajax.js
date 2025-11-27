<script>
var xmlHttp;
var newDataArr=Array();
var id = 0;
var extra = '';
var condition = '';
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
function load_details(condition,index)
{
		//alert(condition);
		var url="cash_receipt_ajax.php";
		switch(condition)
		{
				case "LoadRefundIssue" :
				{
						id = index;
						//alert(id);
						break;
				}
				case "LoadCashReceipt" :
				{
						id = index;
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
						//array_len=newDataArr.length;
						//
						switch(chk_case)
						{
								case "LoadCashReceipt" :
								{	
											//alert(newDataArr[1][1]);
											document.getElementById('txt_receive_index').value = newDataArr[1][0];
											document.getElementById('txt_ref_no').value = newDataArr[1][1];
											document.getElementById('txt_date').value = newDataArr[1][2];
											//alert( newDataArr[1][3]);
											if(newDataArr[1][3]){
												document.getElementById('cmb_issue_ref').style.display='none';
												document.getElementById('txt_issue_ref').style.display='';
												document.getElementById('txt_issue_ref').value = newDataArr[1][3];
											}
											//document.getElementById('cmb_issue_ref').value = newDataArr[1][3];
											document.getElementById('issue_date').value = newDataArr[1][4];
											document.getElementById('txt_person').value = newDataArr[1][5];
											document.getElementById('txt_amount').value = newDataArr[1][6];
											document.getElementById('txt_received_amt').value = newDataArr[1][7];
											document.getElementById('butn_save').style.display='none';
											document.getElementById('btn_print').style.display='';
											break;
								}
								case "LoadRefundIssue" :
								{	
											//alert(newDataArr[1][2]);
											document.getElementById('issue_date').value = newDataArr[1][0];
											document.getElementById('txt_person').value = newDataArr[1][1];
											document.getElementById('txt_amount').value = newDataArr[1][2];
											document.getElementById('txt_received_amt').value = newDataArr[1][2];
											
											break;
								}
								
								default : break ;
								return;
						}
				}
		}
}

</script>
