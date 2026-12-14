<?php


use frontend\assets\ElearningsBackendAsset;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use yii\widgets\Pjax;
use common\models\Elearning;
use common\models\Company;
use common\models\Questionnaire;
use frontend\assets\ElearningsUserAsset;
use frontend\models\SourceMessage;
use frontend\models\Message;
use common\components\MailHelper;
use common\models\File;
use frontend\controllers\UnitTestController;


/***
 *  this is for testing the sendMailFunctions without solving the elearnings.
 * 
 * 
 * 
 */



//usage: http://localhost:8080/unit-test/test

echo "<p>send test sendSuccessMail </p>";

//$elearningModel = Elearning::find()->where([ 'id' => 1])->one();

//Elearning::sendSuccessMail($elearningModel);

/*
echo "<p>send test sendSchulungAgainMailSpecialReminder </p>";

$sendMail = MailHelper::sendSchulungAgainMailReminder([
    'email' => $User->getDecryptedEmail(),
    'salutation' => $User->salutation,
    'firstname' => $User->getDecryptedFirstname(),
    'lastname' => $User->getDecryptedLastname(),
    'companyName' => (isset($companyName)) ? $company->name : '',
    'assignmentModel' => $assignment,
    'elearningModel' => $elearningModel
]);

//echo "<p>send test sendQuestionnairesFinish() </p>";
//Company::sendfinishMail();

//echo "<p>send sendUserlistMail() </p>";

//$questionnaireModel = Elearning::find()->where([ 'id' => 128])->one();
//$helpText = "asdfa";
//Questionnaire::sendhelpMail($questionnaireModel, $helpText, $helpphone="989656");


//sendUserlistMail

/*
echo "<p>check translation </p>";

// get all questionnaires titles and see if it has a translation

$all_questionnaires = new Questionnaire;


$all_questionnaires = Questionnaire::find()->where([ 'status' => 1])->all();

foreach($all_questionnaires as $key => $questionnaireModel) {

    echo "<p> key: ".$key."  id:".$questionnaireModel->id." title: ".$questionnaireModel->title." </p>";
    $translationCategoryTitle = SourceMessage::getTranslationCategory( $questionnaireModel->id, "questionnaire", "title" );
    $translationCategoryIntroduction = SourceMessage::getTranslationCategory( $questionnaireModel->id, "questionnaire", "introduction" );
    $english = Yii::t($translationCategoryTitle, $questionnaireModel->title);
    if ($sourceMessageModel = SourceMessage::find()->where(['category' => $translationCategoryTitle ])->one())
    {
        echo "<p>  --> translation: : ".$key."  id SourceMessage:".$sourceMessageModel->id." title english: ".$english." </p>";
        echo "<p>  --> translation: category title: ".$translationCategoryTitle."   category introduction:".$translationCategoryIntroduction." </p>";
    } if else 

}

*/

//https://inspector.dev/iterate-files-and-directories-in-php-fast-tips/




/*

echo "<p> second approach </p>";


$filesInDb = File::find()->all();


echo "<table style='border=1'>";
echo "<tr>";
echo "<td>id</td>";
echo "<td>file_name</td>";
echo "<td>file_alias</td>";
echo "<td>file_extension</td>";
echo "<td>present??</td>";
echo "</tr>";
foreach ($filesInDb as $key => $file )
{
   
      echo "<tr>";
      echo "<td>".$file->id."</td>";
      echo "<td>".$file->file_name."</td>";
      echo "<td>".$file->file_alias."</td>";
      echo "<td>".$file->file_extension."</td>";
/*
     if (getFilePresent ($file->file_name.".".$file->file_extension))
     {
        $present = "file present";
     } else {
        $present = "file NOT present";
     }

*/
/*
       $result = UnitTestController::getFilePresent ($file->file_name.".".$file->file_extension);

        if ($result)
        {
           $present = "file present";
        } else {
           $present = "file NOT present";
        }

      echo "<td>".$present."</td>";
      echo "</tr>";

   

} // end of foreach

echo "</table>";



*/

