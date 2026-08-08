<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Application Form</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="main-container">

        <div class="logo-box">
            <img src="logo.jpg" alt="COT Galle Logo">
        </div>


        <section class="application-section">

            <h2>Application Form</h2>

            <form id="applicationForm" action="save_applicant.php" method="POST">

                <label for="nic">NIC No</label>
                <input type="text" id="nic" name="nic">


                <label for="name">Name</label>
                <input type="text" id="name" name="name">


                <label for="address">Address</label>
                <input type="text" id="address" name="address">


                <label for="contact">Contact No</label>
                <input type="text" id="contact" name="contact">


                <label for="age">Age</label>
                <input type="number" id="age" name="age">


                <label>O/L Result</label>

                <div class="radio-group">

                    <label>
                        <input type="radio" name="olresult" value="pass">
                        Pass
                    </label>

                    <label>
                        <input type="radio" name="olresult" value="fail">
                        Fail
                    </label>

                </div>


                <button type="submit" class="apply-button">
                    Apply Online
                </button>

            </form>

        </section>


        <section class="login-section">

            <h2>System Staff Login</h2>

            <form id="loginForm" action="login.php" method="POST">

                <label for="username">Username</label>
                <input type="text" id="username" name="username">


                <label for="password">Password</label>
                <input type="password" id="password" name="password">


                <button type="submit" class="login-button">
                    Submit
                </button>

            </form>

        </section>

    </div>


    <script src="script.js"></script>

</body>

</html>