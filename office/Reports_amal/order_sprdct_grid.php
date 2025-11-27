<?php
if(!isset($_SESSION))  session_start();
include("../Functions/commonfns.php");
if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	$counter_indx=8;
	$qry_grid=$_SESSION['qry_status_grid'];
	$prdct=$_SESSION['prdct'];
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
  // $aColumns = array( 'order_id', 'ord_date','order_index as ord_qty','order_index as recv_qty','order_index as blnse','status');
  	$aColumns = array( 'order_id', 'ord_date','order_index ','comp_index','comp_id','status');
     
    /* Indexed column (used for fast and accurate table cardinality) */
    $sIndexColumn = "order_index";
     
    /* DB table to use */
    $sTable = "godown.godown_order_m where order_index is not null ".$qry_grid." and app_status=3";
	    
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
				
				if($aColumns[$i]=="ord_date")
				{
					$sWhere .="cast(".$aColumns[$i]." as text ) ILIKE '%".getdbdate( $_GET['sSearch'])."%' OR ";
				}
				else
				$sWhere .="cast(".$aColumns[$i]." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";

       			//$sWhere .="cast(".$aColumns[$i]." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";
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
			if ( $aColumns[$i] == "order_index " )
            {
				$order_indexnew=$aRow[ "order_index" ];
			}
			if($aColumns[$i] =="ord_date")
			{
				//$row[]=getdisplaydate($aRow[ "ord_date"]);
				$ddate=$aRow[ "ord_date" ];
				$disdate=getdisplaydate($ddate);
				$row[]=$disdate;
			}
			else if ( $aColumns[$i] == "order_index " )
            {
				$order_id=$aRow[ "order_id" ];
				 if($order_id && $prdct!="")
				 {
				   $ord_qty=getAfield($gaSql['link'],"sum(quantity)","godown.godown_order_d","where  order_id='$order_id' and   	
				     product_index='$prdct'");
				 }
				 if($order_id && $prdct=="")
				 {
				   $ord_qty=getAfield($gaSql['link'],"sum(quantity)","godown.godown_order_d","where  order_id='$order_id'");
				 }
				//$dis_issue=getdisplaydate($issue_date);
				$row[] = $ord_qty;
               
            }
			else
			if ( $aColumns[$i] == "comp_index" )
            {
				
				$order_id=$aRow[ "order_id" ];
				 if($order_id && $prdct!="")
				 {
				//   $recv_qty=getAfield($gaSql['link'],"sum(qty)","godown.purchase_invoice_d","where  order_index='$order_index' and 
				  // product_index='$prdct'");
				  $order_index=getAfield($gaSql['link'],"order_index","godown.godown_order_d","where order_id='$order_id'");
				  $qty=getAfield($gaSql['link'],"sum(qty)","godown.purchase_invoice_d","where  order_index='$order_index' and 
					product_index='$prdct'");
					$packet=getAfield($gaSql['link'],"pack","godown.purchase_invoice_d","where  order_index='$order_index' and 
					product_index='$prdct'");
				 }
				 if($order_id && $prdct=="")
				 {
				 	//$recv_qty=getAfield($gaSql['link'],"sum(qty)","godown.purchase_invoice_d","where  order_index='$order_index'");
					  $order_index=getAfield($gaSql['link'],"order_index","godown.godown_order_d","where order_id='$order_id'");
					  $qty=getAfield($gaSql['link'],"sum(qty)","godown.purchase_invoice_d","where  order_index='$order_index'");
					  $packet=getAfield($gaSql['link'],"pack","godown.purchase_invoice_d","where  order_index='$order_index'");
				 }
				//$dis_issue=getdisplaydate($issue_date);
				$row[] = $qty * $packet;
               
            }
			else
			if ( $aColumns[$i] == "comp_id" )
            {
				
				//$order_id=$aRow[ "order_id" ];
				//$order_index=$order_indexnew;
				if($order_id && $prdct!="")
				{
				  $order_index=getAfield($gaSql['link'],"order_index","godown.godown_order_d","where order_id='$order_id'");
					$qty1=getAfield($gaSql['link'],"sum(qty)","godown.purchase_invoice_d","where  order_index='$order_index' and 
					product_index='$prdct'");
					$packet=getAfield($gaSql['link'],"pack","godown.purchase_invoice_d","where  order_index='$order_index' and 
					product_index='$prdct'");
					$ord_qty=getAfield($gaSql['link'],"sum(quantity)","godown.godown_order_d","where  order_id='$order_id' and 
					product_index='$prdct'");
					$qty=$qty1 * $packet;
				}
				if($order_id && $prdct=="")
				{
				  $order_index=getAfield($gaSql['link'],"order_index","godown.godown_order_d","where order_id='$order_id'");
					$qty1=getAfield($gaSql['link'],"sum(qty)","godown.purchase_invoice_d","where  order_index='$order_index'");
					$packet=getAfield($gaSql['link'],"pack","godown.purchase_invoice_d","where  order_index='$order_index'");
					$qty=$qty1 * $packet;
					$ord_qty=getAfield($gaSql['link'],"sum(quantity)","godown.godown_order_d","where  order_id='$order_id'");
				}
				$blnz=$ord_qty-$qty;
				/*if($blnz<0)
				$blnz=0;*/
				$row[] = $blnz;
               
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