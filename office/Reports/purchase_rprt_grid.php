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
	 if($mode_sel==3)
	 {
       $aColumns = array( 'distinct on(invoiceno)invoiceno as invoiceno','invoice_index','invoice_index as rec_date','invoice_index as lrno','invoice_index as amnt');

      /* Indexed column (used for fast and accurate table cardinality) */
      $sIndexColumn = "distinct on(invoiceno)invoiceno as invoiceno";

     /* DB table to use */
     $sTable = "godown.purchase_invoice_d where product_index is not null".$qry_grid;
	}
	else
	{
		$aColumns = array( 'invoiceno', 'invoice_date','rec_date','lrno','amount');

		/* Indexed column (used for fast and accurate table cardinality) */
		$sIndexColumn = "invoice_index";

		/* DB table to use */
		$sTable = "godown.purchase_invoice_m where invoice_index is not null".$qry_grid;

	}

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

			  if($mode_sel==1 || $mode_sel==3)
			  {
				  if ( $aColumns[$i] == "invoice_index" )
				  {

					 $sWhere .= $aColumns[$i]." IN(select invoice_index from godown.purchase_invoice_m where cast(invoice_date as text)
					            ILIKE '%".getdbdate(pg_escape_string( $_GET['sSearch']))."%') OR ";
				  }
				else  if($aColumns[$i] == "distinct on(invoiceno)invoiceno as invoiceno" )
				{
				//$inno=$aRow['invoiceno'];
				 $sWhere .="cast( invoiceno as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";
				}
				  elseif ( $aColumns[$i] == "invoice_index as rec_date" )
				  {

					$sWhere .=" invoice_index IN(select invoice_index from godown.purchase_invoice_m where cast(rec_date as text)
					            ILIKE '%".getdbdate(pg_escape_string( $_GET['sSearch'] ))."%') OR ";
				  }
				  elseif ( $aColumns[$i] == "invoice_index as lrno" )
				  {

					$sWhere .=" invoice_index IN(select invoice_index from godown.purchase_invoice_m where cast(lrno as text)
					            ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%') OR ";
				  }
				  elseif ( $aColumns[$i] == "invoice_index as amnt" )
				  {

					$sWhere .= " invoice_index IN(select invoice_index from godown.purchase_invoice_m where cast(amount as text)
					           ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%') OR ";
				  }
				  else
				  $sWhere .="cast(".$aColumns[$i]." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";
			}
			else
			{
			      if ( $aColumns[$i] == "invoice_date" )
				  {
				  	 	$sWhere .="cast(".$aColumns[$i]." as text ) ILIKE '%".getdbdate(pg_escape_string( $_GET['sSearch']))."%' OR ";
				  }
				  elseif( $aColumns[$i] == "rec_date")
				  {
				  		$sWhere .="cast(".$aColumns[$i]." as text ) ILIKE '%".getdbdate(pg_escape_string( $_GET['sSearch']))."%' OR ";
				  }
				  elseif( $aColumns[$i] == "amount")
				  {
				  		$sWhere .="cast(".$aColumns[$i]." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";

				  }
				  else
				  {
				   $sWhere .="cast(".$aColumns[$i]." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";
				  }
			}
          }
        }
        $sWhere = substr_replace( $sWhere, "", -3 );
        $sWhere .= ")";
    }
   $sWhere;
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

			if($mode_sel==1 || $mode_sel==3)
			{
			 if($aColumns[$i] == "distinct on(invoiceno)invoiceno as invoiceno" )
			 {
			 	//$inno=$aRow['invoiceno'];
			 	$row[]=$aRow['invoiceno'];
			 }
             else if ( $aColumns[$i] == "invoice_index" )
             {
				$invoice_index=$aRow[ $aColumns[$i] ];
				if($invoice_index)
				$invoice_date=getAfield($gaSql['link'],"invoice_date","godown.purchase_invoice_m","where  invoice_index='$invoice_index'");
				//$dis_issue=getdisplaydate($issue_date);
				$row[]=getdisplaydate($invoice_date);
             }
			else
			if ( $aColumns[$i] == "invoice_index as rec_date" )
            {

				$rec_date=$aRow[ "rec_date" ];
				if($rec_date)
				$rec_date_dis=getAfield($gaSql['link'],"rec_date","godown.purchase_invoice_m","where  invoice_index='$rec_date'");

				$date=getdisplaydate($rec_date_dis);
				$row[]=$date;

            }
			else
			if ( $aColumns[$i] == "invoice_index as lrno" )
            {

				$lrno=$aRow[ "lrno" ];
				if($lrno)
				$lrno_dis=getAfield($gaSql['link'],"lrno","godown.purchase_invoice_m","where  invoice_index='$lrno'");
				//$dis_issue=getdisplaydate($issue_date);
				$row[] = $lrno_dis;

            }
			else
			if ( $aColumns[$i] == "invoice_index as amnt" )
            {

				$amnt=$aRow[ "amnt" ];
				if($amnt)
                {
                    $amount=getAfield($gaSql['link'],"amount","godown.purchase_invoice_m","where  invoice_index='$amnt'");
                    $adj_amount=0;
                    $adj_amount=getAfield($gaSql['link'],"adj_amount","godown.purchase_invoice_m","where  invoice_index='$amnt'");
                    $amount=$amount-$adj_amount;
                }
				
				//$dis_issue=getdisplaydate($issue_date);
				$row[] = $amount;

            }
            else if ( $aColumns[$i] != ' ' )
            {
                /* General output */
                $row[] = $aRow[ $aColumns[$i] ];
           }
		   }
		   if($mode_sel==2)
		   {
		     if ( $aColumns[$i] == "rec_date" )
              {
			  	  $row[] =getdisplaydate( $aRow[ $aColumns[$i] ]);
			  }
			  elseif( $aColumns[$i] == "invoice_date" )
			  {
			  	  $row[] =getdisplaydate( $aRow[ $aColumns[$i] ]);
			  }
			 else
		     {
		   	  if ( $aColumns[$i] != ' ' )
               {
                /* General output */
                $row[] = $aRow[ $aColumns[$i] ];
			 }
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
