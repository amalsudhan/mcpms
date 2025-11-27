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
				$SQR=pg_query($conn,"select * from parameter.employee_m where emp_index=$fn and delete_flag is null");
					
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
							$gender=$rows->gender;
							$blood=$rows->blood_group;
							$date_ret=$rows->date_retirement;
							$date_ret=getdisplaydate($date_ret);
							$aadhar=$rows->adhar_no;
							//$course_dt1=$rows->course_dt;
							//$course_dt=getdisplaydate($course_dt1);
							//$design_id=$rows->design_id;
							$desig=$rows->designation;
							$design_id=$rows->design_id;
				            $desig_id=getAfield($conn,"desigid","security.designation","where designation='$desig'");
							//$desig_id=1;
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
						  $qualif_id=$rows->qualification;
						  $course_dt1=$rows->complete_dt;
						  $course_dt=getdisplaydate($course_dt1);
						  $qualif_name=$rows->qualification;
						//  $university_name=$rows->university;
						  $ins_name=$rows->institution;
						  $mark=$rows->mark_per;
						   $univer_id=$rows->university;
						//$qualif_id=getAfield($conn,"qualif_id","security.qualification","where qualif_name='$qualif_name'");
						//  $univer_id=getAfield($conn,"university_id","security.university","where university_name='$university_name'");


						  $loopd.=$qualif_id."|~%|~".$univer_id."|~%|~".$course_dt."|~%|~".$ins_name."|~%|~".$mark."|~%|~".$qualif_index."|*%|*";
						}  
					}		
					
	$loopm=$emp_index."|~%|~".$emp_id."|~%|~".$emp_name."|~%|~".$address."|~%|~".$join_dat."|~%|~".$desig_id."|~%|~".$basic."|~%|~".$phone."|~%|~".$dob."|~%|~".$remarks."|~%|~".$appflg."|~%|~".$gender."|~%|~".$blood."|~%|~".$date_ret."|~%|~".$aadhar;
							
						
					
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
						$gender=$rows->gender;
					}
					
				}
			}
			print("$GloId|@|$id|~%|~$contact_name|~%|~$address|~%|~$mobile|~%|~$phone|~%|~$contact_index|~%|~$appflg|~%|~$gender");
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
							$invoiceno=$rows->invoiceno;
							$invoice_amount=$rows->invoice_amount;
							
							
						}
					}
					 $qry=pg_query($conn,"select sup_id from parameter.supplier_m where sup_id='$comp_id'");
				    if($qry)
				    {
					    if($rows=pg_fetch_object($qry))
					    {
					    	$c_name=$rows->sup_id;
						   


					     }	
			         }
			}
			

			print("$GloId|@|$refno|~%|~$issue_date|~%|~$c_name|~%|~$amount|~%|~$remarks|~%|~$refno_index|~%|~$appflg|~%|~$invoiceno|~%|~$invoice_amount");
	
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
							$invoiceno=$rows->invoiceno;
							$invoice_amount=$rows->invoice_amount;
							if(!$invoice_amount)
							{
							$invoice_amount=0;
							}
							$appflg=$rows->approveflg;
							
							
						}
					}
					 $qry=pg_query($conn,"select sup_id from parameter.supplier_m where sup_id='$comp_id'");
				    if($qry)
				    {
					    if($rows=pg_fetch_object($qry))
					    {
					    	$c_name=$rows->sup_id;
						   
					     }	
			         }
			}

			print("$GloId|@|$refno|~%|~$issue_date|~%|~$c_name|~%|~$amount|~%|~$remarks|~%|~$refno_index|~%|~$appflg|~%|~$invoiceno|~%|~$invoice_amount");
	
			break;
	 	}
		case 'Edit_pettycash':
		 {  
		    if($fn)
			{ 
				$SQR=pg_query($conn,"select * from accounts.petty_cash_m where petty_cash_m_index='$fn'");
				if($SQR)
				{
					if($rows=pg_fetch_object($SQR))
					{
						$petty_index=$rows-> petty_cash_m_index;
						$date1=getdisplaydate($rows->edate);
						$appflag=$rows->approveflg;
					}
				}
				$sql1=pg_query($conn,"select * from accounts.petty_cash_d where petty_cash_m_index='$fn'");
				if($sql1)
				{ $i=0;
				$tot=0;
					while($rows=pg_fetch_object($sql1))
					{
					   //echo $i++;
						$amount=$rows->amount;
						$tot=$tot+$amount;
						$particular=$rows->particular;
						$remark=$rows->remarks;
						$index=$rows->petty_cash_d_index;
						$loopd.=$particular."|*%|~".$amount."|*%|~".$remark."|*%|~".$index."|*%|~".$tot."|*%|*";
					}
				}
			}
			print("$GloId|@|$date1|~%|~$appflag|~%|~$loopd|~%|~$petty_index");
		 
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
						$pf=$rows->pf;
						$esi=$rows->esi;
						$advance=$rows->advance;
						$overtime=$rows->overtime;
						$other=$rows->other_deduction;
						$blood=$rows->blood_group;
						$gender=$rows->gender;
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
			print("$GloId|@|$paydt|~%|~$name|~%|~$leave|~%|~$allowance|~%|~$wdays|~%|~$deduction|~%|~$basicpay.00|~%|~$salary|~%|~$monthyear[0]|~%|~$monthyear[1]|~%|~$s_index|~%|~$appflg|~%|~$pf|~%|~$esi|~%|~$advance|~%|~$overtime|~%|~$other|~%|~$blood|~%|~$gender");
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
						$ctype=$rows->c_type;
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
	print("$GloId|@|$correspondence_id|~%|~$c_date|~%|~$ctowhom|~%|~$cmedium|~%|~$cpurpose|~%|~$correspondence_dep_index|~%|~$appflg|~%|~$ctype");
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
					
					$insql="select * from  accounts.cheque_d where refno_index=$refno_index";
					$re=pg_query($conn,$insql);
					while($obj=pg_fetch_object($re))
					{
						$inno=$obj->invoiceno;
						
						$sq=pg_query($conn,"select invoice_index,invoice_date,amount,rec_date,lrno from
						              godown.purchase_invoice_m where invoiceno ='$inno'");
						if($sq)
						{ 
						  $r=pg_fetch_object($sq);
						  $inid.=$r->invoice_index."~";
						  //$inid.=$inid."~";
						}
						$in.=$inno."~";
					}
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
					//$deduction=getAfield($conn,"deduction","accounts.cheque_d ","where invoiceno='$inno' and refno_index=$refno_index");
					$insqlqry="select * from  accounts.cheque_d where refno_index=$refno_index";
					$re_qry=pg_query($conn,$insqlqry);
					while($objdata=pg_fetch_object($re_qry))
					{
						$invno=$objdata->invoiceno;
						$invoice_amnt=$objdata->invoiceamount;
						$created=$objdata->created;
						//$paidamount=$objdata->paidamount;
						/*$paid_qry="select sum(paidamount) as sum from accounts.cheque_d where invoiceno='$invno' and refno_index!=$refno_index ";
						$re_qry_paid=pg_query($conn,$paid_qry);
						while($objdata_paid=pg_fetch_object($re_qry_paid))
						{
						$sum=$objdata_paid ->sum;
						if($sum >0)
						$already_paid=$sum;
						else
						$already_paid=0;
						
						}*/
					
						$payable_amount=$objdata->paidamount;
						$remarks=$objdata->remarks;
						$deduction=$objdata->deduction;
						$already_paid=$objdata->already_paid;
						$balance=$objdata->balance;
						//if($deduction1 >0)
						//$deduction=$deduction1;
						//else
						//$deduction=0;
						$inv_datedb=getAfield($conn,"invoice_date"," godown.purchase_invoice_m","where invoiceno='$invno'");
						$inv_date=getdisplaydate($inv_datedb);
						$rec_datedb=getAfield($conn,"rec_date"," godown.purchase_invoice_m","where invoiceno='$invno'");
						$rec_date=getdisplaydate($rec_datedb);
						//$balance=$invoice_amnt-($already_paid +$deduction);
					//  $balance=0;
					  $loopd.=$invno."|*%|~".$inv_date."|*%|~".$rec_date."|*%|~".$invoice_amnt."|*%|~".$already_paid."|*%|~".$remarks."|*%|~".$deduction."|*%|~".$balance."|*%|~".$payable_amount."|*%|*";
					//  $loop.=$invno."|~%|~".$inv_date."|~%|~".$rec_date."|~%|~".$invoice_amnt."|~%|~".$paidamount."|~%|~".$remarks."|~%|~".$deduction."|~%|~".$balance."|~%|~";
					}
				  $loopm.=$refno_index."|*%|~".$refno."|*%|~".$sup_id."|*%|~".$cheqno."|*%|~".$ch_date."|*%|~".$ddno."|*%|~".$ddcom."|*%|~".$bank."|*%|~".$is_date."|*%|~".$amnt."|*%|~".$upflg."|*%|~".$clearancedate."|*%|~".$in."|*%|~".$inid."|*%|*";
				}
			}
			//print("$GloId|@|$refno_index|~%|~$refno|~%|~$sup_id|~%|~$cheqno|~%|~$ch_date|~%|~$ddno|~%|~$ddcom|~%|~$bank|~%|~$is_date|~%|~$amnt|~%|~$upflg|~%|~$clearancedate|~%|~$in|~%|~$inid|~%|~$deduction|@|$loopd");
			print("$GloId|@|$loopm|@|$loopd");
			break;
	 	}
		 }
		 
	default : break ;
	}	
?>
