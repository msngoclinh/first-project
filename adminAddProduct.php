
<?php 
 
include 'Function.php' ;  
    
$Name = $tag =$tag_sub  =  $status = $Qty = $price = $color =$addressFile='' ;
$Err_Name = $Err_tag =  $Err_status = $Err_Qty = $Err_price = $messege  = '' ;
$array_key = array() ;

$words ;
foreach ($_FILES as $key => $value) {
    if($key != 'mainfile')
    $array_key[] =  $key ; // 
}


if (isset($_POST['submit'])){
    $Name = $_POST['name'];
    $tag = $_POST['tag']; 
    $status = $_POST['status'] ; 
    $Qty = $_POST['qty'];
    $price = $_POST['price'];
    $color = $_POST['color']; 

    $color = trim($color); 
    $color = preg_replace('/\s+/', ' ',  $color);
 
    $words = explode(" ",$color) ;  
  


    if(empty($Name))
    {
        $Err_Name = '<p class ="text-danger">Please enter product name </p> ' ;
    }
    else
    {
        $Err_Name = '' ;
    }
    if(empty( $tag))
    {
        $Err_tag = '<p class ="text-danger">Please enter tag</p> ' ;
    }
    else
    {
        $Err_tag= '' ;
    }
    if(empty($status))
    {
        $Err_status = '<p class ="text-danger">Please enter status () </p> ' ;
    }
    else
    {
        $Err_status = '' ;
    }
    if(empty($Qty))
    {
        $Err_Qty = '<p class ="text-danger">Please enter qty </p> ' ;
    }
    else
    {
        $Err_Qty = '' ;
    }
    if(empty($price))
    {
        $Err_price = '<p class ="text-danger">Please enter Price</p> ' ;
    }
    else
    {
        $Err_price = '' ;
    }
    
    $messege = update_img_product('mainfile',$tag,$addressFile) ;

    if($color != '')
    {
        for($i = 0 ; $i < count($words ); $i++)
        {
            update_img_products($array_key[$i] ,$array,$tag) ;
        }
    } 
 
}


?>
<body>
<style>
    .modal-dialog-centered {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;

}

.form-group {
  margin-bottom: 1.5rem;
}

label {
  font-weight: bold;
}

.form-control {
  width: 100%;
  border: 1px solid #ced4da;
  border-radius: 0.25rem;
  padding: 0.375rem 0.75rem;
  font-size: 1rem;
  line-height: 1.5;
  background-color: #fff;
}

.modal-footer button {
  margin-right: 0.5rem;
}

.btn-secondary {
  color: #fff;
  background-color: #6c757d;
  border-color: #6c757d;
}

.btn-primary {
  color: #fff;
  background-color: #007bff;
  border-color: #007bff;
}

.btn-primary:hover {
  background-color: #0069d9;
  border-color: #0062cc;

}
.preloader{
    display: none;
}

    </style>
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
        <link rel="stylesheet" href="assets/css/Admin.css">
        <link rel="stylesheet" href="assets/fonts/themify-icons/themify-icons.css">
    </head>

    <?php
    include './AdminHeader.php';
    ?>
<div class="customer-main" style="
    margin-top: 0px;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" >
                <h5 class="modal-title">New product</h5>
            </div>
            <div class="modal-body" >
                <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?> "name="new-customer-form" id="new-customer-form" enctype="multipart/form-data" accept-charset="UTF-8" novalidate>
                    <div class="form-group">
                        <label for="customer-name">Name:</label>
                        <input  name="name" id="customer-name" class="form-control" value="<?PHP echo  $Name ; ?>" placeholder="name" required>
                    </div>
                    <?php if($Err_Name != '')
                    {
                        echo $Err_Name ;
                        echo ' <script type="text/javascript"> 
                        document.getElementById("customer-name").classList.add("is-invalid")  ;
                        </script> ';
                     } else {
                 
                        echo ' <script type="text/javascript"> 
                        document.getElementById("customer-name").classList.remove("is-invalid")  ;
                        </script> ';
                     }
                    ?>
                    <div class="form-group" >
                        <label for="customer-tag">tag:</label>
                        <select id="tag" name="tag" class="form-control" style="width: 55%; text-align: center;">
                            <option value="Iphone" selected>Iphone</option>
                            <option value="Ipad">Ipad</option>
                            <option value="Macbook">Macbook</option>
                            <option value="AppleWatch">AppleWatch</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="customer-Color">Colors:</label>
                        <input  id="color" name ="color" class="form-control" placeholder="Color" value="<?PHP echo  $color ; ?>" required>
                        <p> <strong>Example: Red Blue Yellow</strong></p>
                    </div>
                    <div class="form-group" id = "add_Image">
                    </div>

                    <div class="form-group">
                        <label for="customer-Qty">Qty:</label>
                        <input name="qty" id="customer-qty" class="form-control" placeholder="qty" value="<?PHP echo  $Qty ; ?>" required>
                    </div>
                    <?php if($Err_Qty != '')
                    {
                        echo $Err_Qty ;
                        echo ' <script type="text/javascript"> 
                        document.getElementById("customer-qty").classList.add("is-invalid")  ;
                        </script> ';
                     } else {
                 
                        echo ' <script type="text/javascript"> 
                        document.getElementById("customer-qty").classList.remove("is-invalid")  ;
                        </script> ';
                     }
                    ?>
                    <div class="form-group">
                        <label for="customer-status">status:</label>
                        <input  name="status" id="customer-status" class="form-control" placeholder="status" value="<?PHP echo  $status ; ?>" required>
                    </div>
                    <?php if($Err_status != '')
                    {
                        echo $Err_status  ;
                        echo ' <script type="text/javascript"> 
                        document.getElementById("customer-status").classList.add("is-invalid")  ;
                        </script> ';
                     } else {
                 
                        echo ' <script type="text/javascript"> 
                        document.getElementById("customer-status").classList.remove("is-invalid")  ;
                        </script> ';
                     }
                    ?>
                    <div class="form-group">
                        <label for="customer-Price">Price ($):</label>
                        <input  name="price" id="customer-Price" class="form-control" placeholder="Price" value="<?PHP echo  $price ; ?>" required>
                    </div>
                    <?php if($Err_price != '')
                    {
                        echo $Err_price  ;
                        echo ' <script type="text/javascript"> 
                        document.getElementById("customer-Price").classList.add("is-invalid")  ;
                        </script> ';
                     } else {
                 
                        echo ' <script type="text/javascript"> 
                        document.getElementById("customer-Price").classList.remove("is-invalid")  ;
                        </script> ';
                     }
                    ?>
                    <div class="form-group">
                        <label for="customer-Deription">Main Address:</label>
                        <input   type="file" name="mainfile" class="form-control" style="
                     margin-bottom: 20px;" > 
                    </div>
                    <?php 
                    echo $messege ;
                    ?>
                    <div class="modal-footer" >
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick = "location.href= 'AdminProducts.php'">Cancel</button>
                        <button type="submit" value="submit" name="submit" class="btn btn-primary">add</button>
                    </div>
                </form>
           
                    </div>
            </div>
        </div>
    </div>

