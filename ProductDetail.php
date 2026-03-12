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
    <link rel="stylesheet" href="assets/css//ProductDetail.css" />
    <link rel="stylesheet" href="assets/css//ProductDetailColor.css" />
    <link rel="stylesheet" href="assets/css/Footer.css" />
</head>

<body>

    <?php
    include './Header.php';
    ?>
    <section class="item-details section">
        <div class="container">
            <div class="top-area">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-12 col-12">
                        <div class="product-images">
                            <main id="gallery">
                            <?php 
                                    $conn=connectDB();
                                    $ptype=$_GET['productID'];
                                    $result=runQuery("SELECT * from productLines where productID='$ptype'  ",$conn);
                                    $i=0;
                                    while ($row=$result->fetch()){
                                        if($i==0){
                                        echo '<div class="main-img">
                                            <img src="'.$row['img_address'].'" id="current" alt="#">
                                        </div>';
                                        }
                                        $i++;
                                    }
                            ?>
                                <section class="product">
                                    <button class="pre-btn"><img src="assets/images/product-details/arrow.png" alt=""></button>
                                    <button class="nxt-btn"><img src="assets/images/product-details/arrow.png" alt=""></button>
                                    <div class="product-container">
                                        <?php 
                                            $conn=connectDB();
                                            $ptype=$_GET['productID'];
                                            $result=runQuery("SELECT * from productLines where productID='$ptype' ",$conn);
                                            while ($row=$result->fetch()){
                                            echo '<div class="product-card">
                                            <div class="product-image">
                                                <img src="'.$row['img_address'].'" class="img" alt="#">
                                            </div>
                                        </div>';
                                            }
                                        ?>
                                    </div>
                                </section>

                            </main>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-12">
                        <div class="product-info">
                            <?php 
                                $conn=connectDB();
                                $ptype=$_GET['productID'];
                                $result=runQuery("select NameProduct from product where productID='$ptype'",$conn);
                                while ($row=$result->fetch())
                                    echo '<h2 class="title">'.$row['NameProduct'].'</h2>
                                <p class="category"><i class="lni lni-tag"></i>:';
                            ?>
                            <?php
                            $ptype=$_GET['productID'];
                            $result=runQuery("select type from product where productID='$ptype'",$conn);
                            while($row=$result->fetch()){
                                echo '<a href="Allproduct.php?type='.$row['type'].'">'.$row['type'].'</a>';
                            }
                            ?></p>
                            <h3 class="price">$<?php 
                            $ptype=$_GET['productID'];
                            $result=runQuery("select * from product where productID='$ptype'",$conn);
                            while ($row=$result->fetch()){
                            echo $row['buyPrice'] ?></h3>
                            <div class="product-status">Status: <span> <?php echo $row['status'] ?></span></div>
                            <div class="row">
                                <?php
                            }
                            ?>
                            <form>
                                <div class="col-lg-6 col-md-6 col-12">
                                    <div class="form-group color-option">
                                        <label class="title-label" for="size">Choose color</label>
                                        <?php 
                                        $ptype=$_GET['productID'];
                                        $result=runQuery("select color from productlines where productID='$ptype' AND color != ''",$conn);                                        $i=1;
                                        while ($row=$result->fetch()){
                                        echo '<div class="radiobox radiobox-color-'.$row['color'].'">';
                                        echo '<input type="radio" id="radiobox-'.$i.'" name="Color-radio value="'.$row['color'].'">';
                                        echo    '<label for="radiobox-'.$i.'"><span></span></label>
                                        </div>';
                                        $i++;
                                        }
                                        ?>
                                    </div>
                                </div>
                            
                                <div class="col-lg-7 col-md-7 col-12">
                                    <div class="form-group">
                                        <label for="color">Storage</label>
                                        <input class="form-control" id="Storage" type="text" readonly value="64 GB" style="background-color:#fff;">
                                    </div>
                                </div>
                                <div class="col-lg-5 col-md-5 col-12">
                                    <div class="form-group quantity">
                                        <label for="color">Quantity</label>
                                        <input class="form-control" type="number" min="1" 
                                        <?php 
                                        $conn=connectDB();
                                        $ptype=$_GET['productID'];
                                        $result=runQuery("select * from product where productID='$ptype'",$conn);
                                        while ($row=$result->fetch())
                                            echo 'max="'.$row['quantityInStock'].'"';
                                        ?>
                                         name="" value="1" id="checkStock">
                                    </div>
                                </div>
                            </div>
                            <div class="bottom-content">
                                <div class="row align-items-end">
                                    <div class="col-lg-12 col-md-12 col-12">
                                        <div class="button cart-button">
                                        <?php 
                                    if($_SESSION['emal'] != '' )
                                    {
                                        echo '<div class="btn" id="add-to-cart-btn" style="width: 100%;">Add to Cart</div>';
                                    }
                                    else {
                                        echo'<div class="btn" id="add-to-cart-btn" style="width: 100%;"><a href="Login.php" class="main-btn" style="color: white;">Add to Cart</a></div>';
                                    }
                                    ?>   
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="product-details-info">
                <?php 
                    $ptype=$_GET['productID'];
                    $result=runQuery("select htmlDescription from productlines where productID='$ptype' AND htmlDescription != ''",$conn);
                    while($row = $result->fetch()) {
                        echo $row['htmlDescription'];
                    }
                    $conn=null;
                ?>
        </div>
    </section>
        <div class="modal fade review-modal" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Leave a Review</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="review-name">Your Name</label>
                                    <input class="form-control" type="text" id="review-name" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="review-email">Your Email</label>
                                    <input class="form-control" type="email" id="review-email" required>
                                </div>
                            </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="review-subject">Subject</label>
                                <input class="form-control" type="text" id="review-subject" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="review-rating">Rating</label>
                                <select class="form-control" id="review-rating">
                                    <option>5 Stars</option>
                                    <option>4 Stars</option>
                                    <option>3 Stars</option>
                                    <option>2 Stars</option>
                                    <option>1 Star</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="review-message">Review</label>
                        <textarea class="form-control" id="review-message" rows="8" required></textarea>
                    </div>
                </div>
                <div class="modal-footer button">
                    <button type="button" class="btn">Submit Review</button>
                </div>
            </div>
        </div>
    </div>

    <?php
    include './Footer.php';
    ?>
    <a href="#" class="scroll-top">
        <i class="lni lni-chevron-up"></i>
    </a>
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
                imgs.forEach(img => {
                    img.style.opacity = 1;
                });
                current.src = e.target.src;
                e.target.style.opacity = opacity;
            });
        });
    </script>

</body>

</html>