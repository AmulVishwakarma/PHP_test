<?php
include 'db.php';
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'],PASSWORD_BCRYPT);
    $mob = $_POST['mobile'];
    $dob = $_POST['dob'];
    $food_pref = $_POST['food_pref'];
    $city = $_POST['city'];
    $address = $_POST['address'];

    $sql=$conn->prepare("insert into users(name,email,password,mobile,dob,food_pref,city,address) values (?,?,?,?,?,?,?,?)");
    $sql->bind_param('ssssssss',$name,$email,$pass,$mob,$dob,$food_pref,$city,$address);
    if($sql->execute()){
        header("Location:login.php");
    }
}

?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Register with us</title>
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
            background: linear-gradient(to right, lightpink, powderblue,lightpink, powderblue);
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

        <main>
            <div
                class="container border rounded shadow my-3 py-3 col-5"
            >
                <form action="" method="POST">
                   <center> <h3>Register with us</h3></center>
                    <div class="mb-3">
                        <label for="" class="form-label">Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="name"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Email</label>
                        <input
                            type="email"
                            class="form-control"
                            name="email"
                            id=""
                            aria-describedby="emailHelpId"
                            placeholder="abc@mail.com"
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Password</label>
                        <input
                            type="password"
                            class="form-control"
                            name="password"
                            id=""
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Mobile</label>
                        <input
                            type="text"
                            class="form-control"
                            name="mobile"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Date of Birth</label>
                        <input
                            type="date"
                            class="form-control"
                            name="dob"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Food Preferences</label>
                        <select
                            class="form-select form-select-lg"
                            name="food_pref"
                            id=""
                        >
                            <option selected>Select one</option>
                            <option value="Vegetarian">Vegetarian</option>
                            <option value="Non-Vegetarian">Non-Vegetarian</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">City</label>
                        <select
                            class="form-select form-select-lg"
                            name="city"
                            id=""
                        >
                            <option selected>Select one</option>
                            <option value="Mumbai">Mumbai</option>
                            <option value="Pune">Pune</option>
                            <option value="Nashik">Nashik</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Address</label>
                        <textarea class="form-control" name="address" id="" rows="3"></textarea>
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

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
