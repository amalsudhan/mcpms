<?php
    include("../Functions/commonfns.php");
	if(!isset($_SESSION))  session_start();

	$conn = dbconnect();
	$fn =	$_GET['funct'];
	$GloId = $_GET['dat'];
	$RetStr="$GloId|";
	$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	$counter_indx=8;
	switch($GloId)
	{
		case 'Edit_employee':
		 {  
		 	
			if($fn)
			{
				$SQR=pg_query($conn,"select * from parameter.employee_m where emp_index=$fn");
					
					if($SQR)
					{
						if($rows=pg_fetch_object($SQR))
						{
							$emp_index=$rows->emp_index;
							$emp_id=$rows->emp_id;
							$djoin=$rows->djoin;
							$join_dat=getdisplaydate($djoin);
							$emp_name=$rows->emp_name;
							$address=$rows->address;
							$basic=$rows->basic;
							$phone=$rows->phone;
							$dob1=$rows->dob;
							$dob=getdisplaydate($dob1);
							$remarks=$rows->memo;
							//$course_dt1=$rows->course_dt;
							//$course_dt=getdisplaydate($course_dt1);
							//$design_id=$rows->design_id;
							$desig=$rows->designation;
				            $desig_id=getAfield($conn,"desigid","security.designation","where designation='$desig'");

							//$qualif_id=$rows->qualif_id;
							//$university_id=$rows->university_id;
							$appflg=$rows->approveflg;
							
						}	
							
					}	
					$QRY=pg_query($conn,"select * from parameter.emp_qualification where emp_id='$emp_id'");
					if($QRY)
					{
						while($rows=pg_fetch_object($QRY))
						{
						  $qualif_index=$rows->qualif_index;
						  $course_dt1=$rows->complete_dt;
						  $course_dt=getdisplaydate($course_dt1);
						  $qualif_name=$rows->qualification;
						  $university_name=$rows->university;
						  $ins_name=$rows->institution;
						  $mark=$rows->mark_per;
						  $qualif_id=getAfield($conn,"qualif_id","security.qualification","where qualif_name='$qualif_name'");
						  $univer_id=getAfield($conn,"university_id","security.university","where university_name='$university_name'");


						  $loopd.=$qualif_id."|~%|~".$univer_id."|~%|~".$course_dt."|~%|~".$ins_name."|~%|~".$mark."|~%|~".$qualif_index."|*%|*";
						}  
					}		
					
	$loopm=$emp_index."|~%|~".$emp_id."|~%|~".$emp_name."|~%|~".$address."|~%|~".$join_dat."|~%|~".$desig_id."|~%|~".$basic."|~%|~".$phone."|~%|~".$dob."|~%|~".$remarks."|~%|~".$appflg;
							
						
					
			}
			print("$GloId|@|$loopm|@|$loopd");
			break;
	 	}
		
		case 'Edit_customer':
		 {   
			if($fn)
			{ 
				$SQR=pg_query($conn,"select * from parameter.contact_m where contact_index='$fn'");
				if($SQR)
				{
					if($rows=pg_fetch_object($SQR))
					{
						$contact_index=$rows->contact_index;
						$id=$rows->contact_id;
						$contact_name=$rows->contact_name;
						$address=$rows->address;
						$mobile=$rows->mobile;
						$phone=$rows->phone;
						$appflg=$rows->updateflg;
					}
					
				}
			}
			print("$GloId|@|$id|~%|~$contact_name|~%|~$address|~%|~$mobile|~%|~$phone|~%|~$contact_index|~%|~$appflg");
			break;
	 	}
		case 'Edit_credit':
		 {  
		 	
			if($fn)
			{
				$SQR=pg_query($conn,"select * from accounts.creditnote where refno_index=$fn");
					
					if($SQR)
					{
						if($rows=pg_fetch_object($SQR))
						{
							$refno_index=$rows->refno_index;
							
							$refno=$rows->refno;
                            $issue_date=getdisplaydate($rows->issue_date);                   
                            $comp_id=$rows->comp_id;
							$amount=$rows->amount;
							$remarks=$rows->remarks;
							$appflg=$rows->approveflg;
							
							
						}
					}
					 $qry=pg_query($conn,"select company_name from parameter.company_m where comp_id='$comp_id'");
				    if($qry)
				    {
					    if($rows=pg_fetch_object($qry))
					    {
					    	$c_name=$rows->company_name;
						   
					     }	
			         }
			}
			

			print("$GloId|@|$refno|~%|~$issue_date|~%|~$c_name|~%|~$amount|~%|~$remarks|~%|~$refno_index|~%|~$appflg");
	
			break;
	 	}
		case 'Edit_debit':
		 {  
		 	
			if($fn)
			{
				$SQR=pg_query($conn,"select * from accounts.debitnote where refno_index=$fn");
					
					if($SQR)
					{
						if($rows=pg_fetch_object($SQR))
						{
							$refno_index=$rows->refno_index;
							
							$refno=$rows->refno;
                            $issue_date=getdisplaydate($rows->issue_date);
                                                  
                            $comp_id=$rows->comp_id;
							$amount=$rows->amount;
							$remarks=$rows->remarks;
							$appflg=$rows->approveflg;
							
							
						}
					}
					 $qry=pg_query($conn,"select company_name from parameter.company_m where comp_id='$comp_id'");
				    if($qry)
				    {
					    if($rows=pg_fetch_object($qry))
					    {
					    	$c_name=$rows->company_name;
						   
					     }	
			         }
			}

			print("$GloId|@|$refno|~%|~$issue_date|~%|~$c_name|~%|~$amount|~%|~$remarks|~%|~$refno_index|~%|~$appflg");
	
			break;
	 	}
		case 'Edit_pettycash':
		 {   
			if($fn)
			{ 
				$SQR=pg_query($conn,"select * from accounts.petty_cash_d where petty_cash_index='$fn'");
				if($SQR)
				{
					if($rows=pg_fetch_object($SQR))
					{
						$petty_index=$rows-> petty_cash_index;
						$date1=getdisplaydate($rows->edate);
						$amount=$rows->amount;
						$particular=$rows->particular;
						$remark=$rows->remarks;
						$appflg=$rows->approveflg;
					}
					
				}
			}
			print("$GloId|@|$petty_index|~%|~$date1|~%|~$amount|~%|~$particular|~%|~$remark|~%|~$appflg");
			break;
	 	}
		case 'Edit_salary':
		 {   
			if($fn)
			{ 
				$SQR=pg_query($conn,"select * from accounts.salary_d where salary_index='$fn'");
				if($SQR)
				{
					if($rows=pg_fetch_object($SQR))
					{
						
						$paydt=getdisplaydate($rows->paydate);
						$emp_ind=$rows->emp_index;
						$leave=$rows->leave;
						$allowance=$rows->allowances;
						$wdays=$rows->workingdays;
						$deduction=$rows->deduction;
						$basicpay=$rows->basic;
					    $salary=$rows->salary;
						$monyear=$rows->pmonth;
						$s_index=$rows->salary_index;
						$appflg=$rows->approveflg;
					}
					
				}
				$QRY=pg_query($conn,"select emp_name from parameter.employee_m where emp_index='$emp_ind'");
				if($QRY)
				{
				    if($rows=pg_fetch_object($QRY))
					{
						
						$name=$rows->emp_name;
					}
				}		
				$monthyear=explode(' ',$monyear);
				
			}
			print("$GloId|@|$paydt|~%|~$name|~%|~$leave|~%|~$allowance|~%|~$wdays|~%|~$deduction|~%|~$basicpay.00|~%|~$salary|~%|~$monthyear[0]|~%|~$monthyear[1]|~%|~$s_index|~%|~$appflg");
			break;
	 	}
		case 'Edit_correspondence':
		 {   
			if($fn)
			{ 
				$SQR=pg_query($conn,"select * from godown.correspondence_d where correspondence_dep_index='$fn'");
				if($SQR)
				{
					if($rows=pg_fetch_object($SQR))
					{
						//$correspondence_index=$rows->correspondence_index;
						$correspondence_dep_index=$rows->correspondence_dep_index;
						$correspondence_id=$rows->correspondence_id;
						//$ccorr_date=$rows->corr_date;
						$ctowhom=$rows->towhom;
						$cmedium=$rows->medium;
						$cpurpose=$rows->purpose;
						$appflg=$rows->updateflg;
					}
					
				}
				 $qry=pg_query($conn,"select corr_date from godown.correspondence_m  where correspondence_id='$correspondence_id'");
				    if($qry)
				    {
					    if($rows=pg_fetch_object($qry))
					    {
					    	$c_date=getdisplaydate($rows->corr_date);
						   
					     }	
			         }
			}
	print("$GloId|@|$correspondence_id|~%|~$c_date|~%|~$ctowhom|~%|~$cmedium|~%|~$cpurpose|~%|~$correspondence_dep_index|~%|~$appflg");
			break;
	 	}
/*			case 'Edit_collection':
		 {   
			if($fn)
			{ 
				$SQR=pg_query($conn,"select * from accounts.dailycollection_d where collection_index='$fn'");
				if($SQR)
				{
					if($rows=pg_fetch_object($SQR))
					{
						$collection_index=$rows->collection_index;
						//$id=$rows->contact_id;
						$counter=$rows->counter_id;
						/*$address=$rows->address;
						$mobile=$rows->mobile;
						$phone=$rows->phone;
						$upflg=$rows->updateflg;
					}
					
				}
			}
			print("$GloId|@|$id|~%|~$contact_name|~%|~$address|~%|~$mobile|~%|~$phone|~%|~$contact_index|~%|~$appflg");
			break;
	 	}*/	
		case 'Edit_cheque':
		 {   
			if($fn)
			{ 
				$SQR=pg_query($conn,"select * from accounts.cheque_m where refno_index='$fn'");
				if($SQR)
				{
					if($row=pg_fetch_object($SQR))
					{
					$refno_index=$row->refno_index; 
					$refno=$row->refno; 
					$sup_id=$row->comp_id; 
					$cheqno=$row->chq_no; 
					$ch_date=$row->chq_date; 
					$ch_date=getdisplaydate($row->chq_date);
					$ddno=$row->dd_no; 
					$ddcom=$row->commission; 
					$bank=$row->bank; 
					$is_date=$row->issue_date; 
					$is_date=getdisplaydate($row->issue_date);
					$amnt=$row->amount; 
					$remarks=$row->remarks; 
					$clearancedate=$row->clearance_date;
					$clearancedate=getdisplaydate($clearancedate);
					$upflg=$row->status;
					 
					
				}
			}
			print("$GloId|@|$refno_index|~%|~$refno|~%|~$sup_id|~%|~$cheqno|~%|~$ch_date|~%|~$ddno|~%|~$ddcom|~%|~$bank|~%|~$is_date|~%|~$amnt|~%|~$upflg|~%|~$clearancedate");
			break;
	 	}
		 }
		 
	default : break ;
	}	
?>
