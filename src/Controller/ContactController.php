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
    // POST : créer un contact
    #[Route('/contact', name: 'contact_create', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $entityManager,
        ValidatorInterface $validator
    ): JsonResponse {
        try {
            $data = $request->toArray();
        } catch (BadRequestHttpException $e) {
            return $this->json(['error' => 'JSON invalide.'], 400);
        }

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

        $now = new \DateTimeImmutable();
        $contact->setDateOfCreation($now);
        $contact->setDateOfUpdate($now);

        $errors = $validator->validate($contact);

        if (count($errors) > 0) {
            return $this->json([
                'errors' => $this->formatErrors($errors)
            ], 400);
        }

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
                'error' => 'Veuillez attendre une minute avant de renvoyer un contact.'
            ], 429);
        }

        $entityManager->persist($contact);
        $entityManager->flush();

        return $this->json($this->contactToArray($contact), 201);
    }

    // GET : récupérer un contact par son ID
    #[Route('/contact/{id}', name: 'contact_show', methods: ['GET'])]
    public function show(
        int $id,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        $contact = $entityManager->getRepository(Contact::class)->find($id);

        if ($contact === null) {
            return $this->json(['error' => 'Contact introuvable.'], 404);
        }

        return $this->json($this->contactToArray($contact));
    }

    // PATCH : modifier un contact
    #[Route('/contact/{id}', name: 'contact_update', methods: ['PATCH'])]
    public function update(
        int $id,
        Request $request,
        EntityManagerInterface $entityManager,
        ValidatorInterface $validator
    ): JsonResponse {
        $contact = $entityManager->getRepository(Contact::class)->find($id);

        if ($contact === null) {
            return $this->json(['error' => 'Contact introuvable.'], 404);
        }

        try {
            $data = $request->toArray();
        } catch (BadRequestHttpException $e) {
            return $this->json(['error' => 'JSON invalide.'], 400);
        }

        // On vérifie les types avant de modifier les champs.
        foreach (['email', 'object', 'content'] as $field) {
            if (array_key_exists($field, $data) && !is_string($data[$field])) {
                return $this->json([
                    'error' => "Le champ $field doit être une chaîne de caractères."
                ], 400);
            }
        }

        if (array_key_exists('email', $data)) {
            $contact->setEmail($data['email']);
        }

        if (array_key_exists('object', $data)) {
            $contact->setObject($data['object']);
        }

        if (array_key_exists('content', $data)) {
            $contact->setContent($data['content']);
        }

        $errors = $validator->validate($contact);

        if (count($errors) > 0) {
            return $this->json([
                'errors' => $this->formatErrors($errors)
            ], 400);
        }

        $contact->setDateOfUpdate(new \DateTimeImmutable());

        $entityManager->flush();

        return $this->json($this->contactToArray($contact));
    }

    // Prépare les données du contact au format JSON
    private function contactToArray(Contact $contact): array
    {
        return [
            'id' => $contact->getId(),
            'email' => $contact->getEmail(),
            'object' => $contact->getObject(),
            'content' => $contact->getContent(),
            'dateOfCreation' => $contact->getDateOfCreation()?->format(DATE_ATOM),
            'dateOfUpdate' => $contact->getDateOfUpdate()?->format(DATE_ATOM),
        ];
    }

    // Transforme les erreurs de validation en tableau lisible
    private function formatErrors(iterable $errors): array
    {
        $messages = [];

        foreach ($errors as $error) {
            $messages[$error->getPropertyPath()][] = $error->getMessage();
        }

        return $messages;
    }
}
