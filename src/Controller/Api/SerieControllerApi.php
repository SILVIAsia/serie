<?php

namespace App\Controller\Api;

use App\Entity\Serie;
use App\Repository\SerieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;


#[Route('/api/serie', name: 'api_serie_')]
final class SerieControllerApi extends AbstractController
{
    #[Route('', name: 'retrieve_all', methods: ['GET'])]
    public function retrieveAll(
        SerieRepository $serieRepository,
        SerializerInterface $serializer,

    ): Response
    {
        //TODO : renvoyer toutes les séries au format Json
        $serie = $serieRepository->findAll();
       // dd($serializer->serialize($serie, 'json' ,['groups' => 'serie-api']));
        return $this->json($serie, Response::HTTP_OK, [], ['groups' => 'serie-api']);


    }

    #[Route('/{id}', name: 'retrieve-one', methods: ['GET'])]
    public function retrieveOne(int $id, SerieRepository $repository): Response

    {
        //TODO : renvoyer une série au format Json
        $serie = $repository->find($id);
        return $this->json($serie, Response::HTTP_OK, [], ['groups' => 'serie-api']);
    }

    #[Route('/{id}', name: 'update', methods: ['PUT', 'PATCH'])]
    public function update(
        int $id,
        Request $request,
        SerieRepository $repository,
        EntityManagerInterface $entityManager,

    ) : Response
    {
        $data = json_decode($request->getContent(), true);
        $serie = $repository->find($id);

        $serie->setNbLike($serie->getNbLike() + $data['liketoto']);

        $entityManager->persist($serie);
        $entityManager->flush();

        return $this->json($serie, Response::HTTP_OK, [], ['groups' => 'serie-api']);

    }


    #[Route('', name: 'create', methods: ['POST'])]
    public function create( EntityManagerInterface $entityManager,
                            Request $request,
                            SerializerInterface $serializer,
                            ValidatorInterface $validator): Response
    {


        $json = $request->getContent();
        $serie = $serializer->deserialize($json, Serie::class, 'json');


        $errors = $validator->validate($serie);

        $entityManager->persist($serie);
        $entityManager->flush();

        return $this->json($serie, Response::HTTP_CREATED, [], ['groups' => 'serie-api']);



        //TODO : ajouter une nouvelle série}
    }

    #[Route('/{id}', name: 'delete', methods: 'DELETE')]
    public function delete
    (int $id,
     SerieRepository $repository,
     EntityManagerInterface $entityManager,
    ): Response
    {
        //TODO supprimer une série

        $serie = $repository->find($id);
        $entityManager->remove($serie);
        $entityManager->flush();
        return $this->json(['success' => 'Serie deletes!'], Response::HTTP_NO_CONTENT);
    }


    }
