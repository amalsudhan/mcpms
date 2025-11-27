<?php
if(!isset($_SESSION))  session_start();
include("../Functions/commonfns.php");

// Prevent any output before JSON
error_reporting(E_ALL);
ini_set('display_errors', 0);

/*
 * Script:    DataTables server-side script for PHP and PostgreSQL
 * Copyright: 2010 - Allan Jardine
 * License:   GPL v2 or BSD (3-point)
 */
 
/* * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
 * Easy set variables
 */
 
/* Array of database columns which should be read and sent back to DataTables. Use a space where
 * you want to insert a non-database field (for example a counter or static image)
 */
$aColumns = array( 'id','effective_date','scheme_type','scheme_id','amount','remarks','cancel_flag','id');
 
/* Indexed column (used for fast and accurate table cardinality) */
$sIndexColumn = "id";
 
/* DB table to use */
$sTable = "counter.scheme_amount_receipt";
 
/* Database connection information */
$gaSql['link'] = dbconnect();
 
/*
 * Paging
 */
$sLimit = "";
if ( isset( $_GET['iDisplayStart'] ) && $_GET['iDisplayLength'] != '-1' )
{
    $sLimit = "LIMIT ".intval( $_GET['iDisplayLength'] )." OFFSET ".
        intval( $_GET['iDisplayStart'] );
}
 
/*
 * Ordering
 */
$sOrder = "";
if ( isset( $_GET['iSortCol_0'] ) )
{
    $sOrder = "ORDER BY  ";
    $sortingCols = isset($_GET['iSortingCols']) ? intval($_GET['iSortingCols']) : 0;
    for ( $i=0 ; $i<$sortingCols ; $i++ )
    {
        if ( isset($_GET['bSortable_'.intval($_GET['iSortCol_'.$i])]) && $_GET[ 'bSortable_'.intval($_GET['iSortCol_'.$i]) ] == "true" )
        {
            $sortCol = intval($_GET['iSortCol_'.$i]);
            $sortDir = isset($_GET['sSortDir_'.$i]) && $_GET['sSortDir_'.$i]==='asc' ? 'asc' : 'desc';
            $sOrder .= $aColumns[$sortCol]." ".$sortDir.", ";
        }
    }
     
    $sOrder = substr_replace( $sOrder, "", -2 );
    if ( $sOrder == "ORDER BY" )
    {
        $sOrder = "";
    }
}
 
/*
 * Filtering
 * NOTE This assumes that the field that is being searched on is a string typed field (ie. one
 * on which ILIKE can be used). Boolean fields etc will need a modification here.
 */
$sWhere = "";
if ( isset($_GET['sSearch']) && $_GET['sSearch'] != "" )
{
    $sWhere = "WHERE (";
    for ( $i=0 ; $i<count($aColumns) ; $i++ )
    {
        if ( isset($_GET['bSearchable_'.$i]) && $_GET['bSearchable_'.$i] == "true" )
        {
			$sWhere .="cast(".$aColumns[$i]." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";
        }
    }
    $sWhere = substr_replace( $sWhere, "", -3 );
    $sWhere .= ")";
}
 
/* Individual column filtering */
for ( $i=0 ; $i<count($aColumns) ; $i++ )
{
    if ( isset($_GET['bSearchable_'.$i]) && $_GET['bSearchable_'.$i] == "true" && isset($_GET['sSearch_'.$i]) && $_GET['sSearch_'.$i] != '' )
    {
        if ( $sWhere == "" )
        {
            $sWhere = "WHERE ";
        }
        else
        {
            $sWhere .= " AND ";
        }
        $sWhere .= $aColumns[$i]." ILIKE '%".pg_escape_string($_GET['sSearch_'.$i])."%' ";
    }
}
  
// Default ordering if no sort specified
if ( $sOrder == "" )
{
    $sOrder = "ORDER BY id DESC";
}

$sQuery = "
    SELECT ".str_replace(" , ", " ", implode(", ", $aColumns))."
    FROM   $sTable
    $sWhere
    $sOrder
    $sLimit
