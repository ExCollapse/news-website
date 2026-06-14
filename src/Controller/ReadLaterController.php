<?php

namespace App\Controller;

use App\Repository\ArticleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/read-later')]
class ReadLaterController extends AbstractController
{
    #[Route('/', name: 'read_later_list')]
    public function list(Request $request, ArticleRepository $articleRepository): Response
    {
        $ids = $request->getSession()->get('read_later', []);
        $articles = [];

        foreach ($ids as $id) {
            $article = $articleRepository->find($id);
            if ($article) {
                $articles[] = $article;
            }
        }

        return $this->render('read_later/list.html.twig', [
            'articles' => $articles,
        ]);
    }

    #[Route('/add/{id}', name: 'read_later_add')]
    public function add(int $id, Request $request): Response
    {
        $session = $request->getSession();
        $ids = $session->get('read_later', []);

        if (!in_array($id, $ids)) {
            $ids[] = $id;
            $session->set('read_later', $ids);
            $this->addFlash('success', 'Article added to Read Later.');
        }

        return $this->redirectToRoute('app_article', ['id' => $id]);
    }

    #[Route('/remove/{id}', name: 'read_later_remove')]
    public function remove(int $id, Request $request): Response
    {
        $session = $request->getSession();
        $ids = $session->get('read_later', []);
        $ids = array_filter($ids, fn($i) => $i !== $id);
        $session->set('read_later', array_values($ids));

        $this->addFlash('success', 'Article removed from Read Later.');

        return $this->redirectToRoute('read_later_list');
    }
}