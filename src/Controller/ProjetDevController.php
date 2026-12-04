<?php

namespace App\Controller;

use App\Entity\ProjetDev;
use App\Entity\User;
use App\Form\ProjetDevType;
use App\Repository\ProjetDevRepository;
use App\Repository\TasksRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\String\Slugger\SluggerInterface;

class ProjetDevController extends AbstractController
{
    #[Route('/', name: 'app_projet_index')]
    #[Route('/projet', name: 'app_projet_list')]
    public function index(Request $request, ProjetDevRepository $projetDevRepository): Response
    {
        $nom = $request->query->get('nom');
        $dureeMax = $request->query->get('dureeMax');
        $outil = $request->query->get('outil');

        $dureeMaxInt = ($dureeMax !== null && $dureeMax !== '') ? (int) $dureeMax : null;

        if (($nom !== null && $nom !== '') || $dureeMaxInt !== null || ($outil !== null && $outil !== '')) {
            $projets = $projetDevRepository->findByFilters($nom, $dureeMaxInt, $outil);
        } else {
            $projets = $projetDevRepository->findAll();
        }

        return $this->render('projet_dev/index.html.twig', [
            'projets' => $projets,
            'nom' => $nom,
            'dureeMax' => $dureeMax,
            'outil' => $outil,
        ]);
    }

    #[Route('/projet/addE', name: 'app_projet_addE')]
    public function addE(Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $projet = new ProjetDev();
        $form = $this->createForm(ProjetDevType::class, $projet);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->handleImageUpload($form, $projet, $slugger);

            $entityManager->persist($projet);
            $entityManager->flush();

            return $this->redirectToRoute('app_projet_list');
        }

        return $this->render('projet_dev/form.html.twig', [
            'form' => $form->createView(),
            'titre_action' => 'Add Project',
        ]);
    }

    #[Route('/projet/editAll/{id}', name: 'app_projet_editAll')]
    public function editAll(Request $request, ProjetDev $projet, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $form = $this->createForm(ProjetDevType::class, $projet);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->handleImageUpload($form, $projet, $slugger);

            $entityManager->persist($projet);
            $entityManager->flush();

            return $this->redirectToRoute('app_projet_list');
        }

        return $this->render('projet_dev/form.html.twig', [
            'form' => $form->createView(),
            'titre_action' => 'Edit Project',
            'projet' => $projet,
        ]);
    }

    /**
     * Handles the uploaded image file for ProjetDev (used by addE and editAll).
     */
    private function handleImageUpload($form, ProjetDev $projet, SluggerInterface $slugger): void
    {
        // --- START ADDITION: Image Upload ---
        // Retrieve the uploaded file from the unmapped 'image' form field
        $imageFile = $form->get('image')->getData();
        if ($imageFile) {
            // Extract the original filename without extension and sanitize it using SluggerInterface
            $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
            $safeFilename = $slugger->slug($originalFilename);
            // Generate a unique filename to avoid overwriting existing files
            $newFilename = $safeFilename . '-' . uniqid() . '.' . $imageFile->guessExtension();

            // Move the temporary uploaded file to public/uploads/images
            $uploadDir = $this->getParameter('kernel.project_dir') . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'images';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            try {
                $imageFile->move($uploadDir, $newFilename);
            } catch (FileException $e) {
                // Fallback for Windows/OneDrive folders where is_writable() can return false
                copy($imageFile->getPathname(), $uploadDir . DIRECTORY_SEPARATOR . $newFilename);
            }
            // Save the relative image path (String) in the ProjetDev entity
            $projet->setImage('uploads/images/' . $newFilename);
        }
        // --- END ADDITION: Image Upload ---
    }

    #[Route('/projet/delete/{id}', name: 'app_projet_delete')]
    public function delete(ProjetDev $projet, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($projet);
        $entityManager->flush();

        return $this->redirectToRoute('app_projet_list');
    }

    #[Route('/projet/show/{id}', name: 'app_projet_show')]
    public function show(ProjetDev $projet): Response
    {
        return $this->render('projet_dev/show.html.twig', [
            'projet' => $projet,
        ]);
    }

    #[Route('/statistiques', name: 'app_statistiques')]
    public function statistiques(ProjetDevRepository $projetDevRepository, TasksRepository $tasksRepository): Response
    {
        $projets = $projetDevRepository->findAll();
        $tasks = $tasksRepository->findAll();

        $totalProjets = count($projets);
        $budgetGlobal = 0.0;
        foreach ($projets as $p) {
            $budgetGlobal += $p->getCoutTotal();
        }

        $tachesTerminees = 0;
        foreach ($tasks as $t) {
            if ($t->getStatut() === 'Terminé') {
                $tachesTerminees++;
            }
        }

        $outilsStats = $tasksRepository->getOutilsStats();

        return $this->render('projet_dev/statistiques.html.twig', [
            'totalProjets' => $totalProjets,
            'budgetGlobal' => $budgetGlobal,
            'tachesTerminees' => $tachesTerminees,
            'outilsStats' => $outilsStats,
        ]);
    }

    #[Route('/registration', name: 'app_registration')]
    public function registration(UserPasswordHasherInterface $hashedPassword, EntityManagerInterface $entityManager, Request $request): Response
    {
        $user = new User();
        $form = $this->createForm("App\Form\UserType", $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Vérifier si l'email existe déjà pour éviter une erreur SQL (Duplicate entry)
            $existingUser = $entityManager->getRepository(User::class)->findOneBy(['email' => $user->getEmail()]);
            if ($existingUser) {
                return $this->render('registration/form.html.twig', [
                    'form' => $form->createView(),
                    'error' => 'This email is already in use. Please log in or choose another email.',
                ]);
            }

            $plainPassword = $user->getPlainPassword();
            if ($plainPassword) {
                $hashedPassword = $hashedPassword->hashPassword(
                    $user,
                    $plainPassword
                );
            }
            $user->setPassword($hashedPassword);
            $entityManager->persist($user);
            $entityManager->flush();

            return $this->redirectToRoute('show', [
                'id' => $user->getId(),
            ]);
        }

        return $this->render('registration/form.html.twig', [
            'form' => $form->createView(),
            'error' => null,
        ]);
    }

    #[Route('/show/{id}', name: 'show')]
    public function show2(User $user): Response
    {
        return $this->render('registration/show.html.twig', [
            'user' => $user,
        ]);
    }

    #[Route('/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('registration/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
    }

    #[Route('/home', name: 'home')]
    public function home(): Response
    {
        return $this->render('home/index.html.twig');
    }

    #[Route('/admin/dashboard', name: 'admin_dashboard')]
    public function admin(): Response
    {
        return $this->render('admin/dashboard.html.twig');
    }
}
