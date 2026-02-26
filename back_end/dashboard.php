<?php
session_start();
$total_precent = 0;
$total_price =  $_POST["salary"] ;
$names = array_map('trim', explode("," , $_POST['names'][0]));
$percents = array_map('trim', explode("," , $_POST['percents'][0]) );
function cleanString($text) {
    $text = trim($text); // إزالة الفراغات الزائدة من البداية والنهاية
    $text = strip_tags($text); // إزالة أي وسوم HTML
    $text = htmlspecialchars($text, ENT_QUOTES, 'UTF-8'); // تحويل الأحرف الخاصة إلى كيانات HTML
    return preg_replace('/[^a-zA-Zأ-ي\s]/u', '', $text);
}
function residualprice($total_price , $total_precent){
    return $total_price - ($total_price * $total_precent / 100);
}
if($_SERVER["REQUEST_METHOD"] !== "POST"){
        header("location:index.php");
        exit();
}
if(count($names) !== count($percents)){
    $_SESSION["errorCount"] = "عدد الاسماء غير متطابق مع النسب";
    header("location:index.php");
    exit();
};
foreach($percents as $percent){
    $percent = filter_var($percent , FILTER_VALIDATE_FLOAT);
    if($percent === false || $percent < 0 || $percent > 100 ){
         $_SESSION["errorPrecent"] = "في نسبة غير صحيحة";
         header("location:index.php");
         exit();
    }else{
        $total_precent += $percent;
        if( $total_precent > 100 ){
            $_SESSION["errorPrecent"] = "مجموع النسب أكبر من 100%";
            header("location:index.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Dashboard </title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div id ="report">
            <h3>تفاصيل التوزيع</h3>
            <table>
                <thead>
                    <tr>     
                        <td>الاسم</td>
                        <td>النسبه %</td>
                        <td> المبلغ </td>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($i=0; $i < count($names); $i++) { 
                        echo"
                        <tr>
                            <td>".cleanString($names[$i])." </td>
                            <td> ".$percents[$i]." %</td>
                            <td> ".number_format($percents[$i] * $total_price / 100, 2)." ج </td>
                        </tr>
                        ";
                    }?>
                </tbody>
            </table>
            <div class="total">
                <h3>المتبقي من المرتب بعد التزامات : <?php echo residualprice($total_price , $total_precent) ?> ج</h3>
            </div>
            <?php if (!empty($names)) { ?>

                <div style="width:400px; height:400px; margin: 20px auto;">
                    <canvas id="myChart"></canvas>
                </div>

                <script>
                const ctx = document.getElementById('myChart');

                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: <?php echo json_encode($names); ?>,
                        datasets: [{
                            label: 'النسب المئوية',
                            data: <?php echo json_encode($percents); ?>,
                        }]
                    }
                });
                </script>

            <?php } ?>

    </div>
    <a class="link" href="destroy.php"> لانتهاء من  تلك العمليه</a>
</body>
</html>