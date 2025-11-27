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




function invoice_chk(element,invoiceno)
{
		//alert(element);
		if(invoiceno)
		value=invoiceno;
		else
		value=element.value.trim();
		if(value)
		{

				//alert(value);
				str="Load_Invoice_ALL";
				var url="mcpms_godown_ajaxphpgrid.php";
				url=url+"?funct="+value+"&dat="+str;
				xmlHttp=GetXmlHttpObject();
				if (xmlHttp==null)
				{
					alert ("Your browser does not support AJAX!");
					return;
				}
				//alert(url);
				xmlHttp.onreadystatechange=invoice_chk_rtrn;
				xmlHttp.open("GET",url,true);
				xmlHttp.send(null);
		}
		else
		{
			alert("Please Enter a Invoice No");
			element.value="";
			element.focus();
		}
}
function loadprdctqty(PrdctInd,order_index)
{
	$.ajax({
			url:'load_qty_detailsjson.php?order_index='+order_index,
			// url=url+"?funct="+prdctindex+"&index="+order_index,
			dataType: 'json',
			type: 'POST',
			data: {changes: PrdctInd}, // data[3]contains changed cells' data
			success: function (res) {
			var newDataArr=res.split('|@|');
			if(newDataArr)
			{
			chk_case=newDataArr[0];
			var array_len=newDataArr.length;
			//alert(array_len);

			document.getElementById("order_qty_box").innerHTML=newDataArr[1];



			}

			}
			});
}


