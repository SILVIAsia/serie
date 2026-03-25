<?php

namespace App\Controller;

use App\Entity\Serie;
use App\Form\SerieType;
use App\Repository\SerieRepository;
use App\Utils\FileUploader;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\Entity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


#[Route('/series', name: 'series')]
final class SerieController extends AbstractController
{
    #[Route('/{page}', name: 'list', requirements: ['page' => '\d+'])]
    public function list(
        SerieRepository $serieRepository,
        int             $page = 1
    ): Response
    {


        $nbSeries = $serieRepository->count();
        $maxPage = ceil($nbSeries / 50);

        if ($page > $maxPage) {
            throw $this->createNotFoundException("you go to far dute! ");
        }
        if ($page < 1) {
            return $this->redirectToRoute('list', ['page' => 1]);
        }


        $series = $serieRepository->findBestSerie($page);

        return $this->render('series/list.html.twig', [
            'series' => $series,
            'currentpage' => $page,
            'maxpage' => $maxPage
        ]);

    }


    #[Route('/details-{id}', name: 'show', requirements: ['id' => '\d+'])]
    public function show(int $id, SerieRepository $serieRepository): Response
    {
        $serie = $serieRepository->find($id);

        if (!$serie) {
            throw $this->createNotFoundException('Serie ' . $id . ' Ooooops not found');
        }


        return $this->render('series/show.html.twig', ['serie' => $serie]);
    }


// Formulaire
    #[Route('/create', name: 'create', methods: ['GET', 'POST'])]
    public function create(EntityManagerInterface $entityManager, Request $request ,FileUploader $fileUploader): Response
    {

        $serie = new Serie();
        $serieForm = $this->createForm(SerieType::class, $serie);

//extration des donnes de ma requete pour injection  dans l'instance de l'entité
        $serieForm->handleRequest($request);

        if ($serieForm->isSubmitted() && $serieForm->isValid()) {

        /**
         * @var UploadedFile $file
         */



            $file = $serieForm->get('michel')->getData();
//            $newFileName = $serie->getName() . '-' . uniqid() . '.' . $file->guessExtension();
//            $file->move('images/backdrops', $newFileName);
            $serie->setBackdrop(
                $fileUploader->upload($file, 'images/backdrops', $serie->getName())
            );

//            $serie->setBackdrop($newFileName);


            //traitement de données
            //      $serie ->setDateCreated(new \DateTime());
            $entityManager->persist($serie);
            $entityManager->flush();

            $this->addFlash('success', 'Serie' . $serie->getName() . 'added !');
            return $this->redirectToRoute('serieslist', ['id' => $serie->getId()]);

        }

        return $this->render('series/create.html.twig', [
            'serieForm' => $serieForm
        ]);
    }


    #[Route('/update-{id}', name: 'update', methods: ['GET', 'POST'])]
    public function update(
        int                    $id,
        SerieRepository        $serieRepository,
        Request                $request,
        EntityManagerInterface $entityManager
    )
    {

        $serie = $serieRepository->find($id);

        //creation du formulaire associé a la série
        $serieForm = $this->createForm(SerieType::class, $serie);

        //extraction de donnes de la requette
        $serieForm->handleRequest($request);
        //
        if ($serieForm->isSubmitted() && $serieForm->isValid()) {
            $entityManager->persist($serie);
            $entityManager->flush();

            //feedback utilizateur
            $this->addFlash('success', 'Serie updated !');

            // redirection vers la page detail
            return $this->redirectToRoute('serieslist', ['id' => $serie->getId()]);
        }
        return $this->render('series/update.html.twig', [
            'serieForm' => $serieForm
        ]);



    }


    #[Route('/delete-{id}', name: 'delete', requirements: ['id' => '\d+'])]
    public function delete(
        int $id,
        EntityManagerInterface $entityManager,
        SerieRepository $serieRepository
    ): Response
    {
        $serie = $serieRepository->find($id);
        if (!$serie) {
            throw $this->createNotFoundException("Oops ! This serie doesn't exist.");
        }
        $entityManager->remove($serie);
        $entityManager->flush();

        $this->addFlash('success', 'Serie deleted with success ! Bye bye...');
        return $this->redirectToRoute('serieslist');
    }

}
