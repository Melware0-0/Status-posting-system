<?php
//database connection information & login details
$sql_host = "";
$sql_user = ""; 
$sql_pass = ""; 
$sql_db = "";
$sql_tble = "";

//function to validate date format dd/mm/yyyy
function validateDate($date) {
    $dateArray = explode('/', $date);
    if (count($dateArray) != 3) {
        return false;
    }
    
    $day = intval($dateArray[0]);
    $month = intval($dateArray[1]);
    $year = intval($dateArray[2]);
    
    return checkdate($month, $day, $year);
}

//function to validate status format
function validateStatus($status) {
    //checks if status is empty
    if (empty(trim($status))) {
        return false;
    }
    
    //checks if status contains only allowed characters
    return preg_match('/^[a-zA-Z0-9 ,.!?]+$/', $status);
}

//function to validate status code format
function validateStatusCode($code) {
    //checks if status code matches the format of any uppercase letter followed by 4 digits
    return preg_match('/^[A-Z]\d{4}$/', $code);
}

// starts database connection
$conn = @mysqli_connect($sql_host, $sql_user, $sql_pass, $sql_db);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Process Status | Status Posting System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Status Posting System</h1>
    <div class="content">
        <?php
        //checks if connection successful
        if (!$conn) {
            echo "<p>Database connection failure</p>";
        } else {
            // checks if table exists, create if it doesn't
            $checkTable = "SELECT COUNT(*) AS count FROM information_schema.tables 
                           WHERE table_schema = '$sql_db' AND table_name = '$sql_tble'";
            $result = mysqli_query($conn, $checkTable);
            $row = mysqli_fetch_assoc($result);
            
            if ($row['count'] == 0) {
                // table doesn't exist then create it
                $createTable = "CREATE TABLE $sql_tble (
                                stcode VARCHAR(5) NOT NULL UNIQUE,
                                st VARCHAR(255) NOT NULL,
                                share VARCHAR(10) NOT NULL,
                                date DATE NOT NULL,
                                permission VARCHAR(255)
                               )";
                mysqli_query($conn, $createTable);
            }
            
            //gets data from form
            $statusCode = isset($_POST['stcode']) ? $_POST['stcode'] : '';
            $status = isset($_POST['st']) ? $_POST['st'] : '';
            $share = isset($_POST['share']) ? $_POST['share'] : 'Private';
            $date = isset($_POST['date']) ? $_POST['date'] : '';
            $permissions = isset($_POST['permission']) ? implode(', ', $_POST['permission']) : '';
            
            //validates input data
            $errors = [];
            
            //validates status code
            if (empty($statusCode)) {
                $errors[] = "Status code is required.";
            } elseif (!validateStatusCode($statusCode)) {
                $errors[] = "Wrong format! The status code must start with an uppercase letter followed by four digits, like 'S0001'.";
            } else {
                //checks if the status code is unique
                $checkCode = "SELECT COUNT(*) AS count FROM $sql_tble WHERE stcode = '$statusCode'";
                $result = mysqli_query($conn, $checkCode);
                $row = mysqli_fetch_assoc($result);
                
                if ($row['count'] > 0) {
                    $errors[] = "The status code already exists. try again.";
                }
            }
            
            //status checking
            if (empty($status)) {
                $errors[] = "Status is required.";
            } elseif (!validateStatus($status)) {
                $errors[] = "Your status is in a wrong format! The status can only contain alphanumericals and spaces, comma, period, exclamation point and question mark and cannot be blank!";
            }
            
            //date checking
            if (empty($date)) {
                $errors[] = "Date is required.";
            } elseif (!validateDate($date)) {
                $errors[] = "Date must be in the format dd/mm/yyyy.";
            }
            
            //displays errors when encountered
            if (!empty($errors)) {
                echo "<h2>Error</h2>";
                foreach ($errors as $error) {
                    echo "<p>$error</p>";
                }
                echo "<p><a href='poststatusform.php'>Return to Post Status Page</a></p>";
                echo "<p><a href='index.html'>Return to Home Page</a></p>";
            } else {
                // insert data into database when there aren't any errors
                //converts date format from dd/mm/yyyy to yyyy-mm-dd for MySQL
                $dateArray = explode('/', $date);
                $mysqlDate = $dateArray[2] . '-' . $dateArray[1] . '-' . $dateArray[0];
                
                $query = "INSERT INTO $sql_tble (stcode, st, share, date, permission) 
                          VALUES ('$statusCode', '$status', '$share', '$mysqlDate', '$permissions')";
                
                $result = mysqli_query($conn, $query);
                
                if (!$result) {
                    echo "<h2>Error</h2>";
                    echo "<p>Something went wrong with the database operation.</p>";
                    echo "<p><a href='poststatusform.php'>Return to Post Status Page</a></p>";
                    echo "<p><a href='index.html'>Return to Home Page</a></p>";
                } else {
                    echo "<h2>Success</h2>";
                    echo "<p>Congratulations! The status has been posted successfully!</p>";
                    echo "<p><a href='index.html'>Return to Home Page</a></p>";
                }
            }
            
            //closes the database connection
            mysqli_close($conn);
        }
        ?>
    </div>
</body>