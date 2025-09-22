<?php
// Get current date in dd/mm/yyyy format from the server
$currentDate = date("d/m/Y");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Status | Status Posting System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Status Posting System</h1>
    <div class="content">
        <h2>Post a New Status</h2>
        <form method="post" action="poststatusprocess.php">
            <div>
                <label for="stcode">Status Code:</label>
                <input type="text" id="stcode" name="stcode" required>
            </div>
            
            <div>
                <label for="st">Status:</label>
                <input type="text" id="st" name="st" required>
            </div>
            
            <div>
                <p>Share:</p>
                <input type="radio" id="university" name="share" value="University">
                <label for="university">University</label>
                
                <input type="radio" id="class" name="share" value="Class">
                <label for="class">Class</label>
                
                <input type="radio" id="private" name="share" value="Private" checked>
                <label for="private">Private</label>
            </div>
            
            <div>
                <label for="date">Date:</label>
                <input type="text" id="date" name="date" value="<?php echo $currentDate; ?>" required>
            </div>
            
            <div>
                <p>Permission:</p>
                <input type="checkbox" id="allowLike" name="permission[]" value="Allow Like">
                <label for="allowLike">Allow Like</label>
                
                <input type="checkbox" id="allowComments" name="permission[]" value="Allow Comments">
                <label for="allowComments">Allow Comments</label>
                
                <input type="checkbox" id="allowShare" name="permission[]" value="Allow Share">
                <label for="allowShare">Allow Share</label>
            </div>
            
            <div>
                <input type="submit" value="Submit">
            </div>
        </form>
        
        <p><a href="index.html">Return to Home Page</a></p>
    </div>
</body>
</html>