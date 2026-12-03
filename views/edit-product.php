<?php
session_start();
if(empty($_SESSION)){
    header("location: ../views/");
    exit;
}

include "../classes/Product.php";

$product = new Product;

$product_details = $product->displaySpecificProduct($_GET['product_id']);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <main class="row justify-content-center gx-0">
        <div class="col-6">
            <h2 class="text-warning text-center"><i class="fa-solid fa-pen-to-square"></i>Edit Product</h2>
            <form action="../actions/edit-product.php?product_id=<?= $product_details['id'] ?>" method="post" class="w-75 mx-auto">
                <div class="mb-3">
                    <label for="product-name">Product Name</label>
                    <input type="text" name="product_name" class="form-control" value="<?= $product_details['product_name'] ?>">
                </div>
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="price">Price</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="text" name="price" class="form-control" value="<?= $product_details['price'] ?>">
                        </div>
                    </div>
                    <div class="col-6">
                        <label for="quantity">Quantity</label>
                        <input type="text" name="quantity" class="form-control" value="<?= $product_details['quantity'] ?>">
                    </div>
                </div>
                <button type="submit" class="btn btn-warning w-100">Edit</button>
            </form>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>