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
function dbconnect()
{
	$conn=pg_connect("dbname=mcpms user=mcpms password=mcpms@12_3 host=localhost");//localhost210.212.24.5
	//$conn=0;
	//$connection=pg_connect("dbname=agriboard user=agri password=agri host=localhost");//keltron.org
	if(!$conn) 
	{
		print("Connection Failed");
		return 0;
	}
	
	else return($conn);
}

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
				//$return_arr[$i]=$description;
				//$company=getAfield($conn,"comp_id","parameter.company_m","where comp_index=$comp_index");
				//$valu=$description."-".$product_index."-".$ptype."(Company :".$comp_id.")"."/".$fn;
				//$prod_order_index=$product_index.",".$fn;
				//$return_arr[$i]=trim($valu);
				$prod_ord_index=$product_index." ".$fn;
				$tempArray = array("$product_index*$description");
           		// $results[] = $tempArray;
				
				$i++;
			}
			
			// echo json_encode($results);
			
		}
	}

$cars=$tempArray;
function match($val) {
  global $query;
  if (strpos(strtolower($val), $query) !== false) {
    return true;
  }
  else {
    return false;
  }
}

header("Content-type: application/json");

if (!empty($_GET['query'])) {
  $query = strtolower(trim($_GET['query']));
  $out = array_values(array_filter($cars, 'match'));
}
else {
  $out = $cars;
}

$out = array(
    "data" => $out
);

echo json_encode($out);
?>