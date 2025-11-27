<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$fn =	$_GET['funct'];
	$GloId = $_GET['dat'];
	$RetStr="$GloId|";
	switch($GloId)
	{
		
		case 'Load_close_Det':
		 {   
		 	
			  $sel_shiftid= "select shift_id,shift_value from parameter.shifttime";
			  $shiftid_result=pg_query($conn,$sel_shiftid);
			  $num_rows_shift = pg_num_rows($shiftid_result);
			  
			    $fn =getdbdate($fn);
				$str="";
				$str="<table width='100%' height='75' border='0' >";
				$str.=" <tr width='100%'  bgcolor='	#DDDDDD'>";
				$str.=" </tr>";
				$str.=" <tr bgcolor='#DDDDDD'>"; 
				$str.=" <td width='100'><font size='5px'><b>Counter</b></font></td>";                                                                         // Modified on 28/03/2017 afternoon

				for($i=1;$i<=$num_rows_shift;$i++)
				{
				$sel_shiftval= "select shift_value from parameter.shifttime where shift_id=$i";
			    $shiftid_result=pg_query($conn,$sel_shiftval);
				$row_val=pg_fetch_object($shiftid_result);
				$shift_val=$row_val->shift_value;
				$str.=" <td width='100'><font size='5px'><b>$shift_val</b></font></td>";
				}
				
			  $sel_counter_index= "select counter_index,counter_name from parameter.counter_m where status='C'";
			  $counter_index_result=pg_query($conn,$sel_counter_index);
			  $num_rows_cntr = pg_num_rows($counter_index_result);   // no: of counters
			  
			  while($row=pg_fetch_object($counter_index_result))
		      {
			        $counter_name=$row->counter_name;
				    $counter_index=$row->counter_index; 
					
			        $str.="<tr bgcolor='#DDDDDD' >";
					 $str.="<td>$counter_name</td>";
					 
			      for($i=1;$i<=$num_rows_shift;$i++)
				   {
					 $selqry="SELECT  logstatus, close_status FROM parameter.shiftlogstatus where shift_id='$i' and userdate='$fn' and counter_index='$counter_index' ";
					 $selresult=pg_query($conn,$selqry);
					 $rowresult=pg_fetch_object($selresult);
					 $close_status=$rowresult->close_status;
					 $logstatus=$rowresult->logstatus;
						if( $logstatus=='2' )
						{
						$close_employe=getAfield($conn,"employeename","security.userdetails","where userid in
						(select userid from parameter.shiftlogstatus where shift_id='$i' and userdate='$fn' and counter_index='$counter_index' and close_status=1)");
						$str.="<td>CLOSED <font color='red'>".$close_employe."</font></td>";
						}
						else if($logstatus=='1')
						{
						$str.="<td>OPEN</td>";
						}
						else
						{
						$str.="<td></td>";
						}
				   }
					 
			  }
			  
			 
			  $str.="</table>";
			  
       
			  print("$GloId|@|$str|@|$sta");
			break;

	 	}
		
		default : break ;
	}		
	
	
?>
