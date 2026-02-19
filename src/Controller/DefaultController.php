<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\BrandRepository;
use App\Repository\CarRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DefaultController extends AbstractController
{
    public function __construct(
        private readonly CarRepository $carRepository,
        private readonly BrandRepository $brandRepository,
    ) {}
    #[Route('/hello/demo', name: 'app_hello_demo')]
    public function helloDemo(): Response
    {
        $firstCar = $this->carRepository->find(1);
        $allCars = $this->carRepository->findAll();
        $brands = $this->brandRepository->findAll();
        return $this->render('demo/hello_demo.html.twig', [
            'text' => $firstCar->getName(),
            'cars' => $allCars,
            'brands' => $brands,
        ]);
    }
}
