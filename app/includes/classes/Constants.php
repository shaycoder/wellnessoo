<?php
class Constants {
    public static $firstNameCharacters = "Your first name must be between 2 and 25 characters";
    public static $lastNameCharacters = "Your last name must be between 2 and 25 characters";
    public static $usernameCharacters = "Username cannot be empty";
    public static $passwordCharacters = "Password cannot be empty";
    public static $usernameTaken = "This username already exists";
    public static $departmentCharacters = "Department must be between 5 and 50 characters";
    public static $departmentTaken = "This department already exists";
    public static $emailsDoNotMatch = "Your emails do not match";
    public static $emailInvalid = "Please enter a valid email address";
    public static $emailTaken = "This email is already in use";
    public static $passwordsDoNotMatch = "Your passwords do not match";
    public static $passwordNotAlphanumeric = "Your password can only contain letters and numbers";
    public static $passwordLength = "Your password must be between 5 and 30 characters";

    public static $loginFailed = "Your username or password was incorrect";

    public static $passwordIncorrect = "Incorrect password";

    public static $TitleCharacters = "Title cannot be empty";
    public static $EmptyDocImage = "Image cannot be empty";
    public static $extensionDocImage = "Only png, jpg and jpeg files allowed";
    public static $sizeDocImage = "Image size exceeds 300kb";
    public static $EmptySpcImage = "Image cannot be empty";
    public static $extensionSpcImage = "Only png, jpg, jpeg and webp files allowed";
    public static $sizeSpcImage = "Image size exceeds 300kb";

    public static $NameCharacters = "Name cannot be empty";
    public static $SpecializationCharacters = "Specialization cannot be empty";
    public static $DepartmentEmptyCharacters = "Department cannot be empty";
    public static $NationalityCharacters = "Nationality cannot be empty";
    public static $QualificationCharacters = "Qualification cannot be empty";
    public static $ExperienceCharacters = "Experience cannot be empty";
    public static $LanguageCharacters = "Language cannot be empty";
    public static $DescriptionCharacters = "Description cannot be empty";
    public static $ExpertiseCharacters = "Expertise cannot be empty";
    public static $LocationCharacters = "Location cannot be empty";
    public static $SocialCharacters = "Social media link cannot be empty";

    public static $SubSpecialityCharacters = "Sub Speciality cannot be empty";
    public static $SubSpecialityDescriptionCharacters = "Sub Speciality Description cannot be empty";

    // Branches
    public static $FaxCharacters = "Fax cannot be empty";
    public static $POBoxCharacters = "P.O.Box cannot be empty";
    public static $TimingCharacters = "Timing cannot be empty";
    public static $URLCharacters = "URL cannot be empty";
    public static $ServicesCharacters = "Services cannot be empty";
    public static $ShortNameCharacters = "Short name cannot be empty";

    // Packages
    public static $PriceCharacters = "Price cannot be empty";
    public static $StartDateCharacters = "Start Date cannot be empty";
    public static $EndDateCharacters = "End Date cannot be empty";
    public static $ClinicCharacters = "Clinic cannot be empty";
    public static $EmptyImage = "Image cannot be empty";
    public static $extensionImage = "Only png, jpg, jpeg and webp files allowed";
    public static $sizeImage = "Image size exceeds 300kb";
    public static $TypeCharacters = "Type cannot be empty";

    // Settings
    public static $LandlineCharacters = "Landline cannot be empty";
    public static $PhoneCharacters = "Phone cannot be empty";
    public static $EmailCharacters = "Email cannot be empty";
    public static $FacebookCharacters = "Facebook cannot be empty";
    public static $LinkedInCharacters = "LinkedIn cannot be empty";
    public static $InstagramCharacters = "Instagram cannot be empty";
    public static $WhatsAppCharacters = "WhatsApp cannot be empty";
    public static $EmptyLogoImage = "Logo cannot be empty";
    public static $extensionLogoImage = "Only png, jpg and jpeg files allowed";
    public static $sizeLogoImage = "Logo size exceeds 300kb";
    public static $YouTubeCharacters = "YouTube cannot be empty";
    public static $MOHCharacters = "MOH Number cannot be empty";

    // Video
    public static $EmptyVideo = "Video cannot be empty";
    public static $extensionVideo = "Only mp4, webm, mpeg, mov and flv files allowed";
    public static $sizeVideo = "Video size exceeds 10 mb";

    public static $EmptyFilepath = "Banner video one cannot be empty";
    public static $extensionFilepath = "Only mp4, webm, mpeg, mov and flv files allowed";
    public static $sizeFilepath = "Video size exceeds 3 mb";

    public static $EmptyFilepathTwo = "Banner video two cannot be empty";
    public static $extensionFilepathTwo = "Only mp4, webm, mpeg, mov and flv files allowed";
    public static $sizeFilepathTwo = "Video size exceeds 3 mb";

    // Job
    public static $PostedDateCharacters = "Posted Date cannot be empty";

    // Blog
    public static $CategoryCharacters = "Category cannot be empty";
    public static $extensionImageWebp = "Only webp file allowed";

    // Career
    public static $SubHeadingCharacters = "Sub Heading cannot be empty";
    public static $SubHeadingDescriptionCharacters = "Sub Heading Description cannot be empty";
    public static $HeadingCharacters = "Heading cannot be empty";
    public static $HeadingDescriptionCharacters = "Heading Description cannot be empty";

    // Director
    public static $extensionGMImage = "Only png, jpg and jpeg files allowed";
    public static $sizeGMImage = "Logo size exceeds 300kb";
    public static $EmptyChairmanImage = "Image cannot be empty";
    public static $EmptyGMImage = "GM Image cannot be empty";

