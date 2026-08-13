<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "fittrack_db";
on

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database Connection Error: " . mysqli_connect_error());
}

$statusMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add_workout') {
    $exercise_name = mysqli_real_escape_string($conn, trim($_POST['exercise_name']));
    $workout_type = mysqli_real_escape_string($conn, $_POST['workout_type']);
    $duration_min = (int)$_POST['duration_min'];
    $calories_burned = (int)$_POST['calories_burned'];
    $difficulty = mysqli_real_escape_string($conn, $_POST['difficulty']);

    if (!empty($exercise_name) && $duration_min > 0) {
        
        $sql = "INSERT INTO workouts (exercise_name, workout_type, duration_min, calories_burned, difficulty) 
                VALUES ('$exercise_name', '$workout_type', '$duration_min', '$calories_burned', '$difficulty')";

        if (mysqli_query($conn, $sql)) {
            $statusMsg = "<div class='alert-success'>Workout recorded successfully!</div>";
        } else {
            $statusMsg = "<div class='error'>Error saving workout: " . mysqli_error($conn) . "</div>";
        }
    }
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'submit_contact') {
    $fullname = mysqli_real_escape_string($conn, trim($_POST['fullname']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));

    if (!empty($fullname) && !empty($email) && !empty($message)) {
        $sql = "INSERT INTO contact_messages (fullname, email, message) VALUES ('$fullname', '$email', '$message')";
        if (mysqli_query($conn, $sql)) {
            $statusMsg = "<div class='alert-success'>Thank you! Your message has been received.</div>";
        } else {
            $statusMsg = "<div class='error'>Error submitting message: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>