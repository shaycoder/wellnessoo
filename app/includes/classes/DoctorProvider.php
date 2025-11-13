<?php
require_once("includes/classes/Department.php");
require_once("includes/classes/Speciality.php");
require_once("includes/classes/Branch.php");
require_once("includes/classes/Doctor.php");
class DoctorProvider {

    private $con;
    private $errorArray = array();

    public function __construct($con) {
        $this->con = $con;
    }
    
    public function register($title, $arabic_title, $doc_image, $doc_image_tmp, $doc_image_size, $nm, $a_nm, $spcl, $nlt, $a_nlt, $qf, $a_qf, $expnc, $a_expnc, $lang, $a_lang, $desc, $a_desc, $exprt, $a_exprt, $loc, $sml) {
        $this->validateTitle($title);
        $this->validateArabicTitle($arabic_title);
        $this->validateDocImage($doc_image, $doc_image_tmp, $doc_image_size);
        $this->validateName($nm);
        $this->validateArabicName($a_nm);
        $this->validateSpecialization($spcl);
        $this->validateNationality($nlt);
        $this->validateArabicNationality($a_nlt);
        $this->validateQualification($qf);
        $this->validateArabicQualification($a_qf);
        // $this->validateExperience($expnc);
        $this->validateLanguage($lang);
        $this->validateArabicLanguage($a_lang);
        $this->validateDescription($desc);
        $this->validateArabicDescription($a_desc);
        $this->validateExpertise($exprt);
        $this->validateArabicExpertise($a_exprt);
        $this->validateLocation($loc);
        // $this->validateSocialMediaLink($sml);

        if(empty($this->errorArray)) {
            return $this->insertDoctorDetails($title, $arabic_title, $doc_image, $doc_image_tmp, $nm, $a_nm, $spcl, $nlt, $a_nlt, $qf, $a_qf, $expnc, $a_expnc, $lang, $a_lang, $desc, $a_desc, $exprt, $a_exprt, $loc, $sml);
        }
        else {
            return false;
        }
    }

    public function updateDetails($id, $title, $arabic_title, $doc_image, $doc_image_tmp, $doc_image_size, $nm, $a_nm, $spcl, $nlt, $a_nlt, $qf, $a_qf, $expnc, $a_expnc, $lang, $a_lang, $desc, $a_desc, $exprt, $a_exprt, $loc, $sml) {
        
        $this->validateTitle($title);
        $this->validateArabicTitle($arabic_title);
        $this->validateName($nm);
        $this->validateArabicName($a_nm);
        $this->validateSpecialization($spcl);
        $this->validateNationality($nlt);
        $this->validateArabicNationality($a_nlt);
        $this->validateQualification($qf);
        $this->validateArabicQualification($a_qf);
        // $this->validateExperience($expnc);
        $this->validateLanguage($lang);
        $this->validateArabicLanguage($a_lang);
        $this->validateDescription($desc);
        $this->validateArabicDescription($a_desc);
        $this->validateExpertise($exprt);
        $this->validateArabicExpertise($a_exprt);
        $this->validateLocation($loc);
        // $this->validateSocialMediaLink($sml);

        $spcl = implode(",", $spcl);
        $loc = implode(",", $loc);

        $getOldImage = $this->getDoctor($id);
        $previousDocImage = $getOldImage->getDoctorImage();

        if($doc_image_tmp) {
            $this->validateDocImage($doc_image, $doc_image_tmp, $doc_image_size);
        } else {
            $doc_image = $previousDocImage;
        }

        if(empty($this->errorArray)) {
            if(!empty($doc_image_tmp)) {
                if(file_exists("images/doctor/" . $previousDocImage)) {
                    unlink("images/doctor/" . $previousDocImage);
                }

                $extensionDoc = pathinfo($doc_image, PATHINFO_EXTENSION);
                $doc_image = $id . '-doctor.' . $extensionDoc;

                $targetDoc = "images/doctor/" . basename($doc_image);
                move_uploaded_file($doc_image_tmp, $targetDoc);
            }

            $query = $this->con->prepare("UPDATE doctors SET title=:title, arabic_title=:arabic_title, doctor_image=:doc_image, name=:nm, arabic_name=:a_nm, specialization=:spcl, nationality=:nlt, arabic_nationality=:a_nlt, qualification=:qf, arabic_qualification=:a_qf, experience=:expnc, arabic_experience=:a_expnc, language=:lang, arabic_language=:a_lang, description=:desc, arabic_description=:a_desc, expertise=:exprt, arabic_expertise=:a_exprt, location=:loc, social_media_link=:sml WHERE id=:id");

            $query->bindParam(":title", $title);
            $query->bindParam(":arabic_title", $arabic_title);
            $query->bindParam(":doc_image", $doc_image);
            $query->bindParam(":nm", $nm);
            $query->bindParam(":a_nm", $a_nm);
            $query->bindParam(":spcl", $spcl);
            $query->bindParam(":nlt", $nlt);
            $query->bindParam(":a_nlt", $a_nlt);
            $query->bindParam(":qf", $qf);
            $query->bindParam(":a_qf", $a_qf);
            $query->bindParam(":expnc", $expnc);
            $query->bindParam(":a_expnc", $a_expnc);
            $query->bindParam(":lang", $lang);
            $query->bindParam(":a_lang", $a_lang);
            $query->bindParam(":desc", $desc);
            $query->bindParam(":a_desc", $a_desc);
            $query->bindParam(":exprt", $exprt);
            $query->bindParam(":a_exprt", $a_exprt);
            $query->bindParam(":loc", $loc);
            $query->bindParam(":sml", $sml);
            $query->bindParam(":id", $id);
            return $query->execute();
        }
        else {
            return false;
        }
    }

