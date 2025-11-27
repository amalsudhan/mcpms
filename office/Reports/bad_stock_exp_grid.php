<?php
if(!isset($_SESSION))  session_start();
include("../Functions/commonfns.php");
if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	//$counter_indx=8;
	$qry_grid=$_SESSION['qry_grid'];
	$qry_grid_new=$_SESSION['qry_grid_new'];
	$counter_sel=$_SESSION['counter_sel'];
	//$prdct=$_SESSION['prdct'];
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
   //$aColumns = array('product_index','product_id','xreceipt_dep_index','batch_id','expiry_date','rate','qty_received','xreceipt_index','xreceipt_id');
   $aColumns = array('product_index','product_id','xreceipt_dep_index','batch_id','expiry_date','rate','qty_received','despatch_stat','xreceipt_index','xreceipt_id','created');
     
    /* Indexed column (used for fast and accurate table cardinality) */
    $sIndexColumn = "product_index";
     
    /* DB table to use */
     $sTable = "godown.exgodown_receipt_d ".$qry_grid_new." xreceipt_index IN".$qry_grid;
	    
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
        $sOrder = "ORDER BY ( ";
        for ( $i=0 ; $i<intval( $_GET['iSortingCols'] ) ; $i++ )
        {
            if ( $_GET[ 'bSortable_'.intval($_GET['iSortCol_'.$i]) ] == "true" )
            {
                $sOrder .= $aColumns[ intval( $_GET['iSortCol_'.$i] ) ].",product_index)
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
				if ( $aColumns[$i] == "product_index" )
				{
				$product_indexnew=$aRow[ "product_index" ];
				}
				if ( $aColumns[$i] == "rate" )
				{
				$ratenew=$aRow[ "rate" ];
				}
				if ( $aColumns[$i] == "qty_received" )
				{
				$qty_receivednew=$aRow[ "qty_received" ];
				}
				if ( $aColumns[$i] == "product_index" )
				{
					$sWhere .=" product_index IN(select product_index from parameter.product_m where cast(description as text) ILIKE '%".
					           pg_escape_string( $_GET['sSearch'] )."%') OR ";
				}
				else if ( $aColumns[$i] == "product_id" )
				{
				  $sWhere .=" product_index IN(select product_index from parameter.product_m where cast(ptype as text) ILIKE '%".
				  pg_escape_string( $_GET['sSearch'] )."%') OR ";
				}
				
				else
				if ( $aColumns[$i] == "xreceipt_dep_index" )
				{
					$sWhere .=" product_index IN(select product_index from parameter.product_m where cast(comp_id as text) ILIKE '%".
					pg_escape_string( $_GET['sSearch'] )."%') OR ";
				}
				else
				if ( $aColumns[$i] == "despatch_stat" )
				{
					$product_index=$product_indexnew;
					$rate=$ratenew;
					$qty_received=$qty_receivednew;
					$cost=$rate * $qty_received;
					//$sWhere .="cast(".$company_name_ser." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";
					$sWhere .="cast(".$cost." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";
					
				}
				else if($aColumns[$i]=="expiry_date")
				{
					$sWhere .="cast(".$aColumns[$i]." as text ) ILIKE '%".getdbdate( $_GET['sSearch'])."%' OR ";
				}
				 else if($aColumns[$i]=="qty_received")
				{
					$sWhere .="cast(".$aColumns[$i]." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";
				}
				else if($aColumns[$i]=="xreceipt_index")
				{
				    $sWhere.="xreceipt_index IN(select xreceipt_index from godown.exgodown_receipt_m  where 
				              cast(xreceipt_date as text ) ILIKE '%".getdbdate(pg_escape_string($_GET['sSearch']))."%')  OR ";
				}
				if($aColumns[$i]=="created")
				{
				  $sWhere.="xreceipt_index IN(select xreceipt_index from godown.exgodown_receipt_m  where 
				              ptype IN (select categoryshort  from parameter.category  where  cast(categoryname as text ) ILIKE '%".     
							  pg_escape_string( $_GET['sSearch'] )."%') )) OR ";
				}
				else
				$sWhere .="cast(".$aColumns[$i]." as text ) ILIKE '%".pg_escape_string(trim($_GET['sSearch']))."%' OR ";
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
			if ( $aColumns[$i] == "product_index" )
			{
			  $product_indexnew=$aRow[ "product_index" ];
			}
			if ( $aColumns[$i] == "qty_received" )
			{
				$qty_receivednew=$aRow[ "qty_received" ];
			}
			if ( $aColumns[$i] == "rate" )
			{
				$ratenew=$aRow[ "rate" ];
			}
		    if ( $aColumns[$i] == "product_index" )
            {
				$product_index=$aRow[ "product_index" ];
				if($product_index)
				$description=getAfield($gaSql['link'],"description","parameter.product_m","where  product_index='$product_index'");
				//$dis_issue=getdisplaydate($issue_date);
				$row[] = $description;
               
            }
			else if ( $aColumns[$i] == "product_id" )
            {
				
				$product_index=$product_indexnew;
				if($product_index)
				$ptype=getAfield($gaSql['link'],"ptype","parameter.product_m","where  product_index='$product_index'");
				//$dis_issue=getdisplaydate($issue_date);
				$row[] = $ptype;  //
               
            }
			else if ( $aColumns[$i] == "xreceipt_dep_index" )
            {
				
				$product_index=$product_indexnew;
				if($product_index)
				$comp_id=getAfield($gaSql['link'],"comp_id","parameter.product_m","where  product_index='$product_index'");
				//$dis_issue=getdisplaydate($issue_date);
				$row[] = $comp_id;
               
            }
			else if ( $aColumns[$i] == "despatch_stat" )
            {
				$product_index=$product_indexnew;
				$rate=$ratenew;
				$qty_received=$qty_receivednew;
				$cost=$rate * $qty_received;
				$row[] = $cost;
               
            }
			else if ( $aColumns[$i] == "expiry_date" )
			{
				$expiry_date=$aRow[ "expiry_date" ];
				$dis_exp=getdisplaydate($expiry_date);
				/*$year=substr($dis_exp,6,4);
				$month=substr($dis_exp,3,2);
				$disp=$month."/".$year;*/
				$row[] = $dis_exp; 
			}
			else if($aColumns[$i] == "xreceipt_index")
			{
			   $ind=$aRow[ "xreceipt_index" ];
			   $rcdate=getAfield($gaSql['link'],"xreceipt_date","godown.exgodown_receipt_m","where  xreceipt_index='$ind'");
			   $row[] =getdisplaydate($rcdate);
			}
			else if ( $aColumns[$i] == "created" )
            {
			  $ind=$aRow[ "xreceipt_index" ];
			  $type=getAfield($gaSql['link'],"ptype","godown.exgodown_receipt_m","where  xreceipt_index='$ind'");
			  $ptype=getAfield($gaSql['link'],"categoryname","parameter.category","where  categoryshort='$type'");
			  $row[] = $ptype;
            }
			else if ( $aColumns[$i] != ' ' )
            {
                /* General output */
               $row[] = $aRow[ $aColumns[$i] ];
           	}
			
        }
        $output['aaData'][] = $row;
    }
   //echo $row[0];
    echo json_encode( $output );
     
    // Free resultset
    pg_free_result( $rResult );
     
    // Closing connection
    pg_close( $gaSql['link'] );
?>