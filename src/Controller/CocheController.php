<?php

namespace App\Controller;

use App\Entity\Coche;
use App\Entity\Contract;
use App\Form\CocheType;
use App\Repository\CocheRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/coche')]
final class CocheController extends AbstractController
{
    #[Route(name: 'app_coche_index', methods: ['GET'])]
    public function index(CocheRepository $cocheRepository): Response
    {
        return $this->render('coche/index.html.twig', [
            'coches' => $cocheRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_coche_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $coche = new Coche();
        $form = $this->createForm(CocheType::class, $coche);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imagenFile = $form->get('imagen')->getData();

            if ($imagenFile) {
                $originalFilename = pathinfo($imagenFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$imagenFile->guessExtension();

                try {
                    $imagenFile->move(
                        $this->getParameter('kernel.project_dir').'/public/uploads/coches',
                        $newFilename
                    );
                } catch (FileException $e) {
                    // Error al guardar la imagen
                }

                $coche->setImagen($newFilename);
            }

            $entityManager->persist($coche);
            $entityManager->flush();

            return $this->redirectToRoute('app_coche_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('coche/new.html.twig', [
            'coche' => $coche,
            'form' => $form,
        ]);
    }

    #[Route('/vender', name: 'app_coche_vender', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function vender(Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $coche = new Coche();
        $form = $this->createForm(CocheType::class, $coche);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imagenFile = $form->get('imagen')->getData();

            if ($imagenFile) {
                $originalFilename = pathinfo($imagenFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$imagenFile->guessExtension();

                try {
                    $imagenFile->move(
                        $this->getParameter('kernel.project_dir').'/public/uploads/coches',
                        $newFilename
                    );
                } catch (FileException $e) {
                    // Error al guardar la imagen
                }

                $coche->setImagen($newFilename);
            }

            $entityManager->persist($coche);

            /** @var \App\Entity\User $user */
            $user = $this->getUser();

            $contract = new Contract();
            $contract->setDate(new \DateTime());
            $contract->setCoche($coche->getMarca().' '.$coche->getModelo());
            $contract->setTipo('Venta');
            $contract->setPrecio((string) $coche->getPrecio());
            $contract->setCliente($user->getUserIdentifier());
            $contract->setIdClient((string) $user->getId());

            $entityManager->persist($contract);
            $entityManager->flush();

            return $this->redirectToRoute('app_contract_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('coche/new.html.twig', [
            'coche' => $coche,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/comprar', name: 'app_coche_comprar', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function comprar(Request $request, Coche $coche, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('comprar'.$coche->getId(), $request->getPayload()->getString('_token'))) {
            /** @var \App\Entity\User $user */
            $user = $this->getUser();

            $contract = new Contract();
            $contract->setDate(new \DateTime());
            $contract->setCoche($coche->getMarca().' '.$coche->getModelo());
            $contract->setTipo('Compra');
            $contract->setPrecio((string) $coche->getPrecio());
            $contract->setCliente($user->getUserIdentifier());
            $contract->setIdClient((string) $user->getId());

            $entityManager->persist($contract);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_contract_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}', name: 'app_coche_show', methods: ['GET'])]
    public function show(Coche $coche): Response
    {
        return $this->render('coche/show.html.twig', [
            'coche' => $coche,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_coche_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Coche $coche, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $form = $this->createForm(CocheType::class, $coche);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imagenFile = $form->get('imagen')->getData();

            if ($imagenFile) {
                $originalFilename = pathinfo($imagenFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$imagenFile->guessExtension();

                try {
                    $imagenFile->move(
                        $this->getParameter('kernel.project_dir').'/public/uploads/coches',
                        $newFilename
                    );
                } catch (FileException $e) {
                    // Error al guardar la imagen
                }

                $coche->setImagen($newFilename);
            }

            $entityManager->flush();

            return $this->redirectToRoute('app_coche_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('coche/edit.html.twig', [
            'coche' => $coche,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_coche_delete', methods: ['POST'])]
    public function delete(Request $request, Coche $coche, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$coche->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($coche);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_coche_index', [], Response::HTTP_SEE_OTHER);
    }
}