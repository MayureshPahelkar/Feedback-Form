<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $feedback = trim($_POST['feedback']);

    // create text to store
    $data = "Name: $name\nEmail: $email\nFeedback: $feedback\n------------------------
    ------------------------------------------\n";

    // store in file
    file_put_contents("feedbacks.txt", $data, FILE_APPEND);

    $message = "Thank you $name! Your feedback has been submitted successfully.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Feedback Form</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}
body{
    background:#f1f2f6;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
.container{
    width:400px;
    background:#fff;
    padding:25px;
    border-radius:8px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}
h2{
    text-align:center;
    margin-bottom:15px;
}
label{
    display:block;
    font-weight:bold;
    margin:10px 0 5px;
}
input, textarea{
    width:100%;
    padding:10px;
    border:1px solid #dcdde1;
    border-radius:5px;
}
textarea{
    height:80px;
    resize:none;
}
button{
    width:100%;
    padding:10px;
    margin-top:15px;
    background:#0984e3;
    border:none;
    color:white;
    border-radius:5px;
    cursor:pointer;
}
button:hover{
    background:#74b9ff;
}
.success{
    background:#dff9fb;
    border:1px solid #22a6b3;
    color:#2d3436;
    padding:10px;
    border-radius:5px;
    margin-bottom:15px;
    text-align:center;
}
</style>

</head>
<body>

<div class="container">
    <h2>Feedback Form</h2>

    <?php if(!empty($message)){ ?>
        <div class="success"><?php echo $message; ?></div>
    <?php } ?>

    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" placeholder="Enter your name" required>

        <label>Email:</label>
        <input type="email" name="email" placeholder="Enter your email" required>

        <label>Your Feedback:</label>
        <textarea name="feedback" placeholder="Write your feedback..." required></textarea>

        <button type="submit">Submit Feedback</button>
    </form>
</div>

</body>
</html>
