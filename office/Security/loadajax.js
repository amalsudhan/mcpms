<script type="text/javascript">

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

function Callregistrationedit(pStr)
{
	var canvas = document.getElementById('canvas');
	var context = canvas.getContext('2d');
	context.clearRect(0, 0, 100, 100);
	//alert(pStr);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/registrationedit.php";
	var regedit="registrationedit";
	url=url+"?data="+pStr;
	
	xmlHttp.onreadystatechange=Change;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);

}

function Change()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			newDataArr=xmlHttp.responseText.split('|~%|~');
			//alert(newDataArr);
			document.getElementById('hidimgedit').value=newDataArr[14];
			//alert(newDataArr[14]);
			var len=newDataArr.length;
			if(len)
			{
				document.getElementById("txtopno").value=newDataArr[0];
				document.getElementById('txtpname').value=newDataArr[1];
				document.getElementById('patage').value=newDataArr[2];
				document.getElementById('txtpaddress').value=newDataArr[3];
				document.getElementById('income').value=newDataArr[4];
				document.getElementById('phoneno').value=newDataArr[5];
				document.getElementById('selpgender').value=newDataArr[6];
				document.getElementById('txtdate').value=newDataArr[7];
				
				document.getElementById('hidUId').value=newDataArr[10];
				document.getElementById('ration').value=newDataArr[11];
				document.getElementById('emailtxt').value=newDataArr[12];
				if(newDataArr[13]==1)
				{
					document.getElementById("select1").checked=true;
				}
				else
				{
					document.getElementById("select1").checked=false;
				}
				
				
				 
				var canvas = document.getElementById('canvas');
				      var context = canvas.getContext('2d');
				      var imageObj = new Image();

				      imageObj.onload = function() {
					context.drawImage(imageObj, 0, 0);
				      };
				      imageObj.src = newDataArr[14];
    				


				document.getElementById('seldise').value=newDataArr[15];
				if(newDataArr[15]=="1")
				{
				document.getElementById('textarea').value=newDataArr[8];
				document.getElementById('othr_dis_lab').style.display="";
				document.getElementById('othr_dis_desc').style.display="";
				}
				else
				{
						document.getElementById('othr_dis_lab').style.display="none";
						document.getElementById('othr_dis_desc').style.display="none";
				}
				
				
				
				document.getElementById("btnSave").value='Update';
				
				
			}
		}
	}
}
function opload(opnum)
{
	//alert(opnum);
	op_chk=isInteger(opnum);
	if(op_chk==true)
	{
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/registrationedit.php";
	url=url+"?op="+opnum;
	xmlHttp.onreadystatechange=loadopdata;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
	}
	else 
	{
	alert("Please Enter a valid OP number");
	document.getElementById('txt_op').value="";
	//event.preventDefault();
	//document.getElementById('txt_op').focus();
	return false;
	}
}
function loadopdata()
{
	
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			newDataArr=xmlHttp.responseText.split('|~%|~');
			//alert(newDataArr[0]);
			var len=newDataArr.length;
			if(len)
			{
				if(newDataArr[0]=='in')
				{
				
				document.getElementById("txt_name").value=newDataArr[2];
				document.getElementById("txt_age").value=newDataArr[3];
				document.getElementById("txt_sex").value=newDataArr[4];
				document.getElementById("txt_caddress").value=newDataArr[5];
				document.getElementById("txt_ration").value=newDataArr[6];
				document.getElementById("txt_income").value=newDataArr[7];
				document.getElementById("txt_mob1").value=newDataArr[8];
				document.getElementById("txt_weight").value=newDataArr[9];
				document.getElementById("txt_height").value=newDataArr[10];
				loadbmi();
				document.getElementById("txt_guard").focus();
				}
				else if(newDataArr[0]=='out')
				{
					alert('The Patient Already Admitted');
					document.getElementById('txt_op').value="";
					document.getElementById("txt_op").focus()='';
				}
				else if(newDataArr[0]=='not')
				{
					alert('Please Check the OP number');
					document.getElementById('txt_op').value="";
					document.getElementById("txt_op").focus()='';
				}
			}
		}
	}
	return false;
}
function getDetails(id)
{
		//alert(id);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/registrationedit.php";
	url=url+"?admn_recordid="+id;
	xmlHttp.onreadystatechange=loadAdmndata;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
}
function loadAdmndata()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			newDataArr=xmlHttp.responseText.split('|~%|~');
			//alert(newDataArr);
			var len=newDataArr.length;
			if(len)
			{
				document.getElementById("txt_admn_recordid").value=newDataArr[0];
				document.getElementById("txt_admno").value=newDataArr[1];
				document.getElementById("txt_date").value=newDataArr[2];
				document.getElementById("txt_op").value=newDataArr[3];
				document.getElementById("txt_name").value=newDataArr[4];
				document.getElementById("txt_sex").value=newDataArr[5];
				document.getElementById("txt_age").value=newDataArr[6];
				document.getElementById("txt_ration").value=newDataArr[7];
				document.getElementById('txt_income').value=newDataArr[8];
				document.getElementById('txt_guard').value=newDataArr[9];
				document.getElementById('cmb_guard_rel').value=newDataArr[10];
				document.getElementById('txt_height').value=newDataArr[11];
				document.getElementById("txt_weight").value=newDataArr[12];
				loadbmi();
				document.getElementById("txt_caddress").value=newDataArr[13];
				document.getElementById("txt_cpin").value=newDataArr[14];
				document.getElementById("txt_ctel").value=newDataArr[15];
				document.getElementById("txt_cmail").value=newDataArr[16];
				document.getElementById("txt_paddress").value=newDataArr[17];
				document.getElementById("txt_ppin").value=newDataArr[18];
				document.getElementById("txt_ptel").value=newDataArr[19];
				document.getElementById("txt_pmail").value=newDataArr[20];
				document.getElementById("txt_mob1").value=newDataArr[21];
				document.getElementById('txt_mob2').value=newDataArr[22];
				document.getElementById('txt_mob3').value=newDataArr[23];
				document.getElementById('mob2_rel_name').value=newDataArr[24];
				document.getElementById('mob2_rel').value=newDataArr[25];
				document.getElementById('mob3_rel_name').value=newDataArr[26];
				document.getElementById('mob3_rel').value=newDataArr[27];
				document.getElementById('txt_provisional').value=newDataArr[28];
				document.getElementById('rmtyp').value=newDataArr[29];
				/*if(newDataArr[30]==1)
				{
					
					document.getElementById("select1").checked=true;
				}
				else
				{
					document.getElementById("select1").checked=false;
				}*/
				document.getElementById("btnSave").value='Update';
				document.getElementById('txt_guard').focus();
				
				//document.getElementById("btnSave").style.display='none';
				//document.getElementById("btncancel2").style.display='none';
				
			}
		}
	}
}
function Calltestedit(edata)
{
		//alert(edata);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/registrationedit.php";
	url=url+"?tdata="+edata;
	xmlHttp.onreadystatechange=testedit;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
}
function testedit()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			newDataArr=xmlHttp.responseText.split('|~%|~');
			//alert(newDataArr);
			var len=newDataArr.length;
			if(len)
			{
				document.getElementById('hidUId').value=newDataArr[0];
				document.getElementById("cbotest").value=newDataArr[1];
				document.getElementById('test').value=newDataArr[2];
				document.getElementById('unit').value=newDataArr[3];
				document.getElementById('norvlu').value=newDataArr[4];
				document.getElementById('txtrate').value=newDataArr[5];
				if(newDataArr[6]==1)
				document.getElementById('chkactive').checked=true;
				else
				document.getElementById('chkactive').checked=false;
				document.getElementById("btnEdit").style.display='';
				
				document.getElementById("btnSave").style.display='none';
				
			}
		}
	}
}
////admission form data loading///////
function formopload(opnum)
{
	//alert(opnum);
	var totl=document.getElementById("totldise").value;
	//alert(totl);
	document.frm.reset();
	op_chk=isInteger(opnum);
	if(op_chk==true)
	{
			xmlHttp=GetXmlHttpObject();
			if (xmlHttp==null)
			{
				alert ("Your browser does not support AJAX!");
				return;
			} 
			var url="../Security/registrationedit.php";
			url=url+"?formloadop="+opnum;
			xmlHttp.onreadystatechange=loadfrmdata;
			xmlHttp.open("GET",url,true);
			xmlHttp.send(null);
	}
	else 
	{
	alert("Please Enter a valid OP number");
	document.getElementById('txt_op').value="";
	//event.preventDefault();
	document.getElementById('txt_op').focus();
	return false;
	}
}
function loadfrmdata()
{
	
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			
			//alert(xmlHttp.responseText);
			newDataArr=xmlHttp.responseText.split('|~%|~');
			
			var len=newDataArr.length;
			
			if(len)
			{
					
					
					
					if(newDataArr[0]=='null')
					{
						alert("Please first fill with the admission record form");
						document.getElementById("txt_op").value='';
						document.frm.submit();
					}
					else
					{
					document.getElementById("txt_op").value=newDataArr[0];
					document.getElementById("txt_name").value=newDataArr[1];
					document.getElementById("txt_age").value=newDataArr[2];
					document.getElementById("txt_sex").value=newDataArr[3];
					document.getElementById("txt_sex_type").value=newDataArr[3];
					if(newDataArr[3]==2)
					{
							document.getElementById('gynaec').style.display='';
					}
					else
					document.getElementById('gynaec').style.display='none';
					document.getElementById("txt_weight").value=newDataArr[4];
					document.getElementById("txt_adno").value=newDataArr[5];
					document.getElementById("txt_adn_date").value=newDataArr[6];
					if(newDataArr[8])
					{
							document.getElementById("txt_bp").value=newDataArr[10];
							document.getElementById("txt_weight").value=newDataArr[11];
							document.getElementById("cmb_occupation").value=newDataArr[12];
							document.getElementById("cmb_marital").value=newDataArr[13];
							document.getElementById("cmb_marital_year").value=newDataArr[14];
							document.getElementById("txt_children").value=newDataArr[15];
							document.getElementById("txt_compliant").value=newDataArr[16];
							document.getElementById("txt_illness").value=newDataArr[17];
							document.getElementById("txt_past_history").value=newDataArr[18];
							document.getElementById("txt_family_history").value=newDataArr[19];
							
							if(newDataArr[3] !=1)
							{
							document.getElementById("txt_manarche").value=newDataArr[20];
							document.getElementById("txt_menopause").value=newDataArr[21];
							document.getElementById(newDataArr[22]).checked=true;
							document.getElementById("txt_g").value=newDataArr[23];
							document.getElementById("txt_a").value=newDataArr[24];
							document.getElementById("txt_l").value=newDataArr[25];
							document.getElementById("txt_p").value=newDataArr[26];
							document.getElementById("txt_c").value=newDataArr[27];
							document.getElementById("txt_menstrual_cycle").value=newDataArr[28];
							document.getElementById("txt_bleeding").value=newDataArr[29];
							document.getElementById("txt_blood_shed").value=newDataArr[30];
							document.getElementById("txt_lmp_date").value=newDataArr[61];
							}
							
							document.getElementById("txt_drug_history").value=newDataArr[31];
							document.getElementById("cmb_diet").value=newDataArr[32];
							document.getElementById("cmb_appetite").value=newDataArr[33];
							document.getElementById("txt_thirst").value=newDataArr[34];
							document.getElementById("cmb_sleep").value=newDataArr[35];
							document.getElementById("cmb_stress").value=newDataArr[36];
							document.getElementById("cmb_bowels").value=newDataArr[37];
							document.getElementById("cmb_habits").value=newDataArr[38];
							document.getElementById("txt_habit_qty").value=newDataArr[39];
							document.getElementById("cmb_habit_unit").value=newDataArr[40];
							
							
							document.getElementById("cmb_appearance").value=newDataArr[41];
							document.getElementById("cmb_built").value=newDataArr[42];
							document.getElementById("cmb_pallor").value=newDataArr[43];
							document.getElementById("cmb_icterus").value=newDataArr[44];
							document.getElementById("cmb_cyanosis").value=newDataArr[45];
							document.getElementById("cmb_clubbing").value=newDataArr[46];
							document.getElementById("txt_eye").value=newDataArr[47];
							document.getElementById("txt_nails").value=newDataArr[48];
							document.getElementById("txt_tongue").value=newDataArr[49];
							document.getElementById("txt_teeth").value=newDataArr[50];
							document.getElementById("txt_lymph").value=newDataArr[51];
							document.getElementById("txt_systemic").value=newDataArr[52];
							//alert(newDataArr[53]);
							document.getElementById("txtothr").value=newDataArr[53];
							
							if(newDataArr[36]==5)
							document.getElementById("txtstress").style.display='';
							else
							
							document.getElementById("txtstress").style.display='none';
							document.getElementById("txtstress").value=newDataArr[57];
							document.getElementById("txt_time_sleep").value=newDataArr[58];
							document.getElementById("txt_gpe_remarks").value=newDataArr[59];
							document.getElementById("txt_remarks").value=newDataArr[60];
							var habitnum=document.getElementById('habitcount').value;
									//alert(habitnum);
							for(ab=1;ab<=habitnum;ab++)
							{
								//alert(habitnum);
									document.getElementById("addhabit"+ab).style.display="none";
							}
							if(newDataArr[62])
							{
									if(newDataArr[63]=='-1')
									{
											document.getElementById("txt_othr_id_habit").value=newDataArr[62];
											//document.getElementById("cmb_othr_habit_unit").value=newDataArr[63];
											document.getElementById("txt_othr_habit_qty").value=newDataArr[64];
											document.getElementById("cmb_othr_habit_unit").value=newDataArr[65];
											document.getElementById("cmb_othr_habits").value=newDataArr[66];
											document.getElementById("txt_id_habit").value=newDataArr[67];
											document.getElementById("cmb_habits").value=newDataArr[68];
											document.getElementById("txt_habit_qty").value=newDataArr[69];
											document.getElementById("cmb_habit_unit").value=newDataArr[70];
											//document.getElementById("cmb_habit_unit").value=newDataArr[71];
											i=72;
									}
									else
									{
											document.getElementById("txt_id_habit").value=newDataArr[62];
											document.getElementById("cmb_habits").value=newDataArr[63];
											document.getElementById("txt_habit_qty").value=newDataArr[64];
											document.getElementById("cmb_habit_unit").value=newDataArr[65];
											//document.getElementById("cmb_habit_unit").value=newDataArr[66];
											i=67;
									}
									
							
									var rowstat=document.getElementById('rowstat').value.split(',');
									j=1;
									z=0;
									if(newDataArr[i])
									{
											
											for(i;i<len-1;i++)
											{
													//alert(newDataArr[i]);
													
													document.getElementById("addhabit"+j).style.display="";
													rowstat[z]=1;
													document.getElementById("txt_id_habit"+j).value=newDataArr[i];
													i=i+1;
													//alert(newDataArr[i]);
													document.getElementById("cmb_habits"+j).value=newDataArr[i];
															i=i+1;
															//alert(newDataArr[i]);
													document.getElementById("txt_habit_qty"+j).value=newDataArr[i];
															i=i+1;
															//alert(newDataArr[i]);
													document.getElementById("cmb_habit_unit"+j).value=newDataArr[i];
													i=i+1;
													//alert(newDataArr[i]);
															j=j+1;
															z=z+1;
											}
											document.getElementById('rowstat').value=rowstat;
									}
									
							}
							//alert(newDataArr[i]);
							var disese=newDataArr[i].split('|*%|*');
							var diselen=disese.length;
							//alert(diselen);
							for(var d=0;d<diselen-1;d++)
							{
								var items=disese[d];
								//alert(items);
								var dises='trtitem'+items;
								document.getElementById(dises).checked=true;
							}
							document.getElementById("btnSave").value='Update';
					}
					document.getElementById("txt_op").focus();
					}
					return false;
					
					
					
			}
			
		}
	}
	
}



