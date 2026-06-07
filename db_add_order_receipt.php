<!DOCTYPE html>
<?php 
include('../include/dbconn.php');

include ("../login/session.php");
session_start();

if (!isset($_SESSION['username'])) {
        header('Location: ../login');
		} 

                $sqlUSER= "SELECT * from user";
				$queryUSER = mysqli_query($dbconn, $sqlUSER) or die ("Error: " . mysqli_error());
				$rowUSER = mysqli_num_rows($queryUSER);
				$rUSER= mysqli_fetch_assoc($queryUSER);



		
?>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body {
  font-family: "Lato", sans-serif;
  color: #cc7a00;
  background-image:url('');
  background-repeat: no-repeat;
  background-attachment: fixed;
  background-size: cover;
  background-color: #ffffff;
}

div {
  max-width: 500px;
  height: 100px;
}

.sidenav {
  height: 100%;
  width: 200px;
  position: fixed;
  z-index: 1;
  top: 0;
  left: 0;
  background-color: #000000;
  overflow-x: hidden;
  padding-top: 20px;
}

.sidenav a {
  padding: 6px 6px 6px 6px;
  text-decoration: none;
  font-size: 14px;
  color: #818181;
  display: block;
}

.sidenav a:hover {
  color: #f1f1f1;
}

.greatinguser{
  text-transform: uppercase;
}

.main {
  margin-left: 200px; /* Same as the width of the sidenav */
}

.container{
  font-family: "Lato", sans-serif;
  color: #000000;
  margin-left: 200px;
}

@media screen and (max-height: 450px) {
  .sidenav {padding-top: 15px;}
  .sidenav a {font-size: 18px;}
}


</style>



</head>
<body>

<div class="sidenav">
<b>
 Mon-Fri: 8am to 2pm <br>
 Sat-Sun: 11am to 4pm 
</b><br><br>
  <a href="../index.html">HOME</a>
  <a href="#">ABOUT</a>
  <a href="#">COFFEE</a>
  <a href="#">CONTACT</a>
  <!--<a href="login/index.html">LOGIN</a>
  <a href="signup/index.html">SIGNUP</a>-->
  <br>
  <b> Admin Dashboard</b>
  <a href="../login/logout.php">Logout</a>
  <br>
  
  <b>User</b>
  <a href="view_user.php">View</a>
  <a href="update_view_user.php">Update</a>
  <a href="search_user.php">Search</a>
  
  <b>Product</b>
  <a href="add_product.php">Add</a>
  <a href="view_product.php">View</a>
  <a href="update_view_product.php">Update</a>
  <a href="search_product.php">Search</a>
  
  <b>Order</b>
  <a href="add_order.php">Add</a>
  <a href="view_order.php">View</a>
  <a href="update_view_order.php">Update</a>
  <!--<a href="search_order.php">Search</a>-->
	
  <b>Report</b>
  <a href="#">User Report</a>
  <a href="#">Product Report</a>
  <a href="#">Order Report</a>
</div>

<div class="main">
  <div class="greatinguser">
	<h1><?php echo $_SESSION['username']; ?></h1>
	<h3>Coffee House Administrator Dashboard</h3>
  </div> 
</div>

<div class="container">

<h3></h3>

