<?php

class CarController extends Controller
{
    private CarService $carService;

    public function __construct()
    {
        $this->carService = new CarService();
    }

    public function index(): void
    {
        $page = (int)($_GET['page'] ?? 1);
        $page = max(1, $page);

        $filters = [];
        if (!empty($_GET['make'])) {
            $filters['make'] = $_GET['make'];
        }
        if (!empty($_GET['model'])) {
            $filters['model'] = $_GET['model'];
        }
        if (!empty($_GET['year_min'])) {
            $filters['year_min'] = $_GET['year_min'];
        }
        if (!empty($_GET['year_max'])) {
            $filters['year_max'] = $_GET['year_max'];
        }
        if (!empty($_GET['price_max'])) {
            $filters['price_max'] = $_GET['price_max'];
        }

        if (!empty($filters)) {
            $cars = $this->carService->searchCars($filters, $page);
        } else {
            $cars = $this->carService->getAllCars($page);
        }

        $pagination = $this->carService->getPaginationInfo($page, $filters);

        $this->render('cars/index', [
            'cars' => $cars,
            'pagination' => $pagination,
            'filters' => $filters,
        ]);
    }

    public function details(): void
    {
        $id = $_GET['id'] ?? null;
        $car = $id ? $this->carService->getCarById((int)$id) : null;

        if (!$car) {
            header($_SERVER['SERVER_PROTOCOL'] . ' 404 Not Found');
            echo '<h1>Voiture introuvable</h1>';
            return;
        }

        $this->render('cars/details', ['car' => $car]);
    }
}