</div>

    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/tiny-slider.js"></script>
    <script src="assets/js/glightbox.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
<script >
    var color =document.getElementById("color") ;        
    color.addEventListener("keyup", function(){
        var add_Image =document.getElementById("add_Image") ;
        let words = color.value ;
        words = words.toLowerCase() ;
        words = words.trim().split(/\s+/) ;
        var s = '' ;
        for (let i = 0; i < words.length; i++){
        s+=   '<label for="customer-Price">Img Products Color: '+ words[i] + '</label>' + ' <input   type="file" name="upload'+i+'[]" multiple="multiple" class="form-control" style=" margin-bottom: 20px;" >'
        } ;
        if(words.length > 0)
        add_Image.innerHTML = s ;
    }
    )       

 
</script>
<?php

    if(isset($_POST['submit']) && empty($Err_Name) && empty($Err_tag) &&  empty($Err_status) && empty($Err_Qty) && empty( $Err_price) )
    {
       
        $connect = connectDB() ;
        $sqlcreateProduct = "INSERT INTO product (NameProduct, type, status, productDescription, quantityInStock, buyPrice)VALUES (?,?,?,?,?,?);"; 
        $sqlcreateproductlines = "INSERT INTO productlines (productID, textDescription, htmlDescription, img_address, color)
        VALUES (?,?,?,?,?);"; 
         $sqlIDProduct = "select Max(productID) as productID from  product";   
   
         $QtyiNT = (int)$Qty ;
         $priceInt = (int)$price ;
         $statement = $connect->prepare($sqlcreateProduct);
         $statement->bindParam(1, $Name);
         $statement->bindParam(2, $tag);
         $statement->bindParam(3, $status) ;
         $statement->bindParam(4, $addressFile) ;
         $statement->bindParam(5, $QtyiNT) ;
         $statement->bindParam(6, $priceInt) ;
         $statement->execute();

         $statement = $connect->prepare( $sqlIDProduct );
         $statement->execute();
         $result = $statement->fetchAll() ;
         $id = $result[0]['productID'];
         if(count($words )> 0 ) 
         {
            try {              
                for($i = 0 ; $i < count($words) ; $i++)
                {
                    $array = array();
                    update_img_products($array_key[$i],$array,$tag) ;
                    
                    for($j = 0 ; $j < count($array) ; $j++)
                    {
                    $statement = $connect->prepare($sqlcreateproductlines);
                    $textDescription = $htmlDescription = null ;
        
                    $statement->bindParam(1,    $id  );
                    $statement->bindParam(2,   $textDescription );
                    $statement->bindParam(3,   $htmDescription );
                    $statement->bindParam(4,   $array[$j] );
                    $statement->bindParam(5,   $words[$i]);
                    $statement->execute();
                    }
                }
            
   
            echo '<script type="text/javascript"> location.href="adminAddProduct.php" </script>';
            }catch(PDOException $e) {
                echo "Cannot insert feedback into database"
                        .$e->getMessage();
            }
        }
       
    }
    
   
?>
<script type="text/php">
    echo <script type="text/javascript"> location.href="adminAddProduct.php"

</script>;