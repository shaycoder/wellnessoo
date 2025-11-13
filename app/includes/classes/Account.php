<?php
class Account {

    private $con;
    private $errorArray = array();

    public function __construct($con) {
        $this->con = $con;
    }

    public static function isLoggedIn() {
        return isset($_SESSION["userLoggedIn"]);
    }

    public function login($un, $pw) {
        $pw = hash("sha512", $pw);

        $query = $this->con->prepare("SELECT * FROM users WHERE username=:un AND password=:pw");
        $query->bindParam(":un", $un);
        $query->bindParam(":pw", $pw);

        $query->execute();

        if($query->rowCount() == 1) {
            return true;
        }
        else {
            array_push($this->errorArray, Constants::$loginFailed);
            return false;
        }
    }

    public function updateDetails($un, $pw) {
        $this->checkUsername($un);
        $this->validatePassword($pw);        

        if(empty($this->errorArray)) {
            $query = $this->con->prepare("UPDATE users SET username=:un, password=:pw WHERE id=:id");
            $query->bindParam(":un", $un);
            $pw = hash("sha512", $pw);
            $id = 1;    
            $query->bindParam(":pw", $pw);
            $query->bindParam(":id", $id);

            return $query->execute();
        }
        else {
            return false;
        }
    }

    public function getUsername() {
        $id = 1;
        $query = $this->con->prepare("SELECT username FROM users WHERE id=:id");
        $query->bindParam(":id", $id);
        $query->execute();
        return $query->fetchColumn();
    }

    private function validateUsername($un) {
        if(empty($un)) {
            array_push($this->errorArray, Constants::$usernameCharacters);
            return;
        }

        $query = $this->con->prepare("SELECT username FROM users WHERE username=:un");
        $query->bindParam(":un", $un);
        $query->execute();

        if($query->rowCount() != 0) {
            array_push($this->errorArray, Constants::$usernameTaken);
        }

    }

    private function checkUsername($un) {
        if(empty($un)) {
            array_push($this->errorArray, Constants::$usernameCharacters);
        }
    }

    private function validatePassword($pw) {
        if(empty($pw)) {
            array_push($this->errorArray, Constants::$passwordCharacters);
        }
    }
    
    public function getError($error) {
        if(in_array($error, $this->errorArray)) {
            return "<span class='errorMessage'>$error</span>";
        }
    }

    public function getFirstError() {
        if(!empty($this->errorArray)) {
            return $this->errorArray[0];
        }
        else {
            return "";
        }
    }

}
?>