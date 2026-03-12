<?php
  include 'Function.php' ;
  error_reporting(0 ) ;
      $email = $password = $state =  ''  ; 
      $email_error = $password_error =$state_error = '';
      
      if(isset($_POST['submit']))
      {
          $email =  $_POST['customer-email'];
          $password = $_POST['customer-password']; 
          $state = $_POST['customer-State']; 
          foundError_user_pass($email,$password,$email_error,$password_error) ;
      if(empty($password))
      {
       
         $password_error =   '<p class ="text-danger"> Please enter your password </p>' ;
          
      }
      else if(!empty($password) && strlen($password) < 8)
      {
          $password_error =   '<p class ="text-danger"> password have more 8 charater </p>' ;
      }
      else
      $password_error= "" ;
  
     if(empty($state))
     {
        $state_error = '<p class ="text-danger"> Please enter state </p>' ;
     }
     else
     {
      $state_error = '' ; 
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
    </style>
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="x-ua-compatible" content="ie=edge" />
        <title>ShopGrids - Bootstrap 5 eCommerce HTML Template.</title>
        <meta name="description" content="" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <link rel="shortcut icon" type="image/x-icon" href="assets/images/logo/logo.webp" />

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
    <div class="modal-dialog ">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">New Customer</h5>
            </div>
            <div class="modal-body">
                <form method="post" action="<?php htmlspecialchars($_SERVER['PHP_SELF']) ?>" name="new-customer-form" id="new-customer-form" accept-charset="UTF-8" novalidate>
                    <div class="form-group">
                        <label for="customer-email">Email:</label>
                        <input type="email" name="customer-email" id="customer-email" class="form-control" placeholder="Email" value="<?php echo $email;?>" required>
                    </div>
                    <?php
                  if ($email_error != "") {
                     
                    echo $email_error ; 
                     echo ' <script type="text/javascript"> 
                     document.getElementById("customer-email").classList.add("is-invalid")  ;
                     </script> ';
                  } else {
              
                     echo ' <script type="text/javascript"> 
                     document.getElementById("customer-email").classList.remove("is-invalid")  ;
                     </script> ';
                  }
                
                  ?>
                                </div>
                    <div class="form-group">
                        <label for="customer-password">Password:</label>
                        <input type="password" name="customer-password" id="customer-password" class="form-control" placeholder="Password" required>
                    </div>
                    <?php
                  if ($password_error != "") {
                     echo $password_error;
                     echo ' <script type="text/javascript"> 
                     document.getElementById("customer-password").classList.add("is-invalid")  ;
                     </script> ';
                  } else {
                     echo ' <script type="text/javascript"> 
                     document.getElementById("customer-password").classList.remove("is-invalid")  ;
                     </script> ';
                  }
                  ?>
                    <div class="form-group">
                        <label for="customer-password">State:</label>
                        <input type="password" name="customer-State" id="customer-State" class="form-control" placeholder="State" required>
                    </div>
                    <?php
                  if ($state_error != "") {
                     echo $state_error;
                     echo ' <script type="text/javascript"> 
                     document.getElementById("customer-State").classList.add("is-invalid")  ;
                     </script> ';
                  } else {
                     echo ' <script type="text/javascript"> 
                     document.getElementById("customer-State").classList.remove("is-invalid")  ;
                     </script> ';
                  }
                  ?>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick = "location.href= 'AdminCustomer.php'">Cancel</button>
                        <button type="submit" name="submit" class="btn btn-primary">add</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
<script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/tiny-slider.js"></script>
    <script src="assets/js/glightbox.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
<?php 

echo "error" . $password_error ; 

if(isset($_POST['submit']) && empty($email_error) &&  empty($password_error) && empty($state_error)  )
          {
            
              $connect = connectDB() ;
              $sqlCustomer = "INSERT INTO customer (customerID, FullName, phone, address, city, bird_day, creadit, iconAdress) VALUES (?,?,?,?,?,?,?,?); "; 
              $sql =  "INSERT INTO Account(trangthai, email,password)
                                      VALUES(?, ?, ?); " ; 
              $sqlID = "select Max(customerID) as customerID from Account";   
              
                  try {
                      $state = "unlocked" ;
                    
                      
                      $statement = $connect->prepare($sql);
                      $statement->bindParam(1, $state);
                      $statement->bindParam(2, $email);
                      $statement->bindParam(3, $password);
                      $statement->execute();


                      $statement = $connect->prepare($sqlID);
                       $statement->execute();
                       $result = $statement->fetchAll() ;
                      $id = $result[0]['customerID'];



                      
                      $addressIconUser = '\assets\images\iconUser\user.jpg' ;
                      $credit=$fullName=$phone =$address=$city= null ;
                      $bird_day = null; 
                      $statement = $connect->prepare($sqlCustomer);
                      $statement->bindParam(1, $id);
                      $statement->bindParam(2, $fullName);
                      $statement->bindParam(3, $phone);
                      $statement->bindParam(4, $address);
                      $statement->bindParam(5, $city);
                      $statement->bindParam(6, $bird_day) ;
                      $statement->bindParam(7, $credit) ;
                      $statement->bindParam(8, $addressIconUser);
                      $statement->execute();
         
                     echo '<script type="text/javascript"> window.location = "' ."./AdminCustomer.php" . '"</script>';
                  }catch(PDOException $e) {
                      echo "Cannot insert feedback into database"
                              .$e->getMessage();
                  }
              }
              
?>