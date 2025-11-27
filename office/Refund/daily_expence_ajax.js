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
function daily_exp_load(condition,data)
{
		//alert(condition);
		var url="daily_expence_ajax.php";
		switch(condition)
		{
				case "LoadDailyExpense" :
				{
						//alert(data);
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
				//alert (newDataArr[1]);
				if(newDataArr)
				{
						chk_case=newDataArr[0];
						array_len=newDataArr.length;
						//alert(newDataArr);
						switch(chk_case)
						{
								case "LoadDailyExpense" :
								{
										var btn_save = document.getElementById('butn_save');
										//var btn_approve = document.getElementById('btn_approve');
										var btn_print = document.getElementById('btn_print');
										
										document.frm.reset();
										document.getElementById("txt_expense_index").value = newDataArr[1][0];
										document.getElementById("txt_date").value = newDataArr[1][1];
										document.getElementById("txt_amount").value = newDataArr[1][2];
										document.getElementById("txt_remarks").value = newDataArr[1][3];
										document.getElementById("txt_total").value = newDataArr[1][4];
										if(newDataArr[1][0]){
										btn_save.value = "Update";
										btn_print.style.display = "";
										if(document.getElementById("updateval").value==0)
										{
											document.getElementById("btn_save").disabled=true;
											document.getElementById("btn_save").style.backgroundColor="#EAEAEA";
										}
										else
										{
											document.getElementById("btn_save").disabled=false;
											document.getElementById("btn_save").style.backgroundColor="#dfbf9f";
										}
										}
										break;
								}
								
								default : break ;
						}
				}
		}
}
</script>
