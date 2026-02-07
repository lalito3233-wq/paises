<?php
$pais = isset($_GET['pais']) ? $_GET['pais'] : 'united';

$url = "https://restcountries.com/v3.1/name/" . urlencode($pais);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);

if (!is_array($data)) {
    die("No se encontraron países.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Países</title>
<style>
body {
    font-family: Arial;
    background: #f0f2f5;
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
}
.card {
    width: 320px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,.2);
    overflow: hidden;
}
.flag {
    width: 100%;
}
.card-header {
    background: #007bff;
    color: white;
    text-align: center;
    padding: 10px;
}
.card-body {
    padding: 15px;
}
</style>
</head>
<body>

<?php foreach ($data as $info): ?>
<div class="card">
    <img src="<?= $info['flags']['png']; ?>" class="flag">
    <div class="card-header">
        <?= $info['name']['common']; ?>
    </div>
    <div class="card-body">
        <p><strong>Capital:</strong> <?= $info['capital'][0] ?? 'N/A'; ?></p>
        <p><strong>Población:</strong> <?= number_format($info['population']); ?></p>
        <p><strong>Región:</strong> <?= $info['region']; ?></p>
    </div>
</div>
<?php endforeach; ?>

</body>
</html>
