<?php

namespace App\Service;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\UserRepository;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use App\Service\UploadFileService;
use Doctrine\ORM\Exception\ORMException;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserService
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly UserRepository $userRepository,
        private readonly ValidatorInterface $validator,
        private readonly UploadFileService $upload,
        private readonly UserPasswordHasherInterface $passwordHasher
    ) {}

    public function getUsers(): array
    {
        return $this->userRepository->findAll() ?? [];
    }


    public function getUserById(int $id): ?User
    {
        return $this->userRepository->find($id);
    }

    public function editUser(User $user, ?UploadedFile $file = null): array
    {

        $existingUser = $this->userRepository->findOneBy(["email" => $user->getEmail()]);
        // Vérifier si l'utilisateur rentre un email différent
        if ($existingUser && $existingUser->getId() !== $user->getId()) {

            return ["type" => "danger", "message" => "Le compte " . $user->getEmail() . " existe déja"];
        }

        //Récupération du fichier
        if ($file) {
            try {
                //Appel du service
                $newFilename = $this->upload->upload($file);
                //Set du nom du fichier renommé
                $user->setIcon($newFilename);
            } catch (FileException $e) {
                return ["type" => "warning", "message" => $e->getMessage()];
            }
        }

        $this->em->flush();
        return ["type" => "success", "message" => "Le compte " . $user->getEmail() . " a été modifié"];
    }


    public function create(User $user, ?UploadedFile $file = null): array
    {
        //Setter le nom de l'image
        $user->setIcon('profil.png');

        //Vérifier si le compte n'existe pas déja
        if ($this->userRepository->findOneBy(["email" => $user->getEmail()])) {

            return ["type" => "danger", "message" => "Le compte " . $user->getEmail() . " existe déja"];
        }

        //Erreur de validations
        $errors = $this->validator->validate($user);

        //Test si on a des erreurs de validation
        if (count($errors) > 0) {
            //récupération du premier message d'erreur
            return ["type" => "warning", "message" => $errors[0]->getMessage()];
        }

        //Récupération du fichier
        if ($file) {
            try {
                //Appel du service
                $newFilename = $this->upload->upload($file);
                //Set du nom du fichier renommé
                $user->setIcon($newFilename);
            } catch (FileException $e) {
                return ["type" => "warning", "message" => $e->getMessage()];
            }
        }

        try {
            //persister
            $this->em->persist($user);
            //flush
            $this->em->flush();
        } catch (ORMException $or) {

            return ["type" => "danger", "message" => "Enregistrement impossible"];
        }

        return ["type" => "success", "message" => "Le compte " . $user->getEmail() . " a été ajouté"];
    }

    public function changePassword(User $user,string $plainPassword): void 
    {
        // TODO : hacher le mot de passe avec le hasher injecté.
       $hashPassword = $this->passwordHasher->hashPassword($user, $plainPassword);
        // TODO : affecter le hash à l'entité User.
        $user->setPassword($hashPassword);
        // TODO : enregistrer la modification avec Doctrine.
        $this->em->flush();
    }
}
