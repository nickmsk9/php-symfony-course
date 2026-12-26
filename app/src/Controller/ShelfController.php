<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ShelfController extends AbstractController
{
    #[Route('/shelf', name: 'shelf_index', methods: ['GET'])]
    public function index(): Response
    {
        return new Response('Первая страница');
    }
}
