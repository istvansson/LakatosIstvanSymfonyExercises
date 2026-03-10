<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class UserController extends AbstractController
{
    #[Route('/dashboard', name: 'user_dashboard')]
    public function index(): Response
    {
        $users = [
            ['name' => 'John Doe', 'age' => 25, 'skills' => ['PHP', 'Symfony', 'Git']],
            ['name' => 'Jane Smith', 'age' => 17, 'skills' => ['HTML', 'CSS']],
            ['name' => 'Bob Martin', 'age' => 30, 'skills' => ['Docker', 'AWS', 'Python']],
            ['name' => 'Alice Cooper', 'age' => 15, 'skills' => ['Java', 'Spring']],
        ];

        return $this->render('user/index.html.twig', [
            'users' => $users,
        ]);
    }
}
?>