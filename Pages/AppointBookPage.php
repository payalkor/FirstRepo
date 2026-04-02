<?php
session_start();
include "../config/db.php";



if (!isset($_SESSION['user_id'])) {
    $_SESSION['toast'] = "Please login first to book appointment.";
    $_SESSION['toast_type'] = "error";
    header("Location: ./Login/login.php");
    exit();
}

$docters = pg_query($con, "SELECT * FROM doctors");

if (!$docters) {
    die("Error fetching doctors.");
}


?>

<!DOCTYPE html>
<html>

<head>
    <title>Book Appointment</title>
    <link rel="stylesheet" href="../Style/bookAppoint.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>
    <div class="book-appointment">
        <h2>Book Appointment</h2>

        <div class="book-content">

            <div class="book-img">
                <!-- <img src="../images/MedicineTechnology.jpg" alt="Medical Technology"> -->
                <img src="../images/image.png" alt="Medical Technology">
            </div>
            <form action="AppointBooked.php" method="post">
                
                <label>Patient Name</label>
                <input type="text" name="patient_name"
                    value="<?php echo $_SESSION['username']; ?>" readonly>

                <label>Email</label>
                <input type="email" name="email"
                    value="<?php echo $_SESSION['email']; ?>" readonly>
                    
                <label>Doctor</label>
                <select name="doctor" required>

                    
                    
                    <option value="">-- Select Doctor --</option>
                    <?php while ($doc = pg_fetch_assoc($docters)) {  ?>
                        <option value="<?php echo $doc['name']; ?>">
                            <?php echo $doc['name'] . " (" . $doc['specialization'] . ")"; ?>
                        </option>
                    <?php } ?>
                </select>

                <label>Date</label>
                    <input type="date" id="date" name="date"
                        min="<?php echo date('Y-m-d'); ?>" required
                        onchange="getSlots()">

                <label>Preferred Time</label>
                    <select id="time" name="time" required>
                        <option>Select Time</option>
                    </select>

                <!--<label>Date</label>
                <input type="date" name="date"
                    min=" echo date('Y-m-d'); ?>" required>

                <label>Preferred Time</label>
                <select name="time" required>
                    <option value="09:00 AM">09:00 AM</option>
                    <option value="10:00 AM">10:00 AM</option>
                    <option value="10:30 PM">10:30 AM</option>
                    <option value="11:30 AM">11:30 AM</option>
                    <option value="12:30 PM">12:30 PM</option>
                    <option value="13:00 PM">01:00 PM</option>
                    <option value="14:00 PM">02:00 PM</option>
                    <option value="15:30 PM">03:30 PM</option>
                    <option value="16:00 PM">04:00 PM</option>
                    <option value="16:30 PM">04:30 PM</option>
                    <option value="17:00 PM">05:00 PM</option>
                    <option value="18:00 PM">06:00 PM</option>
                </select>-->

                <label>Symptoms / Notes</label>
                <textarea name="problem" rows="3"></textarea>

                <button type="submit" name="submit">Confirm Booking</button>

            </form>

        </div>
        <span class="back">
            <a href="../index.php"><i class="fa-solid fa-arrow-left"></i> &nbsp;Go Back</a>
        </span>
    </div>

    <script>
        function getSlots() {
           
            let date = document.getElementById("date").value;
           // alert("Date: " + date);
            fetch("get_slots.php?date=" + date)
                .then(res => res.json())
                .then(data => {
                    //alert("Response: " + data);
                let dropdown = document.getElementById("time");
                dropdown.innerHTML = "";

                if (data.length === 0) {
                    let option = document.createElement("option");
                    option.text = "No slots available";
                    dropdown.appendChild(option);
                } else {
                    data.forEach(slot => {
                    let option = document.createElement("option");
                    option.value = slot;
                    option.text = slot;
                    dropdown.appendChild(option);
                    });
                }
            });
             
         }
     </script>
</body>

</html>