<?php
if(!isset($_SESSION))  session_start();
include("../Functions/commonfns.php");
if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
	}
	$counter_indx=8;
	$qry_grid=$_SESSION['qry_grid'];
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
    $aColumns = array( 'product_index','issue_index','issue_id','issue_dep_index','batch_id','expiry_date','qty_issued');
     
    /* Indexed column (used for fast and accurate table cardinality) */
    $sIndexColumn = "issue_dep_index";
     
    /* DB table to use */
    $sTable = "godown.counter_issue_d where product_index IN".$qry_grid;
	
    /* Database connection information */
    /*  $gaSql['user']       = "mcpms";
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
                $sOrder .= $aColumns[ intval( $_GET['iSortCol_'.$i] ) ]."
                    ".($_GET['sSortDir_'.$i]==='asc' ? 'asc' : 'desc').", ";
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
    if ( $_GET['sSearch'] != "" )
    {
        $sWhere = "AND (";
        for ( $i=0 ; $i<count($aColumns) ; $i++ )
        {
            if ( $_GET['bSearchable_'.$i] == "true" )
            {
				if($aColumns[$i]=="product_index")
				{
				  
				  $sWhere .= $aColumns[$i]."  IN(select product_index from parameter.product_m where cast(description as text) ILIKE '%".
					pg_escape_string( $_GET['sSearch'] )."%') OR ";
				}
				elseif($aColumns[$i]=="issue_index")
				{
				   // $issue_index=$aRow[ $aColumns[$i] ];
					//if($issue_index)
					//$issue_date=getAfield($gaSql['link'],"issue_date","godown.counter_issue_m","where  issue_index='$issue_index'");
				 $sWhere .= $aColumns[$i]."  in(select  issue_index from godown.counter_issue_m where cast(issue_date as text) ILIKE '%".
					getdbdate(pg_escape_string( $_GET['sSearch'] ))."%') OR ";
					//echo $sWhere;
				}
				elseif($aColumns[$i]=="expiry_date")
				{
				  $sWhere.="cast(".$aColumns[$i]." as text ) ILIKE '%". getdbexpiry1(pg_escape_string($_GET['sSearch']))."%' OR ";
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
			if ( $aColumns[$i] == "issue_index" )
				{
					$issue_indexnew=$aRow[ "issue_index" ];
				}
			if ($aColumns[$i] =="product_index" )
            {
              	$product_index=$aRow[ $aColumns[$i] ];
				if($product_index)
				$description=getAfield($gaSql['link'],"description","parameter.product_m","where  product_index='$product_index' order by description asc");
				$row[] = $description;
            }
			elseif ( $aColumns[$i] == "issue_index" )
            {
				$issue_index=$aRow[ $aColumns[$i] ];
				if($issue_index)
				$issue_date=getAfield($gaSql['link'],"issue_date","godown.counter_issue_m","where  issue_index='$issue_index'");
				//$dis_issue=getdisplaydate($issue_date);
				$row[] = getdisplaydate($issue_date);
               
            }
			elseif ( $aColumns[$i] == "issue_dep_index" )
            {
				$issue_index=$issue_indexnew;
				if($issue_index)
				$counter_id=getAfield($gaSql['link'],"counter_id","godown.counter_issue_m","where  issue_index='$issue_index'");
				//$dis_issue=getdisplaydate($issue_date);
				$row[] = $counter_id;
               
            }
			elseif ( $aColumns[$i] == "expiry_date" )
            {
				$expiry_date=$aRow[ $aColumns[$i] ];
				//$dis_issue=getdisplaydate($issue_date);
				$row[] = getdisplayexpiry($expiry_date);
               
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