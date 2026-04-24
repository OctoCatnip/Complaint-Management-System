const form = document.getElementById("form");
const username_input = document.getElementById("username");
const email_input = document.getElementById("email");
const password_input = document.getElementById("password");
const confirmPassword_input = document.getElementById("confirmPassword");
const error_message = document.getElementById("error-message");

form.addEventListener("submit", (e) => {
  let errors = getSignupFormErrors(
    username_input.value,
    email_input.value,
    password_input.value,
    confirmPassword_input.value
  );

  error_message.innerText = "";

  if (errors.length > 0) {
    e.preventDefault();
    error_message.innerText = errors.join(". ");
  }
});

function getSignupFormErrors(username, email, password, confirmPassword) {
  let errors = [];

  if (username === "" || username == null) {
    errors.push("Username is required");
    username_input.parentElement.classList.add("incorrect");
  } else if (!/^[A-Za-z]+$/.test(username)) {
    errors.push("Username must contain only alphabets");
    username_input.parentElement.classList.add("incorrect");
  } else {
    username_input.parentElement.classList.remove("incorrect");
  }

  if (email === "" || email == null) {
    errors.push("Email is required.");
    email_input.parentElement.classList.add("incorrect");
  } else {
    if (email.includes("@") && email.endsWith(".com")) {
      let parts = email.split("@");
      if (parts.length === 2 && parts[0][0].match(/[A-Za-z]/)) {
        email_input.parentElement.classList.remove("incorrect");
      } else {
        errors.push("Email must start with a letter.");
        email_input.parentElement.classList.add("incorrect");
      }
    } else {
      errors.push("Invalid email format.");
      email_input.parentElement.classList.add("incorrect");
    }
  }

  if (password === "" || password == null) {
    errors.push("Password is required");
    password_input.parentElement.classList.add("incorrect");
  } else if (password.length < 8) {
    errors.push("Password must be at least 8 characters long");
    password_input.parentElement.classList.add("incorrect");
  } else {
    password_input.parentElement.classList.remove("incorrect");
  }

  if (password !== confirmPassword) {
    errors.push("Passwords do not match");
    password_input.parentElement.classList.add("incorrect");
    confirmPassword_input.parentElement.classList.add("incorrect");
  } else {
    confirmPassword_input.parentElement.classList.remove("incorrect");
  }

  return errors;
}

function getLoginFormErrors(email, password) {
  let errors = [];

  if (email === "" || email == null) {
    errors.push("Email is required");
    email_input.parentElement.classList.add("incorrect");
  } else {
    email_input.parentElement.classList.remove("incorrect");
  }

  if (password === "" || password == null) {
    errors.push("Password is required");
    password_input.parentElement.classList.add("incorrect");
  } else {
    password_input.parentElement.classList.remove("incorrect");
  }

  return errors;
}

const allInputs = [
  username_input,
  email_input,
  password_input,
  confirmPassword_input,
].filter(input => input != null);

allInputs.forEach((input) => {
  input.addEventListener("input", () => {
    if (input.parentElement.classList.contains("incorrect")) {
      input.parentElement.classList.remove("incorrect");
      error_message.innerText = "";
    }
  });
});
