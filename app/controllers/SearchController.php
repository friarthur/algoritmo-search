<?php
require_once __DIR__ . '/../models/Service.php';
ini_set('display_error', 1);
ini_set('display_startup_error', 1);
error_reporting(E_ALL);

class SearchController {
    public function index() {
        $bairro = $_GET['bairro'] ?? '';
        $categoria = $_GET['categoria'] ?? '';
        $lat = $_GET['lat'] ?? null;
        $lng = $_GET['lng'] ?? null;

        $serviceModel = new Service();
        $results = $serviceModel->search($bairro, $categoria, $lat, $lng);

        require __DIR__ . '/../../views/search/results.php';
    }
}
