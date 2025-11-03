<?php 

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TempController extends AbstractController
{
    #[Route('/temp-schedule', name: 'temp_schedule')]
    public function temp(): Response
    {
        return $this->render('schedule_visit.html.twig');
    }
}