    public function insertDoctorDetails($title, $arabic_title, $doc_image, $doc_image_tmp, $nm, $a_nm, $spcl, $nlt, $a_nlt, $qf, $a_qf, $expnc, $a_expnc, $lang, $a_lang, $desc, $a_desc, $exprt, $a_exprt, $loc, $sml) {

        $spcl = implode(",", $spcl);
        $loc = implode(",", $loc);

        $query = $this->con->prepare("INSERT INTO doctors (title, arabic_title, doctor_image, name, arabic_name, specialization, nationality, arabic_nationality, qualification, arabic_qualification, experience, arabic_experience, language, arabic_language, description, arabic_description, expertise, arabic_expertise, location, social_media_link) VALUES(:title, :arabic_title, :doc_image, :nm, :a_nm, :spcl, :nlt, :a_nlt, :qf, :a_qf, :expnc, :a_expnc, :lang, :a_lang, :desc, :a_desc, :exprt, :a_exprt, :loc, :sml)");

        $query->bindParam(":title", $title);
        $query->bindParam(":arabic_title", $arabic_title);
        $query->bindParam(":doc_image", $doc_image);
        $query->bindParam(":nm", $nm);
        $query->bindParam(":a_nm", $a_nm);
        $query->bindParam(":spcl", $spcl);
        $query->bindParam(":nlt", $nlt);
        $query->bindParam(":a_nlt", $a_nlt);
        $query->bindParam(":qf", $qf);
        $query->bindParam(":a_qf", $a_qf);
        $query->bindParam(":expnc", $expnc);
        $query->bindParam(":a_expnc", $a_expnc);
        $query->bindParam(":lang", $lang);
        $query->bindParam(":a_lang", $a_lang);
        $query->bindParam(":desc", $desc);
        $query->bindParam(":a_desc", $a_desc);
        $query->bindParam(":exprt", $exprt);
        $query->bindParam(":a_exprt", $a_exprt);
        $query->bindParam(":loc", $loc);
        $query->bindParam(":sml", $sml);
        
        if($query->execute()) {
            $id = $this->con->lastInsertId();

            $extensionDoc = pathinfo($doc_image, PATHINFO_EXTENSION);
            $doc_image = $id . '-doctor.' . $extensionDoc;
            
            $query = $this->con->prepare("UPDATE doctors SET doctor_image=:doc_image WHERE id=:id");
            $query->bindParam(":doc_image", $doc_image);
            $query->bindParam(":id", $id);
            $query->execute();

            $targetDoc = "images/doctor/" . basename($doc_image);
            move_uploaded_file($doc_image_tmp, $targetDoc);
            
            return true;
        } else {
            return false;
        }
    }
    
