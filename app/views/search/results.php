<h2>Resultados da Busca</h2>

<?php if (!empty($results)): ?>
    <?php foreach ($results as $r): ?>
        <?php 
            $distancia = $r['distance_km'] < 1 
                ? round($r['distance_km'] * 1000) . " m" 
                : round($r['distance_km'], 2) . " km";
        ?>
        <div style="border:1px solid #ccc; padding:15px; margin:10px; border-radius:10px;">
            <h3><?= htmlspecialchars($r['name']) ?></h3>
            <p><b>Categoria:</b> <?= htmlspecialchars($r['category']) ?></p>
            <p><b>Endereço:</b> <?= htmlspecialchars($r['address']) ?></p>
            <p><b>Distância:</b> <?= $distancia ?></p>
            <iframe width="100%" height="200"
                src="https://www.google.com/maps?q=<?= $r['lat'] ?>,<?= $r['lng'] ?>&output=embed"
                style="border:0;" allowfullscreen></iframe>
            <br>
            <a target="_blank" 
               href="https://www.google.com/maps/dir/?api=1&destination=<?= $r['lat'] ?>,<?= $r['lng'] ?>">
                Ver rota no Google Maps
            </a>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>Nenhum resultado encontrado.</p>
<?php endif; ?>
