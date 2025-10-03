<?php
// index.php
require __DIR__ . '/../core/conect.php'; // conexão PDO
$results = [];

// Função Haversine para calcular distância em km
function haversine($lat1, $lon1, $lat2, $lon2) {
    $R = 6371; // raio da Terra em km
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat/2) * sin($dLat/2) +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($dLon/2) * sin($dLon/2);
    $c = 2 * atan2(sqrt($a), sqrt(1-$a));
    return $R * $c;
}

// Processa formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bairro = $_POST['bairro'] ?? '';
    $categoria = $_POST['categoria'] ?? '';
    $latUser = floatval($_POST['lat'] ?? 0);
    $lngUser = floatval($_POST['lng'] ?? 0);

    // Ajustado: busca em 'address' e 'category'
    $stmt = $pdo->prepare("SELECT * FROM services WHERE address LIKE :bairro AND category LIKE :categoria");
    $stmt->execute([
        ':bairro' => "%$bairro%",
        ':categoria' => "%$categoria%"
    ]);
    $allServices = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($allServices as $s) {
        $s['distance'] = haversine($latUser, $lngUser, $s['lat'], $s['lng']);
        $results[] = $s;
    }

    // Ordena por distância
    usort($results, function($a, $b){
        return $a['distance'] <=> $b['distance'];
    });
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Buscar Serviços Próximos</title>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<style>
body { font-family: Arial, sans-serif; margin:20px; background:#f5f5f5; }
form { margin-bottom:20px; display:flex; flex-wrap:wrap; gap:10px; align-items:center; }
input, button { padding:8px; font-size:14px; }
button { cursor:pointer; background:#35506e; color:#fff; border:none; border-radius:4px; }
.cards { display:flex; flex-wrap:wrap; gap:12px; margin-top:20px; }
.card { border:1px solid #ccc; border-radius:8px; padding:12px; width:220px; background:#fff; box-shadow:0 2px 5px rgba(0,0,0,0.1); }
.card h3 { margin:0 0 6px 0; color:#35506e; }
#map { height:400px; margin-top:20px; border-radius:8px; }
</style>
</head>
<body>

<h2>Encontre serviços próximos</h2>

<form method="post">
    <input type="text" name="bairro" placeholder="Digite o bairro (ex: Centro Histórico)">
    <input type="text" name="categoria" placeholder="Digite o serviço (ex: barbearia)">
    <input type="hidden" name="lat" id="lat">
    <input type="hidden" name="lng" id="lng">
    <button type="submit">Buscar</button>
</form>

<div class="cards">
<?php if (!empty($results)): ?>
    <?php foreach ($results as $r): ?>
        <div class="card">
            <h3><?= htmlspecialchars($r['name']) ?></h3>
            <p><strong>Endereço:</strong> <?= htmlspecialchars($r['address']) ?></p>
            <p><strong>Categoria:</strong> <?= htmlspecialchars($r['category']) ?></p>
            <p><strong>Distância:</strong> <?= number_format($r['distance']*1000,0) ?> m</p>
        </div>
    <?php endforeach; ?>
<?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <p>Nenhum serviço encontrado.</p>
<?php endif; ?>
</div>

<div id="map"></div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
// pega localização do usuário
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(pos => {
        document.getElementById('lat').value = pos.coords.latitude;
        document.getElementById('lng').value = pos.coords.longitude;
    });
}

// inicializa o mapa
const map = L.map('map').setView([-30.0346, -51.2177], 13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// adiciona markers se houver resultados
<?php if (!empty($results)): ?>
<?php foreach ($results as $r): ?>
L.marker([<?= $r['lat'] ?>, <?= $r['lng'] ?>]).addTo(map)
    .bindPopup("<strong><?= addslashes($r['name']) ?></strong><br><?= addslashes($r['address']) ?><br><?= number_format($r['distance']*1000,0) ?> m");
<?php endforeach; ?>
<?php endif; ?>
</script>

</body>
</html>
