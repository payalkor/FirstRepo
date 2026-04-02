<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    $_SESSION['toast'] = "Please login first to view Appointments.";
    $_SESSION['toast_type'] = "error";
    header("Location: ./Login/login.php");
    exit();
}
//Provide Real Time Analytics to monitor all appointment activities.
// Total appointments
$total = pg_fetch_result(
    pg_query($con, "SELECT COUNT(*) FROM appointments  "),
    0, 0
);

// Today's bookings
$today = pg_fetch_result(
    pg_query($con, "SELECT COUNT(*) FROM appointments WHERE appoint_date = CURRENT_DATE"),
    0, 0
);

//Total Bookings
$booked= pg_fetch_result(
    pg_query($con, "SELECT COUNT(*) FROM appointments WHERE status='booked' "),
    0, 0
);

//Total Rescheduled
$rescheduled= pg_fetch_result(
    pg_query($con, "SELECT COUNT(*) FROM appointments WHERE status='rescheduled' "),
    0, 0
);

// Cancelled bookings
$cancelled = pg_fetch_result(
    pg_query($con, "SELECT COUNT(*) FROM appointments WHERE status = 'canceled' "),
    0, 0
);


if (!$total || !$today || !$booked || !$cancelled)  {
    die("Error fetching appointments.");
}

?>
<!DOCTYPE>
<html>
   <head>
       <title>Dashboard</title>

       <style>
                body {
                margin:0;
                font-family: Arial;
                background:linear-gradient(135deg, #eef2f3, #dfe9f3);
                }

                h1{
                    text-transform: uppercase;
                    font-size: 2.2rem;
                    letter-spacing: 1px;
                    color: #333;
                    margin-top:30px;
                    font-weight:bold;

                }

                .container {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                /*flex-direction:column;*/
                gap: 20px;
                padding: 40px;
                }

                .card {            
                padding: 25px;
                border-radius: 15px;
                color: white;
                text-align: center;
                box-shadow: 0 8px 20px rgba(0,0,0,0.1); 
                transition: 0.3s;              
                }

                .card:hover {
                    transform:translateY(-8px);
                }

                .total { 
                    background:linear-gradient(135deg, #007bff, #00c6ff); 
                    color:black;
                }
                .book { 
                    background:linear-gradient(135deg, #28a745, #5cd65c); 
                    color:black;
                }
                .today {
                    background:linear-gradient(135deg, #20c997, #66ffe0);
                    color:black;
                }
                .reschedule {
                    background:linear-gradient(135deg, #ffc107, #ffdd57);
                       color: black;
                    }
                .cancel { 
                    background:linear-gradient(135deg, #dc3545, #ff6b6b); 
                    color:black;
                }

                /* Text */
                .card h2 {
                margin: 0;
                font-size: 24px;
                }

                .card p {
                font-size:34px;
                margin-top: 10px;
                font-weight: bold;
                }
                </style>

    </head>

    <body>

                <h1 style="text-align:center;">Appointment  Dashboard</h1>

                <div class="container">

                <div class="card total">
                    <h2>Total</h2>
                    <p><?php echo $total; ?></p>
                </div>

                <div class="card today">
                    <h2>Today</h2>
                    <p><?php echo $today; ?></p><br>
                </div>

                <div class="card book">
                    <h2>Booked</h2>
                    <p><?php echo $booked; ?></p>
                </div>

                <div class="card reschedule">
                    <h2>Rescheduled</h2>
                    <p><?php echo $rescheduled; ?></p>
                </div>

                <div class="card cancel">
                    <h2>Cancelled</h2>
                    <p><?php echo $cancelled; ?></p>
                </div>

                </div>

     </body>
</html>
        