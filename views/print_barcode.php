<?php
$code = $_GET['code'];
$type = $_GET['type'];
$barcodeUrl = "https://bwipjs-api.metafloor.com/?bcid=code128&text=" . $code . "&scale=2&rotate=N&includetext";
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <style>
        body { text-align: center; font-family: Arial; padding: 20px; }
        .label-box { border: 1px dashed #000; padding: 10px; display: inline-block; width: 250px; }
        img { max-width: 100%; }
        h4 { margin: 5px 0; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print"><button onclick="window.print()">اطبع الآن</button><hr></div>
    <div class="label-box">
        <h4>FRESH FLEET</h4>
        <img src="<?php echo $barcodeUrl; ?>">
        <p>السيارة: <?php echo $type; ?></p>
    </div>
</body>
</html>