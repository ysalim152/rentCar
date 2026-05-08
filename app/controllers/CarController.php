<?php

class CarController extends Controller
{
    public function index(): void
    {
        $cars = Car::findAll();
        $this->render('cars/index', ['cars' => $cars]);
    }

    public function details(): void
    {
        $id = $_GET['id'] ?? null;
        $car = $id ? Car::findById((int)$id) : null;

        if (!$car) {
            header($_SERVER['SERVER_PROTOCOL'] . ' 404 Not Found');
            echo '<h1>Voiture introuvable</h1>';
            return;
        }

        $this->render('cars/details', ['car' => $car]);
    }
}
