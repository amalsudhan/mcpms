<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();
$refqry=$_SESSION['ref_qry'];
$title="Medical College Hospital - 695011, Kerala";//$_SESSION['title'];
$counter=$_SESSION['counter'];
$shift_sel=$_SESSION['shift']; 
$fdate = $_SESSION['fdate'];
$tdate=$_SESSION['tdate'];
$select=$_SESSION['pselect'];
$debit_index=$_GET['id'];

function convertToWords($number) {
    $words = array(
        '0' => '', '1' => 'one', '2' => 'two', '3' => 'three',
        '4' => 'four', '5' => 'five', '6' => 'six', '7' => 'seven',
        '8' => 'eight', '9' => 'nine', '10' => 'ten', '11' => 'eleven',
        '12' => 'twelve', '13' => 'thirteen', '14' => 'fourteen',
        '15' => 'fifteen', '16' => 'sixteen', '17' => 'seventeen',
        '18' => 'eighteen', '19' => 'nineteen', '20' => 'twenty',
        '30' => 'thirty', '40' => 'forty', '50' => 'fifty',
        '60' => 'sixty', '70' => 'seventy', '80' => 'eighty',
        '90' => 'ninety'
    );

    $levels = array(
        '', 'thousand', 'million', 'billion', 'trillion', 'quadrillion'
    );

    // Split the number into rupees and paise parts
    $parts = explode('.', number_format($number, 2, '.', ''));
    $rupees = intval($parts[0]);
    $paise = intval($parts[1]);

    $rupeesInWords = convertIntegerToWords($rupees, $words, $levels);
    $paiseInWords = convertIntegerToWords($paise, $words, $levels);

    $result = ucfirst(trim($rupeesInWords)) . ' rupees';

    if ($paise > 0) {
        $result .= ' and ' . trim($paiseInWords) . ' paise';
    }

    return $result;
}

function convertIntegerToWords($number, $words, $levels) {
    if ($number == 0) {
        return '';
    }

    $number = str_pad($number, ceil(strlen($number) / 3) * 3, '0', STR_PAD_LEFT);
    $parts = str_split($number, 3);

    $wordParts = array();
    foreach ($parts as $index => $part) {
        $hundreds = intval($part[0]);
        $tens = intval($part[1]);
        $units = intval($part[2]);

        $wordsArray = array();

        if ($hundreds > 0) {
            $wordsArray[] = $words[$hundreds] . ' hundred';
        }

        if ($tens > 1) {
            $wordsArray[] = $words[$tens * 10];
            if ($units > 0) {
                $wordsArray[] = $words[$units];
            }
        } else {
            $wordsArray[] = $words[$tens * 10 + $units];
        }

        if (!empty($wordsArray)) {
            $wordParts[] = implode(' ', $wordsArray) . ' ' . $levels[count($parts) - $index - 1];
        }
    }

    return implode(' ', $wordParts);
}

