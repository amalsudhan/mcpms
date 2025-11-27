<?php 
		//include("../Functions/dbconns.php");

/*class Rights
{
  var $right,$desc,$editid;
    
  function Rights($right,$desc,$editid,$cbomodule)
  {
    $this->right=$right;
	$this->desc=$desc;
	$this->editid=$editid;
	$this->cbomodule=$cbomodule;
  }
  
  
  function addnewright()
  {
	 $conn=dbconnect();
	$table="administration.rights";
	$bgq="begin work";
	$db_object->query($bgq);
	$lock_sql = "lock table $table in exclusive mode";
	$lock_res=$db_object->query($lock_sql);
	$insert="insert into administration.rights(rights_name,rights_desc,moduleid) values('$this->right','$this->desc',$this->cbomodule)";
	$rts=$db_object->query($insert);	
	if($rts)
	{
	  $unlock_sql = "commit work";
	  $unlock_res=$db_object->query($unlock_sql);
	  $msg="Succesfully inserted";
	}
	else
	{	
	  $unlock_sql = "ROLLBACK";
	  $unlock_res=$db_object->query($unlock_sql);
	  $msg="Error in insertion";
	}
	return $msg;

  }
   
  function updateright()
  {
      $conn=dbconnect();
     $updateq="update administration.rights set rights_name='$this->right',rights_desc='$this->desc',
	 moduleid=$this->cbomodule where rightsid=$this->editid";
     $updateqres=$db_object->query($updateq);
	 if($updateqres)
	  $msg="Successfully Updated";
	 else
	  $msg="Error in updation";
	return $msg;    
  }
  
  function deleteright($editid)
  {
      $conn=dbconnect();	 
	 $delq="delete from administration.rights where rightsid=$this->editid";
     $delqres=$db_object->query($delq);
	 if($delqres)
	  $msg="Successfully Deleted";
	 else
	  $msg="Error in Deletion";
	return $msg;    
  }

}*/

class AssignRights
{
	var $privilege,$rights=array();
	
	function AssignRights($privilege,$rights,$cbomodule,$actionid)
	{
		$this->privilege=$privilege;
		$this->rights=$rights;
		$this->cbomodule=$cbomodule;
		$this->action=$actionid;
	}
	
	function AssignPrivilegeRight()
	{
	    $conn=dbconnect();	
		$bgq="begin work";
		$db_object=pg_query($conn,$bgq);
		
	    $count=count($this->rights);
		//////////////////////////
		$dq="delete from security.privilagefunctions where privid=$this->privilege and moduleid=$this->cbomodule and functionid in (select functionid from security.functions where actionid=$this->action)";
		$dqres=pg_query($dq);
	    $count=count($this->rights);
		if($dqres)
		{
		  for($i=0;$i<$count;$i++)
		   {
		     $right=$this->rights[$i];
			 $UsrTypeInd=getNextIndex($conn,"prifnid","security.privilagefunctions");		
			 $iq="insert into security.privilagefunctions (prifnid, privid,functionid,moduleid,status) 
			 values ($UsrTypeInd,$this->privilege,$right,$this->cbomodule,1)";
			  $iqres=pg_query($iq);
			  if(!$iqres)
			   {
					$rq = "ROLLBACK";
					$unlock_res=pg_query($unlock_sql);			   
			        $msg="Error In Insertion";
					return $msg;
			   } //	if(!$iqres)   
			   		      
		   } // for($i=0;$i<$count;$i++)
				$unlock_sql = "commit work";
				$unlock_res=pg_query($unlock_sql);			   
				$msg="Succesfully inserted";		   
		 }//if($dqres)
		else
		 {
				$unlock_sql = "ROLLBACK";
				$unlock_res=pg_query($unlock_sql);			   
				$msg="Error In Insertion";
		 } 
	   return $msg;
	} //function AssignPrivilegeRight()

		
}


////////////////function for Assign seat   done bby biji on 14112014
class FunctionAssignSeat
{
	var $SeatId,$rights=array();
	 
	function FunctionAssignSeat($SeatId,$officeId,$cbomodule,$CurUsId,$rarr)
	{
		$this->seatid=$SeatId;
		$this->office=$officeId;
		$this->cbomodule=$cbomodule;
		$this->userid=$CurUsId;
		$this->rights=$rarr;
		$cdate=date('Y-m-d');
		$this->cdate=$cdate;
	}
	
	function AssignfunctionSeat()
	{
	    $conn=dbconnect();	
		$bgq="begin work";
		$db_object=pg_query($conn,$bgq);
		
	    $count=count($this->rights);
		//////////////////////////  
		$dq="delete from security.functionasgnseat where seatid=$this->seatid and officeid=$this->office and moduleid=$this->cbomodule";
		$dqres=pg_query($dq);
	    $count=count($this->rights);
		if($dqres)
		{
		  for($i=0;$i<$count;$i++)
		   {
		     $right=$this->rights[$i];
			 $FunInd=getNextIndex($conn,"functnasgnd","security.functionasgnseat");	
			 $iq="insert into security.functionasgnseat (functnasgnd,seatid,officeid,functionid,moduleid,userid,userdate) 
			 values ($FunInd,$this->seatid,$this->office,$right,$this->cbomodule,$this->userid,'$this->cdate')";
			  $iqres=pg_query($iq);
			  if(!$iqres)
			   {
					$rq = "ROLLBACK";
					$unlock_res=pg_query($unlock_sql);			   
			        $msg="Error In Insertion";
					return $msg;
			   } //	if(!$iqres)   
			   		      
		   } // for($i=0;$i<$count;$i++)
				$unlock_sql = "commit work";
				$unlock_res=pg_query($unlock_sql);			   
				$msg="Succesfully inserted";		   
		 }//if($dqres)
		else
		 {
				$unlock_sql = "ROLLBACK";
				$unlock_res=pg_query($unlock_sql);			   
				$msg="Error In Insertion";
		 } 
	   return $msg;
	} //function AssignPrivilegeRight()

		
}
?>
