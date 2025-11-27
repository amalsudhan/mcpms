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
   //$aColumns = array( 'product_index as name','product_index as type','product_index as chemical_name','product_index as compny','batch_id','expiry_date','rate','qty_received','product_index as price','product_index as cost','xreceipt_dep_index');
     $aColumns = array('product_index','expiry_date','invoiceno','invoice_index','qty','product_id');
     /* Indexed column (used for fast and accurate table cardinality) */
   $sIndexColumn = "invoice_index";
     
    /* DB table to use */
      $sTable = "godown.purchase_invoice_d where invoice_index is not null".$qry_grid;
  
	/*$gaSql['link'] =dbconnect();
	 
    $sLimit = "";
    if ( isset( $_GET['iDisplayStart'] ) && $_GET['iDisplayLength'] != '-1' )
    {
        $sLimit = "LIMIT ".intval( $_GET['iDisplayLength'] )." OFFSET ".
            intval( $_GET['iDisplayStart'] );
    }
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
        for ( $i=0 ; $i<=count($aColumns) ; $i++ )
        {
            if ( $_GET['bSearchable_'.$i] == "true" )
            {
				if ( $aColumns[$i] == "product_index" )
				{
				$product_indexnew=$aRow[ "product_index" ];
				}
				
				
				if ( $aColumns[$i] == "product_index" )
				{
					$description=$aRow[ "product_index" ];
					if($description)
					$description_dis=getAfield($gaSql['link'],"description","parameter.product_m","where  product_index='$description'");
					//$sWhere .="cast(".$company_name_ser." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";
					$sWhere .=" product_index IN(select product_index from parameter.product_m where cast(description as text) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%') OR ";
				}
				else if ( $aColumns[$i] == "invoice_index" )
            	{	
				//$invoice_index=$aRow[ "invoice_index" ];
				//if($invoice_index)
				//$invoice_date=getAfield($gaSql['link'],"invoice_date","godown.purchase_invoice_m","where invoice_index=$invoice_index");
				//$sWhere .=" invoice_index IN(select invoice_index from parameter.product_m where cast(invoice_date as text) ILIKE '%".getdbdate( $_GET['sSearch'])."%') OR ";
               
            	}
				 else if($aColumns[$i]=="expiry_date")
				{
					$sWhere .="cast(".$aColumns[$i]." as text ) ILIKE '%".getdbdate( $_GET['sSearch'])."%' OR ";
				}
				 else if($aColumns[$i]=="qty")
				{
					$sWhere .="cast(".$aColumns[$i]." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";
				}
				/*else
				if ( $aColumns[$i] == "stock_godown_m_index as quantity" )
				{
				
				}*/
				else
				$sWhere .="cast(".$aColumns[$i]." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";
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
				
			if ( $aColumns[$i] == "product_index" )
            {
				$product_index=$aRow[ "product_index" ];
				if($product_index)
				$description=getAfield($gaSql['link'],"description","parameter.product_m","where  product_index='$product_index'");
				//$dis_issue=getdisplaydate($issue_date);
				$row[] = $description;
               
            }
			else if ( $aColumns[$i] == "invoice_index" )
            {
				$invoice_index=$aRow[ "invoice_index" ];
				if($invoice_index)
				$invoice_date=getAfield($gaSql['link'],"invoice_date","godown.purchase_invoice_m","where invoice_index='$invoice_index'");
				$dis_inv=getdisplaydate($invoice_date);
				$row[] = $dis_inv;
               
            }
			else if ( $aColumns[$i] == "product_id" )
            {
				$product_id=$aRow[ "product_id" ];
				/*if($invoice_index)
				$invoice_date=getAfield($gaSql['link'],"invoice_date","godown.purchase_invoice_m","where invoice_index='$invoice_index'");
				$dis_inv=getdisplaydate($invoice_date);*/
				$row[] = '';
               
            }
			else
			if ( $aColumns[$i] == "expiry_date" )
			{
				$expiry_date=$aRow[ "expiry_date" ];
				$dis_exp=getdisplaydate($expiry_date);
				/*$year=substr($dis_exp,6,4);
				$month=substr($dis_exp,3,2);
				$disp=$month."/".$year;*/
				$row[] = $dis_exp; 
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