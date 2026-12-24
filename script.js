$(function () {
  $("#registrationForm").on("submit", function (event) {
    let valid = true;
    $(".error-text").text("");
    $("input, select").removeClass("invalid");

    const name = $("#name").val().trim();
    const email = $("#email").val().trim();
    const phone = $("#phone").val().trim();
    const course = $("#course").val();

    if (!name) { $("#nameError").text("Please enter your name."); $("#name").addClass("invalid"); valid = false; }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { $("#emailError").text("Enter a valid email."); $("#email").addClass("invalid"); valid = false; }
    if (!/^[0-9+\-\s]{10,15}$/.test(phone)) { $("#phoneError").text("Enter a valid phone number."); $("#phone").addClass("invalid"); valid = false; }
    if (!course) { $("#courseError").text("Please select a course."); $("#course").addClass("invalid"); valid = false; }

    if (!valid) event.preventDefault();
  });
});