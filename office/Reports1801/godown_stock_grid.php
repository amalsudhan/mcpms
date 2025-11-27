<?php
if(!isset($_SESSION))  session_start();
include("../Functions/commonfns.php");
if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
	}
	$counter_indx=8;
	$qry_grid=$_SESSION['qry_gow_grid'];
	$frm_date=getdbdate($_SESSION['frm_date']);
    $to_date =getdbdate($_SESSION['to_date']);
	if($frm_date <= $to_date )
	$ob_date =$frm_date;
	else
	$ob_date =$to_date;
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
    $aColumns = array( 'product_index','batch_id','pack','sum((qty + free +replaced)*cast(pack as integer)) as purchase',               
	    'qty','free','replaced','sr',);
     
    /* Indexed column (used for fast and accurate table cardinality)*/
    $sIndexColumn = "invoice_dep_index";
    /* DB table to use */
    $sTable = "godown.purchase_invoice_d".$qry_grid;
     
    /* Database connection information */
    /*  $gaSql['user']   = "mcpms";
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
				 $sWhere .= $aColumns[$i]." IN(select product_index from parameter.product_m where cast(description as text) ILIKE '%".
				 pg_escape_string( $_GET['sSearch'] )."%') OR ";
				}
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
            if( $aColumns[$i] == "product_index")
			{
			  $prodectindex=$aRow[ $aColumns[$i] ];
			  $pname=getAfield($gaSql['link'],"description","parameter.product_m","where  product_index='$prodectindex'");
			  $row[]=$pname;
			}
			elseif($aColumns[$i] == "batch_id")
			{
				$row[]=$aRow['batch_id'];
			}
			elseif($aColumns[$i] =="pack")
			{
				$pindex=$aRow['product_index'];
				$btid=$aRow['batch_id'];
				$sr=$aRow['sr'];
				$ob =0;
				/*echo "sql="."select sum((qty + free +replaced)*cast(pack as integer)) as ob 
				from godown.purchase_invoice_d 
				where invoice_index in (select invoice_index from godown.purchase_invoice_m where app_status = 3
				and invoice_date<'$ob_date' )and product_index =$pindex and batch_id = '$btid' and sr ='$sr'";*/
				$ob_qry =pg_query($gaSql['link'],"select sum((qty + free +replaced)*cast(pack as integer)) as ob 
				from godown.purchase_invoice_d 
				where invoice_index in (select invoice_index from godown.purchase_invoice_m where app_status = 3
				and invoice_date<'$ob_date' )and product_index =$pindex and batch_id = '$btid' and sr ='$sr'");
				
				$ob_data = pg_fetch_object($ob_qry);
				$ob1=$ob_data -> ob;
			    $ob=$ob+$ob1;
				$_SESSION['ob']=$ob;
				$row[]=$ob1;
			}
			elseif ( $aColumns[$i] == "sum((qty + free +replaced)*cast(pack as integer)) as purchase" )
            {
			  $_SESSION['purchase']=$aRow['purchase'];
		   	  $row[]=$aRow['purchase'];
		    }  
		    elseif($aColumns[$i] == "qty")
			{
				$pindex=$aRow['product_index'];
				$btid=$aRow['batch_id'];
				$sr=$aRow['sr'];
				$sq =0;
				 $saled_qry = pg_query($gaSql['link'], "select sum(quantity) as sq from counter.sales_d  where bill_index IN 
					 (select bill_index from counter.sales_m where bill_date between '$frm_date' and '$to_date' )  and
				       product_index =$pindex and batch_id = '$btid' and mrp ='$sr'");
					   
			            $selled_qty = pg_fetch_object($saled_qry);
						$sq1= $selled_qty -> sq;
						$sq= $sq + $sq1;
						$_SESSION['sq']=$sq1;
						$row[]=$sq1;
			}
		    elseif($aColumns[$i] == "free")
			{    
				$pindex=$aRow['product_index'];
				$btid=$aRow['batch_id'];
				$sr=$aRow['sr'];
				
				 $dq =0;
				 $dam_qry =pg_query($gaSql['link'],"select sum(quantity) as dq from counter.counter_damaged_stock_d 
				          where cdamage_index in (select 
				          cdamage_index from counter.counter_damaged_stock_m where cdamage_date between'$frm_date' and '$to_date') and
				          product_index =$pindex and batch_id = '$btid' and rate ='$sr'");
		 		          $dam_qty = pg_fetch_object($dam_qry);
						  $dq1 = $dam_qty -> dq;
						  $dq = $dq+ $dq1;
						  $row[]= $dq1;
						  $ob=$_SESSION['ob'];
						  $purchase=$_SESSION['purchase'];
						  $sq=$_SESSION['sq'];
						  $cb = ($ob+ $purchase )-($sq + $dq);
						   
						  $_SESSION['close']=$cb;
						 
		   }
		   elseif($aColumns[$i] == "replaced")
		   {
			  $row[]=$_SESSION['close'];
		   }
           /* else if ( $aColumns[$i] != ' ' )
            {
                /* General output */
              /*  $row[] = $aRow[ $aColumns[$i] ];
           }*/
			
        }
        $output['aaData'][] = $row;
    }
     
    echo json_encode( $output );
     
    // Free resultset
    pg_free_result( $rResult );
     
    // Closing connection
    pg_close( $gaSql['link'] );
?>