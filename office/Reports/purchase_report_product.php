<?php
if(!isset($_SESSION))  session_start();
include("../Functions/commonfns.php");
if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
	}
	$counter_indx=8;
	$qry_grid=$_SESSION['qry_purcha_grid'];
	$mode_sel=$_SESSION['mode_sel'];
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
       $aColumns = array('invoiceno','invoice_index','invoice_index as rec_date','product_index','batch_id','expiry_date','qty','supplier_rate','mrp','cr','free','replaced','amount');

      /* Indexed column (used for fast and accurate table cardinality) */
      $sIndexColumn = "invoiceno";

     /* DB table to use */
     $sTable = "godown.purchase_invoice_d where product_index is not null".$qry_grid;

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
                if($aColumns[i]="invoiceno")
				{
					$sOrder .= "invoiceno  ".($_GET['sSortDir_'.$i]==='asc' ? 'asc' : 'desc').", ";
				}
				else
				{
					$sOrder .= $aColumns[ intval( $_GET['iSortCol_'.$i] ) ]."
                    ".($_GET['sSortDir_'.$i]==='asc' ? 'asc' : 'desc').", ";
				}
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

				  if($aColumns[$i] == "invoice_index" )
				  {

					 $sWhere .= $aColumns[$i]." IN(select invoice_index from godown.purchase_invoice_m where cast(invoice_date as text)
					            ILIKE '%".getdbdate(pg_escape_string( $_GET['sSearch']))."%') OR ";
				  }
				  else  if($aColumns[$i] == "invoiceno" )
				  {

				    $sWhere .="cast( invoiceno as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";
				  }
				  elseif ( $aColumns[$i] == "invoice_index as rec_date" )
				  {

					$sWhere .=" invoice_index IN(select invoice_index from godown.purchase_invoice_m where cast(rec_date as text)
					            ILIKE '%".getdbdate(pg_escape_string( $_GET['sSearch'] ))."%') OR ";
				  }
				  /*elseif ( $aColumns[$i] == "invoice_index as amnt" )
				  {

					$sWhere .= " invoice_index IN(select invoice_index from godown.purchase_invoice_m where cast(amount as text)
					           ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%') OR ";
				  }*/
				  else if($aColumns[$i] == "expiry_date" )
				  {
				  	 $sWhere.="cast(".$aColumns[$i]." as text ) ILIKE '%". getdbexpiry1(pg_escape_string($_GET['sSearch']))."%' OR ";
				  }
				  else
				  $sWhere .="cast(".$aColumns[$i]." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";
			 }
          }
        $sWhere = substr_replace( $sWhere, "", -3 );
        $sWhere .= ")";
    }
    //echo  $sWhere;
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

			 if($aColumns[$i] == "invoiceno" )
			 {
			 	$row[]=$aRow['invoiceno'];
			 }
             else if ( $aColumns[$i] == "invoice_index" )
             {
				$invoice_index=$aRow[ $aColumns[$i] ];
				if($invoice_index)
			    $invoicedate=getAfield($gaSql['link'],"invoice_date","godown.purchase_invoice_m","where invoice_index='$invoice_index'");
				$row[]=getdisplaydate($invoicedate);
             }
			 else if ( $aColumns[$i] == "invoice_index as rec_date" )
             {
				$rec_date=$aRow[ "rec_date" ];
				if($rec_date)
				$rec_date_dis=getAfield($gaSql['link'],"rec_date","godown.purchase_invoice_m","where  invoice_index='$rec_date'");

				$date=getdisplaydate($rec_date_dis);
				$row[]=$date;
             }
			 else if ( $aColumns[$i] == "invoice_index as lrno" )
             {
				$lrno=$aRow[ "lrno" ];
				if($lrno)
				$lrno_dis=getAfield($gaSql['link'],"lrno","godown.purchase_invoice_m","where  invoice_index='$lrno'");
				//$dis_issue=getdisplaydate($issue_date);
				$row[] = $lrno_dis;
             }
			 else if ( $aColumns[$i] == "amount" )
             {
				$amnt=$aRow[ "amount" ];

				$row[] = $amnt;
             }
			 else if($aColumns[$i] == "expiry_date" )
		     {
			    $row[]=getdisplayexpiry($aRow['expiry_date']);
			 }
			 else if($aColumns[$i] == "product_index" )
			 {
			   $prid= $aRow['product_index'];
			   $pname=getAfield($gaSql['link'],"description","parameter.product_m","where product_index='$prid'");
			   $row[]=$pname;
			 }
			  else if($aColumns[$i] == "qty" )
			 {
			   $qty1= $aRow['qty'];
			   $product_index= $aRow['product_index'];
			   $batch_id= $aRow['batch_id'];

			   $pack=getAfield($gaSql['link'],"pack","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' ");
			   $qty=$qty1*$pack;
			   $row[]=$qty;
			 }
			 else if($aColumns[$i] == "replaced" )
			{
				$replaced1= $aRow['replaced'];
				$product_index= $aRow['product_index'];
				$batch_id= $aRow['batch_id'];

				$pack=getAfield($gaSql['link'],"pack","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' ");
				$replaced=$replaced1*$pack;
				$row[]=$replaced;
			}
			 else if($aColumns[$i] == "free" )
			 {
			   $qty1= $aRow['free'];
			   $product_index= $aRow['product_index'];
			   $batch_id= $aRow['batch_id'];

			   $pack=getAfield($gaSql['link'],"pack","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' ");
			   $free=$qty1*$pack;
			   $row[]=$free;
			 }
			 else if($aColumns[$i] == "supplier_rate" )
			 {
			 	$row[]=$aRow['supplier_rate'];
			 }
			 else if($aColumns[$i] == "mrp" )
			 {
			 	$row[]=$aRow['mrp'];
			 }
			 else if($aColumns[$i] == "cr" )
			 {
			 	$row[]=round(($aRow['cr']),2);
			 }
             else if ( $aColumns[$i] != ' ' )
             {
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