///////////////////////////////////////////////
function Calltreatment(trtid)
{
		
		var nfd=document.getElementById('txtnfd').value;
		var dt=document.getElementById('txtdt').value;
		for(var idt=1;idt<dt;idt++)
		{
			//alert(namevlu[nm]);
			document.getElementById("txthidfdyes"+idt).style.display = "none"
			document.getElementById("txthidfdno"+idt).style.display = "none"
			document.getElementById("txthidfdpen"+idt).style.display = "none"
			
		}
		//alert(nfd);
		for(var fdn=1;fdn<nfd;fdn++)
		{
			//alert(namevlu[nm]);
			document.getElementById("txthidstyes"+fdn).style.display = "none"
			document.getElementById("txthidstno"+fdn).style.display = "none"
			document.getElementById("txthidstpen"+fdn).style.display = "none"
			
		}
		
		
		
		
		var whfu=document.getElementById('txthidfudr').value;
		var fdnm=whfu.split('~');
		//alert(fdnm[fd]);
		var fdlen=fdnm.length;
		for(var fd=1;fd<fdlen;fd++)
		{
			
			document.getElementById(fdnm[fd]).style.display = "none"
		}
		
		var whvlu=document.getElementById('txthidwh').value;
		//alert(whvlu);
		var namevlu=whvlu.split('~');
		var whlen=namevlu.length;
		
		for(var nm=1;nm<whlen;nm++)
		{
			//alert(namevlu[nm]);
			document.getElementById(namevlu[nm]).style.display = "none"
		}
		document.frm.reset();
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/registrationedit.php";
	url=url+"?trtmnt="+trtid;
	xmlHttp.onreadystatechange=treatedit;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
}
function treatedit()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			newDataArr1=xmlHttp.responseText;
			
			newDataArr=newDataArr1.split('|#%|#');
			
			//alert(newDataArr[8]);
			//document.getElementById('trtfdid').value=newDataArr[8];
			var staticdata=newDataArr[0].split('|~%|~');
			document.getElementById('trthid').value=staticdata[0];
			//alert(staticdata[0]);
			var staticlen=staticdata.length;
			if(staticlen)
			{
					document.getElementById('txtdate1').value=staticdata[1];
					document.getElementById('txtcmplt').value=staticdata[2];
					
			}
			var dynamic=newDataArr[1].split('|*%|*');
			var dynamiclen=dynamic.length;
			
			//alert(dynamiclen);
			var fds=1;
			var fdist=newDataArr[4].split('|~%|~');
			var fdname=newDataArr[7].split('|~%|~');
			for(var i=1; i<dynamiclen;i++)
			{
						var diet=dynamic[i].split('|~%|~');
						var prevnum="";
						var prennamey="";
						
						var prevnum1=0;
						var prennamen=0;
						
						var prevnum2=0;
						var prennamep=0;
						for(var j=1; j<diet.length;j++)
						{
							//alert(fds);
							var items='fuditem'+diet[0]+diet[j];
							var fstanam='txthidfdst'+diet[0]+diet[j];
							//alert(items);
							var trtouty='txthidfdyes'+diet[0];
							
							
							var trtoutn='txthidfdno'+diet[0];
							
							
							var trtoutp='txthidfdpen'+diet[0];
							//alert(diet[0]);
							
							
							document.getElementById(items).checked=true;
							var fddstat=fdist[fds];
							var fdisnm=fdname[fds];
							if(fddstat==1)
							{
								document.getElementById(fstanam).style.display = "inline-table";
								document.getElementById(fstanam).value="Yes";
								
								if(prevnum==diet[0])
								{
										
									
									prennamey=prennamey+'<br>'+fdisnm;
									
									document.getElementById(trtouty).innerHTML=prennamey;
										
								}
								else
								{
										
									document.getElementById(trtouty).style.display = "block"
									
									fdisnm=fdisnm;
									
									document.getElementById(trtouty).innerHTML=fdisnm;
									
									
									 prennamey=fdisnm;
								
								}
							
							
								prevnum=diet[0];
							}
							if(fddstat==2)
							{
								document.getElementById(fstanam).style.display = "inline-table"
								document.getElementById(fstanam).value="No";
								if(prevnum1==diet[0])
								{
										
										
										
										var prennamen=prennamen+'<br>'+fdisnm;
										document.getElementById(trtoutn).innerHTML=prennamen;
										
								}
								else
								{
										document.getElementById(trtoutn).style.display = "block"
										document.getElementById(trtoutn).innerHTML=fdisnm;
										
										
								
									 prennamen=fdisnm;
									
								}
							
								
								prevnum1=diet[0];
							
							}
							//alert(fddstat);
							if(fddstat==0)
							{
								document.getElementById(fstanam).style.display = "inline-table"
								document.getElementById(fstanam).value="Pending";
								//alert(prevnum2);
								if(prevnum2==diet[0])
								{
										
									var prennamep=prennamep+'<br>'+fdisnm;
									document.getElementById(trtoutp).innerHTML=prennamep;
									
									
								}
								else
								{
										//alert(trtoutp);
										document.getElementById(trtoutp).style.display = "block"
										document.getElementById(trtoutp).innerHTML=fdisnm;
										
										
										 prennamep=fdisnm;
									
								}
								prevnum2=diet[0];
							}
							//alert(fds);
							fds++;
						}
			}
			var dynamic=newDataArr[2].split('|*%|*');
			//alert(dynamic);
			var dynamiclen=dynamic.length;
			//alert(dynamiclen);
			var st=1;
			var status=newDataArr[3].split('|~%|~');
			var trtouname=newDataArr[5].split('|~%|~');
			var spotst=newDataArr[6].split('|~%|~');
			var prevnum2=0;
			var prennamep=0;
			for(var j=1; j<=dynamiclen;j++)
			{
					//alert(dynamic[j]);
						var trt=dynamic[j].split('|~%|~');
						var trtlen=trt.length;
						var prevnum="";
						var prennamey="";
						
						var prevnum1=0;
						var prennamen=0;
						
						//alert(trt)
						for(var k=1; k<trtlen;k++)
						{
							//alert(k);
						var items='trtitem'+trt[0]+trt[k];
						var staid='txthidst'+trt[0]+trt[k];
						var trtouty='txthidstyes'+trt[0];
						var trttxty='txthidstyest'+j;
						
						var trtoutn='txthidstno'+trt[0];
						var trttxtn='txthidstnot'+j;
						
						var trtoutp='txthidstpen'+trt[0];
						var trttxtp='txthidstpent'+j;
						
						//alert(trtlen);
						document.getElementById(items).checked=true;
						var dstat=status[st];
						var outnm=trtouname[st];
						var spot=spotst[st];
						//
						//alert(dstat);
						if(dstat==1)
						{
								
							document.getElementById(staid).style.display = "inline-table"
							document.getElementById(staid).value="Yes";
							if(prevnum==trt[0])
							{
									
								if(spot==1)
								{
									prennamey=prennamey+'<br>'+outnm+"(Spot)";
								}
								else
								{
									prennamey=prennamey+'<br>'+outnm;
								}
								document.getElementById(trtouty).innerHTML=prennamey;
								
							}
							else
							{
									//alert(prennamey);
								document.getElementById(trtouty).style.display = "block"
								if(spot==1)
								{
									outnm=outnm+"(Spot)";
								}
								else
								{
									outnm=outnm;
								}
								document.getElementById(trtouty).innerHTML=outnm;
								
								
								
								 prennamey=outnm;
								
							}
							
							
							prevnum=trt[0];
							
							
						}
						if(dstat==2)
						{
								
							document.getElementById(staid).style.display = "inline-table"
							document.getElementById(staid).value="Not";
							if(prevnum1==trt[0])
							{
									
									
									
									var prennamen=prennamen+'<br>'+outnm;
									document.getElementById(trtoutn).innerHTML=prennamen;
									
							}
							else
							{
									document.getElementById(trtoutn).style.display = "block"
									document.getElementById(trtoutn).innerHTML=outnm;
									
									
							
								 prennamen=outnm;
								
							}
							
							
							prevnum1=trt[0];
						}
						if(dstat==0)
						{
							document.getElementById(staid).style.display = "inline-table"
							document.getElementById(staid).value="Pending";
							//alert(prevnum2);
							//alert(trt[0]);
							if(prevnum2==trt[0])
							{
									
								var prennamep=prennamep+'<br>'+outnm;
								var dissec=prennamep;
								//alert(dissec);
								document.getElementById(trtoutp).style.display = "inline-table";
								document.getElementById(trtoutp).innerHTML=dissec;
								
								
								
							}
							else
							{
									//alert(trtoutp);
									document.getElementById(trtoutp).style.display = "inline-table";
									document.getElementById(trtoutp).innerHTML=outnm;
									
									
									 prennamep=outnm;
								
							}
							
							prevnum2=trt[0];
							//alert(prevnum2);
						}
						st++;
						}
						/*var trt=dynamic[i].split('|~%|~');
						aler(trt);
						for(var j=1; j<trt.length;j++)
						{
							//alert(diet[j]);
							var items='trtitem'+i+trt[j];
							alert(items);
							document.getElementById(items).checked=true;
						}*/
						document.getElementById("btnSavetrt").value='Update';
			}
			
			
		}
	}
}
/////////////////////////////////////////////////investigationedit///////////////////////////////////////////
function Callinvestigation(invdata)
{
		//alert(edata);
	xmlHttp=GetXmlHttpObject();
	
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/registrationedit.php";
	url=url+"?invnum="+invdata;
	xmlHttp.onreadystatechange=investedit;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
}
function investedit()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			newDataArr=xmlHttp.responseText.split('|~%|~');
			//alert(newDataArr);
			var len=newDataArr.length;
			if(len)
			{
				document.getElementById("txtdateinv").value=newDataArr[0];
				document.getElementById("texttc").value=newDataArr[1];
				document.getElementById("textdc").value=newDataArr[2];
				document.getElementById("textesr").value=newDataArr[3];
				document.getElementById("texthb").value=newDataArr[4];
				document.getElementById("textfbp").value=newDataArr[5];
				document.getElementById("textppbs").value=newDataArr[6];
				document.getElementById("textrbs").value=newDataArr[7];
				document.getElementById("textcol").value=newDataArr[8];
				document.getElementById("texttg").value=newDataArr[9];
				document.getElementById("texthdl").value=newDataArr[10];
				document.getElementById("textldl").value=newDataArr[11];
				
				document.getElementById("textvldl").value=newDataArr[12];
				document.getElementById("textrat").value=newDataArr[13];
				document.getElementById("textur").value=newDataArr[14];
				document.getElementById("textcre").value=newDataArr[15];
				document.getElementById("texturn").value=newDataArr[16];
				document.getElementById("hidinvId").value=newDataArr[17];
				
				
				document.getElementById("btnSaveinv").value='Update';
				
			}
		}
	}
}
function Calllabouratory(labdt,no)
{
		
		var lbnamw=document.getElementById('lablloo').value;
		var slbnm=lbnamw.split('|~%|~');
		var slalen=slbnm.length;
		for(var lb=1;lb<slalen;lb++)
		{
			//alert(namevlu[nm]);
			document.getElementById(slbnm[lb]).style.display = "none"
		}
		
		
		//alert(labdt);
		//alert(no);
		var dt=document.getElementById('hiddt'+no).value;
		//alert(dt);
		document.frm.reset();
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/registrationedit.php";
	url=url+"?labtest="+labdt+"&labdatt="+dt;
	xmlHttp.onreadystatechange=labedit;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
}
function labedit()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			newDataArr=xmlHttp.responseText;
			
			newDataArr1=newDataArr.split('|*%|*');
			document.getElementById("hidopnum").value=newDataArr1[0];
			
			newDataArr2=newDataArr1[2].split('|#%|#');
			document.getElementById("txtdatelab").value=newDataArr2[0];
			//alert(newDataArr1[3]);
			document.getElementById("labidhi").value=newDataArr1[3];
			var len=newDataArr2.length;
			//alert(len);
			
			for(var l=1;l<len;l++)
			{
				newDataArr3=newDataArr2[l].split('|~%|~');
				//alert(newDataArr3);
				
				if(l==1)
				{
					var lid=newDataArr3[1];
					var labtid=newDataArr3[2];
				}
				else
				{
					lid=lid+"|~%|~"+newDataArr3[1];
					labtid=labtid+"|~%|~"+newDataArr3[2];
					
				}
				//alert(newDataArr1[1]);
				var rw=document.getElementById("labk").value;
				for(var n=1;n<=rw-1;n++)
				{
						
					var vlu=document.getElementById("hidlab"+n).value
					//alert(vlu);
					var list="chkname"+n+newDataArr3[1];
					var labsta="txtlabst"+n+newDataArr3[1];
					if(vlu==newDataArr3[0])
					{
					//alert(newDataArr3[3]);
					
					document.getElementById(list).checked=true;
					if(newDataArr3[3])
					{
							var color="#009933";
						document.getElementById(labsta).style.display = "inline-table";
						document.getElementById(labsta).style.color=color;
						document.getElementById(labsta).value=newDataArr3[3];
					}
					else
					{
							var color="#FF0000";
						document.getElementById(labsta).style.display = "inline-table"
						document.getElementById(labsta).style.color=color;
						document.getElementById(labsta).value="Not";
					}
				}
				
			}
				
				
		}
			
			document.getElementById("btnSavelab").value='Update';
			
			document.getElementById("hidlabid").value=lid;
			document.getElementById("newlid").value=labtid;
			
			
		}
	}
}


