<?php

namespace App\Controller;

use App\Entity\Contact;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class ContactController extends AbstractController
{
    #[Route('/contact', name: 'contact_create', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $entityManager,
        ValidatorInterface $validator
    ): JsonResponse {
        // Récupération du JSON
        try {
            $data = $request->toArray();
        } catch (BadRequestHttpException $e) {
            return $this->json([
                'error' => 'JSON invalide.'
            ], 400);
        }

        // Création du contact
        $contact = new Contact();

        if (is_string($data['email'] ?? null)) {
            $contact->setEmail($data['email']);
        }

        if (is_string($data['object'] ?? null)) {
            $contact->setObject($data['object']);
        }

        if (is_string($data['content'] ?? null)) {
            $contact->setContent($data['content']);
        }

        // Dates de création et de modification
        $now = new \DateTimeImmutable();
        $contact->setDateOfCreation($now);
        $contact->setDateOfUpdate($now);

        // Vérification des contraintes
        $errors = $validator->validate($contact);

        if (count($errors) > 0) {
            $messages = [];

            foreach ($errors as $error) {
                $messages[$error->getPropertyPath()][] = $error->getMessage();
            }

            return $this->json([
                'errors' => $messages
            ], 400);
        }

        // Vérification de la limite d'une demande par minute
        $repository = $entityManager->getRepository(Contact::class);

        $lastContact = $repository->findOneBy(
            ['email' => $contact->getEmail()],
            ['dateOfCreation' => 'DESC']
        );

        if (
            $lastContact !== null &&
            $lastContact->getDateOfCreation() > $now->modify('-1 minute')
        ) {
            return $this->json([
                'error' => 'Vous devez attendre une minute avant de renvoyer un contact.'
            ], 429);
        }

        // Enregistrement en base de données
        $entityManager->persist($contact);
        $entityManager->flush();

        return $this->json([
            'id' => $contact->getId(),
            'email' => $contact->getEmail(),
            'object' => $contact->getObject(),
            'content' => $contact->getContent(),
            'dateOfCreation' => $contact->getDateOfCreation()->format(DATE_ATOM),
            'dateOfUpdate' => $contact->getDateOfUpdate()->format(DATE_ATOM)
        ], 201);
    }
}
