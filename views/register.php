<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="../assets/css/style.css">
  </head>
  <body class='bg-light'>
    <div style="height: 100vh">
        <div class="row">
            <div class="col-5 mt-3 mx-auto">
                    <h1 class="text-center text-danger"><i class="fa-solid fa-user-plus"></i>Registration</h1>
                    <form action="../actions/register.php" method="post">
                        <div class="mb-3">
                            <div class="row">
                                <div class="col">
                            <label for="first-name" class="form-label">First Name</label>
                            <input type="text" name="first_name" id="first-name" class="form-control" required>
                            </div>
                            <div class="col">
                            <label for="last-name" class="form-label">Last Name</label>
                            <input type="text" name="last_name" id="last-name" class="form-control" required>
                        </div>
                        </div>
                        </div>

                        <div class="mb-3">
                            <label for="username" class="form-label ">Username</label>
                            <input type="text" name="username" id="username" class="form-control"required>
                        </div>

                        <div class="mb-5">
                            <label for="passsword" class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control" aria-describedby="password-info" required>
                    
                        </div>

                        <button type="submit" class="btn btn-danger w-100">Register</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>