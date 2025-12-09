<?php

namespace App\Controller\Api;

use App\Entity\Vehicle;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class VehiclesController extends AbstractController
{
    #[Route('vehicles', name: 'vehicles')]
    public function index(EntityManagerInterface                                                             $em,): JsonResponse
    {

        $vehicles = $em->getRepository(Vehicle::class)->findAll();
        return $this->json([
            "data"=>$vehicles,
        ]);
    }
}
