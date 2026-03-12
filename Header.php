<?php
error_reporting(0) ;
require("Function.php");
session_start();

if (isset($_POST['language'])) {
    $_SESSION['language'] = $_POST['language'];
}

if (!isset($_SESSION['language'])) {
    $_SESSION['language'] = 'en';
}

?>
    <header class="header navbar-area">
        <div class="topbar">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-4 col-md-4 col-12">
                        <div class="top-left">
                            <ul class="menu-top-link">
                                <li>
                                    <div class="select-position">
                                        <select id="select5" name="language" onchange="this.form.submit()">
                                            <option value="en" selected>English</option>
                                            <option value="vn">Vietnamese</option>
                                        </select>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-12">
                        <div class="top-middle">
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-12">
                        <div class="top-end">
                            <div class="user">
                                <i class="lni lni-user"></i>
                                Hello
                            </div>
                            <ul class="user-login">
                            <li>
                                    <?php
                                    if($_SESSION['email'] != '' )
                                    {
                                        $conn = connectDB();
                                        $email = $_SESSION['email'];
                                        $result = runQuery("SELECT customerID from account where email='$email' ",$conn);
                                        while($row = $result->fetch()){
                                         $cusID = $row['customerID'];
                                    }
                                        echo '<a href="User.php?customerID='.$cusID.'"> <p> '.$_SESSION['email'].'</p></a>';
                                    }
                                    else
                                    {
                                     echo '<a href="Login.php">Sign In</a>' ;
                                    }
                                      ?>
                                </li>
                                <li>
                                     <?php
                                    if($_SESSION['email'] != '' )
                                    {
                                        echo '<form action="./logout.php" method="post"> <button type="submit" name="submit" style="color:#FFF; background-color: #081828; border: 0px;";>Logout</button> </form> ';
                                       
                                    }
                                    else
                                     echo '<a href="Register.php">Register</a>' ; ?>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-middle">
            <div class="container"> 
                <div class="row align-items-center">
                    <div class="col-lg-3 col-md-2 col-12">
                        <a class="navbar-brand" href="Index.php">
                            <img src="assets/images/logo/logo.webp" alt="Logo">
                        </a>
                    </div>
                    <div class="col-lg-5 col-md-7 col-7">
                        <div class="main-menu-search">
                            <div class="navbar-search search-style-5">
                                <div class="search-select">
                                </div>
                                <div class="search-input">
                                <form action="Allproduct2.php" method="get">
                                    <input type="text" name="pSearch" placeholder="Search" value="">
                                </div>
                                <div class="search-btn">
                                    <button type="submit"><i class="lni lni-search-alt"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-2 col-5">
                        <div class="middle-right-area">
                            <div class="nav-hotline">
                                <i class="lni lni-phone"></i>
                                <h3>Hotline:
                                    <span>(+84) 904219416</span>
                                </h3>
                            </div>
                            <div class="navbar-cart">
                                <div class="cart-items">
                                    <?php 
                                    if($_SESSION['email'] != '' )
                                    {
                                        echo '<a href="cart.php" class="main-btn">
                                        <i class="lni lni-cart"></i>
                                        <!-- <span class="total-items">2</span> -->
                                    </a>';
                                    }
                                    else {
                                        echo'<a href="Login.php" class="main-btn">
                                                <i class="lni lni-cart"></i>
                                        <!-- <span class="total-items">2</span> -->
                                        </a>';
                                    }
                                    ?>                               
                                        <div class="shopping-item">
                                            <div class="dropdown-cart-header">
                                                <a href="cart.html">View Cart</a>
                                            </div>
                                            <ul class="shopping-list">
                                                <li>
                                                    <a href="javascript:void(0)" class="remove" title="Remove this item"><i
                                                            class="lni lni-close"></i></a>
                                                    <div class="cart-img-head">
                                                        <a class="cart-img" href="product-details.html"><img
                                                                src="assets/images/header/cart-items/item1.jpg" alt="#"></a>
                                                    </div>

                                                    <div class="content">
                                                        <h4><a href="product-details.html">
                                                                Apple Watch Series 6</a></h4>
                                                        <p class="quantity">1x - <span class="amount">$99.00</span></p>
                                                    </div>
                                                </li>
                                                <li>
                                                    <a href="javascript:void(0)" class="remove" title="Remove this item"><i
                                                            class="lni lni-close"></i></a>
                                                    <div class="cart-img-head">
                                                        <a class="cart-img" href="product-details.html"><img
                                                                src="assets/images/header/cart-items/item2.jpg" alt="#"></a>
                                                    </div>
                                                    <div class="content">
                                                        <h4><a href="product-details.html">Wi-Fi Smart Camera</a></h4>
                                                        <p class="quantity">1x - <span class="amount">$35.00</span></p>
                                                    </div>
                                                </li>
                                            </ul>
                                            <div class="bottom">
                                                <div class="total">
                                                    <span>Total</span>
                                                    <span class="total-amount">$134.00</span>
                                                </div>
                                                <div class="button">
                                                    <a href="#" class="btn animate">Checkout</a>
                                                </div>
                                            </div>
                                        </div> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 col-md-6 col-12"> 
                    <div class="nav-inner">
                        <div class="mega-category-menu">
                            <span class="cat-button"><i class="lni lni-menu"></i>All Categories</span>
                            <ul class="sub-category">
                                <?php
                                    $conn = connectDB();
                                    $result = runQuery("select DISTINCT type from product", $conn);
                                            while ($row = $result->fetch()) {
                                                echo '<li><a href="Allproduct.php?type='.$row['type'].'">'.$row['type'].'</a></li>';
                                            }
                                            $conn = null;
                                ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-12">
                    <div class="nav-social">
                        <h5 class="title">Follow Us:</h5>
                        <ul>
                            <li>
                                <a href="https://www.facebook.com/apple"><i class="lni lni-facebook-filled"></i></a>
                            </li>
                            <li>
                                <a href="javascript:void(0)"><i class="lni lni-twitter-original"></i></a>
                            </li>
                            <li>
                                <a href="https://www.instagram.com/qanhhh.___/"><i class="lni lni-instagram"></i></a>
                            </li>
                            <li>
                                <a href="javascript:void(0)"><i class="lni lni-skype"></i></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </header>

