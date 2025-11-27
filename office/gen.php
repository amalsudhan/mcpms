<?php
///set table name
$tablename="onlineapplication.iti_application";


///field array for generation
$arrayfields=array(
                   array('txtname','t'),
                   array('radgender','i'),
                   array('txtdob','t'),
                   array('cboreligion','i'),
                   array('cbojawancat','i'),
                   array('cborescat','i'),
				   array('txtaadhar','i'),
                   array('txtfathername','t'),
                   array('txtmother','t'),
                   array('cboblood','i'),
                   array('chkrepatriot','t'),
				   
                   array('txthousename','t'),
				   array('txtstreetotplace','t'),
                   array('txtpostofc','t'),
                   array('cmbstate','i'),
                   array('cmbdistrict','i'),
                   array('cmbcorptn','i'),
                   array('cmbmunciplty','i'),
				   array('cmbpanchyth','i'),
                   array('cmbblock','i'),
                   array('txtpincode','i'),
                   array('txtmobnum','i'),
				   array('txtlannum','t'),
				   array('txtemail','t'),
                   array('cmbnatveplace','i'),
                   array('txthousename1','t'),
				   array('txtstreetotplace1','t'),
                   array('txtpostofc1','t'),
                   array('cmbstate1','i'),
                   array('cmbdistrict1','i'),
                   array('cmbcorptn1','i'),
                   array('cmbmunciplty1','i'),
				   array('cmbpanchyth1','i'),
                   array('cmbblock1','i'),
                   array('txtpincode1','i'),
                   array('txtmobnum1','i'),
				   array('txtlannum1','t'),
				   array('txtemail1','t'),
                   array('cmbnatveplace1','i'),
				   array('rad_eligible','i'),				   
				   array('cmbmatricltn','i'),
                   array('txtyearofpass','i'),
                   array('cmbmonthofpass','i'),
                   array('txtregnum','t'),
                   array('cmbbordorunivsty','i'),
				  /* array('txtamount','i'),*/
				   array('cmbacdyr','i'),
				   array('cmbacdsessn','i'),
				   array('rad_ncc','i'),
				   array('rad_statelevel','i'),	
				   array('rad_nativity','i'),
				   array('rad_higher','i'),
				   array('cmbdistcho1','i'),
				   array('cmbinstcho1','i'),
				   array('cmbtradtyp1','i'),
				   array('cmbtradecho1','i'),
				    array('cmbdistcho2','i'),
				   array('cmbinstcho2','i'),
				   array('cmbtradtyp2','i'),
				   array('cmbtradecho2','i'),
				    array('cmbdistcho3','i'),
				   array('cmbinstcho3','i'),
				   array('cmbtradtyp3','i'),
				   array('cmbtradecho3','i'),
				    array('cmbdistcho4','i'),
				   array('cmbinstcho4','i'),
				   array('cmbtradtyp4','i'),
				   array('cmbtradecho4','i'),
				    array('cmbdistcho5','i'),
				   array('cmbinstcho5','i'),
				   array('cmbtradtyp5','i'),
				   array('cmbtradecho5','i'),
				   array('txtenglish1','i'),
				    array('txtenglish2','i'),
					 array('txtmaths1','i'),
					 array('txtmaths2','i'),
					 array('txtphysics','i'),
					  array('txtchemistry','i'),
				  array('applicationstatus','i')
					
);


///validation for avoiding SQL injection & XSS attacks

function validate($data)
{
  // remove whitespaces from begining and end
   $data = trim($data);
    $data=str_replace(";","",$data);
    $data=str_replace("--","",$data);
    $data=str_replace("%","",$data);
    $data=str_replace("'\'","",$data);
    $data=str_replace("'","",$data);
    $data=str_replace("*","",$data);
        $data=str_replace("=","",$data);
        $data=str_replace("+","",$data);
        $data=str_replace("&","",$data);
        $data=str_replace("&quot;","",$data);
        $data=str_replace("&&","",$data);
        $data=str_replace("and","",$data);
        $data=str_replace("AND","",$data);
        $data=str_replace("SELECT","",$data);
    $data=pg_escape_string($data);
    $data=strip_tags($data);
  return $data;
}




echo "///generate Table <br>";
$sql="'create table $tablename(slno serial not null ";
foreach ($arrayfields as $fields)
{
  if($fields[1]=='t')
    $type='character varying';
  else
    $type='integer';
$sql.=",".$fields[0]." $type ";
}
$sql.=");';";
echo 'SQL='.$sql."<br><br><br>";

//execute SQL.



echo " ///generate initialisations <br>";
echo '<?php ';
echo "<br>";

foreach ($arrayfields as $fields)
{
  if($fields[1]=='t')
    $def='NULL';
  else
    $def=0;
   echo '$'.$fields[0].'=isset($_POST['.$fields[0].'])?validate($_POST['.$fields[0].']):'.  $def.';';
   echo '<br><br><br>';
}


echo "/// code for save function <br><br>";
echo 'if(isset($_POST["SubmitSave"]) && ($_POST["SubmitSave"]=="SAVE") <br> { <br>';


  foreach ($arrayfields as $fields)
  {
    if($fields[1]=='t')
      {
          echo ' if (($'.$fields[0].'!="") && ($'.$fields[0].'!=NULL))';
          echo ' $'.$fields[0]."='$".$fields[0]."';<br>";
          echo ' else $'.$fields[0]."=NULL;";
      }
    else
      {
        echo 'if (($'.$fields[0].'!="") && ($'.$fields[0].'!=0))';
        echo ' $'.$fields[0]."='$".$fields[0]."';<br>";
        echo ' else $'.$fields[0]."=NULL;";
      }
     echo '<br>';
  }

////generate insert query

echo '$sql='."'insert into $tablename (";
$k=0;$tot=count($arrayfields);
foreach ($arrayfields as $fields)
{
  $k++;
  if($k!=$tot)
  {
    echo ' '.$fields[0].', ';
  }
  else {
    echo ' '.$fields[0].' ';
  }
}

echo ") values ( ";

$k=0;$tot=count($arrayfields);
foreach ($arrayfields as $fields)
{
  $k++;
  if($k!=$tot)
  {
    echo ' $'.$fields[0].', ';
  }
  else {
    echo ' $'.$fields[0].' ';
  }
}
echo ") ';";
echo '<br> }';

echo "<br>";
echo'?>';

?>
