<script type="text/javascript">
function chkdateval(SelDate)
{
	var dd=SelDate.substring(0,SelDate.indexOf("/"));
    var mm=SelDate.substring(SelDate.indexOf("/")+1,SelDate.lastIndexOf("/"));
    var yy=SelDate.substring(SelDate.lastIndexOf("/")+1, SelDate.length);
	dd=parseFloat(dd);
	mm=parseFloat(mm);
	yy=parseFloat(yy);
	if(mm==4 || mm==6 || mm==9 || mm==11) {
	if(dd>30) return false }
	else if(mm==2) {
	if(isleapyear(yy)) { 
	if(dd>29) return false }
	else {
	if(dd>28) return false } }
	return true
}

function isleapyear(year)
{
	if(year%100==0) {
	if(year%400==0) return true }
	else if(year%4==0) return true
	else return false
}

function cmpdates(Date1,Date2)
{
	//alert(Date1);
	//alert(Date2);
	var date1,date2;
	var month1,month2;
	var year1,year2;
	var ret;
	
    date1=Date1.substring(0,Date1.indexOf("/"));
    month1=Date1.substring(Date1.indexOf("/")+1,Date1.lastIndexOf("/"));
    year1=Date1.substring(Date1.lastIndexOf("/")+1, Date1.length);
   
    date2=Date2.substring(0,Date2.indexOf("/"));
    month2=Date2.substring(Date2.indexOf("/")+1,Date2.lastIndexOf("/"));
    year2=Date2.substring(Date2.lastIndexOf("/")+1,Date2.length);
	
	date1=parseFloat(date1);
	month1=parseFloat(month1);
	year1=parseFloat(year1);
	
	date2=parseFloat(date2);
	month2=parseFloat(month2);
	year2=parseFloat(year2);
	//alert(year1);
	//alert(year2);
	if(year1>year2) return false ;
	else
	{
		if(year1==year2)
		{
			if(month1>month2) return false ;
			else if(month1==month2)
			{
				if(date1>date2) return false ;
				else return true ;
			}
			else return true ;
		}
		else return true ;
	}
}
</script>