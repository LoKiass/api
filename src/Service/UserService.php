<?php
namespace App\Service;

use App\Service\Database;
use App\Model\UserModel;
use PDO;

class UserService{
    public function __construct(private Database $database){}

    // This function verify the credentiale from the controller to the database, return a bolean
    public function checkUser(string $username, string $password): ?UserModel
{
    $user = $this->getUserByUsername($username);

    if ($user === null || !password_verify($password, $user->get_password())) {
        return null;
    }

    return $user;
}

public function getUserByUsername(string $username): ?UserModel
{
    $pdo = $this->database->getConnection();
    $stmt = $pdo->prepare(
        "SELECT id_user, username, email, passwrd FROM user_table WHERE username = ?"
    );
    $stmt->execute([$username]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        return null; // utilisateur inexistant
    }

    return new UserModel(
        (int) $row['id_user'],
        $row['username'],
        $row['email'],
        $row['passwrd'],
        "",
        "",
    );
}
    
    // In the case one user want to create a acount, we need to verify if his email, or other are already linked to a account
    public function checkIfAccountIsAlreadyLinked(string $email, string $username) : bool{
        $pdo = $this->database->getConnection();
        $stmt = $pdo->prepare("SELECT 1 FROM user_table WHERE email = ? OR username = ?");
        $stmt->execute([$email, $username]);

        $email = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$email){
            return false;
        }
        return true;
    }

    // This function is the result of checking if email and username already exists, we can now create is account with the credential given
    public function createUser(string $email, string $username, string $password) : bool{
        $pdo = $this->database->getConnection();
        $stmt = $pdo->prepare("INSERT INTO user_table (email, username, passwrd) VALUES (?, ?, ?)");
        $result =  $stmt->execute([$email, $username, $password]);

        if ($result){
            return true;
        }
        return false;
    }
}