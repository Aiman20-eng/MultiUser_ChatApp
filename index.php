<?php 
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> chat app[aiman]</title>
    <link rel="stylesheet" href="style.css">
 
</head>
<body>
<div id="container">
    <div id="chatbox">
        <?php 
        $query = "SELECT * FROM chat ORDER BY id DESC";
        $run=mysqli_query($con,$query);
        while($row=mysqli_fetch_array($run)){
            $name = $row['name'];
            $msg = $row['msg'];
            $date = $row['date'];
            echo "<div class='chat-msg'>
            <span class='user-name'>$name</span>
            <span class='message'>$msg</span>
            <span class='date'>$date</span>
            </div>";
        
        ?>
        <div id="chatdata">
            <span class="user-name"><?php echo $name; ?></span>
            <span class="message"><?php echo $msg; ?></span>
            <span class="date"><?php echo $date; ?></span>

        </div>
        <?php 
        }
        ?>
    </div>
    <form action="index.php"  method="post" >
        <input type="text" name="name" placeholder="أدخل اسمك..." required>
        <textarea name="msg" placeholder="اكتب رسالتك هنا..."></textarea>
        <input type="submit" value="إرسال" name="submit" id="send-btn">
    </form>
    <?php
    if(isset($_post['submit'])){
        $n= $_POST['name'];
        $m= $_POST['msg'];
        $insert = "INSERT INTO chat (name,msg) VALUES ('$n','$m')";
        $run_insert = mysqli_query($con,$insert);

    }
    ?>
</div>
</body>
</html>
 