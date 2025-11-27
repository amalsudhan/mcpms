<?php 
if(!isset($_SESSION))session_start();
include_once "fpdf.php";
include_once("../commonfns.php");
//include("../riabreports/riabconc_pdf.php");
$conn=dbconnect();

define('FPDF_FONTPATH','font/');
//$CuUid=getcurrentuserid();
$CuUid=getCurUserId();
$messageid=$_REQUEST['mailid'];
//$month=$_REQUEST['mnth'];


class pdfclass extends FPDF
{
			var $widths;
			var $aligns;
			var $icode;
			var $col=0;
			var $y0;
			var $o=0;
			var $p;					
			var $k;
			var $pgno=1;
			var $header=array();
			var $barray=array();
			var $glo;
			var $a2=array();
			var $a1=array();
			
         	function SetWidths($w)
			{
		    	//Set the array of column widths
			$this->widths=$w;
			}
			
			function SetAligns($a)
			{
		    	//Set the array of column alignments
    			$this->aligns=$a;
			}
			
			function Row($data,$bord=0)
			{
	    		//Calculate the height of the row
    			$nb1=0;
    			for($i=0;$i<count($data);$i++) 
                  	$nb1=max($nb1,$this->NbLines($this->widths[$i],$data[$i]));
                 	$h=5*$nb1;
					
				//Issue a page break first if needed
    			$this->CheckPageBreak($h);
				
    			//Draw the cells of the row
    			for($i=0;$i<count($data);$i++)
				{
				$w=$this->widths[$i];
        		$a=isset($this->aligns[$i]) ? $this->aligns[$i] : 'C';
        		//Save the current position
        		$x=$this->GetX();
          		$y=$this->GetY();
        		//Draw the border
				if($bord)
	        		$this->Rect($x,$y,$w,$h);
					//Print the text
        			$this->MultiCell($w,5,$data[$i],0,$a);
					//Put the position to the right of the cell
        			$this->SetXY($x+$w,$y);
    			 }
			 $this->Ln($h);
			}
			
			function HRow($data,$bord=0,$h1=6)
			{
	    		//Calculate the height of the row
    			$nb1=0;
    			for($i=0;$i<count($data);$i++) 
                  	$nb1=max($nb1,$this->NbLines($this->widths[$i],$data[$i]));
                 	$h=$h1*$nb1;
					
				//Issue a page break first if needed
    			$this->CheckPageBreak($h);
				
    			//Draw the cells of the row
    			for($i=0;$i<count($data);$i++)
				{
				$w=$this->widths[$i];
        		$a=isset($this->aligns[$i]) ? $this->aligns[$i] : 'C';
        		//Save the current position
        		$x=$this->GetX();
          		$y=$this->GetY();
        		//Draw the border
				if($bord)
	        		$this->Rect($x,$y,$w,$h);
					//Print the text
        			$this->MultiCell($w,$h1,$data[$i],0,$a);
					//Put the position to the right of the cell
        			$this->SetXY($x+$w,$y);
    			 }
			 $this->Ln($h);
			}
			
		
			function CheckPageBreak($h)
			{
    		    if($this->GetY()+$h>$this->PageBreakTrigger)
                {
                         $this->AddPage($this->CurOrientation);
						 $this->setfont('Arial','','9');
                     	//$this->Cell(0,10,'EMPLOYMENT AND THEIR EARNINGS',0,0,'C');
						// $this->Cell(0,8,'STOCK POSITION REPORT'.''.$monthn.''.$year,0,0,'C');
                        // $this->Ln();
                         $x0=$this->GetX();
                         $y0=$this->GetY();
                        // $this->Ln();
                        // $this->Ln();
                         $this->SetXY($x0+250,$y0);
                         $this->setfont('Arial','','9');
                      	//$this->Cell(30,5,$this->pgno);
                       	//$this->pgno++;
                         //$this->Ln();
                         $this->SetX($x0);
                         $this->setfont('Arial','','9');
                         //$this->Ln();
                         //$this->Ln();
   				 }
			 }
			 
			function NbLines($w,$txt)
			{
    			$cw=&$this->CurrentFont['cw'];
    			if($w==0)
        		$w=$this->w-$this->rMargin-$this->x;
    			$wmax=($w-2*$this->cMargin)*1000/$this->FontSize;
    			$s=str_replace("\r",'',$txt);
    			$nb=strlen($s);
    			if($nb>0 and $s[$nb-1]=="\n")
        			$nb--;
					$sep=-1;
					$i=0;
					$j=0;
					$l=0;
					$nl=1;
    				while($i<$nb)
					{
        				$c=$s[$i];
        				if($c=="\n")
						{
            				$i++;
            				$sep=-1;
            				$j=$i;
            				$l=0;
            				$nl++;
            				continue;
        				}
        				if($c==' ')
            				$sep=$i;
							$l+=$cw[$c];
        					if($l>$wmax)
							{
            					if($sep==-1)
								{
                					if($i==$j)
                    					$i++;
            					}
            					else
			               		$i=$sep+1;
            					$sep=-1;
            					$j=$i;
            					$l=0;
            					$nl++;
        				}
        				else
			        	$i++;
    				}
				
		    	return $nl;
		}
		
