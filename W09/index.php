<?php
include 'connect.php';
$result = $conn->query("SELECT * FROM conference_topics");
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Conference Topics</title>

<style>
    body {
        font-family: 'Segoe UI', Tahoma, sans-serif;
        background: #f4f6f8;
        margin: 0;
        padding: 40px;
    }

    h1 {
        text-align: center;
        margin-bottom: 40px;
    }

    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        max-width: 1000px;
        margin: auto;
    }

    .card {
        background: #ffffff;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        transition: transform 0.2s;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    .code {
        width: 55px;
        height: 55px;
        background: #1e4db7;
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-right: 15px;
        font-size: 16px;
    }

    .text .en {
        font-weight: bold;
        font-size: 16px;
    }

    .text .th {
        color: #555;
        margin-top: 4px;
    }
</style>

</head>
<body>

<h1>Conference Topics</h1>

<div class="grid">
<?php while($row = $result->fetch_assoc()) { ?>
    <div class="card">
        <div class="code"><?= $row['code'] ?></div>
        <div class="text">
            <div class="en"><?= $row['name_en'] ?></div>
            <div class="th"><?= $row['name_th'] ?></div>
        </div>
    </div>
<?php } ?>
</div>

</body>
</html>