    private function validateTitle($title) {
        if(empty($title)) {
            array_push($this->errorArray, Constants::$TitleCharacters);
        }
    }

    private function validateArabicTitle($title) {
        if(empty($title)) {
            array_push($this->errorArray, Constants::$TitleArabicCharacters);
        }
    }

    private function validateDocImage($nm, $tmp, $size) {
        if (!file_exists($tmp)) {
            array_push($this->errorArray, Constants::$EmptyDocImage);
            return;
        }

        $allowed_image_extension = array("png","jpg","jpeg","webp");
        // Get image file extension
        $file_extension = pathinfo($nm, PATHINFO_EXTENSION);
        if (!in_array($file_extension, $allowed_image_extension)) {
            array_push($this->errorArray, Constants::$extensionDocImage);
            return;
        }

        if ($size > 300000) {
            array_push($this->errorArray, Constants::$sizeDocImage);
        }
    }

    private function validateName($name) {
        if(empty($name)) {
            array_push($this->errorArray, Constants::$NameCharacters);
        }
    }

    private function validateArabicName($name) {
        if(empty($name)) {
            array_push($this->errorArray, Constants::$NameArabicCharacters);
        }
    }

    private function validateSpecialization($spc) {
        // if(in_array('', $spc)) {
            if(empty($spc)) {
            array_push($this->errorArray, Constants::$SpecializationCharacters);
            return;
        }
        $sanitized_array = array_map( 'intval', $spc );
        if(in_array(0, $sanitized_array)) {
            array_push($this->errorArray, Constants::$ArraySpecializationID);
        }
    }

    private function validateDepartment($dpt) {
        if(empty($dpt)) {
            array_push($this->errorArray, Constants::$DepartmentEmptyCharacters);
        }
    }

    private function validateNationality($nlt) {
        if(empty($nlt)) {
            array_push($this->errorArray, Constants::$NationalityCharacters);
        }
    }

    private function validateArabicNationality($nlt) {
        if(empty($nlt)) {
            array_push($this->errorArray, Constants::$NationalityArabicCharacters);
        }
    }

    private function validateQualification($qf) {
        if(empty($qf)) {
            array_push($this->errorArray, Constants::$QualificationCharacters);
        }
    }

    private function validateArabicQualification($qf) {
        if(empty($qf)) {
            array_push($this->errorArray, Constants::$QualificationArabicCharacters);
        }
    }

    private function validateExperience($exp) {
        if(empty($exp)) {
            array_push($this->errorArray, Constants::$ExperienceCharacters);
        }
    }

    private function validateLanguage($lang) {
        if(empty($lang)) {
            array_push($this->errorArray, Constants::$LanguageCharacters);
        }
    }

    private function validateArabicLanguage($lang) {
        if(empty($lang)) {
            array_push($this->errorArray, Constants::$LanguageArabicCharacters);
        }
    }

    private function validateDescription($lang) {
        if(empty($lang)) {
            array_push($this->errorArray, Constants::$DescriptionCharacters);
        }
    }

    private function validateArabicDescription($lang) {
        if(empty($lang)) {
            array_push($this->errorArray, Constants::$DescriptionArabicCharacters);
        }
    }

    private function validateExpertise($expt) {
        if(empty($expt)) {
            array_push($this->errorArray, Constants::$ExpertiseCharacters);
        }
    }

    private function validateArabicExpertise($expt) {
        if(empty($expt)) {
            array_push($this->errorArray, Constants::$ExpertiseArabicCharacters);
        }
    }

    private function validateLocation($loc) {
        // if(in_array('', $loc)) {
            if(empty($loc)) {
            array_push($this->errorArray, Constants::$LocationCharacters);
            return;
        }
        $sanitized_array = array_map( 'intval', $loc );
        if(in_array(0, $sanitized_array)) {
            array_push($this->errorArray, Constants::$ArrayBranchID);
        }
    }

