<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Điện thoại IPhone chính hãng</title>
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
    <style>
        .modal {
  display: none; 
  position: fixed; 
  z-index: 1; 
  padding-top: 100px; 
  left: 0;
  top: 0;
  width: 100%; 
  height: 100%; 
  overflow: auto; 
  background-color: rgb(0,0,0); 
  background-color: rgba(0,0,0,0.4); 
}

/* Modal Content */
.modal-content {
  background-color: #fefefe;
  margin: auto;
  padding: 20px;
  border: 1px solid #888;
  width: 80%;
}

/* The Close Button */
.close {
  color: #aaaaaa;
  float: right;
  font-size: 28px;
  font-weight: bold;
}

.close:hover,
.close:focus {
  color: #000;
  text-decoration: none;
  cursor: pointer;
}

.jumbotron {
  padding: 2rem 1rem;
  margin-bottom: 2rem;
  background-color: #e9ecef;
  border-radius: .3rem;
}
</style>
</head>

<body>
    <header>
        <?php
            include("Header.php");
        ?>
    </header>
    <section>
    <main role="main">
        <section class="jumbotron text-center">
            <div class="container">
                <h1 class="jumbotron-heading">Order List</h1>
                <p class="lead text-muted">Your ordering products will be shown below</p>
            </div>
        </section>

        <div class="container">
            <?php
            $conn = connectDB();
            $getid=$_GET['productID'];
            $result = runQuery("select productID,productDescription,NameProduct,buyPrice from product WHERE productID='$getid'", $conn);
            ?>
            <table class="table table-hover">
                        <?php
                        echo '<th><input type=checkbox></th>';
                        for ($i = 0; $i < $result->columnCount(); $i++) {
                            echo '<th>' . $result->getColumnMeta($i)["name"] . '</th>';
                        }
                        ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($row = $result->fetch()) {
                        echo "<tr>";
                        for ($i = 0; $i < $result->columnCount(); $i++) {
                            if ($result->getColumnMeta($i)["name"] == "productDescription") {
                                echo '<td><a href="ProductDetail.php?productID='.$row["productID"].'"><img src="' . $row["productDescription"] . '" style="width:250px; height:200px"></a></td>';
                            }
                            else if ($result->getColumnMeta($i)["name"] == "buyPrice") {
                                echo '<td>' . number_format($row["buyPrice"], 0, '', '.') . '$</td>';
                            } 
                            else {
                                echo "<td class='text-center'>" . $row[$result->getColumnMeta($i)["name"]] . "</td>";
                            }
                        }
                        ?>
                        
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
            <div class="container text-right">
                    <h2>Total price: 
                    <?php 
                        $totalprice=runQuery("SELECT SUM(buyPrice) AS AllPrice FROM product where productID='$getid'",$conn);
                        $sum=0;
                        while ($num=$totalprice->fetch())
                            $sum=$num['AllPrice'];
                        echo number_format($sum, 0, '', '.'), '$';
                    ?>
                    </h2>
                    <button class="btn" id="myBtn" style="background:#0167F3;color:white;">Checkout</button>
            </div>
            <div style="margin-bottom:30px">
            </div>
        </div>

        <div id="myModal" class="modal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm your informations</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="form-group">
                                <label for="customerID" class="col-form-label">Customer ID:</label>
                                <input type="text" class="form-control" id="customerID" readonly value="<?php echo $sum ?>">
                            </div>
                            <div class="form-group">
                                <label for="customerName" class="col-form-label">Customer Name:</label>
                                <input type="text" class="form-control" id="customerName" readonly value="">
                            </div>
                            <div class="form-group">
                                <label for="customerPhone" class="col-form-label">Phone number:</label>
                                <input type="text" class="form-control" id="customerPhone" readonly value="">
                            </div>
                            <div class="form-group">
                                <label for="customerAddress" class="col-form-label">Address:</label>
                                <input type="text" class="form-control" id="customerAddress" value="">
                            </div>
                            <div class="form-group">
                                <label for="customerEmail" class="col-form-label">Email:</label>
                                <input type="text" class="form-control" id="customerEmail" readonly value="">
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button id="closeInModal" type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button id="toCheckOut" type="button" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
            </div>
        </div>


        <script>
            var modal = document.getElementById("myModal");
            var btn = document.getElementById("myBtn");
            var btnModal=document.getElementById("closeInModal");
            var btnCheckOut=document.getElementById("toCheckOut")
            var span = document.getElementsByClassName("close")[0];
            btn.onclick = function() {
            modal.style.display = "block";
            }
            span.onclick = function() {
            modal.style.display = "none";
            }
            window.onclick = function(event) {
                if (event.target == modal) {
                    modal.style.display = "none";
                }
            }

            btnModal.onclick=function(){
                modal.style.display="none";
            }

            btnCheckOut.onclick=function(){
                location.href="checkout.php";
            }
        </script>
    </main>
    </section>
    <footer>
        <?php 
            include("Footer.php");
        ?>
    </footer>
</body>
</html>