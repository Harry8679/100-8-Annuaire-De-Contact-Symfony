<?php

namespace App\Controller;

use App\Entity\Contact;
use App\Form\ContactType;
use App\Repository\ContactRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ContactController extends AbstractController
{
    // ─── LISTE avec recherche, filtre catégorie et pagination ───────────────
    #[Route('/contacts', name: 'app_contact_index')]
    public function index(
        Request            $request,
        ContactRepository  $repo,
        PaginatorInterface $paginator   // KnpPaginator est injecté automatiquement
    ): Response {

        // Lire les paramètres GET depuis l'URL
        // ex : /contacts?search=jean&categorie=Ami&page=2
        $search    = $request->query->get('search');
        $categorie = $request->query->get('categorie');
        $page      = $request->query->getInt('page', 1); // page 1 par défaut

        // Récupérer le QueryBuilder (pas encore les résultats)
        $qb = $repo->findBySearchAndCategorie($search, $categorie);

        // KnpPaginator pagine le QueryBuilder : 6 contacts par page
        // Il ajoute automatiquement LIMIT 6 OFFSET (page-1)*6 à la requête SQL
        $contacts = $paginator->paginate($qb, $page, 6);

        return $this->render('contact/index.html.twig', [
            'contacts'   => $contacts,
            'search'     => $search,
            'categorie'  => $categorie,
            'categories' => ContactType::CATEGORIES, // pour le <select> du filtre
        ]);
    }

    // ─── CRÉER un nouveau contact ───────────────────────────────────────────
    #[Route('/contacts/new', name: 'app_contact_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $contact = new Contact();
        $form    = $this->createForm(ContactType::class, $contact);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($contact);
            $em->flush();

            // Flash Message : stocké en session, affiché une seule fois
            $this->addFlash('success', 'Contact ajouté avec succès !');

            return $this->redirectToRoute('app_contact_index');
        }

        return $this->render('contact/new.html.twig', [
            'form' => $form,
        ]);
    }

    // ─── MODIFIER un contact existant ──────────────────────────────────────
    #[Route('/contacts/{id}/edit', name: 'app_contact_edit')]
    public function edit(int $id, Request $request, EntityManagerInterface $em): Response
    {
        $contact = $em->getRepository(Contact::class)->find($id);

        if (!$contact) {
            throw $this->createNotFoundException('Contact introuvable.');
        }

        // Le formulaire est automatiquement pré-rempli avec les données du contact
        $form = $this->createForm(ContactType::class, $contact);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Pas besoin de persist() : Doctrine détecte les changements seul
            $em->flush();

            $this->addFlash('success', 'Contact modifié avec succès !');

            return $this->redirectToRoute('app_contact_index');
        }

        return $this->render('contact/edit.html.twig', [
            'form'    => $form,
            'contact' => $contact,
        ]);
    }

    // ─── SUPPRIMER un contact ──────────────────────────────────────────────
    #[Route('/contacts/{id}/delete', name: 'app_contact_delete')]
    public function delete(int $id, EntityManagerInterface $em): Response
    {
        $contact = $em->getRepository(Contact::class)->find($id);

        if ($contact) {
            $em->remove($contact);
            $em->flush();
            $this->addFlash('success', 'Contact supprimé.');
        }

        return $this->redirectToRoute('app_contact_index');
    }
}