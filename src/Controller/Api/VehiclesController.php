<?php

namespace App\Controller\Api;

use App\Dto\CreateVehicleRequestDto;
use App\Dto\UpdateOrderRequestDto;
use App\Entity\Vehicle;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/vehicles', name: 'vehicles_')]
final class VehiclesController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(EntityManagerInterface $em): JsonResponse
    {
        $vehicles = $em->getRepository(Vehicle::class)->findAll();
        return $this->json(
            $vehicles,
        );
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(Vehicle $vehicle): JsonResponse
    {
        return $this->json($vehicle);
    }

    #[Route('/{id}', name: 'destroy', methods: ['DELETE'])]
    public function delete(Vehicle $vehicle, EntityManagerInterface $em): JsonResponse
    {
        $em->remove($vehicle);
        $em->flush();
        return $this->json([

        ]);
    }

    #[Route('', name: 'store', methods: ['POST'])]
    public function create(#[MapRequestPayload(validationFailedStatusCode: 400)] CreateVehicleRequestDto $data,
                           ObjectMapperInterface                                                         $objectMapper,
                           EntityManagerInterface                                                        $em): JsonResponse
    {
        $vehicle = new Vehicle();
        $objectMapper->map($data, $vehicle);
        $em->persist($vehicle);
        $em->flush();
        return $this->json(['data' => $vehicle], 201);

    }

    #[Route('/{id}', name: 'edit', methods: ['PUT', 'PATCH'])]
    public function edit(Vehicle                                                                     $vehicle,
                         #[MapRequestPayload(validationFailedStatusCode: 400)] UpdateOrderRequestDto $data,
                         EntityManagerInterface                                                      $em,
                         ObjectMapperInterface                                                       $objectMapper): JsonResponse
    {

        $objectMapper->map($data, $vehicle);

        $em->flush();
        return $this->json([
            'data'=>$vehicle,
        ]);
    }
}
