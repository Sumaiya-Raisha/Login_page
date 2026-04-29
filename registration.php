<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <?php 
        if(isset($_POST["submit"]))
            {
                $fullname = $_POST["fullname"];
                $email = $_POST["email"];
                $password = $_POST["password"];
                $repassword = $_POST["repassword"] ?? "";
                
                $error = array();

                if (empty($fullname) || empty($email) || empty($password) || empty($repassword))
                    {
                        array_push($error,"All fields are required");
                    }
                if (!filter_var($email, FILTER_VALIDATE_EMAIL))
                    {
                        // array_push($error, "Email is not valid"); 
                        // CLEANER AND MORE COMMON
                        $error[] = "Email is not valid";
                    }
                if (strlen($password)<8)
                    {
                        array_push($error, "Password must be atleast 8 characters");
                    }
                if ($password!==$repassword)
                    {
                        array_push($error,"Password does not match");
                    }
                    // $errors = [];
                if (!empty($error))
                    {
                        foreach($error as $err)
                            {
                                echo "<div class='alert alert-danger'>$err</div>";
                            }
                    }
                else{}

            }
         ?>
        <form action="registration.php" method="post">
        <div class="form-group">
            <input type="text" class="form-control" name="fullname" placeholder="Full Name:">
        </div>
        <div class="form-group">
            <input type="email" class="form-control" name="email" placeholder="Enter email:">
        </div>
        <div class="form-group">
            <input type="password" class="form-control" name="password" placeholder="Password:">
        </div>
        <div class="form-group">
            <input type="password" class="form-control" name="repassword" placeholder="Repassword:">
        </div>
        <div class="form-btn">
            <input type="submit" class="btn btn-primary" value="Register" name="submit">
        </div>
        </form>
</div>
</body>
</html>