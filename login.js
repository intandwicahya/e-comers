function loginUser(e) {
  e.preventDefault();

  let username = document.getElementById("username").value;
  let password = document.getElementById("password").value;

  let savedUser = JSON.parse(localStorage.getItem("user"));

  if (savedUser && username === savedUser.username && password === savedUser.password) {
    alert("Login berhasil! Selamat datang " + username);
    // Simpan status login
    localStorage.setItem("isLoggedIn", "true");
    localStorage.setItem("loggedUser", username);
    // Redirect ke dashboard (index.html)
    window.location.href = "index.html";
  } else {
    alert("Username atau password salah!");
  }
}