		function Header()
		{
			
		}
}

	$pdf=new pdfclass('P','mm','A4');
	$pdf->Open();
	$pdf->AliasNbPages();
	$pdf->AddPage('P');
	$pdf->SetWidths(array(180));
	$pdf->SetFont('Arial','','8');
	$pdf->SetWidths(array(15,135,40));
	$pdf->SetFont('Arial','','9');
	$pdf->SetAligns(array('C','L','C'));
	if($messageid)
		{
		$query="select * from archives.maildetails where mailid=$messageid";
		$result=pg_query($conn,$query);
		if(pg_num_rows($result))
			{
			$row=pg_fetch_object($result);//htmlspecialchars(stripslashes($message));
			//$displaymessage=$row->message;
			$displaymessage=strip_tags(trim($row->message));//strip_tags();
			//$displaymessage=pg_real_escape_string($displaymessage);
			//if($displaymessage) $displaymessage=nl2br($displaymessage);
		//	print $displaymessage;
			//if($displaymessage)$displaymessage=pg_escape_string($displaymessage);
			//$mes1=$displaymessage;
			//$displaymessage = preg_replace("/(^[\r\n]*|[\r\n]+)[\s\t]*[\r\n]+/", "\n", $displaymessage);
		   // $displaymessage=nl2br($address);
			 $displaymessage = preg_replace('/&nbsp;/','',$displaymessage); 
			 // $displaymessage = preg_replace('<p>&nbsp;</p>','/',$displaymessage); 
			 $displaymessage = preg_replace('/&ldquo;/','',$displaymessage); 
			  $displaymessage = preg_replace('/&hellip;/','..',$displaymessage); 
			// $displaymessage = preg_replace('/“/','',$mes1); 
			//$displaymessage =trim($displaymessage);
			 // $displaymessage = preg_replace('/"<p>"/','',$displaymessage); 
			//$displaymessage1=$displaymessage;
			$msubject=$row->subject;
			$target=$row->target;
			$msgtime=$row->messagetime;
			date_default_timezone_set('Asia/Calcutta');
			$time=date('dM Y h:i A',$msgtime);
			$curtime1=substr($time,0,2);
			$curtime2=substr($time,2);
			$attachpath=getAfield($conn,"targetpath","archives.mail_attachment","where mailid=$messageid");
			$attachname=getAfield($conn,"targetfile","archives.mail_attachment","where mailid=$messageid");
			$Attachments=$attachpath.$attachname;
			$senmail='';
			if($senmail)
			{
				$sendto=getAfield($conn,"sendto","archives.mailsend_det","where mailid=$messageid and inoutbox=1");
				if($sendto)	$toName=getAfield($conn,"loginname","archives.userdetails","where userid=$sendto");	
				
				$fromName=getAfield($conn,"loginname","archives.userdetails","where userid=$CuUid");	
				$replyid=$sendto;if(!$target)$target=$toName;
			}
			else
			{
				$sendto=getAfield($conn,"sendto","archives.mailsend_det","where mailid=$messageid and inoutbox=0");
				if($sendto)	$fromName=getAfield($conn,"loginname","archives.userdetails","where userid=$sendto");	
				$toName=getAfield($conn,"loginname","archives.userdetails","where userid=$CuUid");
				$replyid=$sendto;if(!$target)$target=$toName;
			}
			
			}
		}
		
	$pdf->SetAligns(array('C'));
	$pdf->SetWidths(array(180));
	$pdf->SetFont('Arial','B','10');
	/*$pdf->Row(array("$msubject"),0);
	$pdf->SetFont('Arial','B','11');*/
	$pdf->ln();	
	$pdf->SetFont('Arial','B','8');
	$pdf->SetWidths(array(180));
	$pdf->SetAligns(array('C'));
	$pdf->Row(array("KELERP Mail"));
	$pdf->SetWidths(array(20,160));
	$pdf->SetAligns(array('R','L'));
	$pdf->Row(array("From:", "$fromName"));
	$pdf->Row(array("To:", "$target"));
	$pdf->Row(array("Subject:", "$msubject"));
	$pdf->Row(array("Date :", "$curtime1$curtime2"));
	$pdf->SetWidths(array(190));
	$pdf->SetAligns(array('L'));
	$pdf->MultiCell( 0, 5,$displaymessage, 0);

	//$pdf->Cell(190,100,$displaymessage,1,1,'C');
	//print "s========".$displaymessage;//
	//$pdf->Row(array("$displaymessage"));
	//$pdf->utf8_decode($displaymessage);
	//$pdf->ln();	
	$pdf->SetFont('Arial','BU','9');
	$pdf->SetWidths(array(190));
	$pdf->SetAligns(array('L'));
	//print "s========".$displaymessage;
	$pdf->Row(array("Attachments"));
	$sel_att="select * from archives.mail_attachment where mailid=$messageid";
	$res_att=pg_query($conn,$sel_att);
	if(pg_num_rows($res_att))
	{				  
	  while($row_att=pg_fetch_object($res_att))
	  {
		  $mailattach_id=$row_att->mailattach_id;
		  $attachname=$row_att->targetfile;
		  $attachpath=$row_att->targetpath;
		  $actualname=$row_att->actualfile;
		  if(!$actualname)$actualname=$attachname;
		  $pdf->SetFont('Arial','B','8');
		  $pdf->SetWidths(array(190));
		  $pdf->SetAligns(array('L'));
		  $pdf->Row(array("$actualname"));
	  }
	}
	else
	{
		$pdf->SetFont('Arial','B','8');
		$pdf->SetWidths(array(190));
		$pdf->SetAligns(array('L'));
		$pdf->Row(array("Nil"));
	}
	$pdf->Output('');
	//$pdf->close();
	?>