/*

echo "<p> --- glob method --- </p>";

$directory = 'C:\laragon_update_ddsc_php\www\dev_ddsc_tool\uploads';  // Replace with the actual directory path
// Extracts files and directories that match a pattern
$items = glob($directory . '/*');
foreach ($items as $item) {
    if (is_file($item)) {
        echo "<p>File: {$item}</p>";
    }
    if (is_dir($item)) {
        echo "</p>Directory: {$item}</p>";
    }
}
// Iterate over directories
$directories = glob($directory . '/*', GLOB_ONLYDIR);
foreach ($directories as $dir) {
    echo "<p>Directory: $dir</p>";
}

echo "<p> --- generator --- </p>";
$directory = 'C:\laragon_update_ddsc_php\www\dev_ddsc_tool\uploads';
// Function that returns yields
function iterateFiles($directory) {
    $files = scandir($directory);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
            $path = $directory . '/' . $file;
            if (is_file($path)) {
                yield $path;
            }
        }
    }
}
//$directory = 'path/to/directory'; // Replace with the actual directory path
$fileGenerator = iterateFiles($directory);
foreach ($fileGenerator as $file) {
    //echo "File: $file\n";
    echo "<p>File: {$file}</p>";
}
*/
/*

echo "<p> 3rd approach </p>";

echo "<table style='border=1'>";
echo "<tr>";
echo "<td>id</td>";
echo "<td>file_name</td>";
echo "<td>file_alias</td>";
echo "<td>file_extension</td>";
echo "<td>present??</td>";
echo "</tr>";

$files = scandir('/');
foreach ($files as $file) {
    if (strpos('to-dlkkl', $file) !== false) {
        //file found
    }
    echo "<p>file name: ".$file."</p>";
}

$result = 0;
$directory = 'C:\laragon_update_ddsc_php\www\dev_ddsc_tool\uploads'; // Replace with the actual directory path
$entries = scandir($directory);
foreach ($entries as $key => $entry) {
    echo "<p>iteration: ".$key."  -  value entry: ".$entry."</p> ";
    if ($entry !== '.' && $entry !== '..') {
        $path = $directory . '/' . $entry;
        if (is_file($path)) {
            echo "<p>File: {$path}</p>";
            $result = 1; //file present;
        } elseif (is_dir($path)) {
            echo "</p>Directory: {$path}</p>";
            echo "<p>load sub directory</p> ";
            $SubDirectory = $path;
            $SubEntries = scandir($SubDirectory);
            foreach ($SubEntries as $SubEntry) {
                echo "<p>path subEntry: ".$SubEntry."</p> ";
                $pathSubEntry = substr( $SubEntry, 0, strlen($SubEntry)-3);
    
                
                if ($fileDB = File::find([ "file_name" => $pathSubEntry])->one())
                {
                    
                    echo "<table>";
                    echo "<tr>";
                    echo "<td> id: ".$fileDB->id."</td>";
                    echo "<td> file_name: ".$fileDB->file_name."</td>";
                    echo "<td> file_alias: ".$fileDB->file_alias."</td>";
                    echo "<td> file_extension".$fileDB->file_extension."</td>";
                    echo "</tr>";
                    echo "</table>";
                }
                else
                {

                    echo "<p> --> path subEntry present in DB.</p> ";
                }

                /*  

                    if ($SubEntry !== '.' && $SubEntry !== '..') {
                    
                    if ($entry !== '.' && $entry !== '..') {
                        if (is_file($path)) {
                            echo "<p>  --> File: {$path}</p>";
                            // is file there:

                            // $filesInDb = Files::find([ file_name => $pathSubEntry] )->one();
                        } elseif (is_dir($path)) {
                            echo "</p> --> Directory: {$path}</p>";
                            //$directory = 'path/to/directory'; // Replace with the actual directory path
                        }        
            
                    }
                } 
                }   //end else
            
            
        }
    }
}
   //return $result;
//echo "</table>";
*/


echo "<p> get all files in files table </p>";

$filesDB = File::find()->all();

echo "<p>//  id;  file_name;  file_alias;  file_extension</p>";
echo "<p> files = [  </p>";
foreach ($filesDB as $fileDB) {

     echo "<p>[ ".$fileDB->id.", "."\"".$fileDB->file_name."\""." , "."\"".$fileDB->file_alias."\""." , "."\"".$fileDB->file_extension."\""." ],</p>";

}
echo "<p> ] -end of files  </p>";

?>

