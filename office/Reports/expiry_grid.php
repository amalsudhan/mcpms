<?php
if(!isset($_SESSION))  session_start();
include("../Functions/commonfns.php");
/*f($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	$counter_indx=8;*/
	$qry_grid=$_SESSION['qryu_grid'];
	//print("aaaaaaaaaaaaaaaaaaaaaaaaaaaa");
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
  // $aColumns = array('dm.despatch_id','dm.dtype','dm.amount','dm.despatch_date','dd.product_id','dd.batch_id','dd.quantity','dd.sr');
   
    $aColumns = array('dm.despatch_id','dm.despatch_date','dm.dtype','dd.batch_id','dd.product_id','dd.quantity','dd.sr','dd.sr');
   
    /* Indexed column (used for fast and accurate table cardinality) */
    $sIndexColumn = "despatch_id";//,"despatch_index"
    $sIndexColumn1 = "despatch_id";
	 //echo $qry;
    /* DB table to use */
    $sTable = "godown.despatch_m ";//.$qry_grid ;
    $sTable1 = "godown.despatch_d";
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
			if( $_GET[ 'bSortable_'.intval($_GET['iSortCol_'.$i]) ] == "true" )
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
				 if($aColumns[$i]=="dm.despatch_date")
				{
					//$sWhere .="cast(".$aColumns[$i]." as text ) ILIKE '%".getdbdate( $_GET['sSearch'])."%' OR ";
					$sWhere .="cast(".$aColumns[$i]." as text ) ILIKE '%".getdbdate( $_GET['sSearch'])."%' OR ";
				}
				else if ( $aColumns[$i] == "dd.product_id" )
				{
					$productid=$aRow['product_id'];
					if($productid)
						$product_search=getAfield($gaSql['link'],"description","parameter.product_m","where  		product_id='$productid'");
				$sWhere .=" product_id IN(select product_id from parameter.product_m where cast(description as text) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%') OR ";
				}
				else if ($aColumns[$i]=='dd.sr')
            	{
				$quan=$aRow['quantity'];
				$sr=$aRow['sr'];
				$productid=$aRow['product_id'];
				//$amount=$quan*$sr;
				//$row[]=$amount;
				if($productid)
				$sWhere .=" product_id IN(select product_id from godown.despatch_d where (sr*quantity as int) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%') OR ";
				}
				else if($aColumns[$i]=="dm.dtype")
               		$sWhere .= "cast(".$aColumns[$i]." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";
			
				//"cast(".$aColumns[$i]." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";
				
				else if ( $aColumns[$i] == "dd.product_id" )
				{
					$id=$aRow['batch_id'];
					$product_id=$aRow['product_id'];
				//$ra="select expiry_date from godown.stock_godown_m where product_id='$product_id' and   batch_id='$id'";
					if($productid)
						//$product_search=getAfield($gaSql['link'],"description","parameter.product_m","where  		product_id='$productid'");
				$sWhere .=" product_index IN(select product_index from godown.stock_godown_m  where cast(expiry_date as text)  ILIKE '%".getdbdate( $_GET['sSearch'])."%') OR ";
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
     
     
    $sWhere.=" where dm.despatch_id is not null and app_stat=3".$qry_grid;
    $sQuery = "
        SELECT ".str_replace(" , ", " ", implode(", ", $aColumns))."
        FROM   $sTable as dm JOIN  $sTable1 as dd  on dm.$sIndexColumn=dd.$sIndexColumn1
        $sWhere
        $sOrder
        $sLimit
    ";
	//echo $sQuery;
    $rResult=pg_query( $gaSql['link'], $sQuery ) or die(pg_last_error());
    $sQuery = "
        SELECT $sIndexColumn
        FROM   $sTable
    ";
	//echo  $sQuery ;
    $rResultTotal = pg_query( $gaSql['link'], $sQuery ) or die(pg_last_error());
    $iTotal = pg_num_rows($rResultTotal);
    pg_free_result( $rResultTotal );
    if ( $sWhere != "" )
    {
        $sQuery = "
            SELECT dm.$sIndexColumn
            FROM   $sTable as dm JOIN  $sTable1 as dd  on dm.$sIndexColumn=dd.$sIndexColumn1
            $sWhere
        ";
		//echo $sQuery ;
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
	    $row=array();
		//echo $aRow;
	  // print_r($aRow);
		
        for ( $i=0 ; $i<(count($aColumns)) ; $i++ )
        {
			  

     	   if ($aColumns[$i]=='dm.despatch_id')
            {
               $row[]=$aRow['despatch_id'];
			}
			
			if ($aColumns[$i]=='dm.despatch_id')
           {
             	$id=$aRow['despatch_id'];
				$ra="select  product_id from godown.despatch_d where despatch_id='$id'";
			   	$off=pg_query($ra);
				while($obj = pg_fetch_array($off))
		    	{
					//$product_id=$obj->product_id;
					$product=$aRow['product_id'];
					if($product)
					$productname=getAfield($gaSql['link'],"description","parameter.product_m","where  product_id='$product'");
			}
			$row[]=$productname;
			
			}
			if ($aColumns[$i]=='dm.despatch_date')
            {
				$desp_date=$aRow['despatch_date'];
				$despatched_date=getdisplaydate($desp_date);
               $row[]=$despatched_date;
			}
			if ($aColumns[$i]=='dd.batch_id')
            {
                $row[]=$aRow['batch_id'];
			}
			if ($aColumns[$i]=='dd.quantity')
            {
				$row[]=$aRow['quantity'];
			}

			
			/*if ($aColumns[$i]=='dm.despatch_date')
            {
				//$row[]=$aRow['despatch_date'];
				$date=$aRow['despatch_date'];
				if($date)
				{
					$desdate=getdisplayexpiry($date);
					$row[]=$desdate;
				}
			}*/
			
			if ($aColumns[$i]=="dd.product_id")
           {
             	$id=$aRow['batch_id'];
				$product_id=$aRow['product_id'];
				$ra="select expiry_date from godown.stock_godown_m where product_id='$product_id' and   batch_id='$id'";
				$off=pg_query($ra);
				while($obj = pg_fetch_object($off))
				{
					$expiry_date = $obj->expiry_date;
				}
				if($expiry_date)
				{
					//$ex_date=getdisplayexpiry($expiry_date);
					$ex_date=getdisplaydate($expiry_date);
					$row[]=$ex_date;
				
				}
			
			}
			if ($aColumns[$i]=='dd.sr')
            {
				$quan=$aRow['quantity'];
				$batch_id=$aRow['batch_id'];
				$product_id=$aRow['product_id'];
				$sr=getAfield($gaSql['link'],"cr","godown.stock_godown_m","where  product_id='$product_id' and batch_id='$batch_id'");
				$amount=$quan*$sr;
				$row[]=$amount;
				//$row[]=$aRow['amount'];
			}
			
			if ($aColumns[$i]=='dm.dtype')
            {
				//$row[]=$aRow['dtype'];
				$type=$aRow['dtype'];
				if($type=='E') $dtype="Expired";
				else if($type=='D') $dtype="Damaged";
				else if ($type=='B') $dtype="Banned";
				else if ($type=='S') $dtype="Slow Moving";
				$row[]=$dtype;
				
				
			}
			
          }
        $output['aaData'][]=$row;
	    }
    //}
    echo json_encode( $output );
    // Free resultset
    pg_free_result( $rResult );
     
    // Closing connection
    pg_close( $gaSql['link'] );
?>