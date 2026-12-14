<?php
namespace console\controllers;

use common\models\gii\CompaniesHasUsers;
use common\models\gii\Log;
use Yii;
use yii\console\Controller;
use yii\console\widgets\Table;
use common\models\User;
use common\modules\WflSimpleCryptography\WflSimpleCryptography;

/**
 * Various command line tools
 */
class ToolsController extends Controller
{
    /**
     * Create a new user. Parameters are: Email (required), Password (required), Role (required), Company ID (optional).
     *
     * @param string $email
     * @param string $password
     * @param string $role
     * @param int $companyId
     *
     * @return bool
     * @throws \yii\base\Exception
     * @throws \yii\db\Exception
     * @throws \Exception
     */
    public function actionCreateUser(string $email, string $password, string $role, int $companyId = 0)
    {
        // Trim strings
        $email = strtolower(trim($email));
        $password = trim($password);
        $role = trim($role);

        // Do transaction
        $connection = \Yii::$app->db;
        $transaction = $connection->beginTransaction();

        // Create a new user and set properties
        $user = new User();
        $user->username = WflSimpleCryptography::generateHash($email);
        $user->email = WflSimpleCryptography::encryptData($email, $user->cryptographic_key);
        $user->status = 10;


        // Set password and auth key
        $user->setPassword($password);
        $user->generateAuthKey();

        // Save user
        if (!$user->save()) {
            $transaction->rollBack();
            echo implode(PHP_EOL, $user->getErrorSummary(true)).PHP_EOL;
            return false;
        }

        // Get role
        $auth = Yii::$app->authManager;
        if (!$role = $auth->getRole($role)) {
            $transaction->rollBack();
            echo 'Role not found'.PHP_EOL;
            return false;
        }

        // Assign role
        $auth->assign($role, $user->id);

        // Assign company
        if ($companyId) {
            $assignment = new CompaniesHasUsers;
            $assignment->user_id = $user->id;
            $assignment->company_id = $companyId;
            if (!$assignment->save()) {
                $transaction->rollBack();
                echo 'Could not assign to company.'.PHP_EOL;
                return false;
            }
        }

        // Commit transaction
        $transaction->commit();
        echo 'OK, User created with ID '.$user->id.PHP_EOL;
        return true;
    }

    /**
     * List all users from database in a table
     *
     * @throws \Exception
     */
    public function actionUserList()
    {
        // Get all users
        $users = User::find()->all();

        foreach ($users as $index => $user) {
            if ($user) {
                /** @var $user User */
                $user->decryptUserData();
                $content[] = [
                    'id'       => $user->id,
                    'email'    => $user->getDecryptedEmail(),
                    'firstname' => $user->getDecryptedFirstname(),
                    'lastName' => $user->getDecryptedLastname(),
                    'status' => $user->status,
                    'roles' => $user->getFirstRole()->name
                ];
            }

           
        }

         echo Table::widget([
             'headers' => ['ID', 'E-Mail', 'Vorname', 'Nachname', 'Status', 'Rolle'],
             'rows'    => $content,
         ]);

        
    }


    /**
    * Delete logs. 1000000 till entries.
    *
    * @throws \Exception
    */
    public function actionDeleteLogs()
    {

       //toolbox/calculate-status-from-questionnaire
       //toolbox/calculate-status-from-questionnaire-and-write-in-table
         
        $strVar = 'toolbox/calculate-status-from-questionnaire-and-write-in-tabe';
        $Logs = new Log;
        $rows = (new \yii\db\Query())
             ->from('log')
             ->where(['controller' => 'toolbox/calculate-status-from-questionnaire'])
             ->limit(1000000)
             ->all();
        //$rows->deleteAll();
       // echo " deleted\n"; 

     
        foreach ($rows as $row) 
        {
           echo "entry log id : ".$row['id']." deleted\n"; 
           //var_dump($row);
           //$row->deleteAll();

           \Yii::$app
            ->db
            ->createCommand()
            ->delete('log', ['id' => $row['id']])
            ->execute();
                       
        }
   
        
    }
}
