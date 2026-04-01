<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cropify</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        .welcome-message {
            animation: fadeIn 2s ease-in-out;
        }
    </style>
</head>
<body>
    <header>
        <h1>Cropify
            <img src="icons.jpg" alt="icon" class="header-icon">
        </h1>
    </header>

    <?php include 'navbar.php'; ?>

    <main>
        <div class="search">
            <form method="get" action="">
                <input type="text" name="search" id="search-input" placeholder="Search...">
                <button type="submit"><i class="fas fa-search"></i> </button>
            </form>
        </div>

        <?php
        include "dbconffig.php";

        // Handle search input
        $search = '';
        if (isset($_GET['search'])) {
            $search = $_GET['search'];
            $search = mysqli_real_escape_string($conn, $search);
        }

        if (empty($search)) {
            // Display welcome message if no search query
            echo "<h1 class='welcome-message'>Welcome to Cropify</h1>";
            echo "<h6><p class='welcome-message'>Use the search bar above to find crop details.</p></h6>";
        } else {
            // Display crop details if search query is provided
            $sql = "SELECT id, name, soiltype, season, water, diseases, fertilizer, medicines FROM details WHERE 
                        id LIKE '%$search%' OR 
                        name LIKE '%$search%' OR 
                        soiltype LIKE '%$search%' OR 
                        season LIKE '%$search%' OR 
                        water LIKE '%$search%' OR 
                        diseases LIKE '%$search%' OR 
                        fertilizer LIKE '%$search%' OR 
                        medicines LIKE '%$search%'";

            $result = $conn->query($sql);
            echo "<h1>CROP DETAILS</h1>";

            if ($result->num_rows > 0) {
                echo "<table>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Soil Type</th>
                            <th>Season</th>
                            <th>Water</th>
                            <th>Diseases</th>
                            <th>Fertilizer</th>
                            <th>Medicines</th>
                        </tr>";

                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . htmlspecialchars($row["id"]) . "</td>
                            <td>" . htmlspecialchars($row["name"]) . "</td>
                            <td>" . htmlspecialchars($row["soiltype"]) . "</td>
                            <td>" . htmlspecialchars($row["season"]) . "</td>
                            <td>" . htmlspecialchars($row["water"]) . "</td>
                            <td>" . htmlspecialchars($row["diseases"]) . "</td>
                            <td>" . htmlspecialchars($row["fertilizer"]) . "</td>
                            <td>" . htmlspecialchars($row["medicines"]) . "</td>
                          </tr>";
                }
                echo "</table>";
            } else {
                echo "No records found.";
            }

            $conn->close();
        }
        ?>
    </main>

    <footer>
        <p>&copy;2024 Crop Management System</p>
    </footer>
</body>
</html>