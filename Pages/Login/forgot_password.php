<?php
session_start();
include "../../config/db.php";
require __DIR__ . '/../../mail.php';

$step=1;//default step
//Step 1: Send OTP
if (isset($_POST['send'])) {
     $email = $_POST['email'];
  // validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['toast'] = "Invalid Email";
        $_SESSION['toast_type'] = "error";
        header("Location: ./login.php");
        exit();
    }

    $result = pg_query_params($con,
        "SELECT * FROM userlog WHERE email=$1",
        [$email]
    );

  if (pg_num_rows($result) > 0) {
        $otp = rand(1000,9999);

        pg_query_params($con,
        "UPDATE userlog SET otp=$1, otp_time=NOW() WHERE email=$2",
        [$otp,$email]
        );

     //Send OTP to email   
     sendOTPMail($email,$otp);
    // 👉 For now (testing)
   // echo "<div style='color:green;'>Your OTP: $otp</div>";
    $step=2;

  } else {
    $_SESSION['toast'] = "Email not found!";
    $_SESSION['toast_type'] = "error";
    $step=1;
  }
}

// STEP 2: RESET PASSWORD
if (isset($_POST['reset'])) {
  $email= $_POST['email'];
  $otp = $_POST['otp'];
  $password = $_POST['password'];

  $hashed = password_hash($password, PASSWORD_DEFAULT);

  $result = pg_query_params($con,
    "SELECT * FROM userlog 
     WHERE email=$1 AND otp=$2 
     AND otp_time > NOW() - INTERVAL '5 minutes'",
    [$email, $otp]
  );

  if (pg_num_rows($result) > 0) {
    pg_query_params($con,
      "UPDATE userlog SET password=$1, otp=NULL, otp_time=NULL WHERE email=$2",
      [$hashed, $email]
    );
    $_SESSION['toast'] = "Password Reset Successful";
    $_SESSION['toast_type'] = "success";
    header("Location: ./login.php");
    exit();

  } else {
    $_SESSION['toast'] = "Invalid or Expired OTP";
    $_SESSION['toast_type'] = "error";
    $step = 2;
  }
}

?>
<!DOCTYPE html>
<html>
    <head>
         <link rel="stylesheet" href="../../Style/pages/login.css">
        <link rel="stylesheet" href="../../Style/navbar.css">
         <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
         </head>
  <body>
        <?php include "../../Includes/navbar.php"; ?>
        <div class="login-container">
        <div class="login-box">
            <span class="back">
                <a href="./login.php"><i class="fa-solid fa-arrow-left"></i></a>
            </span>
            <h2>Forget Password</h2>

            <?php if($step==1) {?>
              <form method="POST">
                <div class="input-group">
                    <label for="email">Enter Email</label>
                    <input type="email"
                        name="email"
                        id="email"
                        placeholder="Enter Email"
                        required>
                </div>
                <button type="submit" name="send">Send OPT</button>
              </form>
            <?php } ?>

            <?php if ($step == 2) { ?>
              <form method="post">
                <div class="input-group"> 
                    <!-- <label for="email">Enter OTP</label>-->
                     <input type="hidden" name="email" value="<?php echo $email; ?>">
                 </div>

                 <div class="input-group"> 
                     <label for="opt">Enter OTP</label>
                     <input type="text" name="otp" placeholder="Enter OTP" required>
                 </div>

                 <div class="input-group">
                     <label for="password">Enter New Password</label>
                     <input type="password" name="password" placeholder="New Password" required><br><br>
                 </div>
                    <button type="submit" name="reset">Reset Password</button>
              </form>
           <?php } ?>

  </body>
</html>