<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Catch form data
    $citizenName = $_POST["citizen_name"];
    $complaintDetails = $_POST["complaint_details"];

    // Create associative array
    $complaintData = [
        "citizen_name" => $citizenName,
        "complaint_details" => $complaintDetails,
        "date_time" => date("Y-m-d H:i:s")
    ];

    // Convert array to JSON string
    $jsonData = json_encode($complaintData);

    // Open file in append mode
    $file = fopen("complaints.txt", "a");

    // Write JSON data into file
    fwrite($file, $jsonData . PHP_EOL);

    // Close file
    fclose($file);
} else {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint Submitted</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef3f9;
            margin: 0;
            padding: 0;
        }

        .message-box {
            width: 500px;
            margin: 100px auto;
            background: white;
            padding: 35px;
            border-radius: 14px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        h2 {
            color: #1f8a3d;
            margin-bottom: 15px;
        }

        p {
            color: #333;
            font-size: 17px;
            margin-bottom: 25px;
        }

        a {
            text-decoration: none;
            background: #1f3c88;
            color: white;
            padding: 12px 22px;
            border-radius: 8px;
            display: inline-block;
        }

        a:hover {
            background: #162d66;
        }
    </style>
</head>
<body>

    <div class="message-box">
        <h2>Complaint Submitted Successfully!</h2>
        <p>Your complaint has been saved to the server file.</p>
        <a href="index.php">Submit Another Complaint</a>
    </div>

</body>
</html>