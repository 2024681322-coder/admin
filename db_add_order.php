<?php 
include('../include/dbconnect.php');

$i=0;

foreach ( $_POST as $sForm => $value )
{
	$postedValue = htmlspecialchars( stripslashes( $value ), ENT_QUOTES ) ;
    $valuearr[$i] = $postedValue; 
$i++;
}

$addrecord = "INSERT INTO booking (username, product_id, order_date, order_pickup_date, quantity, status) VALUES('$valuearr[0]', '$valuearr[1]', '$valuearr[2]', '$valuearr[3]', '$valuearr[4]', 'Process')";
	//echo $addrecord;
	$result = mysql_query($addrecord) or die(mysql_error());

if ($result) {
?>
<script type="text/javascript">
	window.location = "product.php?site=04"
</script>
<?php } ?>