";
//echo $sQuery;
$rResult = pg_query( $gaSql['link'], $sQuery );
if(!$rResult) {
    $error = pg_last_error($gaSql['link']);
    echo json_encode(array("error" => "Database error: " . $error));
    exit;
}
 
$sQuery = "
    SELECT $sIndexColumn
    FROM   $sTable
";
$rResultTotal = pg_query( $gaSql['link'], $sQuery );
if(!$rResultTotal) {
    $error = pg_last_error($gaSql['link']);
    echo json_encode(array("error" => "Database error: " . $error));
    exit;
}
$iTotal = pg_num_rows($rResultTotal);
pg_free_result( $rResultTotal );
 
if ( $sWhere != "" )
{
    $sQuery = "
        SELECT $sIndexColumn
        FROM   $sTable
        $sWhere
    ";
    $rResultFilterTotal = pg_query( $gaSql['link'], $sQuery );
    if(!$rResultFilterTotal) {
        $error = pg_last_error($gaSql['link']);
        echo json_encode(array("error" => "Database error: " . $error));
        exit;
    }
    $iFilteredTotal = pg_num_rows($rResultFilterTotal);
    pg_free_result( $rResultFilterTotal );
}
else
{
    $iFilteredTotal = $iTotal;
}
 
/*
 * Output
 */
$sEcho = isset($_GET['sEcho']) ? intval($_GET['sEcho']) : 0;
$output = array(
    "sEcho" => $sEcho,
    "iTotalRecords" => $iTotal,
    "iTotalDisplayRecords" => $iFilteredTotal,
    "aaData" => array()
);
 
while ( $aRow = pg_fetch_array($rResult, null, PGSQL_ASSOC) )
{
    $row = array();
    for ( $i=0 ; $i<count($aColumns) ; $i++ )
    {
		if( $aColumns[$i] == "effective_date")
		{
			$row[] = ($aRow[ $aColumns[$i] ]==null) ? '-' : getdisplaydate($aRow[ $aColumns[$i] ]);
		}
		else if( $aColumns[$i] == "scheme_type")
		{
			$scheme_type = $aRow[$aColumns[$i] ];
			if($scheme_type == '1' || $scheme_type == 1)
			{
				$row[] = 'Local Purchase';
			}
			else if($scheme_type == '2' || $scheme_type == 2)
			{
				$row[] = 'Poor Patient';
			}
			else
			{
				$row[] = $scheme_type ? $scheme_type : '-';
			}
		}
		else if( $aColumns[$i] == "scheme_id")
		{
			$scheme_id = $aRow[$aColumns[$i] ];
			if($scheme_id && $scheme_id != 0)
			{
				$scheme_name=getAfield($gaSql['link'],"cname","parameter.lp_customer_m","where customer_index=$scheme_id");
				$row[]=$scheme_name ? $scheme_name : '-';
			}
			else 
			{
				$row[]='-';
			}
		}
		else if( $aColumns[$i] == "cancel_flag")
		{
			$cancel_flag = $aRow[$aColumns[$i] ];
			$row[] = ($cancel_flag == 1) ? 'Yes' : 'No';
		}
		else if ( $aColumns[$i] == "id" && $i == 7 ) // Last column for actions
        {
            /* Special output formatting for actions column */
			$passstr=$aRow[ 'id' ];
			$passstr1=$aRow[ 'id' ];
			$img_edit="<img src='../images/bedit.png' id=\"img$passstr1\" onclick=\"loadEdit('".$passstr."')\" title='Edit' style='cursor:pointer;'/> ";
			$img_delete="<img src='../images/bdelete.png' id=\"imgdel$passstr1\" onclick=\"confirmDelete('".$passstr."')\" title='Delete' style='cursor:pointer;'/> ";
            $row[] = $img_edit . " " . $img_delete;
        }
		else if ( $aColumns[$i] != ' ' )
        {
            /* General output */
            $row[] = $aRow[ $aColumns[$i] ];
       }
		
    }
    $output['aaData'][] = $row;
}
 
echo json_encode( $output );
 
// Free resultset
pg_free_result( $rResult );
 
// Closing connection
pg_close( $gaSql['link'] );
?>

