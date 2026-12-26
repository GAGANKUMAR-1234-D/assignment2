$(document).ready(function () {
  $(".card").hide().fadeIn(300);

  $("#resetBtn").click(function () {
    $("#errorBox").hide().text("");
  });

  $("#regForm").submit(function (e) {
    const fullname = $("#fullname").val().trim();
    const email = $("#email").val().trim();
    const phone = $("#phone").val().trim();
    const dob = $("#dob").val();
    const gender = $("#gender").val();
    const course = $("#course").val();
    const address = $("#address").val().trim();

    let error = "";

    if (fullname.length < 3) {
      error = "Please enter your full name (at least 3 characters).";
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      error = "Please enter a valid email address.";
    } else if (!/^\d{10}$/.test(phone)) {
      error = "Please enter a valid 10-digit phone number.";
    } else if (!dob) {
      error = "Please select your date of birth.";
    } else if (!gender) {
      error = "Please select your gender.";
    } else if (!course) {
      error = "Please select a course.";
    } else if (address.length < 5) {
      error = "Please enter your permanent address.";
    }

    if (error) {
      e.preventDefault();
      $("#errorBox").text(error).fadeIn(200);
    } else {
      $("#errorBox").hide();
    }
  });
});