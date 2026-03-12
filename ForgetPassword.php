<?php
include './function.php';
error_reporting(0);
$email = '';
$email_error = '';

if (isset($_POST["submit"])) {
    $email = $_POST['email'];
    $email_error = check($email);
}

function check($email)
{


    if (empty($GLOBALS['email'])) {

        return '<p class ="text-danger"> Please enter your email address </p>' .
            ' <script type="text/javascript"> 
     document.getElementById("email").classList.add("is-invalid")  ;
</script> ';
    } else {

        $result = find_email($email);
        if (empty($result)) {
            return '<p class ="text-danger">Email not found </p>
                             <script type="text/javascript"> 
                            document.getElementById("email").classList.add("is-invalid")  ;
                       </script> ';
        }

    }
    return ' <p class ="text-success">email found </p>
     <script type="text/javascript"> .
document.getElementById("email").classList.remove("is-invalid") 
</script> ';
}

?>

<!DOCTYPE html>
<html lang="vi" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Register</title>

    <link rel="stylesheet" href="../bootstrap4/css/bootstrap.min.css" type="text/css"> ;
    <link rel="stylesheet" href="../bootstrap4/font-awesome/css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="../css/ForgetPassword.css" type="text/css">;

</head>
<form style="
    margin-top: 10%;
" method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>">
    <div class="container mt-4">
        <div class="row justify-content-center container d-flex align-items-center ">
            <div class="col-md-6">
                <div class="card mx-4">
                    <div class="card-body p-4">
                        <h1>Forget Password</h1>
                        <div class="input-group-prepend">
                            <span class="input-group-text">
                                <i class="fa fa-user"></i>
                            </span>
                        </div>
                        <input class="form-control" id="email" type="email" placeholder="Email" name="email"
                            value="<?php echo $GLOBALS['email'] ?>">
                        <?php
                        echo $GLOBALS['email_error'];
                        ?>
                        <div class="btn_nav" style="margin-top: 8%;">
                            <button style="margin-right: 4%;" type="submit" data-toggle="collapse"
                                data-target="#confirm" class="btn btn-success btn-sm" name="submit" id="seach">Seach
                            </button>
                            <div id="confirm" class="collapse">
                                    Your request is sent!
                            </div>
                            <a type="button" class="btn-secondary btn-sm" name="Back" id="Back" href="./Login.php"> Back
                            </a>
                        </div>

                    </div>


                </div>
            </div>
        </div>

</form>
</body>

</html>
<script type="text/javascript">
    function back() {
        window.location = "Login.php";
    }

</script>