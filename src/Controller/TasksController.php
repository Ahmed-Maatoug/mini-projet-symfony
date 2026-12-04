<?php

namespace App\Controller;

use App\Entity\Tasks;
use App\Form\TasksType;
use App\Repository\TasksRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TasksController extends AbstractController
{
    #[Route('/tasks', name: 'app_tasks_list')]
    public function index(TasksRepository $tasksRepository): Response
    {
        $tasks = $tasksRepository->findAll();

        return $this->render('tasks/index.html.twig', [
            'tasks' => $tasks,
        ]);
    }

    #[Route('/tasks/ajouter', name: 'app_tasks_add')]
    public function Ajouter(Request $request, EntityManagerInterface $entityManager): Response
    {
        $task = new Tasks();
        $form = $this->createForm(TasksType::class, $task);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Automatically inherit the programming language/tool from the associated Project
            if ($task->getProjetDev()) {
                $task->setOutil($task->getProjetDev()->getOutil() ?? 'General');
            }
            $entityManager->persist($task);
            $entityManager->flush();

            return $this->redirectToRoute('app_tasks_list');
        }

        return $this->render('tasks/form.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/tasks/edit/{id}', name: 'app_tasks_edit')]
    public function edit(Request $request, Tasks $task, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(TasksType::class, $task);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Automatically inherit the programming language/tool from the associated Project
            if ($task->getProjetDev()) {
                $task->setOutil($task->getProjetDev()->getOutil() ?? 'General');
            }
            $entityManager->flush();

            return $this->redirectToRoute('app_tasks_list');
        }

        return $this->render('tasks/form.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/tasks/show/{id}', name: 'app_tasks_show')]
    public function show(Tasks $task): Response
    {
        return $this->render('tasks/show.html.twig', [
            'task' => $task,
        ]);
    }
}
