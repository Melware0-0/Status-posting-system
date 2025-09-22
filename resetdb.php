<?php
// connection information for database
$sql_host = "";
$sql_user = ""; 
$sql_pass = ""; 
$sql_db = "";   
$sql_tble = "";  

//creates database connection
$conn = @mysqli_connect($sql_host, $sql_user, $sql_pass, $sql_db);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Database - Status Posting System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Status Posting System</h1>
    <div class="content">
        <?php
        //checks if connection successful
        if (!$conn) {
            echo "<h2>Error</h2>";
            echo "<p>Database connection failure</p>";
        } else {
            //drops the status table
            $query = "DROP TABLE IF EXISTS $sql_tble";
            $result = mysqli_query($conn, $query);
            
            if (!$result) {
                echo "<h2>Error</h2>";
                echo "<p>Failed to reset the database. Please try again.</p>";
            } else {
                echo "<h2>Success</h2>";
                echo "<p>The database has been reset successfully.</p>";
            }
            
            //closes database connection
            mysqli_close($conn);
        }
        ?>
        
        <p><a href="index.html">Return to Home Page</a></p>
    </div>
</body>
</html>