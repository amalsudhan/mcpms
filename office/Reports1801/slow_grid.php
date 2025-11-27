<?php
if(!isset($_SESSION))  session_start();
include("../Functions/commonfns.php");
if($UsrOffiId==3)
{
$counter_indx=$_SESSION['counter_id'];
}
$qry_grid=$_SESSION['slowquery_grid'];
$slowqry_grid1=$_SESSION['groupquery_grid'];
$rad_sel= $_SESSION['rad_sel'];
	//echo $qry_grid;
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
	 if($rad_sel==1||$rad_sel==2)
	 {
      $aColumns = array('product_index','batch_id','mrp','sum(quantity) as total');
	  /* Indexed column (used for fast and accurate table cardinality) */
      $sIndexColumn = "bill_dep_index";
     
     /* DB table to use */
      $sTable = "counter.sales_d ".$qry_grid;
     }
	 else
	 {
	    $aColumns = array('product_index','batch_id','sel_price as mrp','stock_godown_m_index');
	   /* Indexed column (used for fast and accurate table cardinality) */
        $sIndexColumn = "stock_godown_m_index";
       /* DB table to use */
       $sTable = "godown.stock_godown_m ".$qry_grid;
	 }
    /* Database connection information */
    /* $gaSql['user']       = "mcpms";
    $gaSql['password']   = "mcpms@12_3";
    $gaSql['db']         = "mcpms";
    $gaSql['server']     = "localhost";
    /* * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
     * If you just want to use the basic configuration for DataTables with PHP server-side, there is
     * no need to edit below this line
     */
    /*
     * DB connection
     */
   /* $gaSql['link'] = pg_connect(
        " host=".$gaSql['server'].
        " dbname=".$gaSql['db'].
        " user=".$gaSql['user'].
        " password=".$gaSql['password']
    ) or die('Could not connect: ' . pg_last_error());
    /*
     * Paging
     */
    $gaSql['link'] =dbconnect();
    $sLimit = "";
    if ( isset( $_GET['iDisplayStart'] ) && $_GET['iDisplayLength'] != '-1' )
    {
        $sLimit = "LIMIT ".intval( $_GET['iDisplayLength'] )." OFFSET ".
            intval( $_GET['iDisplayStart'] );
    }
    /*
     * Ordering
     */
    if ( isset( $_GET['iSortCol_0'] ) )
    {
        $sOrder = "ORDER BY  ";
        for ( $i=0 ; $i<intval( $_GET['iSortingCols'] ) ; $i++ )
        {
            if ( $_GET[ 'bSortable_'.intval($_GET['iSortCol_'.$i]) ] == "true" )
            {
			   if($rad_sel==1)
	           { 
                if($aColumns[i]="total")
				{
					$sOrder .= "total  ".($_GET['sSortDir_'.$i]==='asc' ? 'asc' : 'desc').", ";
					$aColumns[i]="";
				}
				else
				{
					$sOrder .= $aColumns[ intval( $_GET['iSortCol_'.$i] ) ]."
                    ".($_GET['sSortDir_'.$i]==='asc' ? 'asc' : ' desc ').", ";
				}
			}
			else  if($rad_sel==2)
	         { 
                if($aColumns[i]="total")
				{
					$sOrder .= "total  ".($_GET['sSortDir_'.$i]==='desc' ? 'desc' : 'asc').", ";
					$aColumns[i]="";
				}
				else
				{
					$sOrder .= $aColumns[ intval( $_GET['iSortCol_'.$i] ) ]."
                    ".($_GET['sSortDir_'.$i]==='asc' ? 'asc' : ' desc ').", ";
				}
            }
        }
         
        $sOrder = substr_replace( $sOrder, "", -2 );
        if ( $sOrder == "ORDER BY" )
        {
            $sOrder = "";
        }
    }
	}
    /*
     * Filtering
     * NOTE This assumes that the field that is being searched on is a string typed field (ie. one
     * on which ILIKE can be used). Boolean fields etc will need a modification here.
     */
    $sWhere = "";
    if ( $_GET['sSearch'] != "" )
    {
        $sWhere = "AND (";
        for ( $i=0 ; $i<count($aColumns) ; $i++ )
        {
            if ( $_GET['bSearchable_'.$i] == "true" )
            {
				if($aColumns[$i]=="product_index")
				{
				  $sWhere .= $aColumns[$i]."  IN(select product_index from parameter.product_m 
				  where cast(description as text) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%') OR ";
				}
				if($aColumns[$i]=="sel_price as mrp")
				{
				  $sWhere .= "  sel_price  IN(select sel_price from godown.stock_godown_m
				  where cast(sel_price as text) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%') OR ";
				}
				else
				{
				  $sWhere .="cast(".$aColumns[$i]." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";
				}
            }
        }
        $sWhere = substr_replace( $sWhere, "", -3 );
        $sWhere .= ")";
    }
     
    /* Individual column filtering */
    for ( $i=0 ; $i<count($aColumns) ; $i++ )
    {
        if ( $_GET['bSearchable_'.$i] == "true" && $_GET['sSearch_'.$i] != '' )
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
	$sWhere .=$slowqry_grid1;
	if($rad_sel==1||$rad_sel==2)
	{
	 $aColumns=array_values(array_diff($aColumns,array("null","")));
	}
    $sQuery = "
        SELECT ".str_replace(" , ", " ", implode(", ", $aColumns))."
        FROM   $sTable
        $sWhere
        $sOrder
        $sLimit
    ";
	//echo $sQuery;
    $rResult = pg_query( $gaSql['link'], $sQuery ) or die(pg_last_error());
    $sQuery = "
        SELECT $sIndexColumn
        FROM   $sTable
    ";
	//echo $sQuery;
    $rResultTotal = pg_query( $gaSql['link'], $sQuery ) or die(pg_last_error());
    $iTotal = pg_num_rows($rResultTotal);
    pg_free_result( $rResultTotal );
    if ( $sWhere != "" )
    {
        $sQuery = "
            SELECT $sIndexColumn
            FROM   $sTable
            $sWhere
        ";
        $rResultFilterTotal = pg_query( $gaSql['link'], $sQuery ) or die(pg_last_error());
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
    $output = array(
        "sEcho" => intval($_GET['sEcho']),
        "iTotalRecords" => $iTotal,
        "iTotalDisplayRecords" => $iFilteredTotal,
        "aaData" => array()
    );
    while ( $aRow = pg_fetch_array($rResult, null, PGSQL_ASSOC) )
    {
        $row = array();
        for ( $i=0 ; $i<count($aColumns) ; $i++ )
        {
		  if($rad_sel==1||$rad_sel==2)
	      {
		    if($aColumns[$i] == "sum(quantity) as total" )
			 {
			 	$row[]=$aRow['total'];
			 }
			 else if($aColumns[$i] == "product_index" )
			 {
			 	$product_index=$aRow['product_index'];
				$desc=getAfield($gaSql['link'],"description","parameter.product_m","where product_index=$product_index");
				$row[]=$desc;
			 }
            elseif( $aColumns[$i] != ' ' )
            {
                 $row[] = $aRow[ $aColumns[$i] ];
            }
		}
		else
		{
			 if($aColumns[$i]=="product_index" )
			 {
			 	$product_index=$aRow['product_index'];
				$desc=getAfield($gaSql['link'],"description","parameter.product_m","where product_index=$product_index");
				$row[]=$desc;
			 }
			 else if($aColumns[$i] =="sel_price as mrp" )
			 {
			 	$row[]=$aRow['mrp'];
			 }
			 else if($aColumns[$i] =="stock_godown_m_index" )
			 {
			 	$row[]=0;
			 }
            elseif( $aColumns[$i] != ' ' )
            {
                 $row[] = $aRow[ $aColumns[$i] ];
            }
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