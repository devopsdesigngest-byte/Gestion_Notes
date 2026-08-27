<?php

namespace App\Core;

class Validator
{
    public static function required(
        string $value,
        string $key,
        array &$errors,
        string $message = 'Champ obligatoire'
    ): bool {
        if (trim($value) === '') {
            $errors[$key] = $message;
            return false;
        }

        return true;
    }

    public static function email(
        string $value,
        string $key,
        array &$errors,
        bool $required = true,
        string $message = 'Email invalide'
    ): bool {
        if (!$required && trim($value) === '') {
            return true;
        }

        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $errors[$key] = $message;
            return false;
        }

        return true;
    }

    public static function positive(
        string $value,
        string $key,
        array &$errors,
        string $message = 'La valeur doit être positive'
    ): bool {
        if (!is_numeric($value) || $value < 0) {
            $errors[$key] = $message;
            return false;
        }

        return true;
    }

    public static function password(
        string $value,
        string $key,
        array &$errors,
        int $min = 4,
        string $message = 'Mot de passe trop court'
    ): bool {
        if (strlen($value) < $min) {
            $errors[$key] = $message;
            return false;
        }

        return true;
    }

    public static function file(
        array $file,
        string $key,
        array &$errors,
        bool $required = true,
        array $extensions = ['pdf', 'jpg', 'jpeg', 'png'],
        int $maxSize = 5242880
    ): bool {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            if ($required) {
                $errors[$key] = 'Fichier obligatoire';
                return false;
            }

            return true;
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[$key] = 'Erreur lors de l’envoi du fichier';
            return false;
        }

        if ($file['size'] > $maxSize) {
            $errors[$key] = 'Fichier trop volumineux';
            return false;
        }

        $extension = strtolower(
            pathinfo($file['name'], PATHINFO_EXTENSION)
        );

        if (!in_array($extension, $extensions, true)) {
            $errors[$key] = 'Format de fichier non autorisé';
            return false;
        }

        return true;
    }

    public static function clean(string $value): string
    {
        return htmlspecialchars(
            trim($value),
            ENT_QUOTES,
            'UTF-8'
        );
    }
}























// $required = function (array &$errors, string $message = "Champ obligatoire", string $value ,string $key) : void{
//     if(empty($value)){
//         $errors[$key]["required"] = $message ;
//     }
// };
// $required = function (array &$errors, string $message , string $value ,string $key) : void{
//     if(empty($value)){
//         $errors[$key] = $message ;
//     }
// };

// function unique(array $datas, string $value, array &$errors, string $smsError = "Ce champ est obligatoire", string $key = 'libelle') : void{
//     foreach ($datas as $data) {
//         if ($data[$key] === $value) {
//             $errors[$key]['unique'] = $errorUnique;
//         }
//     }
// }
// function unique(string $value, string $key, array $datas, array &$errors, bool $required = true, string $smsError = "Ce champ est obligatoire") : void {
//     if (!$required){
//         foreach ($datas as $data) {
//             if ($data[$key] == $value){
//                 $errors[$key] = $smsError;
//                 break;
//             }
//         }
//     }
// }
// function unique(string $value, string $keyError, array $data, array &$errors, string $smsErrors = "Ce champ doit etre unique") : void {
//     if(in_array($value, $data)){
//         $errors[$keyError] = $smsErrors;
//     }
// }
// $unique = function (array $datas,array &$errors,string $message , string $value ,string $key) : void {
//    if(in_array($value , $datas)){
//      $errors[$key]["unique"] = $message;
//    }
// };
// $unique = function (array &$errors,array $datas,string $value,string $key,string $message ): int {
//     foreach($datas as $index => $data){
//         if($data[$key] == $value){
//             return $index;
//         }
//     } 
//     $errors[$key]["isExiste"]= $message ;
//     return -1;
// };