if($debit_index) {

    $sql="SELECT * FROM manualdebitnote.godown_debit_note WHERE id=$debit_index";
    $exc=pg_query($conn,$sql);
    $rows=pg_fetch_object($exc);
    $supplier_index=$rows->supplier_index;
    $supplier_address=$rows->supplier_address; 	
    if($supplier_index) {
       // $sup_name=getAfield($conn,"sup_id","parameter.supplier_m","WHERE sup_index =$supplier_index");
       $sup_name=getAfield($conn,"supplier_name","parameter.supplier_m","WHERE sup_index =$supplier_index");
        $sup_gst=getAfield($conn,"gst_number","parameter.supplier_m","WHERE sup_index =$supplier_index");
    }
    $created_user_id=$rows->userid;
    if($created_user_id!=4) //4 is admin
    {
        $created_user=getAfield($conn,"employeename","security.userdetails","WHERE userid =$created_user_id");
        $created_desigid=getAfield($conn,"designation","security.userdetails","WHERE userid =$created_user_id");
        if($created_desigid) 
        {
            $created_designation=getAfield($conn,"designation","security.designation","WHERE desigid =$created_desigid");
            if($created_designation) $created_designation="($created_designation)"; else $created_designation="";
        }
    }
    else $created_user="";


    $debit_noteno=$rows->debit_noteno;
    $debit_notedate=$rows->debit_notedate;
    $debit_notedate=getdisplaydate($debit_notedate);

    $invoiceno=$rows->invoiceno;
    $invoicedate=$rows->invoicedate;
    $invoicedate=getdisplaydate($invoicedate);

    $accountnumber=$rows->accountnumber;
    $bankname=$rows->bankname;
    $ifsccode=$rows->ifsccode;
    $remarks=$rows->remarks;
}

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'godown_debit_note_excel'.".xls");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debit Note</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 10mm; /* Adjust the margin if needed */
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .container {
            width: 100%; /* Ensure it uses the full width available */
            padding: 10mm; /* Internal padding */
            box-sizing: border-box; /* Include padding in the width calculation */
        }

        table {
            width: 100%;
        }

        th, td {
            border: 1px solid #000;
            padding: 2px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <div class="container">
        <table>
            <tr>
                <td colspan="17" align="center"><h2>Community Pharmacy Services (Paying Counter)</h2></td>
            </tr>
            <tr>
                <td colspan="17" align="center"><h3><?php echo $title; ?></h3></td>
            </tr>
            <tr>
                <td colspan="17" align="center"><h3>Tel: +91 0471-2443850</h3></td>
            </tr>
            <tr>
                <td colspan="17" align="center"><h3>GSTIN:-32AABTT9657R1ZK</h3></td>
            </tr>
            <tr>
                <td colspan="17" align="center">&nbsp;</td>
            </tr>
            <tr>
                <td colspan="17" align="center"><b>DEBIT NOTE</b></td>
            </tr>
            <tr>
                <td colspan="17" align="left"><b>INVOICE TO (DETAILS OF RECEIVER)</b></td>
            </tr>
            <tr>
                <td colspan="4"><?php echo $sup_name .$supplier_address; ?></td>
                <td colspan="3"><b>GST No:</b><?php echo $sup_gst; ?></td>
                <td colspan="10">DB No:<?php echo $debit_noteno; ?></td>
                
            </tr>
            <tr>
                <td colspan="4">&nbsp;</td>
                <td colspan="3"><b>State: Kerala</b></td>
                <td colspan="10">Date of Issue:<?php echo $debit_notedate; ?></td>
                
            </tr>
            <tr>
                <td colspan="4">&nbsp;</td>
                <td colspan="3" ><b>State Code: 32</b></td>
                <td colspan="10">Invoice No:<?php echo $invoiceno; ?></td>
               
            </tr>
            <tr>
                <td colspan="4"><b>DETAILS OF DELIVER TO</b></td>
                <td colspan="3"></td>
                <td colspan="10">Date of Invoice:<?php echo $invoicedate; ?></td>
               
            </tr>
            <tr>
                <td colspan="4">Paying Counter</td>
                <td><b>GST No</b></td>
                <td colspan="12"><?php echo "32AABTT9657R1ZK"; ?></td>
            </tr>
            <tr>
                <td colspan="4">Medical College Hospital</td>
                <td><b>State</b></td>
                <td colspan="12"><?php echo "Kerala"; ?></td>
            </tr>
            <tr>
                <td colspan="4">Thiruvananthapuram 695011</td>
                <td><b>State Code :32</b></td>
                <td colspan="12" ></td>
            </tr>
            <tr>
                <td colspan="17">&nbsp;</td>
            </tr>
            <tr>
                <th align="center">SN</th>
                <th  align="center">Description of Product</th>
                <th  align="center">HSN Code</th>
                <th  align="center">UOM</th>
                <th  align="center">Batch</th>
                <th  align="center">Exp</th>

                <th  align="center">Qty</th>
                <th  align="center">Rate</th>
                <th  align="center">DIS Val</th>
                <th  align="center">Amount</th>
                <th  align="center">Taxable value</th>
                <th colspan="2"  align="center">CGST</th>
                <th colspan="2"  align="center">SGST</th>
                <th  align="center">Total</th>
                <th  align="center">Remarks</th>
            </tr>
            <tr>
            <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td  align="center">Rate</td>
                <td  align="center">Amount</td>
                <td  align="center">Rate</td>
                <td  align="center">Amount</td>
                <td></td>
                <td></td>
            </tr>

            <?php
            $sl = 1;
            $subqry = "SELECT * FROM manualdebitnote.godown_debit_note_d WHERE debit_note_index=$debit_index";
            $pdfqry = pg_query($conn, $subqry);
            $tot_qty = 0;
            $tot_amount = 0;
            $tot_taxable = 0;
            $tot_cgst = 0;
            $tot_sgst = 0;
            $netamount = 0;
            while ($row = pg_fetch_object($pdfqry)) {
                $id = $row->id;
                $product_index = $row->product_index;
                
                if ($product_index) {
                    $description = getAfield($conn, "description", "parameter.product_m", "WHERE product_index='$product_index'");
                }
                
                $hsn = $row->hsn;
                $qty = $row->qty;
                $sr = $row->sr;
                $amount = $row->amount;
                $taxable_value = $row->taxable_value;
                $cgst_rate = $row->cgst_rate;
                $cgst_amount = $row->cgst_amount;
                $sgst_rate = $row->sgst_rate;
                $sgst_amount = $row->sgst_amount;
                $total_amount = $row->total_amount;

                $uom = $row->uom;
                $discount = $row->discount;
                $expiry_date = $row->expiry_date;

                if($expiry_date) //$disp_expiry_date=getdisplaydate($expiry_date);
                $disp_expiry_date=date('m/Y',strtotime($expiry_date));
                $remarks = $row->remarks;
                $batch = $row->batch;
                $discount_amount = $row->discount_amount;


                $tot_qty += $qty;
                $tot_amount += $amount;
                $tot_taxable += $taxable_value;
                $tot_cgst += $cgst_amount;
                $tot_sgst += $sgst_amount;
                $netamount += $total_amount;
            ?>
                <tr>
                    <td><?php echo $sl; ?></td>
                    <td><?php echo $description; ?></td>
                    <td><?php echo $hsn; ?></td>

                    <td><?php echo $uom; ?></td>
                    <td><?php echo $batch; ?></td>
                    <td><?php echo $disp_expiry_date; ?></td>

                    <td><?php echo $qty; ?></td>
                    <td><?php echo $sr; ?></td>
                    <td><?php echo $discount_amount; ?></td>
                    
                    <td><?php echo $amount; ?></td>
                    <td><?php echo $taxable_value; ?></td>
                    <td><?php echo $cgst_rate; ?></td>
                    <td><?php echo $cgst_amount; ?></td>
                    <td><?php echo $sgst_rate; ?></td>
                    <td><?php echo $sgst_amount; ?></td>
                    <td><?php echo $total_amount; ?></td>
                    <td style="word-wrap: break-word; max-width: 50px;"><?php echo $remarks; ?></td>
                </tr>
            <?php
                $sl++;
            }
            ?>
            <tr>
                <td colspan="6" align="center"><b>Total</b></td>
                <td><?php echo $tot_qty; ?></td>
                <td></td>
                <td></td>
                <td><?php echo $tot_amount; ?></td>
                <td><?php echo $tot_taxable; ?></td>
                <td></td>
                <td><?php echo $tot_cgst; ?></td>
                <td></td>
                <td><?php echo $tot_sgst; ?></td>
                <td><?php echo $netamount; ?></td>
                <td></td>
            </tr>
            <tr>
                <td colspan="11"></td>
                <td colspan="4"><b>Total Taxable Amt</b></td>
                <td  ><b><?php echo $tot_taxable; ?></b></td>
                <td  ></td>
            </tr>
            <tr>
                <td colspan="11"><b></b></td>
                <td colspan="4"><b>Total GST</b></td>
                <td><b><?php echo $tot_cgst + $tot_sgst; ?></b></td>
                <td></td>
            </tr>
            <tr>
                <td colspan="11"><b><?php echo $net = convertToWords($netamount); ?></b></td>
                <td colspan="4"><b>Invoice Total</b></td>
                <td><b><?php echo $netamount; ?></b></td>
                <td ></td>
            </tr>
            <!-- <tr>
                <td colspan="12"><b>Remarks: <?php //echo $remarks; ?></b></td>
            </tr> -->
            <tr>
                <td colspan="6"><b>Bank Details</b></td>
                <td colspan="4"></td>
                <td colspan="7"></td>
            </tr>
            <tr>
                <td colspan="6"><b>Bank Name</b>: <?php echo $bankname; ?></td>
                <td colspan="4"></td>
                <td colspan="7"></td>
            </tr>
            <tr>
                <td colspan="6"><b>Bank A/C</b>: <?php echo $accountnumber; ?></td>
                <td colspan="4"></td>
                <td colspan="7"></td>
            </tr>
            <tr>
                <td colspan="6"><b>Bank IFSC</b>: <?php echo $ifsccode; ?></td>
                <td colspan="4"></td>
                <td colspan="7"></td>
            </tr>
            <tr>
                <td colspan="6"><b>Terms & Conditions</b>: </td>
                <td colspan="4"></td>
                <td colspan="7" align="right"><?php echo $created_user.$created_designation;?></td>
            </tr>
        </table>
    </div>
</body>
</html>
