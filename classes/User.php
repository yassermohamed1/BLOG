<?php
class User
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function register($name, $email, $password)
    {
        $errors = [];


        if (empty($name)) {
            $errors[] = "Please enter your name";
        }
        if (empty($email)) {
            $errors[] = "Please enter your email";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Please enter a valid email";
        }
        if (empty($password)) {
            $errors[] = "Please enter your password";
        }

        if (empty($errors)) {
            $stm = $this->pdo->prepare("SELECT COUNT(*) FROM user WHERE username = :username AND email = :email");
            $stm->execute([":username" => $name, ":email" => $email]);
            $count = $stm->fetchColumn();

            if ($count > 0) {
                $errors[] = "Username and email already exist";
            }
        }


        if (empty($errors)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->pdo->prepare("INSERT INTO user (username, email, password) VALUES (:name, :email, :password)");
            $stmt->execute([":name" => $name, ":email" => $email, ":password" => $hash]);
            return true;
        } else {
            return $errors;
        }
    }

    public function login($email, $password)
    {
        $stm = $this->pdo->prepare("SELECT * FROM user WHERE email = :email");
        $stm->execute([":email" => $email]);
        $user = $stm->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["username"];
            $_SESSION["user_email"] = $user["email"];
            return true; // خلي الـ redirect خارج الدالة
        } else {
            return "The email or password is incorrect";
        }
    }
}
