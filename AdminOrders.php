<?php
include './Function.php';
error_reporting(0) ;
define("PERPAGE_LIMIT", 6);
$city = $_GET['city'] ? $_GET['city'] : 'All' ;
$date = $_GET['date'] ? $_GET['date'] : 'All' ;
function getSoldProduct($id)
{
    $conn = connectDB();
    $sql = "SELECT SUM(quantityOrdered) as totalQuantityOrdered
    FROM orderdetails
    WHERE productID =" . $id;

    $stsm = $conn->prepare($sql); 
    $stsm->execute() ;
    $rs = $stsm->fetchAll();

    return $rs[0]['totalQuantityOrdered'];
}
function getItemsPaging()
{
    $conn = connectDB();
    $sql = '' ;
    if($GLOBALS['city'] == 'All' )
    $sql = "SELECT Orders.OrderID, Orders.OrderDate, Orders.status, account.email, SUM(orderdetails.quantityOrdered) as qty
    FROM Orders
    INNER JOIN Account ON Orders.customerID = Account.customerID
    INNER JOIN orderdetails ON Orders.OrderID = orderdetails.orderID
    GROUP by Orders.OrderID
       ";
    else if ($GLOBALS['city'] != 'All' && $GLOBALS['date'] != 'All')
    $sql = "SELECT Orders.OrderID, Orders.OrderDate, Orders.status, account.email, SUM(orderdetails.quantityOrdered) as qty
    FROM Orders
    INNER JOIN Account ON Orders.customerID = Account.customerID
    INNER JOIN orderdetails ON Orders.OrderID = orderdetails.orderID
    where city='". $GLOBALS['city'] ." 'and date(Orders.OrderDate)='" . $GLOBALS['date'] ."'
    GROUP by Orders.OrderID " ;
    else
    {
        $sql = "SELECT Orders.OrderID, Orders.OrderDate, Orders.status, account.email, SUM(orderdetails.quantityOrdered) as qty
    FROM Orders
    INNER JOIN Account ON Orders.customerID = Account.customerID
    INNER JOIN orderdetails ON Orders.OrderID = orderdetails.orderID
    where city='". $GLOBALS['city'] . "'
    GROUP by Orders.OrderID " ;
    }

    $currentPage = 1;
    if (isset($_GET['pageNumber'])) {
        $currentPage = $_GET['pageNumber'];
    }
    $startPage = ($currentPage - 1) * PERPAGE_LIMIT;
    if ($startPage < 0)
        $startPage = 0;
    $href = "AdminProducts.php?Tag-select=" .$GLOBALS['type'] ;

    $query = $sql . " limit " . $startPage . "," . PERPAGE_LIMIT;
    $result = runQuery($query, $conn);
    while ($row = $result->fetch()) {
        $questions[] = $row;
    }

    if (is_array($questions)) {
        $questions["page_links"] = paginateResults($sql, $href);
        return $questions;
    }
}
function paginateResults($sql, $href)
{
    $conn = connectDB();
    $result = runQuery($sql, $conn);
    $count = $result->rowCount();
    $page_links = pagination($count, $href);
    return $page_links;
}

function pagination($count, $href)
{
    $output = '';
    if (!isset($_REQUEST["pageNumber"]))
        $_REQUEST["pageNumber"] = 1;
    if (PERPAGE_LIMIT != 0)
        $pages = ceil($count / PERPAGE_LIMIT);

    if ($pages > 1) {
        if (($_REQUEST["pageNumber"] - 3) > 0) {
            $output = $output . '<li class="page-item"><a class="page-link" href="' . $href . '&pageNumber=1">1</a></li>';
        }
        if (($_REQUEST["pageNumber"] - 3) > 1) {
            $output = $output . '<li class="page-item"><span class="page-link">...</span></li>';
        }

        for ($i = ($_REQUEST["pageNumber"] - 2); $i <= ($_REQUEST["pageNumber"] + 2); $i++) {
            if ($i < 1)
                continue;
            if ($i > $pages)
                break;
            if ($_REQUEST["pageNumber"] == $i)
                $output = $output . '<li class="page-item active"><span class="page-link">' . $i . '</span></li>';
            else
                $output = $output . '<li class="page-item"><a class="page-link" href="' . $href . "&pageNumber=" . $i . '">' . $i . '</a></li>';
        }

        if (($pages - ($_REQUEST["pageNumber"] + 2)) > 1) {
            $output = $output . '<li class="page-item"><span class="page-link">...</span></li>';
        }
        if (($pages - ($_REQUEST["pageNumber"] + 2)) > 0) {
            if ($_REQUEST["pageNumber"] == $pages)
                $output = $output . '<span id=' . ($pages) . ' class="current">' . ($pages) . "<script>alert('Hello');</script>" . '</span>';
            else
                $output = $output . '<li class="page-item"><a class="page-link" href="' . $href . " &pageNumber=" . ($pages) . '">' . ($pages) . '</a></li>';
        }
    }
    return $output;
}
?>


<!DOCTYPE html>
<html>

