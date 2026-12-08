<!DOCTYPE html>
<html>
    <head>
    <title>Contact Info</title>
    <link rel="stylesheet" href="contactinfo.css">
</head>
<body>

    <header>
        <section id="confo">
            CONTACT INFO
        </section>
    </header>

    <main>
    <div id=button>
         <a href="webform.html"><input type="button" value="Back" id="back"> </a>
</div>
<!-- <div id=button2>
    <form method="POST">
    <button type="submit" name="delete" id="delete"
    onclick="return confirm('Are you sure you want to delete all data?')">
        Delete All Data
    </button>
    </form>
    </div>  -->
    

    <?php

    $servername = 'localhost';
    $username = 'root';
    $password = '';
    $dbname = 'webform';

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if (isset($_POST['delete'])) {

    $sql = "TRUNCATE TABLE webform";

    if ($conn->query($sql)) {
        echo "All data deleted successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

    // SQL query
    $sql = "SELECT name, gender, gmail, number, country, photo, reason
            FROM webform";

    // Execute query
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        echo "<table>";

        echo "<tr>
                <th>Name</th>
                <th>Gender</th>
                <th>Gmail</th>
                <th>Number</th>
                <th>Country</th>
                <th>Photo</th>
                <th>Reason</th>
              </tr>";

        // Output data of each row
        while ($row = $result->fetch_assoc()) {

            echo "<tr>
                    <td>" . htmlspecialchars($row["name"]) . "</td>
                    <td>" . htmlspecialchars($row["gender"]) . "</td>
                    <td>" . htmlspecialchars($row["gmail"]) . "</td>
                    <td>" . htmlspecialchars($row["number"]) . "</td>
                    <td>" . htmlspecialchars($row["country"]) . "</td>
                    <td>
                             <img src='" . htmlspecialchars($row["photo"]) . "'
                             width='100'
                             height='100'
                             style='object-fit:cover;'>
                    </td>
                    <td>" . htmlspecialchars($row["reason"]) . "</td>
                  </tr>";
        }

        echo "</table>";

    } else {

        echo "0-results";

    }

    // Close connection
    $conn->close();

    ?>
    </main>
    </body>
</html>