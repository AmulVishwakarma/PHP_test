<?php
    include 'db.php';
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Dashboard</title>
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
            background: linear-gradient(to left, rgb(247, 190, 173),rgb(247, 244, 183), rgb(247, 190, 173),rgb(247, 244, 183));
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
           <nav
            class="navbar navbar-expand-sm navbar-light"
            style = "background: linear-gradient(to left, rgb(247, 190, 173),rgb(247, 244, 183), rgb(247, 190, 173),rgb(247, 244, 183));"
           >
            
            <div class="container">
                <img
                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQEjCksWbbpB6HRof9nAjAV5bELZTf6e0QxZt-rholU43P68ZrjvdlM0o0&s=10"
                class="img-fluid rounded-circle"
                alt=""
                width= 50px
                height = 50px
            />&nbsp;
            
                <a class="navbar-brand" href="#">Restaurant Menu Menagement</a>
                
                <div class="collapse navbar-collapse" id="collapsibleNavId">
                    <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                        <li>
                            <h5 class="navbar-text me-3">Hello, <?= $_SESSION['name'] ?></h5>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="insert.php">Insert Menu</a>
                        </li>
                        
                    </ul>
                    <form class="d-flex my-2 my-lg-0">
                        <a href="csv.php" class="btn btn-outline-success">Generate CSV</a> &nbsp;
                        <a href="logout.php" class="btn btn-outline-success">Logout</a>
                    </form>
                </div>
            </div>
           </nav>
           
        </header>
        <main>
            <div id="carouselId" class="carousel slide m-4" data-bs-ride="carousel" >
                <ol class="carousel-indicators">
                    <li
                        data-bs-target="#carouselId"
                        data-bs-slide-to="0"
                        class="active"
                        aria-current="true"
                        aria-label="First slide"
                    ></li>
                    <li
                        data-bs-target="#carouselId"
                        data-bs-slide-to="1"
                        aria-label="Second slide"
                    ></li>
                    <li
                        data-bs-target="#carouselId"
                        data-bs-slide-to="2"
                        aria-label="Third slide"
                    ></li>
                </ol>
                <div class="carousel-inner" role="listbox">
                    <div class="carousel-item active">
                        <img
                            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQVTwoIMYL4hjUBeWaZPt7pSI0jypiFKIPmjOSuLaE2atmecmGyD0TIIuQ&s=10"
                            class="w-100 d-block"
                            alt="First slide"
                            width = 100%
                            height = 600px
                        />
                    </div>
                    <div class="carousel-item">
                        <img
                            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRttYySy6A87O6-6Quu3yAg2z8CadvNT5uL7IHn1IbtjQ&s=10"
                            class="w-100 d-block"
                            alt="Second slide"
                            width = 100%
                            height = 600px

                        />
                    </div>
                    <div class="carousel-item">
                        <img
                            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTQ2g2lWJZTdWadCvUrJcRgHsshStg4mCJX9-JkOM-_4X-cBXoNikCEZ0c&s=10"
                            class="w-100 d-block"
                            alt="Third slide"
                            width = 100%
                            height = 600px

                        />
                    </div>
                </div>
                <button
                    class="carousel-control-prev"
                    type="button"
                    data-bs-target="#carouselId"
                    data-bs-slide="prev"
                >
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button
                    class="carousel-control-next"
                    type="button"
                    data-bs-target="#carouselId"
                    data-bs-slide="next"
                >
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
            <br><br>
            <h4 class="text-center p-4" style="font-size:50px;">Menu</h4>
        <div class="container">
            <div class="table-responsive">
                <table class="table table-primary">
                    <thead>
                        <tr>
                            <th scope="col">Id</th>
                            <th scope="col">Dish name</th>
                            <th scope="col">Category</th>
                            <th scope="col">Food type</th>
                            <th scope="col">Price</th>
                            <th scope="col">Available date</th>
                            <th scope="col">Action</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $result = $conn->query('select*from menu');
                        while ($row = $result->fetch_assoc()) { ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= $row['dish_name'] ?></td>
                                <td><?= $row['category'] ?></td>
                                <td><?= $row['food_type'] ?></td>
                                <td><?= $row['price'] ?></td>
                                <td><?= $row['available_date'] ?></td>
                                <td><a href="update.php?id=<?= $row['id'] ?>">Edit</a></td>
                                <td><a href="delete.php?id=<?= $row['id'] ?>"
                                        onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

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
