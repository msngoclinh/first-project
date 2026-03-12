<?php
include './Function.php';
define("PERPAGE_LIMIT", 6);
function getItemsPaging()
{
    $conn = connectDB();
    $sql = "SELECT email,password,trangthai,customerID FROM Account  ";
    $currentPage = 1;
    if (isset($_GET['pageNumber'])) {
        $currentPage = $_GET['pageNumber'];
    }
    $startPage = ($currentPage - 1) * PERPAGE_LIMIT;
    if ($startPage < 0)
        $startPage = 0;
    $href = "AdminCustomer.php?";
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
            $output = $output . '<li class="page-item"><a class="page-link" href="' . $href . 'pageNumber=1">1</a></li>';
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
                $output = $output . '<li class="page-item"><a class="page-link" href="' . $href . "pageNumber=" . $i . '">' . $i . '</a></li>';
        }

        if (($pages - ($_REQUEST["pageNumber"] + 2)) > 1) {
            $output = $output . '<li class="page-item"><span class="page-link">...</span></li>';
        }
        if (($pages - ($_REQUEST["pageNumber"] + 2)) > 0) {
            if ($_REQUEST["pageNumber"] == $pages)
                $output = $output . '<span id=' . ($pages) . ' class="current">' . ($pages) . "<script>alert('Hello');</script>" . '</span>';
            else
                $output = $output . '<li class="page-item"><a class="page-link" href="' . $href . "pageNumber=" . ($pages) . '">' . ($pages) . '</a></li>';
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
        <link rel="stylesheet" href="./assest/CSS/responsive.css">
        <link rel="stylesheet" href="assets/css/shop-cart.css">
        <link rel="stylesheet" href="assets/css/AdminProduct.css">
        <link rel="stylesheet" href="assets/css/Admin.css">
        <link rel="stylesheet" href="assets/fonts/themify-icons/themify-icons.css">
    </head>

    <?php
    include './AdminHeader.php';
    ?>

    <div class="customer-main">
        <div class="customer-title">
            <h1>Customer</h1>
        </div>
        <div class="customer-body">
            <table width="100%">
                <thead>
                    <tr>
                        <th class="customer-account-id" style="color: red;">ID</th>
                        <th class="customer-account-name">Gmail</th>
                        <th class="customer-account-pass">Password</th>
                        <th class="block-title">Status</th>
                    </tr>
                </thead>
                <tbody class="Customer-table">
                <?php
                    $conn = connectDB();
                    $resultPaging = getItemsPaging();
                    if(is_array($resultPaging)) {
                        for($i=0;$i<count($resultPaging)-1;$i++) {
                    ?>
                     <tr>
                        <td class="customer-account-id">
                            <input type="text" class="customerID" value="<?PHP echo $resultPaging[$i]["customerID"] ?>" readonly style="border: 0px;">
                        </td>
                        <td id="customer-account-name" class="customer-account-name">
                            <input type="text" class="customerEmail" value="<?PHP echo $resultPaging[$i]["email"] ?>" readonly
                                style="border: 0px;">
                        </td>
                        <td id="customer-account-pass" class="customer-account-pass">
                            <input type="password" class="customerPassword" value="<?PHP echo $resultPaging[$i]["password"] ?>" readonly
                                style="border: 0px;">
                        </td>
                        <td  class="block <?PHP echo $resultPaging[$i]["trangthai"]?>" >
                            <?php 
                            if($resultPaging[$i]["trangthai"] == "unlocked")
                                echo '<i onclick="change(this.id)" id="'. $resultPaging[$i]["customerID"] .' " class="ti-unlock block-body '.$resultPaging[$i]["customerID"] .' "</i>' ;
                            else
                                echo  '<i onclick="change(this.id)" id="'. $resultPaging[$i]["customerID"] .' " class="ti-lock block-body' .$resultPaging[$i]["customerID"] .' " </i>' ;
                            ?>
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
            <div class="space"></div> <button id="btn-add" type="button"
                onclick="location.href = 'adminAddCustomer.php'" class="btn-add">Add</button>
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
                   

    <script type="text/javascript">
   

        function change(id)
        {
          
            var btns = document.getElementById(id);
            if(btns.classList.contains("ti-unlock"))
            {
            if(confirm("Are you sure to lock this account ?")){
            btns.classList.remove("ti-unlock") ;
            btns.classList.add("ti-lock") ;
            fetch('update.php?id='+id +"&trangthai=locked")
            .then(response => response.text())
            .then(data => console.log(data))
            .catch(error => console.log(error));
            alert("locked");
            }
     
            }
            else
            {
                if(confirm("Are you sure to unlock this Account  ?")){
                    btns.classList.remove("ti-lock") ;
                    btns.classList.add("ti-unlock") ;
                    fetch('update.php?id=' + id + "&trangthai=unlocked")
                    .then(response => response.text())
                    .then(data => console.log(data))
                    .catch(error => console.log(error));
                    alert("unlocked");
                }
               
            }
        }
        </script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/tiny-slider.js"></script>
    <script src="assets/js/glightbox.min.js"></script>
    <script src="assets/js/main.js"></script>

</body>

</html>