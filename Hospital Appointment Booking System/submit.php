
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $phone = htmlspecialchars($_POST["phone"]);
    $age = htmlspecialchars($_POST["age"]);
    $gender = htmlspecialchars($_POST["gender"]);
    $department = htmlspecialchars($_POST["department"]);
    $doctor = htmlspecialchars($_POST["doctor"]);
    $date = htmlspecialchars($_POST["date"]);
    $time = htmlspecialchars($_POST["time"]);
    $reason = htmlspecialchars($_POST["reason"]);

} else {
    header("Location: index.html");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Appointment Confirmation</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Appointment Request Submitted!</h1>

    <p>Thank you. Your appointment request details are below.</p>

    <h3>Patient Details</h3>

    <p><b>Name:</b> <?php echo $name; ?></p>
    <p><b>Email:</b> <?php echo $email; ?></p>
    <p><b>Phone:</b> <?php echo $phone; ?></p>
    <p><b>Age:</b> <?php echo $age; ?></p>
    <p><b>Gender:</b> <?php echo $gender; ?></p>
    <p><b>Department:</b> <?php echo $department; ?></p>
    <p><b>Doctor:</b> <?php echo $doctor; ?></p>
    <p><b>Date:</b> <?php echo $date; ?></p>
    <p><b>Time:</b> <?php echo $time; ?></p>
    <p><b>Reason:</b> <?php echo $reason; ?></p>

    <button onclick="window.print()">Print Details</button>

    <a href="index.html">
        <button type="button">Back to Home</button>
    </a>

</div>

</body>
</html>
