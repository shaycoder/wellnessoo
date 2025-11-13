<?php
class Doctor {

    private $con, $sqlData;

    public function __construct($con, $input) {
        $this->con = $con;

        if(is_array($input)) {
            $this->sqlData = $input;
        }
        else {
            $query = $this->con->prepare("SELECT * FROM doctors");
            $query->execute();

            $this->sqlData = $query->fetch(PDO::FETCH_ASSOC);
        }
    }

    public function getId() {
        return $this->sqlData["id"];
    }

    public function getTitle() {
        return ucfirst($this->sqlData["title"]);
    }

    public function getArabicTitle() {
        return $this->sqlData["arabic_title"];
    }

    public function getDoctorImage() {
        return $this->sqlData["doctor_image"] ?? '';
    }

    public function getName() {
        return $this->sqlData["name"];
    }

    public function getArabicName() {
        return $this->sqlData["arabic_name"];
    }

    public function getSpecialization() {
        return $this->sqlData["specialization"];
    }

    public function getNationality() {
        return $this->sqlData["nationality"];
    }

    public function getArabicNationality() {
        return $this->sqlData["arabic_nationality"];
    }

    public function getQualification() {
        return $this->sqlData["qualification"];
    }

    public function getArabicQualification() {
        return $this->sqlData["arabic_qualification"];
    }

    public function getExperience() {
        return $this->sqlData["experience"];
    }

    public function getArabicExperience() {
        return $this->sqlData["arabic_experience"];
    }

    public function getLanguage() {
        return $this->sqlData["language"];
    }

    public function getArabicLanguage() {
        return $this->sqlData["arabic_language"];
    }

    public function getDescription() {
        return $this->sqlData["description"];
    }

    public function getArabicDescription() {
        return $this->sqlData["arabic_description"];
    }

    public function getExpertise() {
        return $this->sqlData["expertise"];
    }

    public function getArabicExpertise() {
        return $this->sqlData["arabic_expertise"];
    }

    public function getLocation() {
        return $this->sqlData["location"];
    }

    public function getSocialMediaLink() {
        return $this->sqlData["social_media_link"];
    }
}
?>