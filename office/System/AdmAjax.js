// JavaScript Document
var xmlHttp;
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

function DisplayDet(pStr)
{
//alert(pStr);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="AdmAjax.php";
	url=url+"?data="+pStr;
	xmlHttp.onreadystatechange=Displayval;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);	

}

function Displayval()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
		//alert(xmlHttp.responseText);
			newDataArr=xmlHttp.responseText.split('~');
			var len=newDataArr.length;
			if(len)
			{
			 var myOption=newDataArr[0];
				switch(myOption)
				{
				case "office":
						document.getElementById('cbooffcat').value=0;
						document.getElementById('cbodist').value=0;
						document.getElementById('txtoffname').value="";
						document.getElementById('txtoffmail').value="";
						document.getElementById('txtoffaddress').value="";
						document.getElementById('txtpnum').value="";
						document.getElementById('txtshortdesc').value="";
						document.getElementById('hidPrmId').value="";
						
						document.getElementById('cbooffcat').value=newDataArr[2];
						document.getElementById('cbodist').value=newDataArr[3];
						document.getElementById('txtoffname').value=newDataArr[4];
						document.getElementById('txtoffmail').value=newDataArr[5];
						document.getElementById('txtoffaddress').value=newDataArr[6];
						document.getElementById('txtpnum').value=newDataArr[7];
						document.getElementById('txtshortdesc').value=newDataArr[8];
						document.getElementById('hidPrmId').value=newDataArr[1];
						document.getElementById("editdel").innerHTML="<input name=\"btnedit\" type=\"submit\" id=\"btnedit\" value=\"Update\" class=\"btnstyle\"> <input name=\"btndelete\" type=\"submit\" id=\"btndelete\" value=\"Delete\" class=\"btnstyle\"/> <input name=\"btncancel\" type=\"submit\" id=\"btncancel\" value=\"Clear\" class=\"btnstyle\" onclick=\"return btnclear();\"/>";	
						break;
				 case "user":
				
				    // alert(newDataArr[10]);
						document.getElementById('txtempname').value="";
						document.getElementById('txtempcode').value=0;
						document.getElementById('txtempaddress').value="";
						document.getElementById('cbodistrict').value=0;
						document.getElementById('cbooffice').value=0;
						document.getElementById('txtloginname').value="";
						document.getElementById('cbodesignation').value=0;
						document.getElementById('ShowChangePwdCtrls').style.display='none';
					//	document.getElementById('chkactive').value=0;
						//document.getElementById('cboprivelege').value=0;
						/*document.getElementById('cboSection').value=0;
						document.getElementById('cboSeat').value=0;
						document.getElementById('cboDept').value=0;*/
						
						document.getElementById('hidUId').value="";
						
						/*var DeptStr=newDataArr[14];
						var elSel = document.getElementById('cboDept');
							for(var i=elSel.options.length-1;i>=0;i--)
							{
								elSel.remove(i);
								document.getElementById('cboDept').options[0] = new Option("");
							}
							var DeptArr=DeptStr.split('|*|*|');
							var DeptLen=DeptArr.length;
							var j=1;
							for(var i=0;i<DeptLen-1;i=i+2)
							{
								var code=DeptArr[i];
								var des=DeptArr[i+1];
							//	alert(des);
								if(code && des)
								{
									document.getElementById('cboDept').options[j] = new Option(des,code);
									j=j+1;
								}
							}
						var SecStr=newDataArr[15];
						var elSel = document.getElementById('cboSection');
							for(var i=elSel.options.length-1;i>=0;i--)
							{
								elSel.remove(i);
								document.getElementById('cboSection').options[0] = new Option("");
							}
							var SecArr=SecStr.split('|*|*|');
							var SecLen=SecArr.length;
							var j=1;
							for(var i=0;i<SecLen-1;i=i+2)
							{
								var code=SecArr[i];
								var des=SecArr[i+1];
							//	alert(des);
								if(code && des)
								{
									document.getElementById('cboSection').options[j] = new Option(des,code);
									j=j+1;
								}
							}
						
						  var SeatStr=newDataArr[16];
						  var elSel = document.getElementById('cboSeat');
							for(var i=elSel.options.length-1;i>=0;i--)
							{
								elSel.remove(i);
								document.getElementById('cboSeat').options[0] = new Option("");
							}
							var SeatArr=SeatStr.split('|*|*|');
							var SeatLen=SeatArr.length;
							var j=1;
							for(var i=0;i<SeatLen-1;i=i+2)
							{
								var code=SeatArr[i];
								var des=SeatArr[i+1];
							//	alert(des);
								if(code && des)
								{
									document.getElementById('cboSeat').options[j] = new Option(des,code);
									j=j+1;
								}
							}
							
							var AddSeatStr=newDataArr[17];
						  	var elSel = document.getElementById('addtn_seat_name');
							for(var i=elSel.options.length-1;i>=0;i--)
							{
								elSel.remove(i);
								document.getElementById('addtn_seat_name').options[0] = new Option("");
							}
							var AddSeatArr=AddSeatStr.split('|*|*|');
							var AddSeatLen=AddSeatArr.length;
							var j=1;
							for(var i=0;i<AddSeatLen-1;i=i+2)
							{
								var code1=AddSeatArr[i];
								var des1=AddSeatArr[i+1];
							//	alert(des);
								if(code1 && des1)
								{
									document.getElementById('addtn_seat_name').options[j]= new Option(des1,code1);
									j=j+1;
								}
							}*/
						document.getElementById('txtempname').value=newDataArr[2];
						document.getElementById('txtempcode').value=newDataArr[3];
						document.getElementById('txtempaddress').value=newDataArr[4];
						document.getElementById('cbodistrict').value=newDataArr[5];
						document.getElementById('cbooffice').value=newDataArr[7];
						document.getElementById('txtloginname').value=newDataArr[6];
						document.getElementById('cbodesignation').value=newDataArr[8];
						document.getElementById('txtdate').value=newDataArr[9];
						document.getElementById('hidUId').value=newDataArr[1];
						if(newDataArr[10]==1)
						document.getElementById('chkactive').checked=true;
						else
						document.getElementById('chkactive').checked=false;
						//document.getElementById('cboprivelege').value=newDataArr[11];
						//document.getElementById('cboSection').value=newDataArr[11];
						//document.getElementById('cboSeat').value=newDataArr[12];
					//	document.getElementById('cboDept').value=newDataArr[13];
						/*var c=document.frm.addtn_seat_name.options.length;
						var addstr=newDataArr[18];
						//alert('addstr'+addstr);
						var addSeatArr=addstr.split(',');
						var addseatlen=addSeatArr.length;
						for(var i=0;i<addseatlen;i++)
						{
							for(var j=0;j<c;j++)
							{
								if(document.getElementById('addtn_seat_name').options[j].value==addSeatArr[i])
								{
								document.frm.addtn_seat_name.options[j].selected=true;
								}
								/*else
								{
									alert('in else'+i);
								document.frm.addtn_seat_name.options[j].selected=false;
								}
							}
						//alert(addSeatArr[i]);
						}*/
						
						//document.getElementById('cboDept').value=newDataArr[13];
						
						document.getElementById("editdel").innerHTML="<input name=\"btnedit\" type=\"submit\" id=\"btnedit\" value=\"Update\" class=\"btnstyle\"> <input name=\"btncancel\" type=\"submit\" id=\"btncancel\" value=\"Clear\" class=\"btnstyle\" onclick=\"return btnclear();\"/>";	<!--<input name=\"btndelete\" type=\"submit\" id=\"btndelete\" value=\"Delete\" class=\"btnstyle\"/>--> 
						break;	
		case "unit":
						document.getElementById('cboGrpHead').value=0;
						document.getElementById('cbodist').value=0;
						document.getElementById('cboBatlnType').value=0;
						document.getElementById('txtoffice').value="";
						document.getElementById('txtoffmail').value="";
						document.getElementById('txtoffaddress').value="";
						document.getElementById('txtpnum').value="";
						
						document.getElementById('hidPrmId').value="";
						
						document.getElementById('cboGrpHead').value=newDataArr[2];
						document.getElementById('cboBatlnType').value=newDataArr[3];
						document.getElementById('cbodist').value=newDataArr[4];
						document.getElementById('txtoffice').value=newDataArr[5];
						document.getElementById('txtoffmail').value=newDataArr[6];
						document.getElementById('txtoffaddress').value=newDataArr[7];
						document.getElementById('txtpnum').value=newDataArr[8];
						
						document.getElementById('hidPrmId').value=newDataArr[1];
						document.getElementById("editdel").innerHTML="<input name=\"btnedit\" type=\"submit\" id=\"btnedit\" value=\"Edit\" class=\"btnstyle\"> <input name=\"btndelete\" type=\"submit\" id=\"btndelete\" value=\"Delete\" class=\"btnstyle\"/> <input name=\"btncancel\" type=\"submit\" id=\"btncancel\" value=\"Clear\" class=\"btnstyle\" onclick=\"return btnclear();\"/>";	
						break;
						
		case "school":
					
						document.getElementById('cbodist').value=0;
						document.getElementById('txtschlname').value="";
						document.getElementById('txtoffmail').value="";
						document.getElementById('txtoffaddress').value="";
						document.getElementById('txtpnum').value="";
						document.getElementById('CboGov').value=0;
						document.getElementById('CboArea').value=0;
						//document.getElementById('radios').value=0;
						//document[frm].elements[radios].value=0;
						document.frm.radios.value=0;
						//document.getElementById('hidPrmId').value="";
						
						var UnitStr=newDataArr[11];
						var OffHere=newDataArr[12];
						var officType=newDataArr[13];
						document.frm.radios.value=newDataArr[14];
											
							/*if(officType==1)
							{*/
							document.getElementById('cboGrpHead').value=OffHere;
							//}
							/*if(officType==1 ||officType==2)
							{*/
							var elSel = document.getElementById('cboUnitOff');
							for(var i=elSel.options.length-1;i>=0;i--)
							{
								elSel.remove(i);
								document.getElementById('cboUnitOff').options[0] = new Option("");
							}
							var UnitArr=UnitStr.split('|*|*|');
							//alert(newDataArr[19])
							var UnitLen=UnitArr.length;
							var j=1;
							for(var i=0;i<UnitLen-1;i=i+2)
							{
								var code=UnitArr[i];
								var des=UnitArr[i+1];
								if(code && des)
								{
									document.getElementById('cboUnitOff').options[j] = new Option(des,code);
									j=j+1;
								}
							}
						//	}
						
						
						/*document.getElementById('cboGrpHead').value=newDataArr[2];
						*/
						document.getElementById('hidPrmId').value=newDataArr[1];
						document.getElementById('cbodist').value=newDataArr[2];
						document.getElementById('txtschlname').value=newDataArr[3];
						document.getElementById('txtoffmail').value=newDataArr[4];
						document.getElementById('txtoffaddress').value=newDataArr[5];
						document.getElementById('txtpnum').value=newDataArr[6];
						document.getElementById('CboGov').value=newDataArr[7];
						document.getElementById('CboArea').value=newDataArr[8];
						document.getElementById('cboUnitOff').value=newDataArr[10];
						//document.getElementById('radios').value=newDataArr[14];
						//document.form.elements.radios.value=newDataArr[14];
						
						
						if(newDataArr[14]==1)
						{
							document.frm.radios[0].checked=true;
							document.frm.radios[1].checked=false;
							/*document.getElementById('radios1').checked=true;
							document.getElementById('radios2').checked=false;*/
						}
						if(newDataArr[14]==2)
						{
							document.frm.radios[0].checked=false;
							document.frm.radios[1].checked=true;
							/*document.getElementById('radios2').checked=true;
							document.getElementById('radios1').checked=false;*/
						}
						document.getElementById("editdel").innerHTML="<input name=\"btnedit\" type=\"submit\" id=\"btnedit\" value=\"Edit\" class=\"btnstyle\"> <input name=\"btndelete\" type=\"submit\" id=\"btndelete\" value=\"Delete\" class=\"btnstyle\"/> <input name=\"btncancel\" type=\"submit\" id=\"btncancel\" value=\"Clear\" class=\"btnstyle\" onclick=\"return btnclear();\"/>";	
						break;
						
			        case "prvassign":
				
						document.getElementById('cbooffice').value=0;
						document.getElementById('cboSeat').value=0;
						document.getElementById('cboPriv').value=0;
						document.getElementById('txtAssignDt').value="";
						
						
						document.getElementById('hidAsgnId').value="";
						document.getElementById('hidAsgnId').value=newDataArr[1];
						document.getElementById('cbooffice').value=newDataArr[2];
						document.getElementById('cboSeat').value=newDataArr[3];
						document.getElementById('cboPriv').value=newDataArr[4];
						document.getElementById('txtAssignDt').value=newDataArr[5];
				        if(newDataArr[6]==1)
						document.getElementById('chkactive').checked=true;
						else
						document.getElementById('chkactive').checked=false; 
						document.getElementById("editdel").innerHTML="<input name=\"btnedit\" type=\"submit\" id=\"btnedit\" value=\"Edit\" class=\"btnstyle\"><input name=\"btncancel\" type=\"submit\" id=\"btncancel\" value=\"Clear\" class=\"btnstyle\" onclick=\"return btnclear();\"/>";	
						break;
					case "seatassign":
				
						document.getElementById('cbooffice').value=0;
						document.getElementById('cboSeat').value=0;
						document.getElementById('CboUser').value=0;
						document.getElementById('txtAssignDt').value="";
						
						
						document.getElementById('hidAsgnId').value="";
						document.getElementById('hidAsgnId').value=newDataArr[1];
						document.getElementById('cbooffice').value=newDataArr[2];
						document.getElementById('cboSeat').value=newDataArr[3];
						document.getElementById('CboUser').value=newDataArr[4];
						document.getElementById('txtAssignDt').value=newDataArr[5];
				         if(newDataArr[6]==1)
						document.getElementById('chkactive').checked=true;
						else
						document.getElementById('chkactive').checked=false;
						document.getElementById("editdel").innerHTML="<input name=\"btnedit\" type=\"submit\" id=\"btnedit\" value=\"Edit\" class=\"btnstyle\"><input name=\"btncancel\" type=\"submit\" id=\"btncancel\" value=\"Clear\" class=\"btnstyle\" onclick=\"return btnclear();\"/>";	
						break;	
						
				}
			}
		}
	}

}
