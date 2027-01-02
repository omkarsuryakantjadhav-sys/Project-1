const container = document.querySelector(".container");
const signUpButton = document.querySelector("#signUp");
const signInButton = document.querySelector("#signIn");

// Toggle animation
signUpButton.addEventListener("click", () => {
  container.classList.add("active");
});

signInButton?.addEventListener("click", () => {
  container?.classList.remove("active");
});
