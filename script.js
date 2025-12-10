function bookTicket(movieName) {
    document.getElementById("booking-modal").style.display = "flex";
    document.getElementById("selected-movie").innerText = `Movie: ${movieName}`;
}

function closeModal() {
    document.getElementById("booking-modal").style.display = "none";
}

function confirmBooking() {
    let username = document.getElementById("username").value.trim();
    if (username === "") {
        alert("Please enter your name to proceed.");
        return;
    }
    alert(`Booking confirmed for ${username}!`);
    closeModal();
}