///////parametertreatment loading/////////
function trtedit(edata)
{
		//alert(edata);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/registrationedit.php";
	url=url+"?trtdata="+edata;
	xmlHttp.onreadystatechange=trtload;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
}
function trtload()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			newDataArr=xmlHttp.responseText.split('|~%|~');
			//alert(newDataArr);
			var len=newDataArr.length;
			if(len)
			{
				document.getElementById('hidUId').value=newDataArr[0];
				document.getElementById("txttrt").value=newDataArr[1];
				document.getElementById('txtrate').value=newDataArr[2];
				if(newDataArr[3]==1)
				document.getElementById('chkactive').checked=true;
				else
				document.getElementById('chkactive').checked=false;
				document.getElementById("btnEdit").style.display='';
				document.getElementById("btnSave").style.display='none';
				document.getElementById("txttrt").focus();
			}
		}
	}
}

/////////////////////////////find total trtment rate//////////////////////////
function totalrate(edata,check,retesu)
{
	//alert(check);
	document.getElementById('trtr1').value=edata;
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/registrationedit.php";
	url=url+"?trtrate="+edata+"&chklen="+check+"&rattot="+retesu;
	xmlHttp.onreadystatechange=totalrateload;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
}
function totalrateload()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			newDataArr=newDataArr=xmlHttp.responseText.split('|~%|~');
			//alert(newDataArr);
			var newda=newDataArr[0];
			var selch=document.getElementById('select').checked;
			if(selch==true)
			{
				var ckbx=document.getElementById('check'+newDataArr[1]).checked;
				if(ckbx==false)
				{
					var prevrate=document.getElementById('trtr2').value;
					if(prevrate=="")
					{
						
						document.getElementById('trtr2').value=newda;
						document.getElementById('total').innerHTML=tot;
						document.getElementById('txtpay').value=tot;
					}
					else
					{
						var sumr=parseInt(newda);
						
						prevrate=parseInt(prevrate);
						
						var tot=prevrate-sumr;
						document.getElementById('trtr2').value=tot;
						document.getElementById('total').innerHTML=tot;
						document.getElementById('txtpay').value=tot;
					}
				}
				else
				{
						var prevrate=document.getElementById('trtr2').value;
					
					
					if(prevrate=="")
					{
							
							document.getElementById('trtr2').value=newda;
							document.getElementById('total').innerHTML=newda;
							document.getElementById('txtpay').value=newda;
					}
					else
					{
					
						var sumr=parseInt(newda);
						
						prevrate=parseInt(prevrate);
						
						var tot=prevrate+sumr;
						document.getElementById('trtr2').value=tot;
						document.getElementById('total').innerHTML=tot;
						document.getElementById('txtpay').value=tot;
						
					}
				}
			}
			else
			{
				var ckbx=document.getElementById('check'+newDataArr[1]).checked;
				//alert(ckbx);
				if(ckbx==true)
				{
					var prevrate=document.getElementById('trtr2').value;
					
					
					if(prevrate=="")
					{
							
							document.getElementById('trtr2').value=newda;
							document.getElementById('total').innerHTML=newda;
							document.getElementById('txtpay').value=newda;
					}
					else
					{
					
						var sumr=parseInt(newda);
						
						prevrate=parseInt(prevrate);
						
						var tot=prevrate+sumr;
						document.getElementById('trtr2').value=tot;
						document.getElementById('total').innerHTML=tot;
						document.getElementById('txtpay').value=tot;
						
					}
				}
				else
				{
						var prevrate=document.getElementById('trtr2').value;
					
					
					if(prevrate=="")
					{
							
							document.getElementById('trtr2').value=newda;
							document.getElementById('total').innerHTML=tot;
							document.getElementById('txtpay').value=tot;
					}
					else
					{
						
						var sumr=parseInt(newda);
						
						prevrate=parseInt(prevrate);
						
						var subs=prevrate-sumr;
						document.getElementById('trtr2').value=subs;
						document.getElementById('total').innerHTML=subs;
						document.getElementById('txtpay').value=subs;
						
					}
				}
			}
		}
	}
}

