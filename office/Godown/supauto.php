<?php

/*$cars = array(
    'Acura',
    'Audi',
    'BMW',
    'Buick',
    'Cadillac',
    'Chevrolet',
    'Chrysler',
    'Citroen',
    'Dodge',
    'Eagle',
    'Ferrari',
    'Ford',
    'General Motors',
    'GMC',
    'Honda',
    'Hummer',
    'Hyundai',
    'Infiniti',
    'Isuzu',
    'Jaguar',
    'Jeep',
    'Kia',
    'Lamborghini',
    'Land Rover',
    'Lexus',
    'Lincoln',
    'Lotus',
    'Mazda',
    'Mercedes-Benz',
    'Mercury',
    'Mitsubishi',
    'Nissan',
    'Oldsmobile',
    'Peugeot',
    'Pontiac',
    'Porsche',
    'Regal',
    'Renault',
    'Saab',
    'Saturn',
    'Seat',
    'Skoda',
    'Subaru',
    'Suzuki',
    'Toyota',
    'Volkswagen',
    'Volvo'
);*/
if(!isset($_SESSION))  session_start();
 include("../Functions/commonfns.php");
//include("../Functions/dbconns.php");


/*function dbconnectauto()
{
	$conn=pg_connect("dbname=mcpms user=mcpms password=kel#pms*5634 host=localhost");//localhost210.212.24.5
	//$conn=0;
	//$connection=pg_connect("dbname=agriboard user=agri password=agri host=localhost");//keltron.org
	if(!$conn) 
	{
		print("Connection Failed");
		return 0;
	}
	
	else return($conn);
}*/

 $conn=dbconnect();
$term=trim($_GET['query']);
$query=$term;
$s = $_GET['s']; 
//$sup_id=$_GET['supplier_id'];
$fn =$_REQUEST['order_index'];

if($term)
	{
		$strup = strtoupper($term);
		$strlw = strtolower($term);
		$strfir = ucfirst($term); 
		$return_arr = array();
		
		//$SQR=pg_query($conn,"select description,ptype,product_index,comp_id from parameter.product_m where(description like '$strup%' or description like '$strlw%' or description like '$strfir%') and comp_index in 
		//(select comp_index from parameter.supplier_d where sup_index=$sup_index)");
		$q="select * from parameter.product_m where (description like '$strup%' or description like '$strlw%' or description like '$strfir%')  and product_index in
			(select distinct(product_index) from godown.godown_order_d where order_index='$fn')";
		// and product_index in
			///(select distinct(product_index) from godown.godown_order_d where order_index='$fn')");
		
		$SQR=pg_query($conn,$q);
		if($SQR)
		{
			//$return_arr[0]="--Already Existed--";
			$i=0;
			while($rows=pg_fetch_object($SQR))
			{
				//$valu=$rows->description;
				$product_index=$rows->product_index;
				$description=$rows->description;
				$ptype=$rows->ptype;
				$comp_id=$rows->comp_id;
				$quantity_ordered=getAfield($conn,"quantity","godown.godown_order_d","where product_index='$product_index' and order_index='$fn'");
				$pack_qty=getAfield($conn,"pack","godown.purchase_invoice_d","where order_index='$fn' and product_index = $product_index ");
				$quantity_recvd=getAfield($conn,"sum(qty)","godown.purchase_invoice_d","where order_index='$fn' and product_index = $product_index ");
				$totquantity_recvd=$quantity_recvd*$pack_qty;
				$balance_qty=$quantity_ordered - $totquantity_recvd;
				if($balance_qty>0)
				{
				$prod_ord_index=$product_index." ".$fn;
				//$tempArray = array("id:$product_index","desc:$description");
				//$tempArray = array("$product_index","$description");
				$tempArray = array("$product_index*$description*$fn");
				//$pid="<input type='text' name='pid$i' id='pid$i' value=$product_index>";
				//$tempArray = array("$pid,$description");//$product_index*
           		 $results[] = $tempArray;
				}
				$i++;
			}
			// $cars=$results;
			//$cars=$tempArray;
			
			/*$out = array(
			"data" => $results
			);

			echo json_encode($out);*/

		}
	}


/*function match($val) {
 $query=$_SESSION['query'];
 //$query=$_GET['query'];
 
  if (strpos(strtolower($val), $query) !== false) {
    return true;
  }
  else {
    return false;
  }
}

//header("Content-type: application/json");
if (!empty($_GET['query'])) {
$query = strtolower(trim($_GET['query']));
$_SESSION['query']=$query;
$out = array_values(array_filter($cars,'match'));
}
else {
$out = $cars;
}

$out = array(
"data" => $out
);
*/
$out = array(
"data" => $results
);
echo json_encode($out);
?>