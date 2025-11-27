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

function getajaxdata(fn,str)
{
	xmlHttp=GetXmlHttpObject();
	FnHere=fn;
	Gstr=str;
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	
	var url="DeptAjax.php";
	url=url+"?funct="+fn+"&dat="+str;
	xmlHttp.onreadystatechange=ajaxdataprocess;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
	
}

function ajaxdataprocess() 
{ 
	if (xmlHttp.readyState==4)
	{ 
		newDataArr=xmlHttp.responseText.split('|');
		var chLen=parseInt(newDataArr.length,10)-1;
		//alert(chLen);
		switch(FnHere)
		{
			case 'department':
				if(chLen)
				{
					var elSel = document.getElementById('cboSection');
					for(var i=elSel.options.length-1;i>=0;i--)
					{
						elSel.remove(i);
						document.getElementById('cboSection').options[0] = new Option("");
					}
					var elSel = document.getElementById('cboSeat');
					for(var i=elSel.options.length-1;i>=0;i--)
					{
						elSel.remove(i);
						document.getElementById('cboSeat').options[0] = new Option("");
					}
					document.getElementById('txtDept').value="";
					document.getElementById('txtDeptSht').value="";
					document.getElementById('txtSection').value="";
					document.getElementById('txtSectionSht').value="";
					document.getElementById('txtSeat').value="";
					document.getElementById('txtSeatSht').value="";
					document.getElementById("DispBtn4Dept").innerHTML="";
					document.getElementById("DispBtn4Sec").innerHTML="<input name=\"btnSecSave\" type=\"submit\" id=\"btnSecSave\" value=\"Save\"  onclick=\"return check('section','save');\" class=\"btnstyle\"/> <input name=\"btnSecClear\" type=\"submit\" id=\"btnSecClear\" value=\"Clear\"  onclick=\"return check('section','clear');\" class=\"btnstyle\"/>";
					document.getElementById("DispBtn4Seat").innerHTML="<input name=\"btnSeatSave\" type=\"submit\" id=\"btnSeatSave\" value=\"Save\"  onclick=\"return check('seat','save');\" class=\"btnstyle\"/> <input name=\"btnSeatClear\" type=\"submit\" id=\"btnSeatClear\" value=\"Clear\"  onclick=\"return check('seat','clear');\" class=\"btnstyle\"/>";
					
					
					if(document.getElementById('cboDept').value==0)
					{
						document.getElementById("DispBtn4Dept").innerHTML="<input name=\"btnDeptSave\" type=\"submit\" id=\"btnDeptSave\" value=\"Save\"  onclick=\"return check('department','save');\" class=\"btnstyle\"/> <input name=\"btnDeptClear\" type=\"submit\" id=\"btnDeptClear\" value=\"Clear\"  onclick=\"return check('department','clear');\" class=\"btnstyle\"/>";
					}
					else
					{
						document.getElementById("DispBtn4Dept").innerHTML="<input name=\"btnDeptEdit\" type=\"submit\" id=\"btnDeptEdit\" value=\"Edit\"  onclick=\"return check('department','edit');\" class=\"btnstyle\"/> <input name=\"btnDeptDelete\" type=\"submit\" id=\"btnDeptDelete\" value=\"Delete\"  onclick=\"return check('department','delete');\" class=\"btnstyle\"/> <input name=\"btnDeptClear\" type=\"submit\" id=\"btnDeptClear\" value=\"Clear\"  onclick=\"return check('department','clear');\" class=\"btnstyle\"/>";
					}
					
					document.getElementById('txtDept').value=document.getElementById('cboDept').options[document.getElementById('cboDept').selectedIndex].text;
					if(newDataArr[1]) document.getElementById('txtDeptSht').value=newDataArr[1];
					if(newDataArr[2])
					{
						var secArr=newDataArr[2].split('~');
						var len=secArr.length;
	
						var j=1;
						for(var i=0;i<len-1;i=i+2)
						{
							var code=secArr[i];
							var des=secArr[i+1];
							if(code && des)
							{
								document.getElementById('cboSection').options[j] = new Option(des,code);
								j=j+1;
							}
						}
					}
				}
				break;
		case 'section':
				if(chLen)
				{
					var elSel = document.getElementById('cboSeat');
					for(var i=elSel.options.length-1;i>=0;i--)
					{
						elSel.remove(i);
						document.getElementById('cboSeat').options[0] = new Option("");
					}
					
					document.getElementById('txtSection').value="";
					document.getElementById('txtSectionSht').value="";
					document.getElementById('txtSeat').value="";
					document.getElementById('txtSeatSht').value="";//
					document.getElementById("DispBtn4Sec").innerHTML="";
					document.getElementById("DispBtn4Seat").innerHTML="<input name=\"btnSeatSave\" type=\"submit\" id=\"btnSeatSave\" value=\"Save\"  onclick=\"return check('seat','save');\" class=\"btnstyle\"/> <input name=\"btnSeatClear\" type=\"submit\" id=\"btnSeatClear\" value=\"Clear\"  onclick=\"return check('seat','clear');\" class=\"btnstyle\"/>";

					if(document.getElementById('cboSection').value==0)
					{
						document.getElementById("DispBtn4Sec").innerHTML="<input name=\"btnSecSave\" type=\"submit\" id=\"btnSecSave\" value=\"Save\"  onclick=\"return check('section','save');\" class=\"btnstyle\"/> <input name=\"btnSecClear\" type=\"submit\" id=\"btnSecClear\" value=\"Clear\"  onclick=\"return check('section','clear');\" class=\"btnstyle\"/>";
					}
					else
					{
						document.getElementById("DispBtn4Sec").innerHTML="<input name=\"btnSecEdit\" type=\"submit\" id=\"btnSecEdit\" value=\"Edit\"  onclick=\"return check('section','edit');\" class=\"btnstyle\"/> <input name=\"btnSecDelete\" type=\"submit\" id=\"btnSecDelete\" value=\"Delete\"  onclick=\"return check('section','delete');\" class=\"btnstyle\"/> <input name=\"btnSecClear\" type=\"submit\" id=\"btnSecClear\" value=\"Clear\"  onclick=\"return check('section','clear');\" class=\"btnstyle\"/>";
					}
					
					document.getElementById('txtSection').value=document.getElementById('cboSection').options[document.getElementById('cboSection').selectedIndex].text;
					if(newDataArr[1]) document.getElementById('txtSectionSht').value=newDataArr[1];
					if(newDataArr[2])
					{
						var secArr=newDataArr[2].split('~');
						var len=secArr.length;
						
						var elSel = document.getElementById('cboSeat');
						for(var i=elSel.options.length-1;i>=0;i--)
						{
							elSel.remove(i);
							document.getElementById('cboSeat').options[0] = new Option("");
						}
	
						var j=1;
						for(var i=0;i<len-1;i=i+2)
						{
							var code=secArr[i];
							var des=secArr[i+1];
							if(code && des)
							{
								document.getElementById('cboSeat').options[j] = new Option(des,code);
								j=j+1;
							}
						}
					}
				}
				break;
			
			case 'seat':
				if(chLen)
				{
					document.getElementById('txtSeat').value="";
					document.getElementById('txtSeatSht').value="";//
					document.getElementById("DispBtn4Seat").innerHTML="";
					
					document.getElementById('txtSeat').value=document.getElementById('cboSeat').options[document.getElementById('cboSeat').selectedIndex].text;
					if(document.getElementById('cboSeat').value==0)
					{
						document.getElementById("DispBtn4Seat").innerHTML="<input name=\"btnSeatSave\" type=\"submit\" id=\"btnSeatSave\" value=\"Save\"  onclick=\"return check('seat','save');\" class=\"btnstyle\"/> <input name=\"btnSeatClear\" type=\"submit\" id=\"btnSeatClear\" value=\"Clear\"  onclick=\"return check('seat','clear');\" class=\"btnstyle\"/>";
					}
					else
					{
						document.getElementById("DispBtn4Seat").innerHTML="<input name=\"btnSeatEdit\" type=\"submit\" id=\"btnSeatEdit\" value=\"Edit\"  onclick=\"return check('seat','edit');\" class=\"btnstyle\"/> <input name=\"btnSeatDel\" type=\"submit\" id=\"btnSeatDel\" value=\"Delete\"  onclick=\"return check('seat','delete');\" class=\"btnstyle\"/> <input name=\"btnSeatClear\" type=\"submit\" id=\"btnSeatClear\" value=\"Clear\"  onclick=\"return check('seat','clear');\" class=\"btnstyle\"/>";
					}
					
					document.getElementById('txtSeat').value=document.getElementById('cboSeat').options[document.getElementById('cboSeat').selectedIndex].text;
					document.getElementById('txtSeatSht').value=newDataArr[1];
				}
				break;			
				
				default : break ;
		}
		
	}
}

