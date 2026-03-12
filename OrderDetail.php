    <!DOCTYPE html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>ShopGrids - Bootstrap 5 eCommerce HTML Template.</title>
    <meta name="description" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.svg" />

    <!-- ========================= CSS here ========================= -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/LineIcons.3.0.css" />
    <link rel="stylesheet" href="assets/css/tiny-slider.css" />
    <link rel="stylesheet" href="assets/css/glightbox.min.css" />
    <link rel="stylesheet" href="assets/css/preloader.css" />
    <link rel="stylesheet" href="assets/css/Normalize.css" />
    <link rel="stylesheet" href="assets/fonts/themify-icons/themify-icons.css" />
    <link rel="stylesheet" href="assets/css/Header.css" />
    <link rel="stylesheet" href="assets/css/OrderDetail.css" />
    <link rel="stylesheet" href="assets/css/Footer.css" />
</head>

<body>
    <?php
    include './Header.php';
    ?>

    <div class="Detail-mid">
        <div class="back-arrow">
            <?php
            $conn = connectDB();
            $ptype = $_GET['OrderID'];
            $result =runQuery ("SELECT customerID FROM `orders` WHERE OrderID = 1", $conn);
            $customerID =  $result->fetch();
            echo '<a href="User.php?customerID='.$customerID['customerID'].' ">';
            $conn = null;
            ?>
                <i class="arrow-left ti-arrow-left"></i>
            </a>
        </div>
        <div class="detail-Status">
            <h1>ORDER DETAIL</h1>
        </div>
        <?php
        $conn = connectDB();
        $ptype = $_GET['OrderID'];
        $result = runQuery("SELECT * from orders where OrderID='$ptype'  ", $conn);
        
        while ($row = $result->fetch()) {
            $customerID = $row['customerID'];
            $customerName = '';
            $result1 = runQuery("SELECT FullName from customer where customerID='$customerID'  ", $conn);
            while ($row1 = $result1->fetch()) {
                $customerName = $row1['FullName'];
            }
           echo '<div class="Order-information">

           <div class="Sub-order-information">
               <p>Customer : <span>'.$customerName.'</span></p>
           </div>

           <div class="Sub-order-information">
               <p>City : <span>'.$row['city'].'</span></p>
           </div>

           <div class="Sub-order-information">
               <p>Status : <span>'.$row['status'].'</span></p>
           </div>

       </div>';
        }
        $conn = null;
        ?>
        

        
        <hr>

        <h2>Products</h2>
        <div class="products">
        <?php
        $conn = connectDB();
        $ptype = $_GET['OrderID'];
        $result = runQuery("SELECT * from orderdetails where OrderID='$ptype'", $conn);
        $i =0;
        while ($row = $result->fetch()) {
            $productID= $row['productID'];
            $productcolor= $row['orderLineNumber'];
            $result2 = runQuery("select * from product prob join productlines probl on prob.productID = probl.productID where (probl.productID = $productID AND probl.color = '$productcolor');", $conn);
            $ProductName ='';
            $Image ='';
            while ($row1 = $result2->fetch()){
                $ProductName = $row1['NameProduct'];
                $Image =$row1['img_address'];
            }
           echo '<div class="sub-products">
           <img src="'.$Image.'">
           <div class="producs-detail">
               <h3>'.$ProductName.'</h3>
               <div class="sub-producs-detail">
                    <div class="producs-Price">
                        <p>Color: <span>'.$row['orderLineNumber'].' </span></p>
                    </div>
                   <div class="producs-Price">
                       <p>Price: <span>'.$row['priceEach'].' $</span></p>
                   </div>
                   <div class="producs-Qty">
                       <p>Qty: <span>'.$row['quantityOrdered'].'</span></p>
                   </div>
               </div>
           </div>
       </div>';
        }
        $connconn = null;
        ?>
            
        </div>
        <hr>
        <div class="Order-total">
            <div class="Sub-order-total">
            <?php
                $conn = connectDB();
                $ptype = $_GET['OrderID'];
                $Total = 0;
                $result = runQuery("SELECT * from orderdetails where OrderID='$ptype'", $conn);
                while ($row = $result->fetch()) {
                    $Total += ($row['priceEach'] *$row['quantityOrdered'] );
                }
                echo '<p>Total: <span>'.$Total.' $</span></p>';
                ?>
            </div>
        </div>
    </div>

    <?php
    include './Footer.php';
    ?>
</body>

</html>