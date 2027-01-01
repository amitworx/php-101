<?php

declare(strict_types=1);

namespace App\Controller;

use App\Room\RoomFinder;
use App\Room\Wish;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

final class RoomController extends AbstractController
{
    public function __construct(private readonly RoomFinder $finder) {}

    #[Route('/rooms', name: 'rooms', methods: ['GET'])]
    public function index(
        #[MapQueryParameter(options: ['min_range' => 1, 'max_range' => 1000])] int $people = 1,
        #[MapQueryParameter] bool $screen = false,
    ): Response {
        return $this->render('rooms/index.html.twig', [
            'people' => $people,
            'rooms' => $this->finder->find(new Wish($people, $screen)),
        ]);
    }

    #[Route('/rooms/{slug}.json', name: 'room_json', requirements: ['slug' => '[a-z]+'], methods: ['GET'])]
    public function show(string $slug): JsonResponse
    {
        return $this->json($this->finder->rooms[$slug] ?? throw $this->createNotFoundException());
    }
}
