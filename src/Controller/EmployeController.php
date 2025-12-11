<?php

namespace App\Controller;

use App\DTO\DepartementListDto;
use App\DTO\EmployeListDto;
use App\DTO\EmployeSearchFormDto;
use App\Entity\Employe;
use App\Form\EmployeType;
use App\Repository\DepartementRepository;
use App\Repository\EmployeRepository;
use App\Service\GenerateNumeroService;
use App\Service\Impl\FileUploaderService;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Form\FormError;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EmployeController extends AbstractController
{
  
    public function __construct(private readonly EmployeRepository $employeRepository,
                                private readonly DepartementRepository $departementRepository)
    {
        
    }
    /*
        Liste des Employes ==>GET
        Creer un departement ==>POST(name)
         path: /employe/list/{idDept}   
                Url : http://127.0.0.1:8000/employe/list/1
        path: /employe/list/{idDept?}   
                Url : http://127.0.0.1:8000/employe/list
                      http://127.0.0.1:8000/employe/list/1
     */
    #[Route('/employe/list/{idDept?}', name: 'app_employe_list',methods:["GET","POST"])]
    public function list($idDept,Request $request): Response
    { 
          //Filtre par defaut
             $departement=null;
             $filtre=[
              "isArchived"=>false
             ];
              if ($idDept!=null) {
                    $filtre["departement"]=$idDept;
                    $departement=$this->departementRepository->find($idDept);
             }
             $searchFormDto=new EmployeSearchFormDto();
             $form=$this->createForm(\App\Form\EmployeSearchType::class, $searchFormDto,[
                'method'=>'GET',
                'departement_default'=>$departement,
                'csrf_protection'=>false

             ]);
             $form->handleRequest($request);
             if ( $form->isSubmitted()) {
                     if ($searchFormDto->numero!=null) {
                      $filtre["numero"]=$searchFormDto->numero;
                     }
                      $filtre["departement"]=$searchFormDto->departement;
                      $filtre["isArchived"]=$searchFormDto->isArchived;
                 
             }
            $page=$request->query->get("page",1);
            $offset=($page-1)*$this->getParameter('LIMIT_PAR_PAGE');
            $count =$this->employeRepository->count($filtre);
            $nbrePage=  ceil($count /$this->getParameter('LIMIT_PAR_PAGE'));
          //Envoyer les entities employe
            $employes=$this->employeRepository->findBy($filtre,[
            "id"=>"desc"
          ],$this->getParameter('LIMIT_PAR_PAGE'), $offset);

          $employesDto=EmployeListDto::fromEntities($employes);
          $departemetDto=$departement!=null?DepartementListDto::fromEntitie($departement):null;
         
         return $this->render('employe/list.html.twig', [
            'employes' => $employesDto,
            "departement"=>$departemetDto,
            "nbrePage"=>$nbrePage,
            "pageEncours"=>$page,
            "formSearchEmp"=>$form->createView()
        ]);
    }

     /*
        Creer un Employe ==>POST(name)
     */

     #[Route('/employe/add', name: 'app_employe_add',methods:["GET","POST"])]
    public function save(Request $request,GenerateNumeroService $numService,FileUploaderService $fileUploader, UserPasswordHasherInterface $passwordHasher): Response
     {
        $employe=new Employe();
        $employe->setNumero($numService->generateNumeroCompte());
        $form=$this->createForm(EmployeType::class, $employe);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid()){
          // Prevent duplicate telephone (graceful handling before DB unique constraint triggers)
          $tel = $employe->getTelephone();
          if ($tel) {
             $existing = $this->employeRepository->findOneBy(['telephone' => $tel]);
             if ($existing && $existing->getId() !== $employe->getId()) {
                $form->get('telephone')->addError(new FormError('Ce numéro de téléphone est déjà utilisé.'));
                return $this->render('employe/form.html.twig', [
                   'formEmp' => $form->createView()
                ]);
             }
          }
         // Ensure required User fields are set to avoid DB NOT NULL errors
         if (!$employe->getEmail()) {
            // build a fallback email from the generated numero
            $employe->setEmail(strtolower($employe->getNumero()).'@example.test');
         }
         if (!$employe->getPassword()) {
            // set a default password (hashed)
            $plain = 'ChangeMe123!';
            $hashed = $passwordHasher->hashPassword($employe, $plain);
            $employe->setPassword($hashed);
         }
         if (empty($employe->getRoles())) {
            $employe->setRoles(['ROLE_USER']);
         }

         // Save the entity
         $this->employeRepository->save($employe, true);
         $this->addFlash('success',"Employe ajouté avec succès");
         return $this->redirectToRoute('app_employe_list');
      }

         return $this->render('employe/form.html.twig', [
             'formEmp' => $form->createView()
         ]);
     }
}
