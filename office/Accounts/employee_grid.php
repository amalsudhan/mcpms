<?php
include("../Functions/commonfns.php");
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
    $aColumns = array( 'emp_id','emp_name' ,'djoin' ,'designation','approveflg','emp_index','delete_flag');
     
    /* Indexed column (used for fast and accurate table cardinality) */
    $sIndexColumn = "emp_index";
     
    /* DB table to use */
    $sTable = "parameter.employee_m where delete_flag is null";
     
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
	//$sWhere= " WHERE  $aColumns[6] is null";
    if ( $_GET['sSearch'] != "" )
    {
        $sWhere = "AND (";
        for ( $i=0 ; $i<count($aColumns) ; $i++ )
        {
            if ( $_GET['bSearchable_'.$i] == "true" )
            {  
			   if($aColumns[$i]=="djoin")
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
		 if($aColumns[$i]=="approveflg") 
			{ 
				//$aRow[ $aColumns[$i] ]='&nbsp;'; 
				$approveflg=$aRow[$aColumns[$i] ];
				if($approveflg==1)   $row[] =  "Saved";
			    else if($approveflg== 2)  $row[] =  "Updated";
				else if($approveflg==3)   $row[] = "Approved";
			    else  $row[]="&nbsp;";
			}
			
			/*else if ( $aColumns[$i] == "designation" )
            {
                $designation1=$aRow[ $aColumns[$i] ];
				if($designation1)
				$designation=$aRow[ 'designation1' ];
				$designation=getAfield($gaSql['link'],"designation","security.designation","where  desigid='$designation'");
				//$amount=$amount1-$adj_amount;
				$row[] = $designation;
            }*/
			/*else if ( $aColumns[$i] == "designation" )
            {
                /* Special output formatting for 'version' column */
				/*$passstr=$aRow[ 'designation' ].",Edit_employee";
				//echo $passstr;
				$passstr1=$aRow[ 'designation' ];
				$passstr1=getAfield($gaSql['link'],"designation","security.designation","where  desigid='$passstr1'");

				//$img="<img src='../images/bedit.png' id=\"img$passstr1\" onclick=\"ajaxpagemcpms('".$passstr."'),color_change('".     $passstr1."')\"/> ";
                $row[] = $passstr1;
            }*/
			
			else if ( $aColumns[$i] == "emp_index" )
            {
                /* Special output formatting for 'version' column */
				$passstr=$aRow[ 'emp_index' ].",Edit_employee";
				//echo $passstr;
				$passstr1=$aRow[ 'emp_index' ];
				$img="<img src='../images/bedit.png' id=\"img$passstr1\" onclick=\"ajaxpagemcpms('".$passstr."'),color_change('".     $passstr1."')\"/> ";
                $row[] = $img;
            }
			else if( $aColumns[$i] == "djoin")
			{
				$row[] = ($aRow[ $aColumns[$i] ]==null) ? '-' : getdisplaydate($aRow[ $aColumns[$i] ]);
			}
			
            else if ( $aColumns[$i] != ' ' )
            {
                /* General output */
                $row[] = $aRow[ $aColumns[$i] ];
            }
			else if($aRow[ $aColumns[$i] ]=="") 
			{ 
				$aRow[ $aColumns[$i] ]='&nbsp;'; 
			}
			/*else if($aRow[ $aColumns[$i] ] == "djoin")
			{
				$aRow[ $aColumns[$i] ]=getdisplaydate($aRow[ $aColumns[$i] ]);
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