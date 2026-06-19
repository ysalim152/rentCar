<?php

class ReservationController extends Controller
{
    private ReservationService $reservationService;
    private AuthService $authService;

    public function __construct()
    {
        $this->reservationService = new ReservationService();
        $this->authService = new AuthService();
    }

    public function create(): void
    {
        if (!$this->authService->isAuthenticated()) {
            $this->redirect('/login');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/');
            return;
        }

        if (!CsrfToken::verify($_POST['_token'] ?? null)) {
            $this->redirect('/');
            return;
        }

        $result = $this->reservationService->createReservation($_POST);

        if ($result['success']) {
            $this->redirect('/reservations');
            return;
        }

        $carId = $_POST['car_id'] ?? null;
        $this->redirect('/car?id=' . $carId);
    }

    public function index(): void
    {
        if (!$this->authService->isAuthenticated()) {
            $this->redirect('/login');
            return;
        }

        $reservations = $this->reservationService->getUserReservations((int)$_SESSION['user_id']);
        $this->render('reservations/index', ['reservations' => $reservations]);
    }

    public function cancel(): void
    {
        if (!$this->authService->isAuthenticated()) {
            $this->redirect('/login');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/reservations');
            return;
        }

        if (!CsrfToken::verify($_POST['_token'] ?? null)) {
            $this->redirect('/reservations');
            return;
        }

        $reservationId = (int)($_POST['reservation_id'] ?? 0);
        $result = $this->reservationService->cancelReservation($reservationId, (int)$_SESSION['user_id']);

        $this->redirect('/reservations');
    }
}
