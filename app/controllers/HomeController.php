<?php
class HomeController extends Controller
{
    public function index(): void
    {
        $carModel = new Car();
        $this->view('home/index', [
            'title' => Auth::check() ? 'Home' : 'Welcome',
            'featuredCars' => $carModel->featured(6),
            'types' => $carModel->distinctTypes(),
        ]);
    }
}
