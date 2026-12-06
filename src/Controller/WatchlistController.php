<?php

namespace App\Controller;

use App\Entity\Movie;
use App\Entity\WatchlistItem;
use App\Repository\MovieRepository;
use App\Repository\WatchlistItemRepository;
use DateTimeImmutable;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class WatchlistController extends AbstractController
{
    #[IsGranted('ROLE_USER')]
    #[Route('/watchlist', name: 'app_watchlist_index', methods: ['GET'])]
    public function index(WatchlistItemRepository $watchlistRepo): Response
    {
        $items = $watchlistRepo->findByUserWithMovies($this->getUser());

        return $this->render('watchlist/index.html.twig', [
            'items' => $items
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/watchlist/ajouter/{id}', name: 'app_watchlist_add', methods: ['GET', 'POST'])]
    public function add(Movie $movie, WatchlistItemRepository $watchlistRepo, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        $existing = $watchlistRepo->findOneBy(['user' => $user, 'movie' => $movie]);
        if (!$existing) {
            $item = new WatchlistItem;
            $item->setUser($user);
            $item->setMovie($movie);
            $item->setWatched(false);
            $item->setAddedAt(new DateTimeImmutable());

            $em->persist($item);
            $em->flush();
            $this->addFlash('success', 'Film ajouté à votre watchlist');
        }

        return $this->redirectToRoute('app_watchlist_index');
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/watchlist/toggle/{id}', name: 'app_watchlist_toggle', methods: ['POST'])]
    public function toggle(WatchlistItem $item, EntityManagerInterface $em): Response
    {
        if ($item->getUser() !== $this->getUser()) {
            return $this->json(['error' => 'Accès refusé'], Response::HTTP_FORBIDDEN);
        }

        $item->setWatched(!$item->isWatched());
        $em->flush();

        return $this->json([
            'watched' => $item->isWatched(),
            'label' => $item->isWatched() ? 'Déjà vu' : 'À voir',
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/watchlist/supprimer/{id}', name: 'app_watchlist_delete', methods: ['POST'])]
    public function delete(WatchlistItem $item, EntityManagerInterface $em): Response
    {
        if ($item->getUser() === $this->getUser()) {
            $em->remove($item);
            $em->flush();
            $this->addFlash('warning', 'Le film a bien été retiré de votre watchlist');
        }

        return $this->redirectToRoute('app_watchlist_index');
    }
}
