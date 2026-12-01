<?php

namespace App\Controller;

use App\Entity\Operacion;
use App\Form\OperacionType;
use App\Repository\OperacionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/operacion')]
final class OperacionController extends AbstractController
{
    #[Route(name: 'app_operacion_index', methods: ['GET'])]
    public function index(OperacionRepository $operacionRepository): Response
    {
        return $this->render('operacion/index.html.twig', [
            'operacions' => $operacionRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_operacion_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $operacion = new Operacion();
        $form = $this->createForm(OperacionType::class, $operacion);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($operacion);
            $entityManager->flush();

            return $this->redirectToRoute('app_operacion_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('operacion/new.html.twig', [
            'operacion' => $operacion,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_operacion_show', methods: ['GET'])]
    public function show(Operacion $operacion): Response
    {
        return $this->render('operacion/show.html.twig', [
            'operacion' => $operacion,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_operacion_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Operacion $operacion, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(OperacionType::class, $operacion);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_operacion_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('operacion/edit.html.twig', [
            'operacion' => $operacion,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_operacion_delete', methods: ['POST'])]
    public function delete(Request $request, Operacion $operacion, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$operacion->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($operacion);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_operacion_index', [], Response::HTTP_SEE_OTHER);
    }
}
