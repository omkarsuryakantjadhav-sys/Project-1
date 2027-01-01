const container = document.querySelector(".container");
const signUpButton = document.querySelector("#signUp");
const signInButton = document.querySelector("#signIn");
const themeToggle = document.getElementById("themeToggle");
const themeIcon = themeToggle.querySelector("i");
const welcomeBackdrop = document.querySelector(".welcome-backdrop");

function syncBackdropTheme() {
  const theme = document.body.classList.contains("light-theme") ? "light" : "dark";
  const targetOrigin = location.protocol === "file:" ? "*" : location.origin;
  welcomeBackdrop.contentWindow.postMessage({ type: "healthfit-theme", theme }, targetOrigin);
}

welcomeBackdrop.addEventListener("load", syncBackdropTheme);

function applyTheme(theme) {
  const isLight = theme === "light";
  document.body.classList.toggle("light-theme", isLight);
  themeIcon.classList.toggle("fa-sun", !isLight);
  themeIcon.classList.toggle("fa-moon", isLight);
  themeToggle.setAttribute("aria-label", isLight ? "Switch to dark mode" : "Switch to light mode");
  syncBackdropTheme();
}

applyTheme(localStorage.getItem("health-theme"));

themeToggle.addEventListener("click", () => {
  const theme = document.body.classList.contains("light-theme") ? "dark" : "light";
  applyTheme(theme);
  localStorage.setItem("health-theme", theme);
});

window.addEventListener("storage", (event) => {
  if (event.key === "health-theme") {
    applyTheme(event.newValue);
  }
});

// Toggle animation
signUpButton.addEventListener("click", () => {
  container.classList.add("active");
});

signInButton.addEventListener("click", () => {
  container.classList.remove("active");
});
