const container = document.querySelector(".container");
const signUpButton = document.querySelector("#signUp");
const signInButton = document.querySelector("#signIn");

signUpButton.addEventListener("click", () => container.classList.add("active"));
signInButton.addEventListener("click", () => container.classList.remove("active"));

async function sendForm(form, url, onSuccess) {
  try {
    const res = await fetch(url, { method: "POST", body: new FormData(form) });
    const data = await res.json();
    alert(data.message);
    if (data.success) onSuccess();
  } catch (err) {
    alert("Server error. Is the Python server running?");
    console.error(err);
  }
}

document.querySelector("#signupForm").addEventListener("submit", (e) => {
  e.preventDefault();
  sendForm(e.target, "/signup", () => {
    e.target.reset();
    container.classList.remove("active");
  });
});

document.querySelector("#signinForm").addEventListener("submit", (e) => {
  e.preventDefault();
  sendForm(e.target, "/login", () => {
    window.location.href = "/welcome";
  });
});