///////////////////////////////////LAb Result Edit////////////////////////////
function calllabresult(resdt,no)
{
		
		//alert(no);
		var dt=document.getElementById('hiddt'+no).value;
		
		
		//document.frm.reset();
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/registrationedit.php";
	url=url+"?labrsltnum="+resdt+"&labrsltdt="+dt;
	xmlHttp.onreadystatechange=labresltedit;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
}
function labresltedit()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			newDataArr=xmlHttp.responseText;
			
			newDataArr1=newDataArr.split('|#%|#');
			var len=newDataArr1.length;
			
			len=len-1;
			for(var i=1;i<=len;i++)
			{
				newDataArr2=newDataArr1[i].split('|~%|~');
				var tstid=document.getElementById("tstid"+i).value;
				
				var len1=newDataArr2.length;
				
					if(tstid==newDataArr2[0])
					{
						document.getElementById("txtlab"+i).value=newDataArr2[1];
					}
				
			}
			document.getElementById("saverslt").value='Update';
		}
	}
}
///////////////////////////////////////find totalrat of spot treatment///////////////////////////
function totalratespottrt(edata,check,retesu)
{
	//alert(check);
	document.getElementById('trtr1').value=edata;
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/registrationedit.php";
	url=url+"?trtrate="+edata+"&chklen="+check+"&rattot="+retesu;
	xmlHttp.onreadystatechange=totalrateloadsp;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
}
function totalrateloadsp()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			newDataArr=newDataArr=xmlHttp.responseText.split('|~%|~');
			//alert(newDataArr);
			var newda=newDataArr[0];
			var flags=document.getElementById('txthidtrpro').value;
			alert(flags);
			if(flags)
			{
				var selch=document.getElementById('select').checked;
			if(selch==true)
			{
				var ckbx=document.getElementById('check'+newDataArr[1]).checked;
				if(ckbx==false)
				{
					var prevrate=document.getElementById('trtr2').value;
					if(prevrate=="")
					{
						
						document.getElementById('trtr2').value=newda;
						document.getElementById('total').innerHTML=tot;
						document.getElementById('txtpay').value=tot;
					}
					else
					{
						var spoth=document.getElementById('nopro').value;
						var sumr=parseInt(newda);
						var spot=parseInt(spoth);
						
						prevrate=parseInt(prevrate);
						var tot=prevrate-sumr;
						if(prevrate<spot)
						{
							var tot=prevrate+sumr;
						}
						
						document.getElementById('trtr2').value=tot;
						document.getElementById('total').innerHTML=tot;
						document.getElementById('txtpay').value=tot;
					}
				}
				else
				{
						var prevrate=document.getElementById('trtr2').value;
						var spoth=document.getElementById('nopro').value;
					
					if(prevrate=="")
					{
							
							document.getElementById('trtr2').value=newda;
							document.getElementById('total').innerHTML=newda;
							document.getElementById('txtpay').value=newda;
					}
					else
					{
					
						var sumr=parseInt(newda);
						
						prevrate=parseInt(prevrate);
						var spot=parseInt(spoth);
						
						var tot=prevrate-sumr;
						if(prevrate<sumr)
						{
							var tot=prevrate+sumr;
						}
						
						
						document.getElementById('trtr2').value=tot;
						document.getElementById('total').innerHTML=tot;
						document.getElementById('txtpay').value=tot;
						
					}
				}
			}
			else
			{
				var ckbx=document.getElementById('check'+newDataArr[1]).checked;
				//alert(ckbx);
				if(ckbx==true)
				{
					var prevrate=document.getElementById('trtr2').value;
					var spoth=document.getElementById('nopro').value;
					var newda=newDataArr[0];
					
					if(prevrate=="")
					{
						var sumr=parseInt(newda);
						
						prevrate=parseInt(prevrate);
						spothh=parseInt(spoth);
						
						//alert(prevrate);
						//alert(sumr);
						//alert(spothh);
						
							var vld=sumr-spothh;
							
							var num=Math.abs(vld)
							//alert (num);
							
							document.getElementById('trtr2').value=vld;
							document.getElementById('total').innerHTML=num;
							document.getElementById('txtpay').value=num;
					}
					else
					{
					
						var sumr=parseInt(newda);
						
						prevrate=parseInt(prevrate);
						spothh=parseInt(spoth);
						//alert(prevrate);
						//alert(sumr);
						//alert(spothh);
						var tot=prevrate+sumr;
						var num1=Math.abs(tot)
							//alert (num1);
						document.getElementById('trtr2').value=tot;
						document.getElementById('total').innerHTML=num1;
						document.getElementById('txtpay').value=num1;
						
					}
				}
				else
				{
						var prevrate=document.getElementById('trtr2').value;
						var spoth=document.getElementById('nopro').value;
					
					if(prevrate=="")
					{
							
							document.getElementById('trtr2').value=newda;
							document.getElementById('total').innerHTML=tot;
							document.getElementById('txtpay').value=tot;
					}
					else
					{
						
						var sumr=parseInt(newda);
						
						prevrate=parseInt(prevrate);
						var subs=prevrate+sumr;
						if(prevrate<sumr)
						{
							var subs=prevrate-sumr;
						}
						
						document.getElementById('trtr2').value=subs;
						document.getElementById('total').innerHTML=subs;
						document.getElementById('txtpay').value=subs;
						
					}
				}
			}
		
				
			}
			else//flagss
			{
				var selch=document.getElementById('select').checked;
				if(selch==true)
				{
					var ckbx=document.getElementById('check'+newDataArr[1]).checked;
					if(ckbx==false)
					{
						var prevrate=document.getElementById('trtr2').value;
						if(prevrate=="")
						{
							
							document.getElementById('trtr2').value=newda;
							document.getElementById('total').innerHTML=tot;
							document.getElementById('txtpay').value=tot;
						}
						else
						{
							var sumr=parseInt(newda);
							
							prevrate=parseInt(prevrate);
							
							var tot=prevrate-sumr;
							document.getElementById('trtr2').value=tot;
							document.getElementById('total').innerHTML=tot;
							document.getElementById('txtpay').value=tot;
						}
					}
					else
					{
							var prevrate=document.getElementById('trtr2').value;
						
						
						if(prevrate=="")
						{
								
								document.getElementById('trtr2').value=newda;
								document.getElementById('total').innerHTML=newda;
								document.getElementById('txtpay').value=newda;
						}
						else
						{
						
							var sumr=parseInt(newda);
							
							prevrate=parseInt(prevrate);
							
							var tot=prevrate+sumr;
							document.getElementById('trtr2').value=tot;
							document.getElementById('total').innerHTML=tot;
							document.getElementById('txtpay').value=tot;
							
						}
					}
				}
				else
				{
					var ckbx=document.getElementById('check'+newDataArr[1]).checked;
					//alert(ckbx);
					if(ckbx==true)
					{
						var prevrate=document.getElementById('trtr2').value;
						
						
						if(prevrate=="")
						{
								
								document.getElementById('trtr2').value=newda;
								document.getElementById('total').innerHTML=newda;
								document.getElementById('txtpay').value=newda;
						}
						else
						{
						
							var sumr=parseInt(newda);
							
							prevrate=parseInt(prevrate);
							
							var tot=prevrate+sumr;
							document.getElementById('trtr2').value=tot;
							document.getElementById('total').innerHTML=tot;
							document.getElementById('txtpay').value=tot;
							
						}
					}
					else
					{
							var prevrate=document.getElementById('trtr2').value;
							
						
						if(prevrate=="")
						{
								
								document.getElementById('trtr2').value=newda;
								document.getElementById('total').innerHTML=tot;
								document.getElementById('txtpay').value=tot;
						}
						else
						{
						
							var sumr=parseInt(newda);
							
							prevrate=parseInt(prevrate);
							
							var subs=prevrate-sumr;
							document.getElementById('trtr2').value=subs;
							document.getElementById('total').innerHTML=subs;
							document.getElementById('txtpay').value=subs;
							
						}
					}
				}
			}
		}
	}
}

//////////////load select type time/////////////////////////////

</script>
