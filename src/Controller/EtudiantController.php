<?php

namespace App\Controller;


use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class EtudiantController extends AbstractController
{
    /** @Route("/etudiant",name="etudiant") */
public function index(): Response
{
    return new Response("bnjr mes etudiants");
}
    #[Route('/etudiant/{id}', name: 'affichage_etudiant', requirements: ['id' => '\d{2}'])]
    public function afficherEtudiant(int $id): Response
    {
        return $this->render('etudiant/etudiant.html.twig', [
            'message' => "Affichage de l'étudiant avec ID : $id"
        ]);
    }
    #[Route('/etudiant/{name}', name: 'etudiant_name', requirements: ['name' => '[a-zA-Z]+'])]
    public function afficherEtudiantParNom(string $name): Response
    {
        return $this->render('etudiant/etudiant.html.twig', [
            'message' => "Affichage de l'étudiant avec nom : $name"
        ]);
    }
}