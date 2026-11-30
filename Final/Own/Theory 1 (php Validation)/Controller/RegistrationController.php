<?php

function validateName($Name)
{
    if($Name == "")
        {
            return "Name Required";
        }   
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name))
        {
            return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
        }
    return "";
}


function validateEmail($Email)
{
    if($Email== "")
        {
            return "Email Is Required";
        }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
        {
            return "Enter a Valid Email Address";
        }
    return "";
}

function validateWebsite($Website)
{
    if($Website== "")
    {
        return "";
    }
    if(!filter_var($Website, FILTER_VALIDATE_URL))
    {
        return "Enter a valid website URL";
    }

    return "";
}

function validateComment($Comment)
{
    if($Comment== "")
    {
        return "";
    }
    if(strlen($Comment) > 500)    
    {
        return "Comment must not be more than 500 characters";
    }

    return "";
}

function validateGender($Gender)
{
    if($Gender== "")
    {
        return "Gender Is Required";
    }
    return "";
}



$Name = $Email = $Website = $Comment = $Gender = "";
$NameError = $EmailError = $WebsiteError = $CommentError = $GenderError = "";


if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $Name = trim($_POST["Name"] ?? "");
        $Email = trim($_POST["Email"] ?? "");
        $Website = trim($_POST["Website"] ?? "");
        $Comment = trim($_POST["Comment"] ?? "");
        $Gender = trim($_POST["Gender"] ?? "");
        $NameError = validateName($Name);
        $EmailError = validateEmail($Email);
        $WebsiteError = validateWebsite($Website);
        $CommentError = validateComment($Comment);
        $GenderError = validateGender($Gender);

        if($NameError == "" && $EmailError == "" && $WebsiteError == "" && $CommentError == "" && $GenderError == "")
            {
                header("Location: Login.php");
                exit();
            }
    }
?>
