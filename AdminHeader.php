<?php
session_start();
?>
    <div class="preloader">
        <div class="preloader-inner">
            <div class="preloader-icon">
                <span></span>
                <span></span>
            </div>
        </div>
    </div>
    <header class="header navbar-area">
        <div class="topbar">
            <div class="container">
                <div class="row align-items-center">
                    <div class="top-left">
                        <ul class="menu-top-link">
                            <li>
                                <div class="select-position">
                                    <select id="select5">
                                        <option value="0" selected>English</option>
                                        <option value="1">Vietnamese</option>
                                    </select>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="top-end">
                        <div class="user">
                            <i class="lni lni-user"> </i>
                            <p>Hello</p>             
                        </div>
                        <ul class="user-login">
                            <li>
                                <img class="admin-image" src="assets/images/AdminIMG/DSC06887.jpg" alt="">
                            </li>
                            <li>
                                <p>Tran Le Quoc Anh</p>
                            </li>
                            </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-middle">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-3 col-md-3 col-3">
                        <a class="navbar-brand" href="Index.php">
                            <img src="assets/images/logo/logo.webp" alt="Logo">
                        </a>
                    </div>
                    
                    <div class="col-lg-5 col-md-5 col-9">
                        <div class="main-menu-search">
                            <div class="navbar-search search-style-5">
                                <div class="search-select">
                                    <div class="select-position">
                                        <select id="select1">
                                            <option selected>All</option>
                                            <option value="1">Iphone</option>
                                            <option value="2">Macbook</option>
                                            <option value="3">Ipad</option>
                                            <option value="4">Apple Watch</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="search-input">
                                    <input type="text" placeholder="Search">
                                </div>
                                <div class="search-btn">
                                    <button><i class="lni lni-search-alt"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class ="header-bottom">
            <div class="container">
                <div class="row align-items-center">
                        <nav class="navbar navbar-expand-lg">
                            <button class="navbar-toggler mobile-menu-btn" type="button" data-bs-toggle="collapse"
                                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                                aria-expanded="false" aria-label="Toggle navigation">
                                <span class="toggler-icon"></span>
                                <span class="toggler-icon"></span>
                                <span class="toggler-icon"></span>
                            </button>
                            <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">
                                <ul id="nav" class="navbar-nav">
                                    <li class="nav-item">
                                        <a  href="AdminProducts.php" aria-label="Toggle navigation">Products</a>
                                    </li>

                                    <li class="nav-item">
                                        <a  href="AdminOrders.php" aria-label="Toggle navigation">Orders</a>
                                    </li>
                                    
                                    <li class="nav-item">
                                        <a href="AdminCustomer.php" aria-label="Toggle navigation">Custommers</a>
                                    </li>
                                </ul>
                            </div> 
                        </nav>
                </div>
            </div>
        </div>
    </header>