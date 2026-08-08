<?php

session_start();

if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit();
}

include "db.php";

$username = $_SESSION["username"];


if ($username === "admin") {

    $sql = "SELECT NICno, name, address, contact_no, age, olresult
            FROM applicant
            WHERE LOWER(olresult) = 'pass'
            AND age < 25
            ORDER BY name ASC";

    $result = $conn->query($sql);

    $pageTitle = "Qualified Student List";

}


else {

    $sql = "SELECT NICno, name, address, contact_no, age, olresult
            FROM applicant
            ORDER BY name ASC";

    $result = $conn->query($sql);

    $pageTitle = "All Applicant List";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $pageTitle; ?></title>


    <style>

        * {
            box-sizing: border-box;
        }


        body {
            margin: 0;

            padding: 30px;

            font-family: Arial, sans-serif;

            background-color: white;
        }


        .container {
            width: 90%;

            max-width: 1000px;

            margin: auto;
        }


        .logo-box {
            width: 100%;

            text-align: center;

            background-color: #eeeeee;

            padding: 15px;

            margin-bottom: 25px;
        }


        .logo-box img {
            width: 180px;

            height: auto;
        }


        .top-row {
            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 15px;
        }


        .title {
            font-size: 18px;

            font-weight: bold;
        }


        .active-user {
            background-color: #eeeeee;

            padding: 8px 12px;

            font-size: 13px;
        }


        table {
            width: 100%;

            border-collapse: collapse;

            margin-top: 10px;
        }


        th {
            background-color: #333333;

            color: white;

            padding: 10px;

            text-align: left;

            font-size: 13px;
        }


        td {
            padding: 10px;

            border-bottom: 1px solid #dddddd;

            font-size: 13px;
        }


        .logout {
            margin-top: 20px;

            padding: 10px 25px;

            background-color: #333333;

            color: white;

            border: none;

            cursor: pointer;

            font-weight: bold;
        }


        .logout:hover {
            opacity: 0.8;
        }


        @media (max-width: 700px) {

            body {
                padding: 15px;
            }

            .container {
                width: 100%;
            }

            table {
                font-size: 11px;
            }

            th,
            td {
                padding: 6px;
            }

            .top-row {
                flex-direction: column;

                align-items: flex-start;

                gap: 10px;
            }
        }

    </style>

</head>


<body>


<div class="container">


    <!-- Institute Logo -->

    <div class="logo-box">

        <img src="logo.jpg" alt="COT Galle Logo">

    </div>



    <!-- Title + Active User -->

    <div class="top-row">

        <div class="title">

            <?php echo $pageTitle; ?>

        </div>


        <div class="active-user">

            Active User:
            <?php echo htmlspecialchars($username); ?>

        </div>

    </div>



    <!-- Student Table -->

    <table>

        <thead>

            <tr>

                <th>NIC No</th>

                <th>Name</th>

                <th>Address</th>

                <th>Contact No</th>

                <th>Age</th>

                <th>O/L Status</th>

            </tr>

        </thead>


        <tbody>


        <?php

        if ($result->num_rows > 0) {

            while ($row = $result->fetch_assoc()) {

        ?>

            <tr>

                <td>
                    <?php echo htmlspecialchars($row["NICno"]); ?>
                </td>


                <td>
                    <?php echo htmlspecialchars($row["name"]); ?>
                </td>


                <td>
                    <?php echo htmlspecialchars($row["address"]); ?>
                </td>


                <td>
                    <?php echo htmlspecialchars($row["contact_no"]); ?>
                </td>


                <td>
                    <?php echo htmlspecialchars($row["age"]); ?>
                </td>


                <td>
                    <?php echo strtoupper(htmlspecialchars($row["olresult"])); ?>
                </td>

            </tr>


        <?php

            }

        } else {

        ?>

            <tr>

                <td colspan="6">

                    No applicants found.

                </td>

            </tr>

        <?php

        }

        ?>


        </tbody>

    </table>



    <!-- Logout -->

    <form action="logout.php" method="POST">

        <button type="submit" class="logout">
            Logout
        </button>

    </form>


</div>


</body>

</html>


<?php

$conn->close();

?>