<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nic = $_POST["nic"];
    $name = $_POST["name"];
    $address = $_POST["address"];
    $contact = $_POST["contact"];
    $age = $_POST["age"];
    $olresult = $_POST["olresult"];

    $sql = "INSERT INTO applicant
            (NICno, name, address, contact_no, olresult, age)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssssi",
        $nic,
        $name,
        $address,
        $contact,
        $olresult,
        $age
    );

    if ($stmt->execute()) {

        echo "<script>
                alert('Application submitted successfully!');
                window.location.href='index.php';
              </script>";

    } else {

        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}

?>