<fieldset>
          		<!--  (Recipt Code)  -->
				<?php
                date_default_timezone_set("Asia/Kuala_Lumpur");
                $date = date("Y-m-d");
                $time = date("H:i:s");
                
                //$sid = $_SESSION['id'];
                
                if(isset($_POST['submit']))
                {
                    $user_id = $_POST['customer'];
					$dateo = $_POST['dateo'];
					$datep = $_POST['datep'];
					$timep = $_POST['timep'];
					$pstatus="processing";
					
					$row = $_POST['bil'];
					
                    $oid = "oid";
                    $pid = "pid";
                    $pname = "pname";
					$pcat = "pcat";
					$psize = "psize";
                    $quantity = "quantity";	
                    $price = "price";
  				
                    $order_id = 1;
					
                    //$o_1 = mysql_query("SELECT * FROM order_tab");
                    //$number_of_rows = mysql_num_rows($o_1);
					
					$sql= "SELECT * FROM orders";
					$query = mysqli_query($dbconn, $sql) or die ("Error: " . mysqli_error());
					$row = mysqli_num_rows($query);
					$r= mysqli_fetch_assoc($query);
					
                    if($row!=0)
                        {
                            $order_id = $row + 1;
                        }
                                
                    echo "<form id='recipt' name='recipt' method='post' action=''>
                      <table width=\"680\" border=\"0\" align=\"center\">
                        <tr>
                          <td colspan=\"5\" align=\"center\"><b>RECEIPT</b></td>
                        </tr>
						<tr>
                          <td colspan=\"5\" align=\"center\">Coffee House</td>
                        </tr>
                        <tr>
                          <td colspan=\"5\" align=\"center\">Made Just For You</td>
                        </tr>
                        <tr>
                          <td colspan=\"5\"></td>
                        </tr>
                        <tr>
                          <td colspan=\"5\"></td>
                        </tr>
                        <tr>
                          <td>Transaction</td>
                          <td colspan=\"4\">: ".$order_id."</td>
                        </tr>
                        <tr>
                          <td>Date</td>
                          <td colspan=\"4\">: ".$date."&nbsp;&nbsp;
                                            ".$time."</td>
                        </tr>
                        <tr>
                          <td>User ID</td>
                          <td colspan=\"4\">: ".$user_id."</td>
                        </tr>
                        <tr>
                          <td colspan=\"5\"><hr /></td>
                        </tr>
                        <tr>
                          <td width=\"45\">Code</td>
                          <td width=\"1000\">Name</td>
                          <td width=\"45\">Price/Unit</td>
                          <td width=\"45\">Quantity</td>
                          <td width=\"45\">Total</td>
                        </tr>";
                        
                        $itemCount = 0;
                        $totalPrice = 0;
                        $strCash = $_POST['cash'];
                        $cash = intval($strCash);
                        
                        for($a=0;$a<$row;$a++)
                        {
                            $strpid = $_POST[''.$pid.$a.''];
                            $strQuantity = $_POST[$quantity.$a];	
                            $strPrice = $_POST[$fPrice.$a];	
							echo $strQuantity;
							echo $strpid;
							
							$sqlf= "SELECT product_name, product_id FROM product WHERE product_id = '$strpid'";
							$queryf = mysqli_query($dbconn, $sqlf) or die ("Error: " . mysqli_error());
							$rowf = mysqli_num_rows($queryf);
							$rf= mysqli_fetch_assoc($queryf);
					
							$sPid = $rf['product_id'];
							
                            //buat pengiraan utk total setiap line dan wuantity
                            if($strQuantity > 0)
                            {
                               // $ol_1 = "INSERT INTO order_list (OL_QTY, O_ID, F_ID) 
                                     //   VALUES('".$strQuantity."', '".$order_id."', '".$sFid."')";
                                //mysql_query($ol_1) or die ("Error:".mysql_error($dbconn));
                                //mysqli_query($dbconn,$ol_1 ) or die ("Error: " . mysqli_error());
                                $strTotal = (intval($strPrice) * intval($strQuantity));
                                
                                echo "<tr>
                                  <td>".$sPid."</td>
                                  <td>".$rf['product_name']."</td>
                                  <td>".$strPrice."</td>
                                  <td>".$strQuantity."</td>
                                  <td>".$strTotal."</td>
                                </tr>";
                                $itemCount = $itemCount + intval($strQuantity);
                                $totalPrice = $totalPrice + (intval($strQuantity) * intval($strPrice));
                            }
                        }
                        
                        //$o_1 = "INSERT INTO order_tab (O_ID, O_TIME, O_DATE, S_ID) 
                               // VALUES('".$order_id."', '".$time."', '".$date."', '".$sid."')";
                        //mysql_query($o_1) or die ("Error:".mysql_error($dbconn));
                        //mysqli_query($dbconn,$ol_1 ) or die ("Error: " . mysqli_error());
                        $change = intval($cash) - intval($totalPrice);
                
                        echo"
                        <tr>
                          <td colspan=\"5\"><hr /></td>
                        </tr>
                        <tr>
                          <td colspan=\"4\">Item Count</td>
                          <td colspan=\"1\" align=\"right\">".$itemCount."</td>
                        </tr>
                        <tr>
                          <td colspan=\"4\">Grand Total</td>
                          <td colspan=\"1\" align=\"right\">".$totalPrice."</td>
                        </tr>
                        <tr>
                          <td colspan=\"4\">Cash</td>
                          <td colspan=\"1\" align=\"right\">".$cash."</td>
                        </tr>
                            <tr>
                          <td colspan=\"5\"><hr /></td>
                        </tr>
                        <tr>
                          <td colspan=\"4\">Change</td>
                          <td colspan=\"1\" align=\"right\">".$change."</td>
                        </tr>
                        <tr>
                          <td colspan=\"5\"><hr /></td>
                        </tr>
                        <tr>
                          <td colspan=\"5\" align=\"center\">Thank You</td>
                        </tr>
                        <tr>
                          <td colspan=\"5\" align=\"center\">Plese Come Again</td>
                        </tr>
                      </table>
                    </form>";
                }
      ?>
    </fieldset> 
</div>
</body>
</html>