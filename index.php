<?php
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first!'); window.location.href='login.php';</script>";
    exit();
}

$movies = mysqli_query($conn, "SELECT * FROM movies");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Ticket Booking</title>
    <link rel="stylesheet" href="style.css">
    <script defer src="script.js"></script>
</head>
<body>
    <header>
        <h1>🎬 Movie Ticket Booking</h1>
    </header>
    <div class="container">
        <h2>Now Showing</h2>
        <div class="movie-gallery">
            <div class="movie-card">
                <img src="sanam_tk.jpg" alt="Sanam Teri Kasam">
                <h3>Sanam Teri Kasam</h3>
                <p>Showtime: 7:30 PM | Price: Rs.300</p>
                <button class="book-btn" onclick="bookTicket('Sanam Teri Kasam')">Book Now</button>
            </div>
            <div class="movie-card">
                <img src="Shiddat.jpg" alt="Shiddat">
                <h3>Shiddat</h3>
                <p>Showtime: 9:00 PM | Price: Rs.250</p>
                <button class="book-btn" onclick="bookTicket('Shiddat')">Book Now</button>
            </div>
            <div class="movie-card">
                <img src="stree_2.jpg" alt="Stree 2">
                <h3>Stree 2</h3>
                <p>Showtime: 6:00 PM | Price:Rs.200</p>
                <button class="book-btn" onclick="bookTicket('Stree 2')">Book Now</button>
            </div>
        </div>
    </div>
    
    <div id="booking-modal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <h2>Book Your Ticket</h2>
            <p id="selected-movie"></p>
            <label for="username">Enter Name:</label>
            <input type="text" id="username" placeholder="Your Name">
            <button class="confirm-btn" onclick="confirmBooking()">Confirm Booking</button>
        </div>
    </div>
    <a href="logout.php" class="logout-btn">Logout</a>
</body>
</html>