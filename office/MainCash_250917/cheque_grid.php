<?php
if(!isset($_SESSION))  session_start();
include("../Functions/commonfns.php");
/*f($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	$counter_indx=8;*/
	$che_qry=$_SESSION['che_cond'];
	$sup_id=$_SESSION['name'];
	//print("aa".$col_qry);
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
    //$aColumns = array('comp_id','chq_no','issue_date','refno_index as inno','refno_index as indate','amount','status');
     $aColumns = array('comp_id','chq_no','issue_date','refno_index','refno','userid','bank','amount','status');
    /* Indexed column (used for fast and accurate table cardinality) */
    $sIndexColumn = "refno_index";
     
    /* DB table to use */
    $sTable = "accounts.cheque_m ".$che_qry;
     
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
				
				if($aColumns[$i]=="issue_date")
				{
					$sWhere .="cast(".$aColumns[$i]." as text ) ILIKE '%".getdbdate(pg_escape_string( $_GET['sSearch'] ))."%' OR ";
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
		  if ( $aColumns[$i] == "refno_index" )
            {
			$refno_index_new=$aRow[ "refno_index" ];
			}
		    if( $aColumns[$i] =="refno_index")
			{
			  $refno=$aRow['refno_index'];
			  $sq=pg_query($gaSql['link'],"select invoiceno From accounts.cheque_d WHERE refno_index='$refno'");
		      while($rows=pg_fetch_object($sq))
		      {
				$innum.=$rows->invoiceno."</br>";
		     }
			 $row[]= $innum;
			 $innum="";
			}
			else if($aColumns[$i] =="refno")
			{
			  $refno=$refno_index_new;
			  $sq=pg_query($gaSql['link'],"select invoiceno From accounts.cheque_d WHERE refno_index='$refno'");
		      while($rows=pg_fetch_object($sq))
		      {
				$in=$rows->invoiceno;
				$supinde=getAfield($gaSql['link'],"supplier_index","accounts.cheque_m","where refno_index ='$refno'");
			    $qry=pg_query($gaSql['link'],"select invoice_date from godown.purchase_invoice_m where invoiceno='$in' and sup_index='$supinde'");
				$re=pg_fetch_object($qry);
				$invoicedate.=getdisplaydate($re->invoice_date)."</br>";
		     }
			    $row[]= $invoicedate;
				$invoicedate="";
			}
			else if( $aColumns[$i] =="userid")
			{
			  $refno=$refno_index_new;
			  $sq=pg_query($gaSql['link'],"select deduction From accounts.cheque_d WHERE refno_index='$refno'");
		      while($rows=pg_fetch_object($sq))
		      {
				$ded.=$rows->deduction."</br>";
		     }
			 $row[]= $ded;
			 $ded="";
			}
			else if( $aColumns[$i] =="bank")
			{
			  $refno=$refno_index_new;
			  $sq=pg_query($gaSql['link'],"select remarks From accounts.cheque_d WHERE refno_index='$refno'");
		      while($rows=pg_fetch_object($sq))
		      {
				$rem.=$rows->remarks."</br>";
		      }
				 $row[]= $rem;
			 	$rem="";
			}
			
		    else if( $aColumns[$i] == "issue_date")
			{
				$row[] = ($aRow[ $aColumns[$i] ]==null) ? '-' : getdisplaydate($aRow[ $aColumns[$i] ]);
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