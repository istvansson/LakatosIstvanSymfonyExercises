<?php
namespace App\Controller;

use App\Entity\Attendee;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Attribute\Route;

class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register', methods: ['GET', 'POST'])]
    public function register(Request $request, EntityManagerInterface $em, MailerInterface $mailer): Response
    {
        if ($request->isMethod('POST')) {
            $name = $request->request->get('name');
            $emailAddress = $request->request->get('email');

            $attendee = new Attendee();
            $attendee->setName($name);
            $attendee->setEmail($emailAddress);
            $em->persist($attendee);
            $em->flush();

            $email = (new Email())
                ->from('techcon2026@gmail.com')
                ->to($emailAddress)
                ->subject('Succesful - TechCon 2026')
                ->html("<p>Dear $name!</p><p>Thanks for registering!</p>");

            $mailer->send($email);

            return $this->render('registration/success.html.twig', ['name' => $name]);
        }

        return $this->render('registration/index.html.twig');
    }
}
?>