    // About
    public static $extensionSecondImage = "Only png, jpg and jpeg files allowed";
    public static $sizeSecondImage = "Second Image size exceeds 300kb";
    public static $SecondTitleCharacters = "Second Title cannot be empty";
    public static $ThirdTitleCharacters = "Third Title cannot be empty";
    public static $FourthTitleCharacters = "Fourth Title cannot be empty";
    public static $MissionTitleCharacters = "Mission title cannot be empty";
    public static $MissionDetailCharacters = "Mission details cannot be empty";
    public static $VisionTitleCharacters = "Vision title cannot be empty";
    public static $VisionDetailCharacters = "Vision details cannot be empty";
    public static $ValuesTitleCharacters = "Values Title cannot be empty";
    public static $ValuesDetailCharacters = "Values details cannot be empty";
    public static $extensionLastImage = "Only png, jpg and jpeg files allowed";
    public static $sizeLastImage = "Last Image size exceeds 300kb";
    public static $EmptySecondImage = "Second Image cannot be empty";
    public static $EmptyLastImage = "Last Image cannot be empty";

    public static $AddressCharacters = "Address cannot be empty";

    // New Speciality
    public static $EmptyBanner = "Banner cannot be empty";
    public static $extensionBanner = "Only png, jpg, jpeg and webp files allowed";
    public static $sizeBanner = "Banner size exceeds 300kb";
    public static $QuestionOneCharacters = "Question 1 cannot be empty";
    public static $AnswerOneCharacters = "Answer 1 cannot be empty";
    public static $QuestionTwoCharacters = "Question 2 cannot be empty";
    public static $AnswerTwoCharacters = "Answer 2 cannot be empty";
    public static $QuestionThreeCharacters = "Question 3 cannot be empty";
    public static $AnswerThreeCharacters = "Answer 3 cannot be empty";

    public static $BranchCharacters = "Branch cannot be empty";

    // Arabic
    public static $DepartmentEmptyArabicCharacters = "Department Arabic cannot be empty";
    public static $LocationArabicCharacters = "Location Arabic cannot be empty";
    public static $TitleArabicCharacters = "Title Arabic cannot be empty";
    public static $DescriptionArabicCharacters = "Description Arabic cannot be empty";
    public static $NameArabicCharacters = "Name Arabic cannot be empty";
    public static $AddressArabicCharacters = "Address Arabic cannot be empty";
    public static $ShortNameArabicCharacters = "Short name Arabic cannot be empty";

    // Career Arabic
    public static $SubHeadingArabicCharacters = "Sub Heading Arabic cannot be empty";
    public static $SubHeadingDescriptionArabicCharacters = "Sub Heading Description Arabic cannot be empty";
    public static $HeadingArabicCharacters = "Heading Arabic cannot be empty";
    public static $HeadingDescriptionArabicCharacters = "Heading Description Arabic cannot be empty";

    // About Arabic
    public static $SecondTitleArabicCharacters = "Second Title Arabic cannot be empty";
    public static $ThirdTitleArabicCharacters = "Third Title Arabic cannot be empty";
    public static $FourthTitleArabicCharacters = "Fourth Title Arabic cannot be empty";
    public static $MissionTitleArabicCharacters = "Mission title Arabic cannot be empty";
    public static $MissionDetailArabicCharacters = "Mission details Arabic cannot be empty";
    public static $VisionTitleArabicCharacters = "Vision title Arabic cannot be empty";
    public static $VisionDetailArabicCharacters = "Vision details Arabic cannot be empty";
    public static $ValuesTitleArabicCharacters = "Values Title Arabic cannot be empty";
    public static $ValuesDetailArabicCharacters = "Values details Arabic cannot be empty";

    // Doctor
    public static $SpecializationArabicCharacters = "Specialization Arabic cannot be empty";
    public static $NationalityArabicCharacters = "Nationality Arabic cannot be empty";
    public static $QualificationArabicCharacters = "Qualification Arabic cannot be empty";
    public static $ExperienceArabicCharacters = "Experience Arabic cannot be empty";
    public static $LanguageArabicCharacters = "Language Arabic cannot be empty";
    public static $ExpertiseArabicCharacters = "Expertise Arabic cannot be empty";

    public static $EmptyIcon = "Icon cannot be empty";
    public static $extensionIcon = "Only png, jpg, jpeg and webp files allowed";
    public static $sizeIcon = "Icon size exceeds 300kb";

    public static $ArraySpecializationID = "Specialization value is not valid";
    public static $ArrayBranchID = "Location value is not valid";

    // Home
    public static $SecondDescriptionCharacters = "Second Description cannot be empty";
    public static $ThirdDescriptionCharacters = "Third Description cannot be empty";
    public static $SecondDescriptionArabicCharacters = "Second Description Arabic cannot be empty";
    public static $ThirdDescriptionArabicCharacters = "Third Description Arabic cannot be empty";
    public static $extensionThirdImage = "Only png, jpg and jpeg files allowed";
    public static $sizeThirdImage = "Third Image size exceeds 300kb";
    public static $EmptyThirdImage = "Third Image cannot be empty";

    public static $SatisfiedPatientsCharacters = "Satisfied Patients cannot be empty";
    public static $HealthDepartmentCharacters = "Health Department cannot be empty";
    public static $FacilitiesCharacters = "Facilities cannot be empty";
    public static $InsurancePartnersCharacters = "Insurance Partners Arabic cannot be empty";
}
?>