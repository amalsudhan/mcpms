<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();
/*/$date1=$_REQUEST['datep1'];
if($date1)
		$db_from=getdbdate($date1);
$date2=$_REQUEST['datep2'];
if($date2)
		$db_from=getdbdate($date2);
		$sel_counter=$_REQUEST['sel_counter'];

$serch_val=$_REQUEST['serch_val'];
$qry_exahst=$_SESSION['qry_cexhast_rprt'];
$title_exhast=$_SESSION['title_exhast'];*/


$from_date1=$_GET['fdate'];
$to_date1=$_GET['todate'];
if($from_date1)
$from_date=getdbdate($from_date1);
else
$from_date="";

if($to_date1)
$to_date=getdbdate($to_date1);
else
$to_date="";

$type=$_GET['type'];
if($type==1)
	$str=' product';
elseif($type==2)
	$str=' hsn';

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'sales_tax'.".xls");

?>  
<?php
if($type==3)
{
?>
<table border="1">
    <tr>
        <td colspan="6">
            <h1><center>HDS Paying Counter</center></h1>
            <h2><center>Medical College Hospital, Trivandrum</center></h2>
            <h3><center>Sales Tax Report Between <?php echo $from_date1 . " and " . $to_date1; ?></center></h3>
        </td>
    </tr>
    <tr>
        <th>HSN Code</th>
        <th>Quantity</th>
        <th>Amount</th>
        <th>GST %</th>
        <th>Tax Amount</th>
        <th>Total Amount</th>
    </tr>
<?php
$Ex_total_amount = 0;
$total_tax_amount = 0;
$In_total_amount = 0;

// group ONLY by HSN code
$salsql = "
    SELECT
        p.hsn_code AS hsn,
        SUM(sd.quantity) AS total_quantity,
        SUM(sd.quantity * sd.mrp) AS total_amount
    FROM counter.sales_d sd
    JOIN parameter.product_m p ON p.product_id = sd.product_id
    WHERE sd.bill_index IN (
        SELECT bill_index
        FROM counter.sales_m
        WHERE bill_date BETWEEN '$from_date' AND '$to_date'
          AND cancel_flag != 3
          AND (counter_sale_holdstatus IS NULL OR counter_sale_holdstatus = 0)
    )
    GROUP BY p.hsn_code
    ORDER BY p.hsn_code
";

$qry_rslt = pg_query($conn, $salsql);

if (pg_num_rows($qry_rslt)) {
    while ($row = pg_fetch_object($qry_rslt)) {
        $hsncode = trim($row->hsn);
        $qnty = trim($row->total_quantity);
        $sum = trim($row->total_amount);

        // get GST for this HSN (pick any one from products)
          $salsql_gst = "
            SELECT DISTINCT sd.cgst, sd.sgst, sd.igst, sd.ugst
            FROM counter.sales_d sd
            JOIN parameter.product_m p ON p.product_id = sd.product_id
            WHERE p.hsn_code = '$hsncode' and  sd.sgst!=0
              AND sd.bill_index IN (
                SELECT bill_index
                FROM counter.sales_m
                WHERE bill_date BETWEEN '$from_date' AND '$to_date'
                  AND cancel_flag != 3
                  AND (counter_sale_holdstatus IS NULL OR counter_sale_holdstatus = 0)
              )
            LIMIT 1
        ";
        $qry_rslt_gst = pg_query($conn, $salsql_gst);
        $cgst = $sgst = $igst = $ugst = 0;


if (pg_num_rows($qry_rslt_gst) > 0) 
{
    $gstrow = pg_fetch_object($qry_rslt_gst);
    if ($gstrow) {
        $cgst = isset($gstrow->cgst) && $gstrow->cgst !== null ? $gstrow->cgst : 0;
        $sgst = isset($gstrow->sgst) && $gstrow->sgst !== null ? $gstrow->sgst : 0;
        $igst = isset($gstrow->igst) && $gstrow->igst !== null ? $gstrow->igst : 0;
        $ugst = isset($gstrow->ugst) && $gstrow->ugst !== null ? $gstrow->ugst : 0;
    }
}

        $tot_gst = $cgst + $sgst + $igst + $ugst;

        // calculate tax
        $tax = ($sum * $tot_gst) / 100;
        $totamount = $sum + $tax;

        $Ex_total_amount += $sum;
        $total_tax_amount += $tax;
        $In_total_amount += $totamount;

        ?>
        <tr>
            <td><?php echo $hsncode; ?></td>
            <td><?php echo $qnty; ?></td>
            <td><?php echo number_format($sum, 2); ?></td>
            <td><?php echo $tot_gst; ?>%</td>
            <td><?php echo $tax; ?></td>
            <td><?php echo $totamount; ?></td>
        </tr>
        <?php
    }
}
?>
<tr>
    <td><b>Total</b></td>
    <td></td>
    <td><b><?php echo number_format($Ex_total_amount, 2); ?></b></td>
    <td></td>
    <td><b><?php echo $total_tax_amount; ?></b></td>
    <td><b><?php echo $In_total_amount; ?></b></td>
</tr>
</table>


<?php

}
else
{
?>
<table border="1">
    <tr>
        <td colspan="7"><h1 style="text-align:center;">HDS Paying Counter</h1></td>
    </tr>
    <tr>
        <td colspan="7"><h2 style="text-align:center;">Medical College Hospital, Trivandrum</h2></td>
    </tr>
    <tr>
        <td colspan="7"><h3 style="text-align:center;">
            <?php echo "Sales Tax Report Between ".$from_date1." and ".$to_date1; ?>
        </h3></td>
    </tr>
    <tr>
        <th>HSN Code</th>
        <th>Product Name</th>
        <th>Sale Qty</th>
        <th>Amount</th>
        <th>GST %</th>
        <th>Tax Amount</th>
        <th>Total Amount</th>
    </tr>

<?php

$Ex_total_amount = 0;
$total_tax_amount = 0;
$In_total_amount = 0;
$sum1 = 0;

$from_date_safe = pg_escape_string($conn, $from_date);
$to_date_safe = pg_escape_string($conn, $to_date);

$salsql = "
    SELECT
        DISTINCT a.product_id,
        SUM(a.quantity * a.mrp) AS sum,
        SUM(a.quantity) AS sales,
        a.mrp,
        p.description AS product,
        p.hsn_code AS hsn
    FROM
        counter.sales_d a
    LEFT JOIN
        parameter.product_m p ON p.product_id = a.product_id
    WHERE
        a.bill_index IN (
            SELECT bill_index FROM counter.sales_m
            WHERE bill_date BETWEEN '$from_date_safe' AND '$to_date_safe'
            AND cancel_flag != 3
            AND (counter_sale_holdstatus IS NULL OR counter_sale_holdstatus = 0)
        )
    GROUP BY a.product_id, a.mrp, p.description, p.hsn_code
    ORDER BY $str
";

$qry_rslt = pg_query($conn, $salsql);

if(pg_num_rows($qry_rslt)) {
    while($row = pg_fetch_object($qry_rslt)) {
        $product_id = trim($row->product_id);
        $description = trim($row->product);
        $qnty = trim($row->sales);
        $hsncode = trim($row->hsn);
        $mrp = trim($row->mrp);
        $sum = trim($row->sum);

        $sum1 += $sum;

        // get GST rates
        $gstsql = "
            SELECT cgst, sgst, igst, ugst
            FROM counter.sales_d
            WHERE product_id = '$product_id' AND mrp = '$mrp'
            AND bill_index IN (
                SELECT bill_index FROM counter.sales_m
                WHERE bill_date BETWEEN '$from_date_safe' AND '$to_date_safe'
                AND cancel_flag != 3
                AND (counter_sale_holdstatus IS NULL OR counter_sale_holdstatus = 0)
            )
            ORDER BY bill_index DESC
            LIMIT 1
        ";
        $gst_rslt = pg_query($conn, $gstsql);

        $tot_gst = 0;

        if(pg_num_rows($gst_rslt)) {
            $gst_row = pg_fetch_object($gst_rslt);
            $tot_gst = $gst_row->cgst + $gst_row->sgst + $gst_row->igst + $gst_row->ugst;
        }

        // tax calculation — NO ROUNDING
        $tax = ($sum * $tot_gst) / 100;
        $total_tax_amount += $tax;
        $totamount = $sum + $tax;

        $Ex_total_amount += $sum;
        $In_total_amount += $totamount;

        ?>
        <tr>
            <td><?php echo $hsncode; ?></td>
            <td><?php echo $description; ?></td>
            <td><?php echo $qnty; ?></td>
            <td><?php echo $sum; ?></td>
            <td><?php echo $tot_gst; ?></td>
            <td><?php echo $tax; ?></td>
            <td><?php echo $totamount; ?></td>
        </tr>
        <?php
    }
}
?>

<tr>
    <td></td>
    <td></td>
    <td></td>
    <td><?php echo $Ex_total_amount; ?></td>
    <td></td>
    <td><?php echo $total_tax_amount; ?></td>
    <td><?php echo $In_total_amount; ?></td>
</tr>
</table>
<?php } ?>