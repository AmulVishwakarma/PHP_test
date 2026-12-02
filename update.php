<?php
include "db.php";

if(isset($_GET["id"])){
    $id=$_GET["id"];

    $sql=$conn->prepare("select * from menu where id=?");
    $sql->bind_param("i",$id);
    $sql->execute();
    $menu=$sql->get_result()->fetch_assoc();
}

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $dish_name = $_POST['dish_name'];
    $category = $_POST['category'];
    $food_type = $_POST['food_type'];
    $price = $_POST['price'];
    $available_date = $_POST['available_date'];
    $description = $_POST['description'];

    $sql = $conn->prepare("update menu set dish_name=?, category=?, food_type=?, price=?, available_date=?, description=? where id=?");
    $sql->bind_param('sssdssi',$dish_name,$category,$food_type,$price,$available_date,$description,$id);

    if($sql->execute()){
        header("Location:dashboard.php");
    }
}
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Edit Menu</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
        <style>
        body {
             background: linear-gradient(to left, rgb(217, 165, 150), rgb(114, 110, 224),rgb(217, 165, 150), rgb(114, 110, 224));
            background-size: 300% 300%;
            animation: bg 10s infinite alternate;
            font-family: Arial;
        }
        @keyframes bg {
            from {
                background-position: 0% 50%;
            }
            to {
                background-position: 100% 50%;
            }
        }
        </style>
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            
            <div
                class="container col-5 my-4 border rounded shadow py-3"
            >
            <center><h3 class="text-center">Edit Menu</h3></center>
                <form method="POST">
                    <div class="mb-3">
                        <label for="" class="form-label">Dish name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="dish_name"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?= $menu["dish_name"] ?>"
                        />
                    
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Category</label>
                        <input
                            type="text"
                            class="form-control"
                            name="category"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                              value="<?= $menu["category"] ?>"
                        />
                       
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Food type</label>
                        <input
                            type="text"
                            class="form-control"
                            name="food_type"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                              value="<?= $menu["food_type"] ?>"
                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Price</label>
                        <input
                            type="text"
                            class="form-control"
                            name="price"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?= $menu["price"] ?>"
                        />
                      
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Available date</label>
                        <input
                            type="date"
                            class="form-control"
                            name="available_date"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?= $menu["available_date"] ?>"
                        />
                       
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Description</label>
                        <input
                            type="textarea"
                            class="form-control"
                            name="description"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?= $menu["description"] ?>"
                        />
                       
                    </div>
                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Submit
                    </button>
                    
                </form>
            </div>
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>