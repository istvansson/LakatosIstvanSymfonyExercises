<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class FortuneController extends AbstractController
{
    #[Route('/fortune/{name}/{color}', name: 'app_fortune')]
    public function index(string $name, string $color): Response
    {
        $luckyNumber = random_int(0, 100);

        return $this->render('fortune/index.html.twig', [
            'name' => $name,
            'color' => $color,
            'luckyNumber' => $luckyNumber,
        ]);
    }
}