/////////////////////////
function loadprodtgrid(id,app_stat)
{
 //var JSONObject= {"invoice_index":$('#txt_invoice_no').val()};
//alert("hi");
				//var jsonData = JSONObject['invoice_index'];
				//colWidths: ["","","","","","","","","","","","","","","","","","1","1"];
                  ajax('json/load1.php', 'POST', 'invoice_index='+id, function(res) {

				  var data = JSON.parse(res.response);
					// hot.loadData(data.data);
                    //exampleConsole.innerText = 'Data loyrytyaded'data.cars.length;
                    for (var i = 0; i<data.cars.length; i++) {

					//var pindex=data.cars[i][0];
						//var j=1;
						//var pindex=res.cars[i][0];

						var prdctdescArray=data.cars[i][1];
						var datas=prdctdescArray.split('|**|');
						var prdctdesc=datas[0];
						var prdctindexOrdInde=datas[1];
						var prdOrdAray=prdctindexOrdInde.split('/');
						var PrdctInd=prdOrdAray[0];
						var ord_id=prdOrdAray[1];
						//alert(ord_id);
						var productDesInd=PrdctInd+"*"+prdctdesc+"*"+ord_id;
						var hsn=data.cars[i][24];
						var prdcttyp=data.cars[i][2];
						var mfgr=data.cars[i][3];
						var batch=data.cars[i][4];
						var expry=data.cars[i][5];

						var pack=data.cars[i][6];
						var Qnty=data.cars[i][7];
						var free=data.cars[i][8];
						var rplc=data.cars[i][9];
						//alert(res.cars[i][19]);
						var tot=data.cars[i][19];
						var mrp=data.cars[i][10];
						var supate=data.cars[i][11];
						var ex=data.cars[i][12]; 
						var st=data.cars[i][13];
						var taxamnt=data.cars[i][15];
						var disc=data.cars[i][14];
						var crte1=data.cars[i][16];
						//alert(crte1);
						var sr=data.cars[i][17];
						var cgst=data.cars[i][20];
						var sgst=data.cars[i][21];
						var igst=data.cars[i][22];
						var ugst=data.cars[i][23];
						
						//var taxamnt=100;
						hot.setDataAtCell(i, 0, productDesInd);
						hot.setDataAtCell(i, 1, hsn);
						hot.setDataAtCell(i, 2, prdcttyp);
						hot.setDataAtCell(i, 3, mfgr);
						//if(batch)
						//{
							//alert(batch);
							//loadprdctqty(PrdctInd,ord_id);

						//}

						hot.setDataAtCell(i, 4, batch);

						hot.setDataAtCell(i, 5, expry);
						//alert("fgfgf"+expry);
						hot.setDataAtCell(i, 6, pack);
						hot.setDataAtCell(i, 7, Qnty);
						hot.setDataAtCell(i, 8, free);
						hot.setDataAtCell(i, 9, rplc);
						hot.setDataAtCell(i, 11, mrp);
						hot.setDataAtCell(i, 12, supate);
						//hot.setDataAtCell(i, 12, ex);
						//hot.setDataAtCell(i, 13, st);
						//hot.setDataAtCell(i, 14, taxamnt)
						hot.setDataAtCell(i, 13, disc);
						//hot.alter('remove_col', 16);
						hot.setDataAtCell(i, 14, cgst);
						hot.setDataAtCell(i, 15, sgst);
						hot.setDataAtCell(i, 16, igst);
						hot.setDataAtCell(i, 17, ugst);
//alert()
						//else
						//alert(hot.getColHeader(16))
						if(app_stat==3)
						{
						hot.setDataAtCell(i, 19, crte1);
						hot.setDataAtCell(i, 20, sr);
						}
						else
						{
						hot.setDataAtCell(i, 20, crte1);
						hot.setDataAtCell(i, 21, sr);
						}
						
						
						
						/*var cratecol=hot.getColHeader(16);

						if(cratecol=='CRate')
						{
						}*/
					}
                  });
									if(app_stat==3)
									{
										//hot.setDataAtCell(i, 16, crte1);
										//alert("aprove");
										hot.updateSettings({
columns: [{title:'Product'},{title:'HSN.Code',data: 'hsn',type: 'text'},{title:'Type',data: 'product',type: 'text'}, {title:'Mfgr',data: 'type'},{title:'Batch',data: 'mfr',type: 'text'},
		  {title:'Expiry',type: 'date', dateFormat: 'MM-YY'},{title:'Pack',data: 'packcol',type: 'numeric',  format: '0'},{title:'Quantity',data: 'qtycol',type: 'numeric',  format: '0'},
		  {title:'Scheme.Qty',data: 'frcol',type: 'numeric',  format: '0'},{title:'Replace',data: 'repcol',type: 'numeric',  format: '0'},{title:'Total',data: 'totcol',type:{ renderer: calculatedColumnRender },  format: '0'},
		  {title:'MRP',data: 'mrpcol',type: 'numeric',  format: '0.00'},{title:'Supplier Rate',data: 'srcol',type: 'numeric',  format: '0.00'},{title:'Discount',data: 'discol',type: 'numeric',  format: '0.00'},
		 {title:'CGST',data: 'stcol1',type: 'numeric',  format: '0.00'},{title:'SGST',data: 'stcol2',type: 'numeric',  format: '0.00'},{title:'IGST',data: 'stcol3',type: 'numeric',  format: '0.00'},
		 {title:'UGST',data: 'stcol4',type: 'numeric',  format: '0.00'},{title:'Tax Amount',data: 'tmcol',type:{ renderer: calculatedColumntaxRender }, 
		  format: '0.0'},{title:'CRate',data: 'edratecol',type:'numeric',  format: '0.0000'},{title:'Selling Rate',data: 'selRatelcol',type: 'numeric',  format: '0.00'},
		  {title:'Counter S Rate',data: 'CountselRatelcol',type:{ renderer: calculatedColumnSrTax },  format: '0.00'},{title:'Amount',data: 'amountcol',type:{ renderer: calculatedColumnamountnew},  format: '0.00'}]


/*columns: [
    { type: 'text',title:'Product'},
    { type: 'numeric',title:'mfr'},
    { type: 'text'}
  ]*/
										});
									}
									
									else
									{
										//alert("Not aprove");
														   
										hot.updateSettings({
columns: [{type: 'autocomplete',

		 		source: function (query, process) {
				//alert(process)

				 $.ajax({

		  url: 'supauto.php?order_index=' + $('#order_index').val(),
		// url: 'json/autocomplete.json',
		   minLength: 1,
            dataType: 'json',
            data: {
              query: query,
            },

            success: function (response) {
			//alert(response.data);
			var pdctArray=new Array();
			var pdctidArray=new Array();
			var selection = hot.getSelected();

			  var rws=selection[0];
			  for (var i = 0; i<response.data.length; i++) {

			 pdctArray[i]=response.data[i];

			 process(pdctArray);

			 }


            }

			///////////


          });//ajax end


		  ////////////
		 }
       // ,strict: true
		//
		/* ,title:'Product'},{title:'Type',data: 'product',type: 'text'}, {title:'Mfgr',data: 'type'},{title:'Batch',data: 'mfr',type: 'text'},{title:'Expiry',type: 'date', dateFormat: 'MM-YY'},
		 {title:'Pack',data: 'packcol',type: 'numeric',  format: '0'},{title:'Quantity',data: 'qtycol',type: 'numeric',  format: '0'},{title:'Free',data: 'frcol',type: 'numeric',  format: '0'},
		 {title:'Replace',data: 'repcol',type: 'numeric',  format: '0'},{title:'Total',data: 'totcol',type:{ renderer: calculatedColumnRender },  format: '0'},
		 {title:'MRP',data: 'mrpcol',type: 'numeric',  format: '0.00'},{title:'Supplier Rate',data: 'srcol',type: 'numeric',  format: '0.00'},{title:'Ex',data: 'excol',type: 'numeric',  format: '0.00'},
		 {title:'Service Tax',data: 'stcol',type: 'numeric',  format: '0.00'},{title:'Discount',data: 'discol',type: 'numeric',  format: '0.00'},{title:'Tax Amount',data: 'tmcol',type:{ renderer: calculatedColumntaxRender },
		 format: '0.0'},{title:'CRate',data: 'ratecol',type:{ renderer: calculatedColumncrate },format: '0.0000'},{title:'Ed-CRate',data: 'edratecol',type:'numeric',  format: '0.0000'},
		 {title:'Selling Rate',data: 'selRatelcol',type: 'numeric',  format: '0.00'},{title:'Amount',data: 'amountcol',type:{ renderer: calculatedColumnamount },  format: '0.00'}] 
								
								});*/
										,title:'Product'},{title:'HSN.Code',data: 'hsn',type: 'text'},{title:'Type',data: 'product',type: 'text'},{title:'Mfgr',data: 'type'},{title:'Batch',data: 'mfr',type: 'text'},{title:'Expiry',type: 'date', dateFormat: 'MM-YY'},
			{title:'Pack',data: 'packcol',type: 'numeric',  format: '0'},{title:'Quantity',data: 'qtycol',type: 'numeric',  format: '0'},{title:'Scheme.Qty',data: 'frcol',type: 'numeric',  format: '0'},{title:'Replace',data: 'repcol',type: 'numeric',  format: '0'},
			{title:'Total',data: 'totcol',type:{ renderer: calculatedColumnRender },  format: '0'},{title:'MRP',data: 'mrpcol',type: 'numeric',  format: '0.00'},{title:'Supplier Rate',data: 'srcol',type: 'numeric',  format: '0.00'},{title:'Discount',data: 'discol',type: 'numeric',  format: '0.00'},
			{title:'CGST',data: 'stcol1',type: 'numeric',  format: '0.00'},{title:'SGST',data: 'stcol2',type: 'numeric',  format: '0.00'},{title:'IGST',data: 'stcol3',type: 'numeric',  format: '0.00'},{title:'UGST',data: 'stcol4',type: 'numeric',  format: '0.00'},{title:'Tax Amount',data: 'tmcol',type:{ renderer: calculatedColumntaxRender },  format: '0.0'},
			{title:'CRate',data: 'ratecol',type:{ renderer: calculatedColumncrate },format: '0.0000'},{title:'Ed-CRate',data: 'edratecol',type:'numeric',  format: '0.0000'},
			{title:'Selling Rate',data: 'selRatelcol',type: 'numeric',  format: '0.00'},
			{title:'Counter S Rate',data: 'CountselRatelcol',type:{ renderer: calculatedColumnSrTax },  format: '0.00'},{title:'Amount',data: 'amountcol',type:{ renderer: calculatedColumnamount },  format: '0.00'}]
			});
		
									}
}
function invoice_chk_rtrn()
{
		if (xmlHttp.readyState==4)
		{

			newDataArr=xmlHttp.responseText;
			newDataArr= JSON.parse(newDataArr);
			//alert (newDataArr);
			if(newDataArr)
			{
					chk_case=newDataArr[0][0];

					array_len=newDataArr.length;
					//alert(array_len);
					//alert(array_len);
					switch(chk_case)
					{
						case "Load_Invoice_ALL" :
						{


							//document.getElementById("prev_det_box").innerHTML="";

						 	document.getElementById("order_det_box").innerHTML="";

							//document.getElementById("order_qty_box").innerHTML="";
							//alert("In");
								/*for(m=2;m<=46;m++)
								{
										document.getElementById('added'+m).style.display='none';
								}*/
								chk_stat=newDataArr[0][1];


								if(chk_stat==1)
								{document.getElementById('order_sel_box').innerHTML="";
										//document.getElementById("frm").reset();
										var m="";
										//alert("status=="+newDataArr[1][9]);
										document.getElementById('txt_invoice_index').value=newDataArr[1][0];

										document.getElementById('txt_invoice_no').value=newDataArr[1][1];
										document.getElementById('txt_inv_date').value=newDataArr[1][2];
										document.getElementById('txt_lr').value=newDataArr[1][3];
										document.getElementById('txt_despatch').value=newDataArr[1][4];
										document.getElementById('txt_grand_tot_amt').value=newDataArr[1][5];


										document.getElementById('supplier').value=newDataArr[1][7];
										document.getElementById('txt_rcvd_date').value=newDataArr[1][8];
										document.getElementById('txt_adj_amt').value=newDataArr[1][9];
										var payamnt=parseFloat(newDataArr[1][5])-parseFloat(newDataArr[1][9]);
										document.getElementById('txt_pay').value=payamnt.toFixed(2);
										document.getElementById('txt_remarks').value=newDataArr[1][10];
										document.getElementById('cmb_tax').value=newDataArr[1][11];
										document.getElementById('txt_app_stat').value=newDataArr[1][12];
										app_stat=newDataArr[1][12];

										document.getElementById('stck_chckr').value=newDataArr[1][13];
										document.getElementById('txt_gst_no').value=newDataArr[1][14];
										document.getElementById('txt_invoice_no').focus();
										//alert("status=="+chk_stat);
																				//alert(newDataArr[2]);
										var mfg=document.getElementById('supplier');
										//loadOrder_product(mfg,'Load_Supplier');
										// loadprodtgrid(newDataArr[1][1]);
										order_array=new Array();
										for(k=1,j=2;k<=array_len-2;k++,j++)
										{
											/*if(k>=2)
											{
											document.getElementById('added'+k).style.display='';
											m+="~"+k;
											document.getElementById('product_num').value=m;
											}*/
											prod_code=newDataArr[j][0];
											//alert(prod_code)
											order_index=newDataArr[j][16];
											$('#order_index').val(order_index);


											//document.getElementById('order_index').value=order_index;
											
											orderno=newDataArr[j][17];
											//alert(orderno);
											order_array.push(order_index+"*"+orderno);  //alert(order_array);
											var mfg=document.getElementById('supplier');
											/*alert(mfg)
											var mfgnew=mfg +'~' + orderno;
											alert(mfg);
											loadOrder_product(mfg,'Load_Supplier'); //////////////////commented by mm

											document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no"+k+"\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" name=\"chk_order_no"+k+"\" checked=\"true\" value="+order_index+">"+orderno+"<br/>";///coomented by mm to avoid loop

											for(h=1;h<=order_count;h++)
											{
													alert(document.getElementById('chk_order_no'+h).value);
													if(document.getElementById('chk_order_no'+h).value=newDataArr[j][16])
													document.getElementById('chk_order_no'+h).selected=true;
													else
													document.getElementById('chk_order_no'+h).selected=false;
											}
											 */
											prod_order=prod_code+','+order_index;
											//document.getElementById('txt_prod_code'+k).value=prod_order;
											var pdt_name=newDataArr[j][1];
											var datas=pdt_name.split('-');
											valid=datas[0];
											str=datas[1];
											name=str.split('/');
											pdtname=datas[0];
											ord_id=datas[1];
											newdata=ord_id.split('/');
											neworderid=newdata[1];
											//alert(neworderid);
										}
										document.getElementById('hiddenstatus').value=app_stat;
										 loadprodtgrid(newDataArr[1][1],app_stat);

										var names =order_array;
										var uniqueNames = [];
										$.each(names, function(i, el){
											if($.inArray(el, uniqueNames) === -1) uniqueNames.push(el);
										});

										//var bt=hot.setDataAtCell(0, 3, 9);
										//alert("test hot =="+bt);
										



										for(var p=0;p<uniqueNames.length;p++)
										{
											var sp_order=uniqueNames[p].split("*");
											//alert(sp_order[0]);
										neworderid=sp_order[0]; 
										document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no\"  onClick=\"loadOrder_details(this,'Load_Ord_Det',"+neworderid+")\" name=\"chk_order_no\" checked=\"true\" value="+sp_order[0]+">"+sp_order[1]+"<br/>";
										}
										//if(order_index) document.getElementById('order_index').value=order_index;
										//document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" onClick=\"loadOrder_details(this,'Load_Ord_Det',neworderid)\" name=\"chk_order_no\" checked=\"true\" value="+order_index+">"+orderno+"<br/>";
										//alert(order_array);
										//loadOrder_product(mfg,'Load_Supplier',order_array);
										//Handsontable.Dom.addEvent(load, 'click', function());


										if(newDataArr[1][0])
										{
											document.getElementById("save").disabled=true;
											//document.getElementById("save").style.backgroundColor="#EAEAEA";
											 document.getElementById("update").disabled=false;
											  document.getElementById("approve").disabled=false;
											// document.getElementById("update").style.backgroundColor="#dfbf9f";
											 // document.getElementById("load").disabled=false;
											// document.getElementById("load").style.backgroundColor="#dfbf9f";
											if(app_stat==3)
											{
												/*if(hot.getColHeader(16)=='CRate')
												{
													//hot.getColHeader(16)="cccccc";
													//ColHeader[{title:"test"}];
												  //  hot.setColHeader(16)=;


												}/**/
												//alert(ColHeader[16]);

												//alert(hot.getElementsByTagName('TH')[16]);
											document.getElementById("save").disabled=true;
											//document.getElementById("save").style.backgroundColor="#EAEAEA";
											 document.getElementById("update").disabled=true;
											  document.getElementById("approve").disabled=true;
											// document.getElementById("update").style.backgroundColor="#dfbf9f";
											//  document.getElementById("load").disabled=false;
											}
										}
										else
										{
										    document.getElementById("save").disabled=false;
											//document.getElementById("save").style.backgroundColor="#dfbf9f";
											document.getElementById("update").disabled=true;
											document.getElementById("approve").disabled=true;
											//document.getElementById("update").style.backgroundColor="#EAEAEA";
											//document.getElementById("load").disabled=true;
											//document.getElementById("load").style.backgroundColor="#EAEAEA";


										}
										//document.getElementById('order_qty_box').style.display='none';
										//document.getElementById('prev_det_box').style.display='none';
										//document.getElementById('butn_save').value='Update';

										//document.getElementById('btn_approve').style.display='';
										/*if(document.getElementById("updateval").value==0)
										{
											document.getElementById("butn_save").disabled=true;
											document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
										}
										else
										{
											document.getElementById("butn_save").disabled=false;
											document.getElementById("butn_save").style.backgroundColor="#dfbf9f";
										}
										if(document.getElementById("hidaprvval").value==0)
										{
											document.getElementById("btn_approve").disabled=true;
											document.getElementById("btn_approve").style.backgroundColor="#EAEAEA";
										}
										else
										{
											document.getElementById("btn_approve").disabled=false;
											document.getElementById("btn_approve").style.backgroundColor="#dfbf9f";
										}
										if(app_stat==3)
										{
												document.getElementById('butn_save').disabled=true;
												document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
												document.getElementById('btn_approve').disabled=true;
												document.getElementById("btn_approve").style.backgroundColor="#EAEAEA";
										}
										if(app_stat==2)
										{
											if(document.getElementById("updateval").value==0)
											{
												document.getElementById("butn_save").disabled=true;
												document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
											}
											else
											{
												document.getElementById('butn_save').disabled=false;
												document.getElementById("butn_save").style.backgroundColor="#dfbf9f";
											}
											if(document.getElementById("hidaprvval").value==0)
											{
											document.getElementById("btn_approve").disabled=true;
											document.getElementById("btn_approve").style.backgroundColor="#EAEAEA";
											}
											else
											{
											document.getElementById('btn_approve').disabled=false;
											document.getElementById("btn_approve").style.backgroundColor="#dfbf9f";
											}
										}*/

								}
								else
								{

									  /* document.getElementById('txt_invoice_index').value=newDataArr[1][0];
										alert("yes");
										document.getElementById('txt_invoice_no').value=newDataArr[1][1];
										document.getElementById('txt_inv_date').value=newDataArr[1][2];
										document.getElementById('txt_lr').value=newDataArr[1][3];
										document.getElementById('txt_despatch').value=newDataArr[1][4];
										document.getElementById('txt_grand_tot_amt').value=newDataArr[1][5];


										document.getElementById('supplier').value=newDataArr[1][7];
										document.getElementById('txt_rcvd_date').value=newDataArr[1][8];
										document.getElementById('txt_adj_amt').value=newDataArr[1][9];
										var payamnt=parseFloat(newDataArr[1][5])-parseFloat(newDataArr[1][9]);
										document.getElementById('txt_pay').value=payamnt.toFixed(2);
										document.getElementById('txt_remarks').value=newDataArr[1][10];
										document.getElementById('cmb_tax').value=newDataArr[1][11];
										document.getElementById('txt_app_stat').value=newDataArr[1][12];
										app_stat=newDataArr[1][12];

										document.getElementById('stck_chckr').value=newDataArr[1][13];

										document.getElementById('txt_invoice_no').focus();
										//alert("status=="+chk_stat);
																				//alert(newDataArr[2]);
										var mfg=document.getElementById('supplier');

										//loadOrder_product(mfg,'Load_Supplier');
										// loadprodtgrid(newDataArr[1][1]);
										order_array=new Array();
										for(k=1,j=2;k<=array_len-2;k++,j++)
										{
											/*if(k>=2)
											{
											document.getElementById('added'+k).style.display='';
											m+="~"+k;
											document.getElementById('product_num').value=m;
											}*/
											/*prod_code=newDataArr[j][0];
											//alert(prod_code)
											order_index=newDataArr[j][16];
											orderno=newDataArr[j][17];
											alert(orderno);
											order_array.push(order_index);
											var mfg=document.getElementById('supplier');
											/*alert(mfg)
											var mfgnew=mfg +'~' + orderno;
											alert(mfg);
											loadOrder_product(mfg,'Load_Supplier'); //////////////////commented by mm

											document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no"+k+"\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" name=\"chk_order_no"+k+"\" checked=\"true\" value="+order_index+">"+orderno+"<br/>";///coomented by mm to avoid loop

											for(h=1;h<=order_count;h++)
											{
													alert(document.getElementById('chk_order_no'+h).value);
													if(document.getElementById('chk_order_no'+h).value=newDataArr[j][16])
													document.getElementById('chk_order_no'+h).selected=true;
													else
													document.getElementById('chk_order_no'+h).selected=false;
											}
											 */
											/*prod_order=prod_code+','+order_index;
											//document.getElementById('txt_prod_code'+k).value=prod_order;
											var pdt_name=newDataArr[j][1];
											var datas=pdt_name.split('-');
											valid=datas[0];
											str=datas[1];
											name=str.split('/');
											pdtname=datas[0];
											ord_id=datas[1];
											newdata=ord_id.split('/');
											neworderid=newdata[1];

										}

										 loadprodtgrid(newDataArr[1][1]);



										//var bt=hot.setDataAtCell(0, 3, 9);
										//alert("test hot =="+bt);

										if(order_index) document.getElementById('order_index').value=order_index;
										document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" onClick=\"loadOrder_details(this,'Load_Ord_Det',neworderid)\" name=\"chk_order_no\" checked=\"true\" value="+order_index+">"+orderno+"<br/>";
										//alert(order_array);
										/*if(document.getElementById("updateval").value==0)
											{
												document.getElementById("butn_save").disabled=true;
												document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
											}
											else
											{
												document.getElementById('butn_save').disabled=false;
												document.getElementById("butn_save").style.backgroundColor="#dfbf9f";
											}
											if(document.getElementById("hidaprvval").value==0)
											{
											document.getElementById("btn_approve").disabled=true;
											document.getElementById("btn_approve").style.backgroundColor="#EAEAEA";
											}
											else
											{
											document.getElementById('btn_approve').disabled=false;
											document.getElementById("btn_approve").style.backgroundColor="#dfbf9f";
											}*/
										/*document.getElementById('supplier').focus();*/

								}

						}
						break;
						default : break ;
					}
			}
		}
}
function load_invoice_d(id,value)
{
	//alert(id);
	//alert(value);
//	if(!document.getElementById('').value)
	var value=document.getElementById('txt_prod_code'+id).value;
	if(document.getElementById('product_sel'+id).value !=0 )
	{
		prod_num=document.getElementById('product_num').value;
		prod_array=new Array();
		prod_array=prod_num.split('~');
		prod_array[0]=1;
		prod_status=0;
		for(i=0;i<prod_array.length;i++)
		{
			if(value !=document.getElementById('txt_prod_code'+prod_array[i]).value)
			{
					prod_status=1;
			}
			else
			{
				prod_status=0;
				break;
			}
		}
		if(prod_status==1)
		{
					//var cmb_name=document.getElementById('product_sel'+id).options[ document.getElementById('product_sel'+id).selectedIndex ].text;
					var cmb_name=document.getElementById('product_sel'+id).value;
					document.getElementById('txt_product_name'+id).value=cmb_name;
					//document.getElementById('txt_prod_code'+id).value=value;

						prod_value=value.split(',');
						str="Load_Invoice_D";
						var product_index=prod_value[0];
						var order_index = prod_value[1];
					var url="mcpms_godown_ajaxphp.php";
					url=url+"?funct="+product_index+"&dat="+str+"&invoice_d_id="+id;
					xmlHttp=GetXmlHttpObject();
					if (xmlHttp==null)
					{
						alert ("Your browser does not support AJAX!");
						return;
					}
					xmlHttp.onreadystatechange=invoice_detail_process;
					xmlHttp.open("GET",url,true);
					xmlHttp.send(null);
		}
		else
		{

					/*alert("This Product already selected");
					document.getElementById('product_sel'+id).value=0;
					document.getElementById('txt_type'+id).value='';
					document.getElementById('txt_mfg'+id).value='';
					document.getElementById('txt_pack'+id).value='';
					return false;*/
					//var cmb_name=document.getElementById('product_sel'+id).options[ document.getElementById('product_sel'+id).selectedIndex ].text;
					var cmb_name=document.getElementById('product_sel'+id).value;
					document.getElementById('txt_product_name'+id).value=cmb_name;
					//document.getElementById('txt_prod_code'+id).value=value;

						prod_value=value.split(',');
						str="Load_Invoice_D";
						var product_index=prod_value[0];
						var order_index = prod_value[1];
						var url="mcpms_godown_ajaxphp.php";
					url=url+"?funct="+product_index+"&dat="+str+"&invoice_d_id="+id;
					xmlHttp=GetXmlHttpObject();
					if (xmlHttp==null)
					{
						alert ("Your browser does not support AJAX!");
						return;
					}
					xmlHttp.onreadystatechange=invoice_detail_process;
					xmlHttp.open("GET",url,true);
					xmlHttp.send(null);
		}
	}
}
function invoice_detail_process()
{
		if (xmlHttp.readyState==4)
		{
			//alert('hai);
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
						case "Load_Invoice_D" :
						{
								var field_id=newDataArr[1];
								document.getElementById("txt_type"+field_id).value=newDataArr[2][0];
								document.getElementById("txt_mfg"+field_id).value=newDataArr[2][1];
								//document.getElementById("txt_pack"+field_id).value=newDataArr[2][2];
								//alert(newDataArr[2]);
						}
						break;
						default : break ;
					}
			}
		}
}
///////////////////////////////////////////////////////////////for showing the product details when click on order number
function loadOrder_details(element,id,order)
{
	//alert("inn"+order);
	/*if(element.checked==true)
	{

	alert("hii"+ind);
	}*/
	//spltval=element.split('-');
	//order_index=spltval[0];
	//order_id=spltval[1];
	switch(id)
	{
		case "Load_Ord_Det" :
		{
				//category=document.getElementById('cmb_category').value;
				//data = document.getElementById('search_string').value.trim();
				if(element.checked==true)
				{
				document.getElementById('order_index').value =order;
				var val=order;
				//var val=order_index;
				var data=id;
				document.getElementById('order_no').value=val;
				
				}
				if(element.checked==false)
				{
					 document.getElementById("order_det_box").innerHTML="";
					 return false;
				}

				break;
		}

		default : break;

	}
	var url="loadOrder_details.php";
	url=url+"?funct="+val+"&dat="+data;
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	}
	xmlHttp.onreadystatechange=loadOrder_details_dat;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
}
/////////////////////////
/*function loadprodtgrid(id)
{
	alert(id)
	var val=id;
	document.getElementById('example2').style.display='block';
	document.getElementById('example1').style.display='none';
	var hot = new Handsontable(document.getElementById('example2'));


           //   hot.colHeaders: ['Product', 'Type', 'Mfgr','Batch','Expiry','Pack','Quantity','Free','Replace','Total','MRP','Supplier Rate','Ex','Service Tax','Tax Amount','Discount','CRate','Selling Rate','Amount'];


	//var example1 = document.getElementById('example1');
	//var handsontable = require('handsontable');
	//document.getElementById('example1').handsontable(options);
	//var ht = document.getElementById('example1').handsontable('getInstance');
	//var hot = document.getElementById('example1').handsontable('getInstance');

	//var sel = ht.getSelected();
		//alert("test"+sel);
	//vvar hot = $container.data('handsontable');
	//var container = document.getElementById('example1');
    //    var hot;
	//var handsontable = $container.data('handsontable');
	//var url="mcpms_godown_ajaxphp.php";
	 $.ajax({



                url: '../php/load.php?invoice_index=' + id,
                dataType: 'json',
                type: 'GET',
                success: function (res) {

					//alert(res.cars);
					//var data = [], row;
					//alert(res.cars.length)
					for (var i = 0; i<res.cars.length; i++) {
						//var j=1;
						var pindex=res.cars[i][0];

						var prdctdesc=res.cars[i][1];
						var prdcttyp=res.cars[i][2];
						var mfgr=res.cars[i][3];
						var batch=res.cars[i][4];
						var expry=res.cars[i][5];
						var pack=res.cars[i][6];
						var Qnty=res.cars[i][7];
						var free=res.cars[i][8];
						var rplc=res.cars[i][9];
						//alert(res.cars[i][19]);
						var tot=res.cars[i][19];
						var mrp=res.cars[i][10];
						var supate=res.cars[i][11];
						var ex=res.cars[i][12];
						var st=res.cars[i][13];
						var taxamnt=res.cars[i][14];
						var disc=res.cars[i][15];
						var crte=res.cars[i][16];
						var sr=res.cars[i][17];
						// $('#example').handsontable(
													// $('#example1').handsontable('setDataAtCell', 0, 0, 'new value'
						//hot.alter('remove_row', 1);
						//var rowcount=hot.countRows();
						//alert(rowcount);
						//hot.colHeaders: ['Product', 'Type', 'Mfgr','Batch','Expiry','Pack','Quantity','Free','Replace','Total','MRP','Supplier Rate','Ex','Service Tax','Tax Amount','Discount','CRate','Selling Rate','Amount'];

						hot.setDataAtCell(0, 1, 'Product');
						hot.setDataAtCell(0, 2, 'Type');
						hot.setDataAtCell(0, 3, 'Mfgr');
						hot.setDataAtCell(0, 4, 'Batch');
						hot.setDataAtCell(0, 5, 'Expiry');
						hot.setDataAtCell(0, 6, 'Pack');
						hot.setDataAtCell(0, 7, 'Quantity');
						hot.setDataAtCell(0, 8, 'Free');
						hot.setDataAtCell(0, 9, 'Replace');
						hot.setDataAtCell(0, 10, 'Total');
						hot.setDataAtCell(0, 11, 'MRP');
						hot.setDataAtCell(0, 12, 'Supplier Rate');
						hot.setDataAtCell(0, 13, 'Ex');
						hot.setDataAtCell(0, 14, 'Service Tax');
						hot.setDataAtCell(0, 15, 'Tax Amount');
						hot.setDataAtCell(0, 16, 'Discount');
						hot.setDataAtCell(0, 17, 'CRate');
						hot.setDataAtCell(0, 18, 'Selling Rate');
						hot.setDataAtCell(0, 19, 'Amount');
						hot.setDataAtCell(i+1, 0, i+1);
						hot.setDataAtCell(i+1, 1, prdctdesc);
						hot.setDataAtCell(i+1, 2, prdcttyp);
						hot.setDataAtCell(i+1, 3, mfgr);
						hot.setDataAtCell(i+1, 4, batch);
						hot.setDataAtCell(i+1, 5, expry);
						hot.setDataAtCell(i+1, 6, pack);
						hot.setDataAtCell(i+1, 7, Qnty);
						hot.setDataAtCell(i+1, 8, free);
						hot.setDataAtCell(i+1, 9, rplc);
						//var tot=calculatedColumnRender();
						hot.setDataAtCell(i+1, 10, tot);
						hot.setDataAtCell(i+1, 11, mrp);
						hot.setDataAtCell(i+1, 12, supate);
						hot.setDataAtCell(i+1, 13, ex);

						hot.setDataAtCell(i+1, 14, st);
						//hot.setDataAtCell(i+1, 15, taxamnt);
						hot.setDataAtCell(i+1, 16, disc);

						hot.setDataAtCell(i+1, 17, crte);
						hot.setDataAtCell(i+1, 18, sr);
						hot.setDataAtCell(i+1, 19, taxamnt);

						//$('#example1').handsontable('setDataAtCell', 0, 0, 'new value');


						//$('#example1').handsontable("loadData", "ghghghgh");
						//rowarray = [];
						 //rowarray=res.cars[i];
						//var prod = JSON.parse(res.cars[i].id);
						//alert(prdctdesc);
						//
						//row[1] = res.cars[i].product_id;
						//row[2] = res.cars[i].batch_id;
						//row[3] = res.cars[i].expiry_date;*/
						// data[res.cars[i]] = row;
						 //var data="{ "data": [row]}";
						//alert(data)
					//var pindex=res[i][0];
					//alert(row[0])
					/*var typeval=res[i][1];
					var mfgr=res[i][2];
					var batch=res[i][3];
					var expry=res[i][4];
					var pack=res[i][5];
					var Qnty=res[i][6];
					var free=res[i][7];
					var rplc=res[i][8];
					var tot=res[i][9];
					var mrp=res[i][10];
					var surate=res[i][11];
					var ex=res[i][12];
					var st=res[i][13];
					var taxamnt=res[i][14];
					var disc=res[i][15];
					var crte=res[i][16];
					//hot.setDataAtCell(0, 1, typeval);*/
					//data[0] = row;

						//hot.loadData(res);
						//hot.loadData(res.cars);
						//hot.loadData(row[0]);
						//$j++;
					/*}
					// hot.loadData(data);
				//
           //  alert("res"+row);
                }
              });
													//hot.hide();
}*/
//////////////////////