    private function validateSocialMediaLink($sml) {
        if(empty($sml)) {
            array_push($this->errorArray, Constants::$SocialCharacters);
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

    public function getSpecialityNames($selectedSpeciality = null) {
        $query = $this->con->prepare("SELECT * FROM specialities");
        $query->execute();

        $specialities = array();
        while($row = $query->fetch(PDO::FETCH_ASSOC)) {
            $specialities[] = new Speciality($this->con, $row);
        }
        
        $spc = "";
        foreach($specialities as $speciality) {
            $id = $speciality->getId();
            $name = $speciality->getName();
            $spc .= $this->createSpecialityNameHtml($id, $name, $selectedSpeciality);              
        }

        return $spc;
    }

    public function createSpecialityNameHtml($id, $name, $selectedSpeciality) {
        if($selectedSpeciality) {
            if(in_array($id, $selectedSpeciality)) {
                $selected = 'selected';
            } else {
                $selected = '';
            }
        } else {
            $selected = '';
        }
        return "
            <option $selected value='$id'>$name</option>
        ";
    }

    public function getBranchNames($selectedBranch = null) {
        $query = $this->con->prepare("SELECT * FROM branches");
        $query->execute();

        $branches = array();
        while($row = $query->fetch(PDO::FETCH_ASSOC)) {
            $branches[] = new Branch($this->con, $row);
        }
        
        $br = "";
        foreach($branches as $branch) {
            $id = $branch->getId();
            $name = $branch->getName();
            $br .= $this->createBranchNameHtml($id, $name, $selectedBranch);              
        }

        return $br;
    }

    public function createBranchNameHtml($id, $name, $selectedBranch) {
        if($selectedBranch) {
            if(in_array($id, $selectedBranch)) {
                $selected = 'selected';
            } else {
                $selected = '';
            }
        } else {
            $selected = '';
        }
        return "
            <option $selected value='$id'>$name</option>
        ";
    }

    public function deleteDetails($id) {
        $getOldImage = $this->getDoctor($id);
        $previousDocImage = $getOldImage->getDoctorImage();

        $query = $this->con->prepare("DELETE FROM doctors WHERE id=:id");
        $query->bindParam(":id", $id);

        if($query->execute()) {
            if(file_exists("images/doctor/" . $previousDocImage)) {
                unlink("images/doctor/" . $previousDocImage);
            }
        }
        return true;
    }

    public function allDoctors() {
        $query = $this->con->prepare("SELECT * FROM doctors");
        $query->execute();

        $doctors = array();
        while($row = $query->fetch(PDO::FETCH_ASSOC)) {
            $doctors[] = new Doctor($this->con, $row);
        }
        
        $dpt = "";
        $count = 0;
        foreach($doctors as $doctor) {
            $count++;
            $id = $doctor->getId();
            $title = $doctor->gettitle();
            $name = $doctor->getName();
            $docImage = $doctor->getDoctorImage();
            $expertise = $doctor->getExpertise();
            $dpt .= $this->createDoctorHtml($id, $title, $name, $docImage, $expertise, $count);              
        }

        return $dpt;
    }

    public function getDoctor($id) {
        $query = $this->con->prepare("SELECT * FROM doctors WHERE id=:id");
        $query->bindParam(":id", $id);
        $query->execute();

        $row = $query->fetch(PDO::FETCH_ASSOC);
        $doctor = new Doctor($this->con, $row);

        return $doctor;
    }

    public function createDoctorHtml($id, $title, $name, $docImage, $expertise, $count) {
        return "
            <tr>
                <td><i class='fab fa-angular fa-lg text-danger me-3'></i> <strong>$count</strong></td>
                <td>$title $name</td>
                <td>
                    <img src='images/doctor/$docImage' alt='Avatar' class='rounded-circle' width='100' height='100' />
                </td>
                <td>
                    $expertise
                </td>
                <td>
                    <div class='dropdown'>
                    <button type='button' class='btn p-0 dropdown-toggle hide-arrow' data-bs-toggle='dropdown'>
                        <i class='bx bx-dots-vertical-rounded'></i>
                    </button>
                    <div class='dropdown-menu'>
                        <a class='dropdown-item' href='edit-doctor.php?id=$id'
                        ><i class='bx bx-edit-alt me-1'></i> Edit</a
                        >
                        <a class='dropdown-item' href='delete-doctor.php?id=$id'
                        onclick='javascript:checkDelete($(this));return false;'><i class='bx bx-trash me-1'></i> Delete</a>
                    </div>
                    </div>
                </td>
            </tr>
        ";
    }
}
?>