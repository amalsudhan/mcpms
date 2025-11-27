<?php
if(!isset($_SESSION))  session_start();
include("../Functions/commonfns.php");
$qry_grid=$_SESSION['grid_qry'];
$counterindex=$_SESSION['co_index'] ;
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
	 
		 $aColumns = array('product_index as item','product_index as type','product_index as chemicalname','product_index as company','batch_id','expiry_date','quantity','stock_godown_m_index as cont1','stock_godown_m_index as cont2','stock_godown_m_index as cont3','stock_godown_m_index as cont4','stock_godown_m_index as cont4','stock_godown_m_index as Emer_cont','stock_godown_m_index as Ext_cont','stock_godown_m_index as staff','stock_godown_m_index as total','product_index as godwn_reorder','product_index as conter_reorder','cr','sel_price','mrp','stock_godown_m_index as cost','stock_godown_m_index');
	/*********************************************************************************************************/					  
    /* Indexed column (used for fast and accurate table cardinality)*/
    $sIndexColumn = "stock_godown_m_index";
    /* DB table to use */
    $sTable = "godown.stock_godown_m".$qry_grid;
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
     /*if ( isset( $_GET['iSortCol_0'] ) )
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
    }*/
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
				/*if($aColumns[$i]=="product_index")
				{
				 $sWhere .= $aColumns[$i]." IN(select product_index from parameter.product_m where cast(description as text) ILIKE '%".
				 pg_escape_string( $_GET['sSearch'] )."%') OR ";
				}*/
				//else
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
		  if($counterindex !=0)
	      {
		   	 if( $aColumns[$i] == "product_index as item")
			 {
			    $prodectindex=$aRow['item'];
			 	$pname=getAfield($gaSql['link'],"description","parameter.product_m","where  product_index='$prodectindex' order by 
			    description asc ");
			    $row[]=$pname;
			 }
			 else if( $aColumns[$i] == "product_index as type")
			 {
			 	$prodectindex=$aRow['type'];
			 	$ptype=getAfield($gaSql['link'],"ptype","parameter.product_m","where  product_index='$prodectindex'  ");
			    $row[]=$ptype;
			 }
			 else if($aColumns[$i] == "product_index as chemicalname")
			 {
			 	$prodectindex=$aRow['chemicalname'];
			 	$chemical=getAfield($gaSql['link'],"chemical_name","parameter.product_m","where  product_index='$prodectindex' ");
			    $row[]=$chemical;
			 }
			 else if($aColumns[$i] =="product_index as company")
			 {
			     $prodectindex=$aRow['company'];
				 
				 if($prodectindex)
				 {
				  $comindex=getAfield($gaSql['link'],"comp_id","parameter.product_m","where  product_index ='$prodectindex'");
			      $row[]=$comindex;
				 }
				 else
				 {
				  $row[]='';
				 }
			 }
			 else if($aColumns[$i] == "product_index as godwn_reorder")
			 {
			 	$prodectindex=$aRow['godwn_reorder'];
			 	$reorder=getAfield($gaSql['link'],"reorder_godown","parameter.product_m","where product_index='$prodectindex'");
			    $row[]=$prodectindex;
			 }
			 else if($aColumns[$i] == "product_index as conter_reorder")
			 {
			 	$prodectindex=$aRow['conter_reorder'];
			 	$creorder=getAfield($gaSql['link'],"reorder_counter","parameter.product_m","where product_index='$prodectindex'");
			    $row[]=$creorder;
			 
			 }
		     else if($aColumns[$i] == "stock_godown_m_index ")
			 {
				$stockindex=$aRow['stock_godown_m_index'];
				$sql=pg_query($gaSql['link'],"select counter_index,counter_quantity  from godown.stock_godown_d where  
				stock_godown_m_index=$stockindex");
				$re=pg_fetch_array($sql);
				$counterindex=$re['counter_index'];
				$cquanty=$re['counter_quantity'];
				if($counterindex==8)
				{
					if($aColumns[$i] == "stock_godown_m_index as cont1")
					{
					  $row[]=$cquanty;
					}
				}
				if($counterindex==9)
				{
				  if($aColumns[$i] == "stock_godown_m_index as staff")
					{
					  $row[]=$cquanty;
					}
				}
			    if($counterindex==10)
				{
				   if($aColumns[$i] == "stock_godown_m_index as cont2")
					{
					  $row[]=$cquanty;
					}
				}
				if($counterindex==11)
				{
				   if($aColumns[$i] == "stock_godown_m_index as cont3")
					{
					  $row[]=$cquanty;
					}
				}
				if($counterindex==12)
				{
				   if($aColumns[$i] == "stock_godown_m_index as cont4")
					{
					  $row[]=$cquanty;
					}
				}
				if($counterindex==13)
				{
				   if($aColumns[$i] == "stock_godown_m_index as Emer_cont")
					{
					  $row[]=$cquanty;
					}
				}
				if($counterindex==14)
				{
				   if($aColumns[$i] == "stock_godown_m_index as Ext_cont")
					{
					  $row[]=$cquanty;
					}
				}
			}
			 else  if($aColumns[$i] == "stock_godown_m_index as cost")
			 {
			   $quantity=$aRow['quantity'];
			   $selrate=$aRow['sel_price'];
			   $cost=$quantity*$selrate;
			   $row[]=0;
			 }
			 
			 else if ( $aColumns[$i] != ' ' )
             { 
                /* General output */
               $row[] = $aRow[ $aColumns[$i] ];
             }
		   
		  }
		 /* else
		  {
		  else if ( $aColumns[$i] != ' ' )
             { 
                /* General output */
               /*$row[] = $aRow[ $aColumns[$i] ];
             }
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