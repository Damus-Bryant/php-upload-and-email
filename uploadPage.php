<?php
$uploaded = $_GET['uploaded'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload + Email Tutorial</title>
    <link rel="stylesheet" href="style.css"/>
</head>
<body>
    <h1>PHP File Upload + Email</h1>
    <?php
        if($uploaded){
            echo "<p class='ok'>✅ Upload Success: " . $uploaded . "</p>";
        }
    ?>
    
<div class="card">
    <h2>1) Upload a file</h2>
    <form action="upload.php" method="post" enctype="multipart/form-data">
        <label>Choose file (jpg, png, gif, pdf only; < 5MB)
            <input type="file" name="upload" required>
        </label>
            <button type="submit">Upload</button>
            <small>We will rename the file to a safe unique name.</small>
    </form>
</div>

<div class="card">
    <h2>2) Send a simple email</h2>
    <form action="send_email.php" method="post">
        <label>Your Email (to)
            <input type="email" name="to" placeholder="johndoe@example.com.au" require>
        </label>

        <label>Subject
            <input type="text" name="subject" value="Upload confirmation">
        </label>

        <label>Message
            <textarea name="message" rows="5"> Your upload was received successfully.</textarea>
        </label>

        <button type="submit">Send Email</button>
        <small>If mail() isn't configure, we'll send a .eml file in the email folder</small>
    </form>
</div>

    <p>
        <small>
            Tip: Open <code> upload.php</code> and 
            <code>send_email.php</code> to seevalidation and fallback logic.
        </small>
</p> 

</body>
</html>