<body>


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
        <link rel="stylesheet" href="assets/css/AdminHeader.css" />
        <link rel="stylesheet" href="assets/css/shop-cart.css">
        <link rel="stylesheet" href="assets/css/AdminProduct.css">
        <link rel="stylesheet" href="assets/css/AdminOrderHistory.css">
        <link rel="stylesheet" href="assets/css/Admin.css">
        <link rel="stylesheet" href="assets/fonts/themify-icons/themify-icons.css">
        <style>
    </style>
    </head>
  
    <?php
    include './AdminHeader.php';
    ?>

    <div class="customer-main product-main">
        <div class="customer-title product-title">
            <h1>Order history</h1>
        </div>
        <div class="sort-box">
            <div class="sort-type-box">
                <label for="City-select">City:</label>
                <select id="city" name="city">
                    <?php 
                        $sql = "SELECT city FROM orders ;" ;
                        $con = connectDB() ;
                        $sttm = $con->prepare($sql);
                        $sttm->execute() ;

                        $result = $sttm->fetchAll();
                        $s= '' ;
                        for($i = 0 ; $i < count($result) ; $i++)
                        {
                            if($city == $result[$i]['city'])
                            $s.='  <option value="'. $result[$i]['city'] .'" selected> '. $result[$i]['city']. '</option>' ;
                            else
                            $s.='  <option value="'. $result[$i]['city'] .'" > '. $result[$i]['city']. '</option>' ;
                        }
                        echo $s ;
                    ?>

      </select>
         
            </div>
            <div class="sort-type-box">
                <label for="_select">Date:</label>
                <input type="date">
            </div>
        </div>
        <div class="customer-body">
            <table width="100%">
                <thead>
                    <tr>
                        <th class="customer-account-id orderHistory-id">ID</th>
                        <th class="customer-account-name orderHistory-Qty">Qty</th>
                        <th class="customer-account-pass orderHistory-Email">Email</th>
                        <th class="customer-account-pass porderHistory-time">Date</th>
                        <th class="customer-account-pass orderHistory-resolved">Status</th>
                        <th class="customer-account-pass orderHistory-details">Details</th>
                    </tr>
                </thead>
                <tbody id="body">
                <?php
                    $conn = connectDB();
                    $resultPaging = getItemsPaging();
                        
                    if(is_array($resultPaging)) {
                        for($i=0;$i<count($resultPaging)-1;$i++) {
                            $id =$resultPaging[$i]["productID"] ;
                    ?>
                     <tr>
                             <td class="customer-account-id product-id">
                                <input type="text" class="OrderID " name="OrderID" value="<?PHP echo $resultPaging[$i]["OrderID"] ?>"  readonly style="border: 0px;">
                            </td>
                            <td class="customer-account-name product-name">
                                <input type="text" name="qty" value="<?PHP echo $resultPaging[$i]["qty"] ?>" readonly style="border: 0px;">
                            </td>
                            <td  class= "customer-account-pass product-tag" >
                                <input type="text" name="email" value="<?PHP echo $resultPaging[$i]["email"] ?>" readonly style="border: 0px;">
                            </td>
                            <td class="customer-account-pass product-qty">
                                <input type="text" name="OrderDate" value="<?PHP echo $resultPaging[$i]["OrderDate"] ?>" readonly style="border: 0px;">
                            </td>
                            <td class="customer-account-pass product-status">
                                <input type="text" name="status" value="<?PHP echo $resultPaging[$i]["status"] ?> " readonly style="border: 0px;">
                            </td>
                            <td id="customer-account-pass orderHistory-details" class="customer-account-pass orderHistory-details">
                                <i class="ti-new-window"></i>
                            </td>
                            
                    </tr>
                    <?php
                    }
                
                    $conn = null;
                    ?>
                </tbody>
            </table>
        </div>
        <div class="button-add" style="margin-top: 30px; display: flex; justify-content: space-between;">
            <div class="space"></div> <button id="btn-add" type="button" class="btn-add" onclick="location.href='adminAddProduct.php'" >Add</button>
        </div>
       
        <div class="container" style="margin-bottom: 20px;">
            <div class="col-sm-auto">
                <ul class="pagination justify-content-center w-100 " style="display: flex;">
                    <?php echo $resultPaging["page_links"]; ?>
                </ul>
            </div>
        </div>

        <?php
}
?>
    </div>


   

    <!-- ========================= JS here ========================= -->
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/tiny-slider.js"></script>
    <script src="assets/js/glightbox.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/OrderHistory.js">
        btn_1();
    </script>
    <script>
        function updateAnh() {
            img({
                name: 'deku',
                img: './assest/img/products/FunkoPop/deku.jpg',
                address: "index.html",
                price: "25$",
                qty: "2",
            })
        }

        function updateName() {
            name_produc({
                name: 'deku',
                img: './assest/img/products/FunkoPop/deku.jpg',
                address: "index.html",
                price: "25$",
                qty: "1",
            })
        }

        function updatePrice() {
            get_price({
                name: 'deku',
                img: './assest/img/products/FunkoPop/deku.jpg',
                address: "index.html",
                price: "25$",
                qty: "1",
            });
        }

        function update_total() {
            get_total({
                name: 'deku',
                img: './assest/img/products/FunkoPop/deku.jpg',
                address: "index.html",
                price: "25$",
                qty: "1",
            })
        }
        update_total();
        updateAnh();
        updateName();
        updatePrice();
        localStorage.setItem("Dangnhap", true);
    </script>
    <script type="text/javascript">
    var check = document.getElementById("city") ;
    check.addEventListener("change", function()
    {
        window.location.href = "./AdminOrders.php?"+"city="+this.value;
    });
    const dateInput = document.querySelector('input[type="date"]');

dateInput.addEventListener('change', (event) => {
  const selectedDate = new Date(event.target.value);
  const formattedDate = selectedDate.toLocaleDateString('en-CA');
//   console.log(formattedDate) ;
  window.location.href = "./AdminOrders.php?city="+check.value+"&date="+formattedDate;
});


</script>
</body>

</html>