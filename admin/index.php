<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-4">
               <?php
                    if(isset($_GET['auth']) && $_GET['auth'] == 'false') {
                        ?>
                        <div class="alert alert-danger mb-3" role="alert">
                            Username dan/atau password salah! 
                        </div>
                        <?php
                    }  
                     if(isset($_GET['auth']) && $_GET['auth'] == 'forbidden') {
                        ?>
                        <div class="alert alert-danger mb-3" role="alert">
                            Anda tidak dapat masuk!
                        </div>
                        <?php
                    }       
                     if(isset($_GET['auth']) && $_GET['auth'] == 'logout') {
                        ?>
                        <div class="alert alert-success mb-3" role="alert">
                            Anda berhasil logout!
                        </div>
                        <?php
                    }            
               ?>
                <div class="card">
                    <div class="card-header text-center">
                        login
                    </div>
                    <div class="card-body">
                        <form action="proses-login.php" method="post">
                            <div class="mb-3">
                                <input type="text" name="username" placeholder="Username" class="form-control">
                            </div>
                            <div class="mb-3">
                                <input type="password" name="password" placeholder="Password" class="form-control">
                            </div>
                            <div class="d-grid gap-2">
                                <button class="btn btn-primary" type="submit">Login</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>