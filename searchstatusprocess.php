<?php
//database connection information & login details
$sql_host = "";
$sql_user = ""; 
$sql_pass = ""; 
$sql_db = "";
$sql_tble = "";

//start database connection
$conn = @mysqli_connect($sql_host, $sql_user, $sql_pass, $sql_db);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results | Status Posting System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Status Posting System</h1>
    <div class="content">
        <?php
        //gets search string
        $searchString = isset($_GET['Search']) ? trim($_GET['Search']) : '';
        
        //validates search string
        if (empty($searchString)) {
            echo "<h2>Error</h2>";
            echo "<p>The search string is empty. Please enter a keyword to search.</p>";
            echo "<p><a href='searchstatusform.html'>Return to Search Status Page</a></p>";
            echo "<p><a href='index.html'>Return to Home Page</a></p>";
        } else {
            //checks if connection successful
            if (!$conn) {
                echo "<p>Database connection failure</p>";
            } else {
                //checks if table exists
                $checkTable = "SELECT COUNT(*) AS count FROM information_schema.tables 
                               WHERE table_schema = '$sql_db' AND table_name = '$sql_tble'";
                $result = mysqli_query($conn, $checkTable);
                $row = mysqli_fetch_assoc($result);
                
                if ($row['count'] == 0) {
                    //table doesn't exist
                    echo "<h2>No Data Found</h2>";
                    echo "<p>No status found in the system. Please go to the post status page to post one.</p>";
                    echo "<p><a href='poststatusform.php'>Go to Post Status Page</a></p>";
                    echo "<p><a href='index.html'>Return to Home Page</a></p>";
                } else {
                    //Search for status containing the search string or matching status code
                    $query = "SELECT * FROM $sql_tble WHERE st LIKE '%$searchString%' OR stcode = '$searchString'";
                    $result = mysqli_query($conn, $query);
                    
                    if (!$result) {
                        echo "<h2>Error</h2>";
                        echo "<p>Something went wrong with the database operation.</p>";
                    } else {
                        //checks if any results found
                        if (mysqli_num_rows($result) == 0) {
                            echo "<h2>No Results</h2>";
                            echo "<p>Status not found. Please try a different keyword.</p>";
                        } else {
                            echo "<h2>Status Information</h2>";
                            
                            //shows all matching results
                            while ($row = mysqli_fetch_assoc($result)) {
                                $statusCode = $row['stcode'];
                                $status = $row['st'];
                                $share = $row['share'];
                                
                                //converts date from yyyy-mm-dd to a more readable format
                                $date = new DateTime($row['date']);
                                $formattedDate = $date->format('F d, Y');
                                
                                $permission = $row['permission'];
                                
                                echo "<div class='status-info'>";
                                echo "<p><strong>Status:</strong> $status</p>";
                                echo "<p><strong>Status Code:</strong> $statusCode</p>";
                                echo "<p><strong>Share:</strong> $share</p>";
                                echo "<p><strong>Date Posted:</strong> $formattedDate</p>";
                                
                                if (!empty($permission)) {
                                    echo "<p><strong>Permission:</strong> $permission</p>";
                                } else {
                                    echo "<p><strong>Permission:</strong> None</p>";
                                }
                                
                                echo "<hr>";
                                echo "</div>";
                            }
                        }
                        
                        //free result set
                        mysqli_free_result($result);
                    }
                }
                
                //closes the database connection
                mysqli_close($conn);
            }
            
            echo "<p><a href='searchstatusform.html'>Search for another status</a></p>";
            echo "<p><a href='index.html'>Return to Home Page</a></p>";
        }
        ?>
    </div>
</body>
</html>