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
  // $aColumns = array( 'product_index as name','product_index as type','product_index as chemical_name','product_index as compny','batch_id','expiry_date','quantity','product_index as reorder','cr','sel_price','mrp','stock_godown_m_index');
     $aColumns = array( 'product_index','quantity','damaged','tot_quantity','batch_id','expiry_date','stock_godown_m_index','packet','cr','sel_price','mrp','product_id','banned');
    /* Indexed column (used for fast and accurate table cardinality) */
    $sIndexColumn = "product_index";
     
    /* DB table to use */
    $sTable = "godown.stock_godown_m where stock_godown_m_index is not null".$qry_grid;//where stock_godown_m_index is not null ";//.$qry_grid;
	    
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
				
				if ( $aColumns[$i] == "product_index" )
				{
					$product_index_new=$aRow[ "product_index" ];
				}
				if ( $aColumns[$i] == "product_index" )
				{
					$description=$aRow[ "product_index" ];
					if($description)
					$description_dis=getAfield($gaSql['link'],"description","parameter.product_m","where  product_index='$description'");
					//$sWhere .="cast(".$company_name_ser." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";
					$sWhere .=" product_index IN(select product_index from parameter.product_m where cast(description as text) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%') OR ";
				}
				else if ( $aColumns[$i] == "quantity" )
				{
					$type=$product_index_new;
					if($type)
					$ptype=getAfield($gaSql['link'],"ptype","parameter.product_m","where  product_index='$type'");
					//$sWhere .="cast(".$company_name_ser." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";
					$sWhere .=" product_index IN(select product_index from parameter.product_m where cast(ptype as text) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%') OR ";
				}
				else
				if ( $aColumns[$i] == "damaged" )
				{
					$product_index=$product_index_new;
					if($product_index)
					$comp_id=getAfield($gaSql['link'],"comp_id","parameter.product_m","where  product_index='$product_index'");
					//$sWhere .="cast(".$company_name_ser." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";
					$sWhere .=" product_index IN(select product_index from parameter.product_m where cast(comp_id as text) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%') OR ";
				}
				else
				if ( $aColumns[$i] == "tot_quantity" )
				{
					$product_index=$product_index_new;
					if($product_index)
					$chemical_name=getAfield($gaSql['link'],"chemical_name","parameter.product_m","where  product_index='$product_index'");
					//$sWhere .="cast(".$company_name_ser." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";
					$sWhere .=" product_index IN(select product_index from parameter.product_m where cast(chemical_name as text) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%') OR ";
				}
				
				 else if($aColumns[$i]=="expiry_date")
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
			if ( $aColumns[$i] == "stock_godown_m_index" )
			{
				$stock_godown_m_index_new=$aRow[ "stock_godown_m_index" ];
			}
			if ( $aColumns[$i] == "product_index" )
			{
				$product_index_new=$aRow[ "product_index" ];
			}
			if ( $aColumns[$i] == "packet" )
            {
			$packetnew=$aRow[ "packet" ];
			}
			if ( $aColumns[$i] == "product_index" )
            {
				$product_index=$product_index_new;
				if($product_index)
				$description=getAfield($gaSql['link'],"description","parameter.product_m","where  product_index='$product_index'");
				//$dis_issue=getdisplaydate($issue_date);
				$row[] = $description;
               
            }
			else
			if ( $aColumns[$i] == "quantity" )
            {
				
				$product_index=$product_index_new;
				if($product_index)
				$ptype=getAfield($gaSql['link'],"ptype","parameter.product_m","where  product_index='$product_index'");
				//$dis_issue=getdisplaydate($issue_date);
				$row[] = $ptype;  //
               
            }
			else
			if ( $aColumns[$i] == "damaged" )
            {
				
				$product_index=$product_index_new;
				if($product_index)
				$comp_id=getAfield($gaSql['link'],"comp_id","parameter.product_m","where  product_index='$product_index'");
				//$dis_issue=getdisplaydate($issue_date);
				$row[] = $comp_id;
               
            }
			else
			if ( $aColumns[$i] == "tot_quantity" )
            {
				
				$product_index=$product_index_new;
				if($product_index)
				$chemical_name=getAfield($gaSql['link'],"chemical_name","parameter.product_m","where  product_index='$product_index'");
				//$dis_issue=getdisplaydate($issue_date);
				$row[] = $chemical_name;
               
            }
			else
			if ( $aColumns[$i] == "sel_price" )
            {
			$sel_price=$aRow[ "sel_price" ];
			$stock_godown_m_index=$aRow[ "stock_godown_m_index" ];
				$batch_id=trim(getAfield($gaSql['link'],"batch_id","godown.stock_godown_m","where stock_godown_m_index='$stock_godown_m_index'"));
			$product_index=getAfield($gaSql['link'],"product_index","godown.stock_godown_m","where stock_godown_m_index='$stock_godown_m_index'");
			if($product_index && $batch_id)
			$gst_rate=getAfield($gaSql,"(cgst::float+sgst::float+igst::float+ugst::float)","godown.purchase_invoice_d","where  product_index = $product_index and batch_id = '$batch_id' " );	
			$sel_pricenew=$sel_price+($sel_price * $gst_rate/100);
			//$sel_pricenew=$sel_pricenew;
			$row[] = round($sel_pricenew,2);
            }
			else
			if ( $aColumns[$i] == "packet" )
            {
				
				$product_index=$product_index_new;
				if($product_index)
				$reorder=getAfield($gaSql['link'],"reorder_counter","parameter.product_m","where  product_index='$product_index'");
				//$dis_issue=getdisplaydate($issue_date);
				$row[] = $reorder;
               
            }
			else
			if ( $aColumns[$i] == "mrp" )
            {
				$mrp=$aRow[ "mrp" ];
				$packet=$packetnew;
				if($mrp)
				$mrpnew=$mrp/$packet;
				$mrpnew1=round($mrpnew,2);
				$row[] = $mrpnew1;
               
            }
			/*else
			if ( $aColumns[$i] == "stock_godown_m_index" )
			{
				$stock_godown_m_index=$aRow[ "stock_godown_m_index" ];
				if($stock_godown_m_index)
				$qty=getAfield($gaSql['link'],"quantity","godown.stock_godown_m","where stock_godown_m_index='$stock_godown_m_index'");
				$rate=getAfield($gaSql['link'],"cr","godown.stock_godown_m","where stock_godown_m_index='$stock_godown_m_index'");
				$cost=$qty*$rate;
				$row[] = $cost; 
			}*/
			else
			if ( $aColumns[$i] == "stock_godown_m_index" )
			{
				$stock_godown_m_index=$stock_godown_m_index_new;
				if($stock_godown_m_index)
				$qty=getAfield($gaSql['link'],"counter_quantity-sales_quantity","godown.stock_godown_d","where stock_godown_m_index='$stock_godown_m_index' and counter_index='$counter_sel'");
				$row[] = $qty;
			}
			else
			if ( $aColumns[$i] == "product_id" )
			{
				$stock_godown_m_index=$stock_godown_m_index_new;
				if($stock_godown_m_index)
				{
				$qty=getAfield($gaSql['link'],"counter_quantity-sales_quantity","godown.stock_godown_d","where stock_godown_m_index='$stock_godown_m_index' and counter_index='$counter_sel'");
				$rate=getAfield($gaSql['link'],"cr","godown.stock_godown_m","where stock_godown_m_index='$stock_godown_m_index'");
				$cost=$qty*$rate;
				$row[] = $cost; 
				}
				else
				$row[] ="";
			}
			else if ( $aColumns[$i] == "banned" )
            {
				$product_id=$aRow[ "banned" ];
				/*if($invoice_index)
				$invoice_date=getAfield($gaSql['link'],"invoice_date","godown.purchase_invoice_m","where invoice_index='$invoice_index'");
				$dis_inv=getdisplaydate($invoice_date);*/
				$row[] = '';
               
            }
			else
			if ( $aColumns[$i] == "expiry_date" )
			{
				$expiry_date=$aRow[ "expiry_date" ];
				$dis_exp=getdisplayexpiry($expiry_date);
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