<!DOCTYPE html>

<head>
<meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>ShopGrids - Bootstrap 5 eCommerce HTML Template.</title>
    <meta name="description" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.svg" />
    
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/LineIcons.3.0.css" />
    <link rel="stylesheet" href="assets/css/tiny-slider.css" />
    <link rel="stylesheet" href="assets/css/glightbox.min.css" />
    <link rel="stylesheet" href="assets/css/preloader.css" />
    <link rel="stylesheet" href="assets/css/Normalize.css" />
    <link rel="stylesheet" href="assets/css/Header.css" />
    <link rel="stylesheet" href="assets/css/User.css" />
    <link rel="stylesheet" href="assets/css/Footer.css" />
</head>

<body>
    <div id="main">
        <?php
        include './Header.php';
        ?>
        <div class="edit-title">
            <h1>EDIT PROFILE</h1>
        </div>
        <div class="form-table">
            <form id="edit-form">
                <div class="mb-3">
                    <label for="exampleInputimg" class="form-label">Current Password</label>
                    <input type="password" class="form-control" id="exampleInputimg" aria-describedby="CurrentPasswordHelp">
                </div>

                <div class="mb-3">
                    <label for="exampleInputEmail" class="form-label">New Password</label>
                    <input type="password" class="form-control" id="exampleInputEmail1" aria-describedby="NewPasswordHelp">
                </div>

                <div class="mb-3">
                    <label for="exampleInputDate" class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" id="exampleInputDate" aria-describedby="ConfirmPasswordHelp">
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="exampleCheck1">
                    <label class="form-check-label" for="exampleCheck1">Check me out</label>
                </div>
            </form>
            <div class="mb-3 form-btn">
                <button type="submit" id="submit-btn" onclick="myFunction()" class="btn btn-primary">Submit</button>
                <<button type="cancel" id="cancel-btn" class="btn btn-primary"><a href="User.php">Cancel</a></button>
            </div>
        </div>

        <?php
        include './Footer.php';
        ?> 
        <script>
            function myFunction() {
                var x = document.getElementById("exampleCheck1").checked;
                console.log(x);
                if (x) {
                    console.log(x);
                    window.location.href = "User.php";
                }
            }
        </script>
        
        <script>
            var btnSearch = document.querySelector('.search-icon')
            var searchBox = document.querySelector('.search-box ')
            var searchCount = 0;
            btnSearch.onclick = function() {
                if (searchCount == 0) {
                    searchBox.classList.remove('Off');
                    searchCount++;
                } else {
                    searchBox.classList.add('Off');
                    searchCount--;
                }
            }

            var resMenu = document.getElementById('res-menu');
            var count = 0;
            resMenu.onclick = function() {
                if (count == 0) {
                    header.style.overflow = 'visible';
                    count++;
                } else {
                    header.style.overflow = 'hidden';
                    count--;
                }
            }
            var change2 = document.querySelector(".sub-users-logout");
            change2.onclick = function() {
                localStorage.removeItem("Check_login");
                localStorage.setItem("Check_login", "false");
                cart.href = "login.html";
                change.href = "login.html";
            }
        </script>
        <script src="JS/ChangeIcon.js"></script>


</body>

</html>