<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login | My Daily Journal</title>
    <link rel="icon" href="logo.png" type="image/png" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
  </head>
  <body class="bg-danger-subtle">
    <div class="container mt-5 pt-5">
      <div class="row">
        <div class="col-12 col-sm-8 col-md-6 m-auto">
          <div class="card border-0 shadow rounded-5">
            <div class="card-body">
              <div class="text-center mb-3">
                <i class="bi bi-person-circle h1 display-4"></i>
                <p>My Daily Journal</p>
                <hr />
              </div>

              <form action="" method="post" id="loginForm">
                <input
                  type="text"
                  name="user"
                  id="user"
                  class="form-control my-4 py-2 rounded-4"
                  placeholder="Username"
                />
                <input
                  type="password"
                  name="pass"
                  id="pass"
                  class="form-control my-4 py-2 rounded-4"
                  placeholder="Password"
                />
                <div class="text-center my-3 d-grid">
                  <button type="submit" class="btn btn-danger rounded-4">Login</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php
    // User-defined function untuk memproses login (sesuai materi Fungsi & Latihan 2)
    function prosesLogin($userInput, $passInput) {
        // Variabel username dan password dummy
        $username = "admin";
        $password = "123456";

        $hasil = "";

        // Validasi server-side: cek apakah username atau password kosong
        if ($userInput == "") {
            $hasil .= "Username tidak boleh kosong!";
            return $hasil;
        } elseif ($passInput == "") {
            $hasil .= "Password tidak boleh kosong!";
            return $hasil;
        }

        // Perulangan foreach untuk menampilkan isi array $_POST
        foreach ($_POST as $key => $val) {
            $hasil .= htmlspecialchars($key) . " : " . htmlspecialchars($val) . "<br>";
        }

        // Struktur kontrol & operator logika AND untuk mencocokkan data dummy
        if ($userInput == $username AND $passInput == $password) {
            $hasil .= '<span class="text-success fw-semibold">Username dan Password Benar</span>';
        } else {
            $hasil .= '<span class="text-danger fw-semibold">Username dan Password Salah</span>';
        }

        return $hasil;
    }

    // Superglobal $_SERVER untuk mengecek request method POST
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Mengambil input dari superglobal $_POST dengan built-in function trim()
        $userInput = trim($_POST['user'] ?? '');
        $passInput = trim($_POST['pass'] ?? '');

        echo '<div class="container mt-3">';
        echo prosesLogin($userInput, $passInput);
        echo '</div>';
    }
    ?>

    <!-- Validasi sisi client menggunakan JavaScript -->
    <script>
      document.getElementById("loginForm").addEventListener("submit", function (event) {
        const user = document.getElementById("user").value.trim();
        const pass = document.getElementById("pass").value.trim();

        // Cek username kosong
        if (user === "") {
          alert("Username tidak boleh kosong!");
          event.preventDefault();
          return;
        }

        // Cek password kosong
        if (pass === "") {
          alert("Password tidak boleh kosong!");
          event.preventDefault();
          return;
        }
      });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
