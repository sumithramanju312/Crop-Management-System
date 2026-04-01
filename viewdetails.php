<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Details</title>
    <link rel="stylesheet" href="style.css">
    
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
         
        .delete-btn {
            background-color: red;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            
           
        }
    </style>
    
    <script>
        function confirmDelete(form) {
            if (confirm("Are you sure you want to delete this record?")) {
                form.submit();
            }
        }
    </script>
</head>
<body>
    <header>
        <h1> Cropify
            <img src="icons.jpg" alt="icon" class="header-icon">
        </h1>
    </header>

    <?php
        include 'navcrop.php'; 
        include 'dbconffig.php';

        $sql = "SELECT * FROM details";
        $result = $conn->query($sql);

        echo "<h1>CROP DETAILS</h1>";

        if ($result->num_rows > 0) {
            echo "<table>
                    <tr>
                        <th>Sl no</th>
                         <th>Images</th>
                         <th>Name</th>
                         <th>Soil Type</th>
                        <th>Season</th>
                        <th>Water</th>
                        <th>Diseases</th>
                        <th>Fertilizer</th>
                        <th>Medicines</th>
                        <th>Action</th>
                    </tr>";
$slno=0;
            while ($row = $result->fetch_assoc()) {
                $slno++;
                echo "<tr>
                        <td>" .$slno. "</td>
                         <td><img src='" .$row["images"]. "' width='150px'/></td>

                        <td>" . htmlspecialchars($row["name"]) . "</td>
                        <td>" . htmlspecialchars($row["soiltype"]) . "</td>
                        <td>" . htmlspecialchars($row["season"]) . "</td>
                        <td>" . htmlspecialchars($row["water"]) . "</td>
                        <td>" . htmlspecialchars($row["diseases"]) . "</td>
                        <td>" . htmlspecialchars($row["fertilizer"]) . "</td>
                        <td>" . htmlspecialchars($row["medicines"]) . "</td>
                        <td>
                            <form method='POST' action='delete.php' onsubmit='return false;'>
                                <input type='hidden' name='id' value='" . htmlspecialchars($row["id"]) . "'>
                                <button type='submit' class='delete-btn' onclick='confirmDelete(this.form)'>Delete</button>
                            </form>
                        </td>
                      </tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No records found.</p>";
        }

        $conn->close();
    ?>
   <footer>
        <p>&copy;2024 Crop Management System</p>
    </footer>   
</body>
</html>