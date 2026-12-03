<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="../assets/css/style.css">
  </head>
  <body class="bg-light">
        <div class="row h-100 mt-3">
            <div class="col-3 mx-auto">
                <div class="text-primary border-0">
                    <h1 class="text-center">LOGIN<i class="fa-solid fa-right-to-bracket"></i></h1>
                </div>
             
                    <form action="../actions/login.php" method="post">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" name="username" class="form-control mb-2" required>
                    

                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control mb-2">
                        
                        <button type="submit" class="btn btn-primary w-100">Login</button>

                    <button type="submit" class="btn btn-danger mt-3 d-block mx-auto w-75">Create an Account</button>
                    </form>
            </div>

                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>