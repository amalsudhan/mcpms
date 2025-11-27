<?php
if(!isset($_SESSION))  session_start();
include("../Functions/commonfns.php");
if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	//$counter_indx=8;
	$qry_grid=$_SESSION['qry_grid'];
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
   $aColumns = array( 'distinct product_index as name','product_index as type','product_index as compny','product_index as quantity','stock_godown_m_index');
     
    /* Indexed column (used for fast and accurate table cardinality) */
    $sIndexColumn = "stock_godown_m_index";
     
    /* DB table to use */
    $sTable = "godown.stock_godown_m where quantity>0 ".$qry_grid;
	    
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
			if ( $aColumns[$i] == "product_index as type" )
			{
                $sOrder = "";
            }
			else
			if ( $aColumns[$i] == "product_index as name" )
			{
                $sOrder = "";
            }
			else
			if ( $aColumns[$i] == "product_index as compny" )
			{
                $sOrder = "";
            }
			else
			if ( $aColumns[$i] == "product_index as quantity" )
			{
                $sOrder = "";
            }
			else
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
				if ( $aColumns[$i] == "product_index as type" )
				{
					$type=$aRow[ "type" ];
					if($type)
					$ptype=getAfield($gaSql['link'],"ptype","parameter.product_m","where  product_index='$type'");
					//$sWhere .="cast(".$company_name_ser." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";
					$sWhere .=" product_index IN(select product_index from parameter.product_m where cast(ptype as text) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%') OR ";
					/*$sWhere .=" product_index IN(select product_index from parameter.product_m where cast(ptype as text) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%') OR ";*/
				}
				else
				if ( $aColumns[$i] == "distinct product_index as name" )
				{
					$description=$aRow[ "name" ];
					if($description)
					$description_dis=getAfield($gaSql['link'],"description","parameter.product_m","where  product_index='$description'");
					//$sWhere .="cast(".$company_name_ser." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";
					$sWhere .=" product_index IN(select product_index from parameter.product_m where cast(description as text) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%') OR ";
				}
				else
				if ( $aColumns[$i] == "product_index as compny" )
				{
					$product_index=$aRow[ "compny" ];
					if($product_index)
					$comp_id=getAfield($gaSql['link'],"comp_id","parameter.product_m","where  product_index='$product_index'");
					//$sWhere .="cast(".$company_name_ser." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";
					$sWhere .=" product_index IN(select product_index from parameter.product_m where cast(comp_id as text) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%') OR ";
				}
				else
				if ( $aColumns[$i] == "product_index as quantity" )
				{
				}
				else
				$sWhere .="cast(".$aColumns[$i]." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";
            }
        }
        $sWhere = substr_replace( $sWhere, "", -3 );
        $sWhere .= ")";
    }
    // echo $sWhere;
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
   // $group=" group by product_index";
     
    $sQuery = "
        SELECT ".str_replace(" , ", " ", implode(", ", $aColumns))."
        FROM   $sTable
        $sWhere
		$group
       
		$sLimit
    ";
	//echo $sQuery;
    $rResult = pg_query( $gaSql['link'], $sQuery ) or die(pg_last_error());
     
    $sQuery = "
       SELECT ".str_replace(" , ", " ", implode(", ", $aColumns))."
        FROM   $sTable
        $sWhere
		$group
    ";
    $rResultTotal = pg_query( $gaSql['link'], $sQuery ) or die(pg_last_error());
   $iTotal = pg_num_rows($rResultTotal);
    pg_free_result( $rResultTotal );

     
    if ( $sWhere != "" )
    {
        $sQuery = "
            SELECT ".str_replace(" , ", " ", implode(", ", $aColumns))."
        FROM   $sTable
        $sWhere
		$group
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
			
				if ( $aColumns[$i] == "distinct product_index as name" )
				{
					$product_index=$aRow[ "name" ];
					if($product_index)
					$description=getAfield($gaSql['link'],"description","parameter.product_m","where  product_index='$product_index'");
					//$dis_issue=getdisplaydate($issue_date);
					$row[] = $description;
				   
				}
				else
				if ( $aColumns[$i] == "product_index as type" )
				{
					
					$product_index=$aRow[ "type" ];
					if($product_index)
					$ptype=getAfield($gaSql['link'],"ptype","parameter.product_m","where  product_index='$product_index'");
					//$dis_issue=getdisplaydate($issue_date);
					$row[] = $ptype;  //
				   
				}
				else
				if ( $aColumns[$i] == "product_index as compny" )
				{
					
					$product_index=$aRow[ "compny" ];
					if($product_index)
					$comp_id=getAfield($gaSql['link'],"comp_id","parameter.product_m","where  product_index='$product_index'");
					//$dis_issue=getdisplaydate($issue_date);
					$row[] = $comp_id;
				   
				}
				else
				if ( $aColumns[$i] == "product_index as quantity" )
				{
					$quantity=0;
					$product_index=$aRow[ "quantity" ];
					  $stock_godown_m_index=$aRow[ "stock_godown_m_index" ];
					
					$sql=pg_query($gaSql['link'],"select (counter_quantity-sales_quantity) as cntr_qty from godown.stock_godown_d where 
					stock_godown_m_index IN(select stock_godown_m_index from godown.stock_godown_m where product_index='$product_index' 
					and stock_godown_m_index=$stock_godown_m_index and counter_index='$counter_sel')");
		            $re=pg_fetch_array($sql);
		            $countr_stck=$re['cntr_qty'];
					
					$row[]=$countr_stck; 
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