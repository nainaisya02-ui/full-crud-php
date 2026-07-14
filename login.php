<?php

session_start();
include 'config/app.php';

// check apakah tombol login ditekan
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($db, $_POST['username']);
     $password = mysqli_real_escape_string($db, $_POST['password']);

     // check username 
     $result = mysqli_query($db, "SELECT * FROM akun WHERE username = '$username'");

     // jika ada usernya
     if (mysqli_num_rows($result) == 1) {
        // check passwordnya
        $hasil = mysqli_fetch_assoc($result);

        if(password_verify($password, $hasil['password'])) {
            // set session
            $_SESSION['login'] = true;
            $_SESSION['id_akun'] = $hasil['id_akun'];
            $_SESSION['nama'] = $hasil['nama'];
            $_SESSION['username'] = $hasil['username'];
            $_SESSION['email'] = $hasil['email'];
            $_SESSION['level'] = $hasil['level'];

            // jika login benar arahkan ke file index.php 
            header("Location: index.php");
            exit;
        }
     }
     // jika tidak ada usernya/login salah
     $error = true;
}

?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Signin Template · Bootstrap v5.3</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="assets/css/signin.css" rel="stylesheet">

    <!-- Favicons -->
     <link rel="icon" href="/docs/5.0/assets/img/favicons/favicon.ico">
     <meta name="theme-color" content="#7952b3">
    
</head>


<body class="d-flex align-items-center py-4 bg-light">


    <main class="form-signin w-100 m-auto">

        <form action="" method="POST">


            <!-- Foto / Logo -->
            <img class="mb-4" src="assets/img/bootstrap-logo.svg" alt="" width="72" height="57">


            <h1 class="h3 mb-3 fw-normal text-center">
                Admin Login</h1>

                <?php if (isset($error)) : ?>
                <div class="alert alert-danger text-center">
                    <b>Username/Password SALAH</b>
</div>
<?php endif; ?>


            <div class="form-floating">

                <input type="text" name="username" class="form-control" id="floatingInput"
                    placeholder="Username..." required>
                <label for="floatingInput">Username</label>
            </div>



            <div class="form-floating">

                <input type="password" name="password" class="form-control" id="floatingPassword"
                    placeholder="Password..." required>
                <label for="floatingPassword">Password</label>
            </div>



            <div class="d-flex justify-content-center my-3">

               
            </div>



            <button
                class="btn btn-primary w-100 py-2"
                type="submit" name="login">Login</button>



            <p class="mt-5 mb-3 text-body-secondary text-center">

                &copy; 2017–2025

            </p>


        </form>

    </main>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>