<?php
if(!isset($_SESSION))  session_start();
include("../Functions/commonfns.php");
$UsrOffiId=$_SESSION['office_type'];
$today =  date('d/m/Y');
$cur_db_date=getdbdate($today);
$frm_date_dflt=date("d/m/Y", strtotime("-1 month"));
$frm_date_dflt_db=getdbdate($frm_date_dflt);
$fdate=$_SESSION['from_date']; 
$todate=$_SESSION['to_date'];

	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	if($counter_indx)
	$counter_indx=$counter_indx;
	else
	$counter_indx=8;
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
    $aColumns = array( 'billno','bill_date','patient','total','bill_index');
     
    /* Indexed column (used for fast and accurate table cardinality) */
    $sIndexColumn = "bill_index";
     
    /* DB table to use */
	/*if($fdate && $todate)
   {
   $sTable = "counter.sales_m where counter_index=$counter_indx and scheme_type is null and bill_date between '$fdate' and '$todate' ";
	unset($_SESSION['from_date']); 
	unset($_SESSION['to_date']); 
	}
	else
	{*/
	
	 $sTable = "counter.sales_m where cancel_flag=3 and billno in (select billno from counter.counter_sales_cancel_log where bill_cancel_index is not null)";
  //  }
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
        $sOrder = "ORDER BY  (";
        for ( $i=0 ; $i<intval( $_GET['iSortingCols'] ) ; $i++ )
        {
            if ( $_GET[ 'bSortable_'.intval($_GET['iSortCol_'.$i]) ] == "true" )
            {
                $sOrder .= $aColumns[ intval( $_GET['iSortCol_'.$i] ) ].",bill_index)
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
			
			   if($aColumns[$i]=="bill_date")
				{
					$sWhere .="cast(".$aColumns[$i]." as text ) ILIKE '%".getdbdate( $_GET['sSearch'])."%' OR ";
				}
				else if ( $aColumns[$i] == "userid" )
                {
                
				  $sWhere .= $aColumns[$i]." IN(select userid from security.userdetails where cast(employeename as text) ILIKE '%".
				  pg_escape_string( $_GET['sSearch'] )."%') OR ";
                }
				else  if ( $aColumns[$i] == "created" )
                {
				 $sWhere .="cast(".$aColumns[$i]." as text ) ILIKE '%".getdbdate( $_GET['sSearch'])."%' OR ";
				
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
	//echo $sQuery;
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
			
			
             if ( $aColumns[$i] == "bill_date" )
            {
                $row[] = ($aRow[ $aColumns[$i] ]==null) ? '-' : getdisplaydate($aRow[ $aColumns[$i] ]);
            }
			else  if ( $aColumns[$i] == "created" )
            {
                $row[] = ($aRow[ $aColumns[$i] ]==null) ? '-' : getdisplaydatetime($aRow[ $aColumns[$i] ]);
            }
			else
			if ( $aColumns[$i] == "userid" )
            {
               	$status=$aRow[ $aColumns[$i] ];
				if($status)
				$user=getAfield($gaSql['link'],"employeename","security.userdetails","where userid=	'$status'");
				else
				$user='';
				$row[] = $user;
            }
			else
			if ( $aColumns[$i] == "bill_index" )
            {
			    $billindx=$aRow['bill_index'];
			    $holstatus=getAfield($gaSql['link'],"counter_sale_holdstatus","counter.sales_m","where bill_index=$billindx");
				if($holstatus==1) $strhold="<font color='#ff0000'>Hold</font>";
				else $strhold="";
				
                /* Special output formatting for 'version' column */
				$passstr=$aRow[ 'bill_index' ].",Edit_counter_bill_cancel";
				$passstr1=$aRow[ 'bill_index' ]; //////////////////////for edit button change
				//echo $passstr;
				//$img="<img src=\"../images/bedit.png\" id=\"img$passstr1\" onclick=\"ajaxpagemcpms('".$passstr."','".$passstr1."')\"/>$strhold ";
				$img="<img src=\"../images/bedit.png\" id=\"img$passstr1\" onclick=\"ajaxpagemcpms('".$passstr."','".$passstr1."'),color_change('".$passstr1."')\"/>$strhold ";
                $row[] = $img;
            }
			
			
			else
			if ( $aColumns[$i] == "patient" )
            {
			    $billindx=$aRow['bill_index'];
			    $bill_cancel_date=getAfield($gaSql['link'],"bill_cancel_date","counter.counter_sales_cancel_log","where bill_index=$billindx");
				 $row[] =getdisplaydate($bill_cancel_date);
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