<!DOCTYPE html>
<html>

<head>
    <title>CUSTOMER PLUG-INS</title>
</head>

<body>
    <center>
        <?php
        $conn = mysqli_connect("localhost", "root", "", "plug-ins");

        if ($conn === false) {
            die("ERROR: Could not connect. "
                . mysqli_connect_error());
        }

        $customer_name = $_POST['customer_name'];
        $email_address = $_POST['email_address'];
        $contact_number = $_POST['contact_number'];
        $emirate_id = $_POST['emirate_id'];
        $area = $_POST['area'];
        $street = $_POST['street'];

        // Insert data into the customer table
        $c_sql = "INSERT INTO customer (customer_name) VALUES (?)";
        $c_stmt = mysqli_prepare($conn, $c_sql);
        mysqli_stmt_bind_param($c_stmt, "s", $customer_name);
        if (mysqli_stmt_execute($c_stmt)) {
            $customer_id = mysqli_insert_id($conn);

            // Insert data into address, email, contact number
            $a_stmt = mysqli_prepare($conn, "INSERT INTO address (customer_id, emirate_id, area, street) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($a_stmt, "isss", $customer_id, $emirate_id, $area, $street);
            $e_stmt = mysqli_prepare($conn, "INSERT INTO email (customer_id, email_address) VALUES (?, ?)");
            mysqli_stmt_bind_param($e_stmt, "is", $customer_id, $email_address);
            $n_stmt = mysqli_prepare($conn, "INSERT INTO contact_number (customer_id, contact_number) VALUES (?, ?)");
            mysqli_stmt_bind_param($n_stmt, "is", $customer_id, $contact_number);

            mysqli_stmt_execute($a_stmt) && mysqli_stmt_execute($e_stmt) && mysqli_stmt_execute($n_stmt);

            echo "<h3>CUSTOMER ADDED SUCCESSFULLY</h3>";
            echo nl2br(htmlspecialchars("\n Full Name: $customer_name\n Email Address: $email_address\n Contact Number: $contact_number\n Emirate: $emirate_id\n Area: $area\n Street: $street"));
        } else {
            echo "ERROR. "
                . htmlspecialchars(mysqli_error($conn));
        }

        // Close connection
        mysqli_close($conn);
        ?>
    </center>
</body>

</html>
