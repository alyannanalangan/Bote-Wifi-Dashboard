document.getElementById("loginForm").addEventListener("submit", function (e) {
  e.preventDefault();

  const errorMsg = document.getElementById("errorMsg");
  errorMsg.style.display = "none";

  const formData = new FormData();
  formData.append("username", document.getElementById("username").value);
  formData.append("password", document.getElementById("password").value);

  fetch("login.php", {
    method: "POST",
    body: formData
  })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        window.location.href = "index.php";
      } else {
        errorMsg.style.display = "block";
      }
    });
});
