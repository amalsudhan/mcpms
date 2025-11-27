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

    $sql="SELECT * FROM manualdebitnote.debit_note WHERE id=$debit_index";
    $exc=pg_query($conn,$sql);
    $rows=pg_fetch_object($exc);
    $supplier_index=$rows->supplier_index;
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
header("Content-Disposition: attachment; filename=".'debit_note_excel'.".xls");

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
            padding: 3px;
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
                <td colspan="12" align="center"><h2>Community Pharmacy Services (Paying Counter)</h2></td>
            </tr>
            <tr>
                <td colspan="12" align="center"><h3><?php echo $title; ?></h3></td>
            </tr>
            <tr>
                <td colspan="12" align="center"><h3>Tel: +91 0471-2443850</h3></td>
            </tr>
            <tr>
                <td colspan="12" align="center"><h3>GSTIN:-32AABTT9657R1ZK</h3></td>
            </tr>
            <tr>
                <td colspan="12" align="center">&nbsp;</td>
            </tr>
            <tr>
                <td colspan="12" align="center"><b>DEBIT NOTE</b></td>
            </tr>
            <tr>
                <td colspan="12" align="left"><b>INVOICE TO (DETAILS OF RECEIVER)</b></td>
            </tr>
            <tr>
                <td colspan="3"><?php echo $sup_name; ?></td>
                <td colspan="2"><b>GST No</b></td>
                <td colspan="3"><?php echo $sup_gst; ?></td>
                <td colspan="2"><b>Debit Note No</b></td>
                <td colspan="2"><?php echo $debit_noteno; ?></td>
            </tr>
            <tr>
                <td colspan="3">&nbsp;</td>
                <td colspan="2"><b>State: Kerala</b></td>
                <td ></td>
                <td><b>Date of Issue</b></td>
                <td><?php echo $debit_notedate; ?></td>
            </tr>
            <tr>
                <td colspan="3">&nbsp;</td>
                <td><b>State Code: 32</b></td>
                <td></td>
                <td><b>Invoice No</b></td>
                <td><?php echo $invoiceno; ?></td>
            </tr>
            <tr>
                <td colspan="3"><b>DETAILS OF DELIVER TO</b></td>
                <td></td>
                <td><b>Date of Invoice</b></td>
                <td><?php echo $invoicedate; ?></td>
            </tr>
            <tr>
                <td colspan="3">Paying Counter</td>
                <td><b>GST No</b></td>
                <td><?php echo "32AABTT9657R1ZK"; ?></td>
            </tr>
            <tr>
                <td colspan="3">Medical College Hospital</td>
                <td><b>State</b></td>
                <td><?php echo "Kerala"; ?></td>
            </tr>
            <tr>
                <td colspan="3">Thiruvananthapuram 695011</td>
                <td><b>State Code</b></td>
                <td><?php echo "32"; ?></td>
            </tr>
            <tr>
                <td colspan="12">&nbsp;</td>
            </tr>
            <tr>
                <th>SL.No.</th>
                <th>Description of Product</th>
                <th>HSN Code</th>
                <th>Qty</th>
                <th>Rate</th>
                <th>Amount</th>
                <th>Taxable value</th>
                <th colspan="2">CGST</th>
                <th colspan="2">SGST</th>
                <th>Total</th>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>Rate</td>
                <td>Amount</td>
                <td>Rate</td>
                <td>Amount</td>
                <td></td>
            </tr>

            <?php
            $sl = 1;
            $subqry = "SELECT * FROM manualdebitnote.debit_note_d WHERE debit_note_index=$debit_index";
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
                $tot_qty += $qty;
                $tot_amount += $amount;
                $tot_taxable += $taxable_value;
                $tot_cgst += $cgst_amount;
                $tot_sgst += $sgst_amount;
                $netamount += $total_amount;
                $net_round=round($netamount);
            ?>
                <tr>
                    <td><?php echo $sl; ?></td>
                    <td><?php echo $description; ?></td>
                    <td><?php echo $hsn; ?></td>
                    <td><?php echo $qty; ?></td>
                    <td><?php echo $sr; ?></td>
                    <td><?php echo $amount; ?></td>
                    <td><?php echo $taxable_value; ?></td>
                    <td><?php echo $cgst_rate; ?></td>
                    <td><?php echo $cgst_amount; ?></td>
                    <td><?php echo $sgst_rate; ?></td>
                    <td><?php echo $sgst_amount; ?></td>
                    <td><?php echo $total_amount; ?></td>
                </tr>
            <?php
                $sl++;
            }
            ?>
            <tr>
                <td colspan="3"><b>Total</b></td>
                <td><?php echo $tot_qty; ?></td>
                <td></td>
                <td><?php echo $tot_amount; ?></td>
                <td><?php echo $tot_taxable; ?></td>
                <td></td>
                <td><?php echo $tot_cgst; ?></td>
                <td></td>
                <td><?php echo $tot_sgst; ?></td>
                <td><?php echo $netamount; ?></td>
            </tr>
            <tr>
                <td colspan="6"><b><?php echo $net = convertToWords($net_round); ?></b></td>
                <td colspan="4"><b>Total Taxable Amt</b></td>
                <td colspan="2"><b><?php echo $tot_taxable; ?></b></td>
            </tr>
            <tr>
                <td colspan="6"><b></b></td>
                <td colspan="4"><b>Total GST</b></td>
                <td colspan="2"><b><?php echo $tot_cgst + $tot_sgst; ?></b></td>
            </tr>
            <tr>
                <td colspan="6"><b></b></td>
                <td colspan="4"><b>Invoice Total</b></td>
                <td colspan="2"><b><?php echo ($net_round); ?></b></td>
            </tr>
            <tr>
                <td colspan="12"><b>Remarks: <?php echo $remarks; ?></b></td>
            </tr>
            <tr>
                <td colspan="6"><b>Bank Details</b></td>
                <td colspan="4"></td>
                <td colspan="2"></td>
            </tr>
            <tr>
                <td colspan="6"><b>Bank Name</b>: <?php echo $bankname; ?></td>
                <td colspan="4"></td>
                <td colspan="2"></td>
            </tr>
            <tr>
                <td colspan="6"><b>Bank A/C</b>: <?php echo $accountnumber; ?></td>
                <td colspan="4"></td>
                <td colspan="2"></td>
            </tr>
            <tr>
                <td colspan="6"><b>Bank IFSC</b>: <?php echo $ifsccode; ?></td>
                <td colspan="4"></td>
                <td colspan="2"></td>
            </tr>
            <tr>
                <td colspan="6"><b>Terms & Conditions</b>: </td>
                <td colspan="4"></td>
                <td colspan="2" align="right"><?php echo $created_user.$created_designation;?></td>
            </tr>
        </table>
    </div>
</body>
</html>
