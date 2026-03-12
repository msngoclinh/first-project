<!DOCTYPE html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>Single Product - ShopGrids Bootstrap 5 eCommerce HTML Template.</title>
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
    <link rel="stylesheet" href="assets/css/Header.css" />
    <link rel="stylesheet" href="assets/css/AllProduct.css" />
    <link rel="stylesheet" href="assets/css/Footer.css" />
    <?php

    define("PERPAGE_LIMIT", 8);
    function getItemsPaging()
    {
        if ($_SERVER["REQUEST_METHOD"] == "GET") {
        $madm=$_REQUEST['pSearch'];
        $sql = "select * from product where NameProduct like '%$madm%'";
        $conn = connectDB();

        $currentPage = 1;
        if (isset($_GET['pageNumber'])) {
            $currentPage = $_GET['pageNumber'];
        }

        $startPage = ($currentPage - 1) * PERPAGE_LIMIT;
        if ($startPage < 0)
            $startPage = 0;
        $href = "Allproduct2.php?pSearch=$madm&";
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
    else
        echo $_REQUEST['pSearch'];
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

</head>

<body>

    <?php
    include './Header.php';
    ?>
    <section class="item-details section">
        <div class="jumbotron text-center" style="color:blue">
        <h1 class="jumbotron-heading">Products</h1>
        </div>
        <div class="container">
            <div class="left-container">
                <div class="row">
                    <form name="filteredSearch" method="get" action="Allproduct3.php">
                        <div class="filter-box">
                            <h3>Filter</h3>
                            <div class="card">
                                <article class="card-group-item">
                                    <header class="card-header">
                                        <h6 class="title">Product Name</h6>
                                    </header>
                                    <div class="filter-content">
                                        <div class="card-body">
                                            <input class="form-control" type="text" placeholder="Product Name..." aria_label="Search" name="pName" value="">
                                        </div>
                                    </div>
                                </article>

                                <article class="card-group-item">
                                    <header class="card-header">
                                        <h6 class="title">Product Type</h6>
                                    </header>
                                    <div class="filter-content">
                                        <div class="card-body">
                                            <?php
                                            $conn = connectDB();
                                            $result = runQuery("select DISTINCT type from product", $conn);
                                            $i = 1;
                                            while ($row = $result->fetch()) { ?>
                                                <div class="custom-control custom-radio">
                                                <input id="chk-loaisanpham-
                                                <?php echo $i; ?>
                                                "class="custom-control-input" type="radio" name="lines" value="<?php echo $row['type'] ?>">
                                                <label class="custom-control-label" for="chk-loaisanpham-
                                                <?php echo $i;
                                                $i++;
                                                ?>
                                                "><?php echo $row["type"] ?> </label></div>
                                                <?php
                                            }
                                            $conn = null;
                                            ?>
                                        </div>
                                    </div>
                                </article>

                                <article class="card-group-item">
                                    <div class="card-header">
                                        <h6 class="title">Price Range</h6>
                                    </div>
                                    <div class="filter-content">
                                        <div class="card-body">
                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                    <label>Min Price</label>
                                                    <input id="indexmoney" class="form-control" type="text" placeholder="Min" name="minmoney" value="">
                                                </div>

                                                <div class="form-group col-md-6 text-right">
                                                    <label>Max Price</label>
                                                    <input id="maxmoney" class="form-control" type="text" placeholder="Max" name="mostmoney" value="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </article>

                                <article class="card-group-item">
                                    <div class="card-header"></div>
                                    <div class="filter-content">
                                        <div class="card-body text-center">
                                            <button class="btn btn-primary btn-lg" type="submit" name="filter"><i class="lni lni-funnel"></i>Filter</button>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        </div>
                    </form>                        
                </div>
            </div>

            <div class="right-container">
                <?php
                $resultPaging = getItemsPaging();
                
                $k = 0;
                if (is_array($resultPaging)) {
                    for ($i = 0; $i < count($resultPaging) - 1; $i++) {
                        if ($k % 2 == 0) {
                            echo '<div class="products-box">';
                        }
                ?>
                        <div class="sub-products-box">
                            <div class="single-products-box">
                                <a href="ProductDetail.php?productID=<?php echo $resultPaging[$i]["productID"]; ?>">
                                    <div class = "img-single-product">
                                    <img class="bd-placeholder-img card-img-top" width="100%" height="350" src="<?php echo $resultPaging[$i]["productDescription"]; ?>">
                                    </div>
                                    <div class="card-body">
                                        <div>
                                            <h2>
                                                <?php echo $resultPaging[$i]["NameProduct"]; ?></h2>
                                        </div>
                                        <div>                                        
                                            <p>
                                                Tag: <?php echo $resultPaging[$i]["type"]; ?></p></div>
                                        <div class="Price">
                                            <p>
                                                Price: <?php echo number_format($resultPaging[$i]["buyPrice"], 0, '', '.'); ?> $</p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php
                        if ($k % 2 != 0) {
                            echo '</div>';
                        }
                        $k++;
                    }
                    $conn = null;
                    ?>
            </div>
        </div>
        </div>

        </div>
        <!-- Pagination -->
        <div class="Pagination_box">
            <ul class="pagination">
                <?php
                    echo $resultPaging["page_links"];
                ?>
            </ul>
        </div>

    <?php
                }
    ?>


            
    </section>
    <div style="margin-bottom:20px"></div>
    <!-- End Item Details -->



    <?php
    include './Footer.php';
    ?>


    <!-- ========================= scroll-top ========================= -->
    <a href="#" class="scroll-top">
        <i class="lni lni-chevron-up"></i>
    </a>

    <!-- ========================= JS here ========================= -->
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/tiny-slider.js"></script>
    <script src="assets/js/glightbox.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/ProductDetail.js"></script>
    <script type="text/javascript">
        const current = document.getElementById("current");
        const opacity = 0.6;
        const imgs = document.querySelectorAll(".img");
        imgs.forEach(img => {
            img.addEventListener("click", (e) => {
                //reset opacity
                imgs.forEach(img => {
                    img.style.opacity = 1;
                });
                current.src = e.target.src;
                //adding class 
                //current.classList.add("fade-in");
                //opacity
                e.target.style.opacity = opacity;
            });
        });
    </script>

</body>

</html>