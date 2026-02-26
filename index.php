<?php
    session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>حساب مرتبك بعد التزامات</title>
</head>
<body>
    <h2>حساب مرتبك بعد الالتزامات</h2>
    <?php
    if(isset($_SESSION["errorCount"])){
        echo '<div class = "alert" >'.$_SESSION["errorCount"].' </div>';
        unset($_SESSION["errorCount"]);
    }
     if(isset($_SESSION["errorPrecent"])){
        echo '<div class = "alert" >'.$_SESSION["errorPrecent"].' </div>';
        unset($_SESSION["errorPrecent"]);
    }
    
    ?>
    <form class="fristForm"  action="back_end/dashboard.php" method="post">
        <label for="salary">ادخل المرتب</label><br>
        <input type="number"  min="5" name = "salary" placeholder="مثال: 10000" id = "salary" required><br>
        <label for="names"> ادخل الاسماء مفصولة بفاصلة (,)</label> <br>
        <input id ="names" type="text" name="names[]" placeholder=" الذكاء , استثمار , ترفيه" required> <br>
        <label for="percents"> ادخل النسب مفصولة بفاصلة (,)</label><br>
        <input id = "percents" type="text" placeholder="مثال: 30 , 20 , 50" name="percents[]" required> <br>
        <input type="submit" value="حفظ" name="save"> <br>
    </form>
</body>
</html>