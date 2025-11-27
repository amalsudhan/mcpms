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
	 $radvalue=$_SESSION['show_type'];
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
	if($radvalue==1)
	{
	 $aColumns = array( 'product_index','product_index as ob','sum((qty + free +replaced)*cast(pack as integer)) as purchase','product_index as sale','product_index as bad','product_index as cb','product_index as cost');
	}
	else if($radvalue==2)
	{
	
	 $aColumns = array( 'product_index','product_index as ob','sum((qty + free +replaced)*cast(pack as integer)) as purchase','product_index as sale','product_index as bad','product_index as cb');
	}
    /* Indexed column (used for fast and accurate table cardinality)*/
    $sIndexColumn = "product_index";
    /* DB table to use */
    $sTable = "godown.purchase_invoice_d".$qry_grid.")";
     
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
			
			/*if ( $aColumns[$i] == "product_index as ob" )
			{
                $sOrder = "";
            }
			else
			if ( $aColumns[$i] == "product_index as sale" )
			{
                $sOrder = "";
            }
			else
			if ( $aColumns[$i] == "product_index as bad" )
			{
                $sOrder = "";
            }
			else
			if ( $aColumns[$i] == "product_index as cb" )
			{
                $sOrder = "";
            }
			else
			if ( $aColumns[$i] == "product_index as cost" )
			{
                $sOrder = "";
            }
			else*/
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
				if ( $aColumns[$i] == "product_index " )
				{
					
					$sWhere .=" product_index IN(select product_index from parameter.product_m where cast(description as text) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%') OR ";
				}
				else
				if ( $aColumns[$i] == "product_index as ob" )
				{
					//$description=$aRow[ "ob" ];
					//if($description)
					
					$sWhere .=" product_index IN(select product_index from parameter.product_m where cast(description as text) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%') OR ";
				}
				else
				if ( $aColumns[$i] == "product_index as sale" )
				{
					/*$product_index=$aRow[ "compny" ];
					if($product_index)
					$comp_id=getAfield($gaSql['link'],"comp_id","parameter.product_m","where  product_index='$product_index'");
					//$sWhere .="cast(".$company_name_ser." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";*/
					$sWhere .=" product_index IN(select product_index from parameter.product_m where cast(description as text) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%') OR ";
				}
				else
				if ( $aColumns[$i] == "product_index as bad" )
				{
					/*$product_index=$aRow[ "chemical_name" ];
					if($product_index)
					$chemical_name=getAfield($gaSql['link'],"chemical_name","parameter.product_m","where  product_index='$product_index'");
					//$sWhere .="cast(".$company_name_ser." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";*/
					$sWhere .=" product_index IN(select product_index from parameter.product_m where cast(description as text) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%') OR ";
				}
				else
				if ( $aColumns[$i] == "sum((qty + free +replaced)*cast(pack as integer)) as purchase" )
				{
					/*$product_index=$aRow[ "cost" ];
					if($product_index)
					$cost=getAfield($gaSql['link'],"mrp","godown.stock_godown_m","where  product_index='$product_index'");
					//$sWhere .="cast(".$company_name_ser." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";*/
					$sWhere .=" product_index IN(select product_index from parameter.product_m where cast(description as text) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%') OR ";
				}
				else
				if ( $aColumns[$i] == "product_index as cb" )
				{
					/*$product_index=$aRow[ "cost" ];
					if($product_index)
					$cost=getAfield($gaSql['link'],"mrp","godown.stock_godown_m","where  product_index='$product_index'");
					//$sWhere .="cast(".$company_name_ser." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";*/
					$sWhere .=" product_index IN(select product_index from parameter.product_m where cast(description as text) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%') OR ";
				}
				else
				if ( $aColumns[$i] == "product_index as cost" )
				{
					/*$product_index=$aRow[ "price" ];
					if($product_index)
					$cost=getAfield($gaSql['link'],"pricerevision","godown.stock_godown_m","where  product_index='$product_index'");
					//$sWhere .="cast(".$company_name_ser." as text ) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%' OR ";*/
					$sWhere .=" product_index IN(select product_index from parameter.product_m where cast(description as text) ILIKE '%".pg_escape_string( $_GET['sSearch'] )."%') OR ";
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
        $sWhere group by product_index
        $sOrder
        $sLimit
    ";
echo $sQuery;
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
				  $prodectindex=$aRow[ $aColumns[$i]];
				  $pname=getAfield($gaSql['link'],"description","parameter.product_m","where  product_index='$prodectindex' order by 
				  description asc");
				  $row[]=$pname;
			 }
			 elseif($aColumns[$i] =="product_index as ob")
			 {
				   $pindex=$aRow['product_index'];
				   $ob_qry =pg_query($gaSql['link'],"select sum((qty + free +replaced)*cast(pack as integer)) as ob  from 
				      godown.purchase_invoice_d where invoice_index in (select invoice_index from godown.purchase_invoice_m 
					  where app_status = 3 and invoice_date>='$frm_date'  and invoice_date<='$to_date' )
					  and product_index =$pindex");
				
				    $ob_data = pg_fetch_object($ob_qry);
				    $ob1=$ob_data->ob;
					if($radvalue==1)
				    {
			           $ob=$ob+$ob1;
					}
					else if($radvalue==2)
					{
					 $sql=pg_query($gaSql['link'],"select AVG(CR/cast(pack as integer)) as cr FROM godown.purchase_invoice_d  
					                     where invoice_index in (select invoice_index from godown.purchase_invoice_m 
					                     where app_status = 3 and invoice_date>='$frm_date'  and invoice_date<='$to_date' )
					                     and product_index =$pindex");
										 
					 
					 $res=pg_fetch_object($sql);
				     $cr=$res->cr;
					 $ob=$ob+($ob1*$cr);
					}
					 $row[]=round($ob,2);
			 }
			 elseif ( $aColumns[$i] == "sum((qty + free +replaced)*cast(pack as integer)) as purchase" )
			 {
				   $pindex=$aRow['product_index'];
				   if($radvalue==1)
				   {
					 $row[]=round($aRow['purchase'],2);
				   }
				   else
				   {
					  $sql=pg_query($gaSql['link'],"select AVG(CR/cast(pack as integer)) as cr FROM godown.purchase_invoice_d  
											 where invoice_index in (select invoice_index from godown.purchase_invoice_m 
											 where app_status = 3 and invoice_date>='$frm_date'  and invoice_date<='$to_date' )
											 and product_index =$pindex");
					  $res=pg_fetch_object($sql);
					  $cr=$res->cr;
					  
					  $purc=$aRow['purchase'];
					  $totalpur=$purc*$cr;
					  $row[]=round($totalpur,2);
					  
				   }
			 }  
		     elseif($aColumns[$i] == "product_index as sale")
			 {
				$pindex=$aRow['product_index'];
				
				 
				  $saled_qry = pg_query($gaSql['link'], "select sum(quantity) as sq from counter.sales_d  where bill_index IN 
					 (select bill_index from counter.sales_m where bill_date>='$frm_date' and bill_date<='$to_date' )  and
				       product_index =$pindex");
					   
			            $selled_qty = pg_fetch_object($saled_qry);
						$sq1=$selled_qty->sq;
						if($radvalue==1)
			            {
						  $sq=$sq+$sq1;
					    }
						else
						{
						   $sql=pg_query($gaSql['link'],"select AVG(CR/cast(pack as integer)) as cr FROM godown.purchase_invoice_d  
					                     where invoice_index in (select invoice_index from godown.purchase_invoice_m 
					                     where app_status = 3 and invoice_date>='$frm_date'  and invoice_date<='$to_date' )
					                     and product_index =$pindex");
				          $res=pg_fetch_object($sql);
				          $cr=$res->cr;
						  $sq=$sq+($sq1*$cr);
						}
						$row[]=round($sq,2);
			 }
		     elseif($aColumns[$i] == "product_index as bad")
			 {    
				$pindex=$aRow['product_index'];
				
				  $dam_qry =pg_query($gaSql['link'],"select sum(quantity) as dq from counter.counter_damaged_stock_d 
				          where cdamage_index in (select cdamage_index from counter.counter_damaged_stock_m 
						  where cdamage_date>='$frm_date' and cdamage_date<='$to_date') and product_index =$pindex");
						  
		 		          $dam_qty=pg_fetch_object($dam_qry);
						  $dq1=$dam_qty->dq;
						  if($radvalue==1)
			              {
						    $dq=$dq+$dq1;
						  }
						  else
						  {
						   $sql=pg_query($gaSql['link'],"select AVG(CR/cast(pack as integer)) as cr FROM godown.purchase_invoice_d  
					                     where invoice_index in (select invoice_index from godown.purchase_invoice_m 
					                     where app_status = 3 and invoice_date>='$frm_date'  and invoice_date<='$to_date' )
					                     and product_index =$pindex");
				            $res=pg_fetch_object($sql);
				            $cr=$res->cr;
							$dq=$dq+($dq1*$cr);
						  }
						   $row[]=round($dq,2);
		     }
		     elseif($aColumns[$i] == "product_index as cb")
		     {
			      
				  $pindex=$aRow['product_index'];
				  $sql=pg_query($gaSql['link'],"select AVG(CR/cast(pack as integer)) as cr FROM godown.purchase_invoice_d  
					                     where invoice_index in (select invoice_index from godown.purchase_invoice_m 
					                     where app_status = 3 and invoice_date>='$frm_date'  and invoice_date<='$to_date' )
					                     and product_index =$pindex");
				   $res=pg_fetch_object($sql);
				   $cr=$res->cr;
				   
				   if($radvalue==1)
			       {
				      $pur=$aRow['purchase'];
				   }
				   else if($radvalue==2)
				   {
				   	$pur=$aRow['purchase']*$cr;
				   }
				  $dq=0;
				  $ob=0;
				  $sq=0;
				  $cb=0;
			
				    $ob_qry =pg_query($gaSql['link'],"select sum((qty + free +replaced)*cast(pack as integer)) as ob  from 
				      godown.purchase_invoice_d where invoice_index in (select invoice_index from godown.purchase_invoice_m 
					  where app_status = 3 and invoice_date>='$frm_date'  and invoice_date<='$to_date' )
					  and product_index =$pindex");
					   
				     $ob_data = pg_fetch_object($ob_qry);
				     $ob1=$ob_data->ob;
					 
				    
					
					 if($radvalue==1)
					 {
			           $ob=$ob+$ob1;
					 }
					 else
					 {
					   $ob=$ob+($ob1*$cr);
					 }
				     /***********************************************************************************************/
				      $saled_qry = pg_query($gaSql['link'], "select sum(quantity) as sq from counter.sales_d  where bill_index IN 
					    (select bill_index from counter.sales_m where bill_date>='$frm_date' and bill_date<='$to_date' )  and
				        product_index =$pindex");
				      $selled_qty = pg_fetch_object($saled_qry);
				      $sq1=$selled_qty->sq;
					  if($radvalue==1)
					  {
				        $sq=$sq+$sq1;
					  }
					  else
					  {
					    $sq=$sq+($sq1*$cr);
					  }
				    /***********************************************************************************************/
				     $dam_qry =pg_query($gaSql['link'],"select sum(quantity) as dq from counter.counter_damaged_stock_d 
				          where cdamage_index in (select cdamage_index from counter.counter_damaged_stock_m where 
						  cdamage_date>='$frm_date' and cdamage_date<='$to_date') and product_index =$pindex");
		 		          $dam_qty = pg_fetch_object($dam_qry);
						  $dq1=$dam_qty->dq;
						  if($radvalue==1)
					      {
						   $dq=$dq+$dq1;
						  }
						  else
						  {
						    $dq=$dq+($dq1*$cr);
						  }
						  
				           $cb=($ob+$pur)-($sq+$dq);
				   
			       $row[]=round ($cb,2);
				   
				   $dq=0;
			       $ob=0;
			       $sq=0;
			       $cb=0;	 
		      }
			 elseif($aColumns[$i] == "product_index as cost")
			 {
			 
				  $pindex=$aRow['product_index'];
				  $sql=pg_query($gaSql['link'],"select AVG(CR/cast(pack as integer)) as cr FROM godown.purchase_invoice_d  
					                     where invoice_index in (select invoice_index from godown.purchase_invoice_m 
					                     where app_status = 3 and invoice_date>='$frm_date'  and invoice_date<='$to_date' )
					                     and product_index =$pindex");
				   $res=pg_fetch_object($sql);
				   $cr=$res->cr;
				   $pur=$aRow['purchase'];
				  
				    $ob_qry =pg_query($gaSql['link'],"select sum((qty + free +replaced)*cast(pack as integer)) as ob  from 
				      godown.purchase_invoice_d where invoice_index in (select invoice_index from godown.purchase_invoice_m 
					  where app_status = 3 and invoice_date>='$frm_date'  and invoice_date<='$to_date' )
					  and product_index =$pindex");
					   
				     $ob_data = pg_fetch_object($ob_qry);
				     $ob1=$ob_data->ob;
			         $ob=$ob+$ob1;
				     /***********************************************************************************************/
				      $saled_qry = pg_query($gaSql['link'], "select sum(quantity) as sq from counter.sales_d  where bill_index IN 
					    (select bill_index from counter.sales_m where bill_date>='$frm_date' and bill_date<='$to_date' )  and
				        product_index =$pindex");
				      $selled_qty = pg_fetch_object($saled_qry);
				      $sq1=$selled_qty->sq;
				      $sq=$sq+$sq1;
				    /***********************************************************************************************/
				     $dam_qry =pg_query($gaSql['link'],"select sum(quantity) as dq from counter.counter_damaged_stock_d 
				          where cdamage_index in (select cdamage_index from counter.counter_damaged_stock_m where 
						  cdamage_date>='$frm_date' and cdamage_date<='$to_date') and product_index =$pindex");
		 		          $dam_qty = pg_fetch_object($dam_qry);
						  $dq1=$dam_qty->dq;
						  $dq=$dq+$dq1;
						  
				     $cb=($ob+$pur)-($sq+$dq);
					 if($radvalue==1)
					 {
					   $cost=$cb*$cr;
			           $row[]=round ($cost,2);
					 }
				   $dq=0;
			       $ob=0;
			       $sq=0;
			       $cb=0;
				   $cost=0;	 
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