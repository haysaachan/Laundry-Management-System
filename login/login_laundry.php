<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="../img/laundry_icon.png">
    <title>Login Laundry</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Gulzar&family=Merriweather:wght@300&family=PT+Serif&display=swap'); 
        body {
            font-family: 'Gulzar', serif;
            font-family: 'Merriweather', serif;
            font-family: 'PT Serif', serif;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .container {
            max-width: 1200px; /* Increased max-width */
            width: 100%;
            margin: 0 15px;
            box-sizing: border-box;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }

        .loginpage {
            flex: 1;
            padding: 40px;
            background-color: #ffffff;
            border-radius: 8px;
            box-sizing: border-box;
        }

        .title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 20px;
            text-align: center; 
            color: #393B42; 
        }

        .mb-3 {
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: bold;
            color: #393B42;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ced4da;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 16px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-control:hover {
            border-color: #3EA2FF; 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Add a subtle box shadow on hover */
        }

        .btn-primary {
            background-color: #39A7FF;
            color: #fff;
            border: none;
            padding: 15px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 18px;
            width: 100%; /* Make the button full-width */
            transition: background-color 0.3s ease; /* Efek transisi pada background-color */
        }

        .btn-primary:hover {
            background-color: #176B87; 
        }

        .img {
            flex: 1; 
            margin-left: 20px; 
        }

        .img img {
            width: 100%;
            max-width: 100%; /* Adjust the max-width */
            height: auto; /* Maintain aspect ratio */
            border-radius: 8px;
        }

        a {
            display: block;
            margin-top: 20px;
            text-align: center;
            color: #007bff;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="container">
        <form action="proses_login_laundry.php" method="POST" class="row">
            <div class="loginpage">
                <div class="title">Login Laundry</div>
                <div class="mb-3">
                    <label for="formGroupExampleInput" class="form-l
                    abel">Username</label>
                    <input type="text" name="username" class="form-control" id="formGroupExampleInput">
                </div>
                <div class="mb-3">
                    <label for="formGroupExampleInput2" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" id="formGroupExampleInput2">
                </div>
                <button type="submit" class="btn btn-primary mb-5">Login</button>
            </div>
            <div class="img">
                <img src="../img/login_laundry.png" alt="">
            </div>
        </form>
    </div>
</body>
</html>
