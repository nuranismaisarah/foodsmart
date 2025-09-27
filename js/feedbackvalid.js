document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("feedbackForm");

  form.addEventListener("submit", function (e) {
    e.preventDefault(); // Prevent form from submitting until validation passes

    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const contact = document.getElementById("contact").value.trim();
    const message = document.getElementById("message").value.trim();

    // Simple email regex
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    // Contact number must be exactly 10 digits if entered
    const contactPattern = /^\d{10}$/;

    // Validation
    if (name === "") {
      alert("Please enter your name.");
      return;
    }

    if (email === "" || !emailPattern.test(email)) {
      alert("Please enter a valid email address.");
      return;
    }

    if (contact !== "" && !contactPattern.test(contact)) {
      alert("Please enter a valid 10-digit contact number (numbers only).");
      return;
    }

    if (message === "") {
      alert("Please enter your feedback.");
      return;
    }

    // If all validations pass
    const confirmSend = confirm("Are you sure you want to submit this feedback?");
    if (confirmSend) {
      form.submit();
    }
  });
});
