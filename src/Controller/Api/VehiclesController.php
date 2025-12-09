<?php

namespace App\Controller\Api;

use App\Dto\CreateVehicleRequestDto;
use App\Dto\UpdateOrderRequestDto;
use App\Dto\VehicleViewDto;
use App\Entity\Vehicle;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/vehicles', name: 'vehicle_')]
final class VehiclesController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(
        EntityManagerInterface $em,
        #[MapQueryParameter(filter: FILTER_VALIDATE_INT, options: ['min_range' => 1])] int $page = 1,
        #[MapQueryParameter(filter: FILTER_VALIDATE_INT, options: ['min_range' => 5])] int $limit = 10,
    ): JsonResponse
    {
        $qb =  $em->getRepository(Vehicle::class)->createQueryBuilder('o')->orderBy('o.id', 'DESC');
        $paginator = new Paginator($qb);
        $paginator->getQuery()->setFirstResult(($page - 1) * $limit)->setMaxResults($limit);
        $totalItems = $paginator->count();
        $lastPage = (int)ceil($totalItems / $limit);
        return $this->json([
           'data'=>$paginator,
            'totalItems'=>$totalItems,
            'currentPage'=>$page,
            'limit'=>$limit,
            'lastPage'=>$lastPage,
        ]);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(Vehicle $vehicle): JsonResponse
    {
        $view = VehicleViewDto::fromEntity($vehicle);
        return $this->json([
                'data' => $view
            ]
        );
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
            'data' => $vehicle,
        ]);
    }
}
