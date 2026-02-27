<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\BrandRepository;
use App\Repository\CarRepository;
use App\Service\CacheManager;
use App\Service\RedisCacheManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DefaultController extends AbstractController
{
    public function __construct(
        private readonly CarRepository $carRepository,
        private readonly BrandRepository $brandRepository,
        private readonly CacheManager $cacheManager,
        private readonly RedisCacheManager $redisCacheManager
    ) {}
    #[Route('/hello/demo', name: 'app_hello_demo')]
    public function helloDemo(): Response
    {
        $car3 = $this->carRepository->find(3);
        $car3->setName('Super Toyota');
        $this->carRepository->save($car3, true);

        $brands = $this->brandRepository->findAll();
        $cars = $this->cacheManager->get('all_cars');
        if(!$cars) {
            $cars = $this->carRepository->findCarsWithIdGreater(1);
            $this->cacheManager->set('all_cars', $cars);
            $cars = $this->cacheManager->get('all_cars');
            var_dump($cars);
        }

        return $this->render('demo/hello_demo.html.twig', [
            'text' => $car3,
            'cars' => $cars,
            'brands' => $brands,
        ]);
    }
    #[Route('/cars/toyota', name: 'number_toyota')]
    public function numberToyotaCars(): JsonResponse {
        $toyota_cars =  $this->redisCacheManager->get("number_toyota_cars");
        if(!$toyota_cars) {
            $number_toyota_cars = count($this->carRepository->findCarsWithName("Toyota"));
            $this->redisCacheManager->set('number_toyota_cars',
                json_encode(["number_toyota" => $number_toyota_cars]), 3600);
        } else {
            $toyota_cars = json_decode($toyota_cars, true);
        }

        return $this->json($toyota_cars);
    }
}
