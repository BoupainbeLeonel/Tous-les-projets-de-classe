<?php

namespace App\Controller;

use App\DTO\DepartementListDto;
use App\Entity\Departement;
use App\Form\DepartementType;
use App\Repository\DepartementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DepartementController extends AbstractController
{
    //Nombre d'element par page
   
    public function __construct(private readonly DepartementRepository $departementRepository)
    {
        
    }

    #[Route('/departement/list', name: 'app_departement_list',methods:["GET","POST"])]
    public function list(Request $request ): Response
    {
         $departement=new Departement();
         $form=$this->createForm(DepartementType::class, $departement);
         $form->handleRequest($request);
         if($form->isSubmitted() && $form->isValid()){
              $this->departementRepository->save($departement,true);
               $this->addFlash('success',"Departement ajouté avec succès");
              return $this->redirectToRoute('app_departement_list');
         }


        $page=$request->query->get("page",1);
        $offset=($page-1)*$this->getParameter('LIMIT_PAR_PAGE');
         $departements=$this->departementRepository->findBy([],[
            "id"=>"desc"
         ],$this->getParameter('LIMIT_PAR_PAGE'), $offset);
          $departementsDto=DepartementListDto::fromEntities($departements);
            $count =$this->departementRepository->count([]);
            $nbrePage=  ceil($count /$this->getParameter('LIMIT_PAR_PAGE'));
            return $this->render('departement/list.html.twig', [
                'departements' => $departementsDto,
                "nbrePage"=>$nbrePage,
                "pageEncours"=>$page,
                "formDept"=>$form->createView() 
            ]);
    }

   
}