function loadOrder_product(element,id,extra)
{
	//alert(element);
		if(extra)
		{
				//alert(extra);

		}
		if(id=="Load_Ord_Prod")
		{
				for(var z=1; z<=10;z++)
				{
				prod = document.getElementById('product_sel'+z);
				/*for(var j=prod.length; j>0;j--)
				{
						prod.remove(j);
				}*/
				}
				if(element.checked==false)
				{
					return false;
				}
		}
	 var  value=element.value;
	 //alert(value);
	 var url="mcpms_godown_ajaxphpgrid.php";
	url=url+"?funct="+value+"&dat="+id+"&extra_data="+extra;
	//alert(url);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	}
	xmlHttp.onreadystatechange=load_purchase_dat;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
	// alert(id);
	//gstnum();
}
function load_purchase_dat()
{
		if (xmlHttp.readyState==4)
		{
			//alert('hai);
			newDataArr=xmlHttp.responseText;
			newDataArr= JSON.parse(newDataArr);
			//alert ("NEWDATA....."+newDataArr);
			if(newDataArr)
			{
					chk_case=newDataArr[0];
					array_len=newDataArr.length;
					//alert(chk_case);
					switch(chk_case)
					{

						case "Load_Ord_Prod" :
						{
								var value=newDataArr[1][0];
								var datas=value.split(',');
								valid=datas[0];
								index=datas[1];
								document.getElementById("order_index").value=index;
								for(var z=1; z<=200;z++)
								{
								prod = document.getElementById('product_sel'+z);
								for(var i=1;i<array_len;i++)
								{

													var opt= document.createElement('option');
													opt.value =newDataArr[i][0];
													opt.innerHTML =newDataArr[i][1];
													prod.appendChild(opt);
										//document.getElementById('product_sel1').innerHTML+="<input type=\"checkbox\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod');\" name=\"chk_order_no"+newDataArr[i][0]+"\" value=\"chk_order_no\">"+newDataArr[i][1]+"<br/>";
									//document.getElementById('order_sel_box').innerHTML+="
									//hai";
								}
								}
								
						}
						break;
						//default : break ;
						case "Load_Supplier" :
						{
								//alert(newDataArr[2][1]);
								document.getElementById('order_sel_box').innerHTML="";
								for(var i=1;i<array_len-3;i++) //for(var i=1;i<array_len-2;i++)
								{
									var value=newDataArr[i][1];
									//alert("...."+newDataArr[i+1][1]);
									var order_id=newDataArr[i+1][1];
									document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no"+i+"\" onClick=\"loadOrder_details(this,'Load_Ord_Det',value)\" name=\"chk_order_no"+i+"\" value="+newDataArr[i][0]+">"+newDataArr[i][1]+"<br/>";
									document.getElementById('order_count').value=i;

								}

								//alert(value1);
								//if(value1!='undefined')
								//document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no"+i+"\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" name=\"chk_order_no"+i+"\" checked=\"true\" value="+value1+">"+value1+"<br/>";
								if(newDataArr[2]==1)
								{
									var proceed=confirm("Already a Purchase Invoice :"+newDataArr[3]+" Saved In This Supplier Do you want Proceed??");
									if(proceed==true)
									{
											return true;
									}
									else
									{
									  window.parent.location.href='purchase_invoice.php';
									}
								}
						}
						break;
						default : break ;
					}
			}
			//alert (newDataArr[2][1]);
		}
		//gstnum();
}
function loadOrder_details_dat()
{
	if (xmlHttp.readyState==4)
	{
		newDataArr=xmlHttp.responseText.split('|@|');

			/*if (xmlHttp.readyState==4)
		{
				newDataArr=xmlHttp.responseText;
				newDataArr= JSON.parse(newDataArr);*/
				//alert (newDataArr);
				if(newDataArr)
				{
						chk_case=newDataArr[0];
						var array_len=newDataArr.length;
						//alert(array_len);
						switch(chk_case)
						{

								case "Load_Ord_Det" :
								{
						
								  	 document.getElementById("order_det_box").innerHTML=newDataArr[1];

									/*for(var i=1;i<array_len;i++)
									{
									document.getElementById("order_det_box").style.display ='block';
									document.getElementById("Prdt_nm").value=newDataArr[i][2];
									document.getElementById("type").value=newDataArr[i][3];
									document.getElementById("comp").value=newDataArr[i][4];
									document.getElementById("orderdt").value=newDataArr[i][5];
									document.getElementById("quantity").value=newDataArr[i][6];
									}*/

									/*for(var i=1;i<=array_len;i++)
									{
										alert(newDataArr[i][2]);
									document.getElementById("order_det_box").style.display ="";
									document.getElementById("Prdt_nm").innerHTML=newDataArr[i][2];
									document.getElementById("type").innerHTML=newDataArr[i][3];
									document.getElementById("comp").innerHTML=newDataArr[i][4];
									document.getElementById("orderdt").innerHTML=newDataArr[i][5];
									document.getElementById("quantity").innerHTML=newDataArr[i][6];
									}*/

								}

								break;


								default : break ;
						}
				}
		}
}
function ajaxpagemcpms(fn)
{

	if(fn=='Search_text')
	{
		valid=document.getElementById("txtsearch").value;
		str=fn;
	}
	else
	{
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

	var url="mcpms_godown_ajaxphp.php";
	url=url+"?funct="+valid+"&dat="+str;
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
			case 'Edit_consignment_receipt':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				var len=newDataArr1.length;

				if(len)
				{
					document.getElementById("txt_consignment_index").value=newDataArr1[0];
					document.getElementById("txt_consignment_no").value=newDataArr1[1];
					document.getElementById("cmb_company").value=newDataArr1[2];
					document.getElementById("txt_carrier").value=newDataArr1[3];
					document.getElementById("txt_address").value=newDataArr1[4];
					document.getElementById("txt_city").value=newDataArr1[5];
					document.getElementById("cmb_state").value=newDataArr1[6];
					document.getElementById("txt_freight").value=newDataArr1[7];
					document.getElementById("txt_despatch_date").value=newDataArr1[8];
					document.getElementById("txt_receive_date").value=newDataArr1[9];
					document.getElementById("txt_billno").value=newDataArr1[10];
					document.getElementById("txt_value").value=newDataArr1[11];
					document.getElementById("txt_package").value=newDataArr1[12];
					if(newDataArr1[13]==1)
					document.getElementById("txt_pay").checked=true;
					else
					document.getElementById("txt_pay").checked=false;
					document.getElementById("txt_consignment_no").focus();
					document.getElementById("btn_save").value='Update';
					if(document.getElementById("updateval").value==0)
					{
						document.getElementById("btn_save").disabled=true;
						document.getElementById("btn_save").style.backgroundColor="#EAEAEA";
					}
					else
					{
						document.getElementById("btn_save").disabled=false;
					}
				}
				break;
			}



			default : break ;
		}

	}
}
////////////////////////////////////////////////////////////////for loading previous price details of product
function load_prev_dtls(id)
{
	if(document.getElementById('product_sel'+id).value)
	{
	var val=document.getElementById('txt_prod_code'+id).value;
	if(val)
	{
		var datas=val.split(',');
		valid=datas[0];
		index=datas[1];


	}
	var url="load_prev_details.php";
	url=url+"?funct="+valid+"&id="+id;
	//alert(url);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	}
	xmlHttp.onreadystatechange=load_prev_dtls_dat;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
	}
	else alert("Please select product");
}
function load_prev_dtls_dat()
{
	if (xmlHttp.readyState==4)
	{
		newDataArr=xmlHttp.responseText.split('|@|');

			/*if (xmlHttp.readyState==4)
		{
				newDataArr=xmlHttp.responseText;
				newDataArr= JSON.parse(newDataArr);*/
				//alert (newDataArr);
				if(newDataArr)
				{
						chk_case=newDataArr[0];
						var array_len=newDataArr.length;
						//alert(array_len);

						 document.getElementById("prev_det_box").innerHTML=newDataArr[1];



				}
	}
}
function hide_prev_dtls(id)
{
	 document.getElementById("prev_det_box").innerHTML="";
}
function qtydetails(id)
{
	if(document.getElementById('product_sel'+id).value)
	{
	var val=document.getElementById('txt_prod_code'+id).value;
	//var index=document.getElementById("order_index").value;alert(index);
	if(val)
	{
		var datas=val.split(',');
		valid=datas[0];
		index=datas[1];


	}
	var url="load_qty_details.php";
	url=url+"?funct="+valid+"&id="+id+"&index="+index;
	//alert(url);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	}
	xmlHttp.onreadystatechange=load_qty_dtls_dat;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
	}
	else alert("Please select product");
}
function load_qty_dtls_dat()
{
	if (xmlHttp.readyState==4)
	{
		newDataArr=xmlHttp.responseText.split('|@|');

			/*if (xmlHttp.readyState==4)
		{
				newDataArr=xmlHttp.responseText;
				newDataArr= JSON.parse(newDataArr);*/
				//alert (newDataArr);
				if(newDataArr)
				{
						chk_case=newDataArr[0];
						var array_len=newDataArr.length;
						//alert(array_len);

						 document.getElementById("order_qty_box").innerHTML=newDataArr[1];



				}
	}
}

function gstnum(id)
{
	id= document.getElementById("supplier").value;
	if(id)
	{
	var value=id;
	var url="load_gst_details.php"; 
	url=url+"?funct="+value;
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	xmlHttp.onreadystatechange=load_gst_dtls_dat;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
	}
}
function load_gst_dtls_dat()
{
	if (xmlHttp.readyState==4)
	{
		
			newDataArr=xmlHttp.responseText.split('|@|');
			document.getElementById('txt_gst_no').value=newDataArr[1]; 
	}
}
</script>
