<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $movie_id = $_POST['movie_id'];
    $seat_number = $_POST['seat_number'];

    $check_seat = mysqli_query($conn, "SELECT * FROM bookings WHERE movie_id='$movie_id' AND seat_number='$seat_number'");
    if (mysqli_num_rows($check_seat) > 0) {
        echo "<script>alert('Seat already booked!'); window.history.back();</script>";
    } else {
        mysqli_query($conn, "INSERT INTO bookings (user_id, movie_id, seat_number) VALUES ('$user_id', '$movie_id', '$seat_number')");
        mysqli_query($conn, "UPDATE movies SET available_seats = available_seats - 1 WHERE id='$movie_id'");
        echo "<script>alert('Booking Successful!'); window.location.href='dashboard.php';</script>";
    }
}
?>
