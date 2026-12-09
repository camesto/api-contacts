<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class ContactController extends AbstractController
{
    #[Route('/contact', name: 'contact_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = $request->toArray();

        $email = $data['email'] ?? null;
        $object = $data['object'] ?? null;
        $content = $data['content'] ?? null;

        return $this->json([
            'email' => $email,
            'object' => $object,
            'content' => $content
        ], 201);
    }
}
