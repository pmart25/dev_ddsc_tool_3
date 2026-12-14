<?php
namespace console\controllers;

use Yii;
use yii\console\Controller;
use common\models\User;

/**
 * Auth controller
 * Setup auth items
 */
class AuthController extends Controller
{
    /** @var $auth \yii\rbac\Item Can administrate everything */
    private $superadmin;

    /** @var $auth \yii\rbac\Item Aka the lawyer, who created questions and possible answers */
    private $admin;

    /** @var $auth \yii\rbac\Item Aka the privacy consultant, who assigns the questionnaires to users */
    private $moderator;

    /** @var $auth \yii\rbac\Item Actually answers the questionnaires */
    private $user;

    /** @var $auth \yii\rbac\ManagerInterface */
    private $auth;

    /**
     * Install all roles and make them available for later usage
     *
     * @throws \Exception
     */
    public function init()
    {
        $this->auth = Yii::$app->authManager;

        if (!$this->user = $this->auth->getRole(User::ROLE_USER)) {
            $this->user = $this->auth->createRole(User::ROLE_USER);
            $this->user->description = 'Benutzer';
            $this->auth->add($this->user);
        }

        if (!$this->moderator = $this->auth->getRole(User::ROLE_MODERATOR)) {
            $this->moderator = $this->auth->createRole(User::ROLE_MODERATOR);
            $this->moderator->description = 'Moderator';
            $this->auth->add($this->moderator);
        }

        if (!$this->admin = $this->auth->getRole(User::ROLE_ADMIN)) {
            $this->admin = $this->auth->createRole(User::ROLE_ADMIN);
            $this->admin->description = 'Admin';
            $this->auth->add($this->admin);
        }

        if (!$this->superadmin = $this->auth->getRole(User::ROLE_SUPERADMIN)) {
            $this->superadmin = $this->auth->createRole(User::ROLE_SUPERADMIN);
            $this->superadmin->description = 'Super Admin';
            $this->auth->add($this->superadmin);

            // Give superadmin all rights of admin
            $this->auth->addChild($this->superadmin, $this->admin);
        }
    }

    /**
     * Permissions for Companies controller
     *
     * @throws \Exception
     */
    public function actionUsers()
    {
        // Create permissions
        $listUser = $this->auth->createPermission('listUser');
        $listUser->description = 'Benutzer auflisten';
        $this->auth->add($listUser);

        $viewUser = $this->auth->createPermission('viewUser');
        $viewUser->description = 'Benutzer anzeigen';
        $this->auth->add($viewUser);

        $createUser = $this->auth->createPermission('createUser');
        $createUser->description = 'Benutzer anlegen';
        $this->auth->add($createUser);

        $updateUser = $this->auth->createPermission('updateUser');
        $updateUser->description = 'Benutzer bearbeiten';
        $this->auth->add($updateUser);

        $deleteUser = $this->auth->createPermission('deleteUser');
        $deleteUser->description = 'Benutzer löschen';
        $this->auth->add($deleteUser);

        $changeIdentity = $this->auth->createPermission('changeIdentity');
        $changeIdentity->description = 'Unternehmen wechseln';
        $this->auth->add($changeIdentity);

        // Assign permissions to roles
        $this->auth->addChild($this->superadmin, $listUser);
        $this->auth->addChild($this->superadmin, $viewUser);
        $this->auth->addChild($this->superadmin, $createUser);
        $this->auth->addChild($this->superadmin, $updateUser);
        $this->auth->addChild($this->superadmin, $deleteUser);
        $this->auth->addChild($this->superadmin, $changeIdentity);

        $this->auth->addChild($this->admin, $changeIdentity);
        $this->auth->addChild($this->admin, $listUser);
        $this->auth->addChild($this->admin, $viewUser);
        $this->auth->addChild($this->admin, $createUser);
        $this->auth->addChild($this->admin, $updateUser);
        $this->auth->addChild($this->admin, $deleteUser);
        $this->auth->addChild($this->admin, $changeIdentity);


        $this->auth->addChild($this->moderator, $listUser);
        $this->auth->addChild($this->moderator, $viewUser);
        $this->auth->addChild($this->moderator, $createUser);
        $this->auth->addChild($this->moderator, $updateUser);
        $this->auth->addChild($this->moderator, $deleteUser);
    }

    /**
     * Assigns initial user roles and permissions
     *
     * @throws \Exception
     */
    public function actionUserRoleAssignment()
    {
        // Create permissions
        $assignAdmin = $this->auth->getPermission('assignAdmin');
        if (!$assignAdmin) {
            $assignAdmin = $this->auth->createPermission('assignAdmin');
            $assignAdmin->description = 'Admin-Rolle zuweisen';
            $this->auth->add($assignAdmin);
        }

        // assign moderator
        $assignModerator = $this->auth->getPermission('assignModerator');
        if (!$assignModerator) {
            $assignModerator = $this->auth->createPermission('assignModerator');
            $assignModerator->description = 'Moderator-Rolle zuweisen';
            $this->auth->add($assignModerator);
        }

        // assign user
        $assignUser = $this->auth->getPermission('assignUser');
        if (!$assignUser) {
            $assignUser = $this->auth->createPermission('assignUser');
            $assignUser->description = 'Benutzer-Rolle zuweisen';
            $this->auth->add($assignUser);
        }

        // Assign permissions to roles
        $this->auth->addChild($this->superadmin, $assignAdmin);

        $this->auth->addChild($this->moderator, $assignModerator);
        $this->auth->addChild($this->moderator, $assignUser);
    }


    /**
     * Permissions for Companies controller
     *
     * @throws \Exception
     */
    public function actionCompanies()
    {
        // Create permissions
        $listCompany = $this->auth->createPermission('listCompany');
        $listCompany->description = 'Unternehmen auflisten';
        $this->auth->add($listCompany);

        $viewCompany = $this->auth->createPermission('viewCompany');
        $viewCompany->description = 'Unternehmen anzeigen';
        $this->auth->add($viewCompany);

        $createCompany = $this->auth->createPermission('createCompany');
        $createCompany->description = 'Unternehmen anlegen';
        $this->auth->add($createCompany);

        $updateCompany = $this->auth->createPermission('updateCompany');
        $updateCompany->description = 'Unternehmen bearbeiten';
        $this->auth->add($updateCompany);

        $deleteCompany = $this->auth->createPermission('deleteCompany');
        $deleteCompany->description = 'Unternehmen löschen';
        $this->auth->add($deleteCompany);

        // Assign permissions to roles
        $this->auth->addChild($this->superadmin, $listCompany);
        $this->auth->addChild($this->superadmin, $viewCompany);
        $this->auth->addChild($this->superadmin, $createCompany);
        $this->auth->addChild($this->superadmin, $updateCompany);
        $this->auth->addChild($this->superadmin, $deleteCompany);

        $this->auth->addChild($this->admin, $listCompany);
        $this->auth->addChild($this->admin, $viewCompany);
        $this->auth->addChild($this->admin, $createCompany);
        $this->auth->addChild($this->admin, $updateCompany);
    }

    /**
     * Permissions for questionnaires controller
     *
     * @throws \Exception
     */
    public function actionQuestionnaires()
    {
        // Create permissions
        $listQuestionnaire = $this->auth->createPermission('listQuestionnaire');
        $listQuestionnaire->description = 'Fragebogen auflisten';
        $this->auth->add($listQuestionnaire);

        $viewQuestionnaire = $this->auth->createPermission('viewQuestionnaire');
        $viewQuestionnaire->description = 'Fragebogen anzeigen';
        $this->auth->add($viewQuestionnaire);

        $createQuestionnaire = $this->auth->createPermission('createQuestionnaire');
        $createQuestionnaire->description = 'Fragebogen anlegen';
        $this->auth->add($createQuestionnaire);

        $updateQuestionnaire = $this->auth->createPermission('updateQuestionnaire');
        $updateQuestionnaire->description = 'Fragebogen bearbeiten';
        $this->auth->add($updateQuestionnaire);

        $deleteQuestionnaire = $this->auth->createPermission('deleteQuestionnaire');
        $deleteQuestionnaire->description = 'Fragebogen löschen';
        $this->auth->add($deleteQuestionnaire);

        $assignQuestionnaire = $this->auth->createPermission('assignQuestionnaire');
        $assignQuestionnaire->description = 'Fragebogen einem Mitarbeiter zuweisen';
        $this->auth->add($assignQuestionnaire);

        $viewDraftQuestionnaire = $this->auth->createPermission('viewDraftQuestionnaire');
        $viewDraftQuestionnaire->description = 'Fragebogen Entwurf ansehen';
        $this->auth->add($viewDraftQuestionnaire);

        // Assign permissions to roles
        $this->auth->addChild($this->admin, $listQuestionnaire);
        $this->auth->addChild($this->admin, $viewQuestionnaire);
        $this->auth->addChild($this->admin, $createQuestionnaire);
        $this->auth->addChild($this->admin, $updateQuestionnaire);
        $this->auth->addChild($this->admin, $deleteQuestionnaire);
        $this->auth->addChild($this->admin, $viewDraftQuestionnaire);

        $this->auth->addChild($this->moderator, $listQuestionnaire);
        $this->auth->addChild($this->moderator, $viewQuestionnaire);
        $this->auth->addChild($this->moderator, $assignQuestionnaire);
        $this->auth->addChild($this->moderator, $deleteQuestionnaire);

        $this->auth->addChild($this->user, $listQuestionnaire);
        $this->auth->addChild($this->user, $viewQuestionnaire);
    }

    /**
     * Permissions for elearnings controller
     *
     * @throws \Exception
     */
    public function actionElearnings()
    {
        // Create permissions
        $listElearning = $this->auth->createPermission('listElearning');
        $listElearning->description = 'Fragebogen auflisten';
        $this->auth->add($listElearning);

        $viewElearning = $this->auth->createPermission('viewElearning');
        $viewElearning->description = 'Fragebogen anzeigen';
        $this->auth->add($viewElearning);

        $createElearning = $this->auth->createPermission('createElearning');
        $createElearning->description = 'Fragebogen anlegen';
        $this->auth->add($createElearning);

        $updateElearning = $this->auth->createPermission('updateElearning');
        $updateElearning->description = 'Fragebogen bearbeiten';
        $this->auth->add($updateElearning);

        $deleteElearning = $this->auth->createPermission('deleteElearning');
        $deleteElearning->description = 'Fragebogen löschen';
        $this->auth->add($deleteElearning);

        $assignElearning = $this->auth->createPermission('assignElearning');
        $assignElearning->description = 'Fragebogen einem Mitarbeiter zuweisen';
        $this->auth->add($assignElearning);

        $viewDraftElearning = $this->auth->createPermission('viewDraftElearning');
        $viewDraftElearning->description = 'Fragebogen Entwurf ansehen';
        $this->auth->add($viewDraftElearning);

        // Assign permissions to roles
        $this->auth->addChild($this->admin, $listElearning);
        $this->auth->addChild($this->admin, $viewElearning);
        $this->auth->addChild($this->admin, $createElearning);
        $this->auth->addChild($this->admin, $updateElearning);
        $this->auth->addChild($this->admin, $deleteElearning);
        $this->auth->addChild($this->admin, $viewDraftElearning);

        $this->auth->addChild($this->moderator, $listElearning);
        $this->auth->addChild($this->moderator, $viewElearning);
        $this->auth->addChild($this->moderator, $assignElearning);
        $this->auth->addChild($this->moderator, $deleteElearning);

        $this->auth->addChild($this->user, $listElearning);
        $this->auth->addChild($this->user, $viewElearning);
    }
    /**
     * Permissions for questions controller
     *
     * @throws \Exception
     */
    public function actionQuestions()
    {
        // Create permissions
        $listQuestion = $this->auth->createPermission('listQuestion');
        $listQuestion->description = 'Fragen auflisten';
        $this->auth->add($listQuestion);

        $viewQuestion = $this->auth->createPermission('viewQuestion');
        $viewQuestion->description = 'Frage anzeigen';
        $this->auth->add($viewQuestion);

        $createQuestion = $this->auth->createPermission('createQuestion');
        $createQuestion->description = 'Frage anlegen';
        $this->auth->add($createQuestion);

        $updateQuestion = $this->auth->createPermission('updateQuestion');
        $updateQuestion->description = 'Frage bearbeiten';
        $this->auth->add($updateQuestion);

        $deleteQuestion = $this->auth->createPermission('deleteQuestion');
        $deleteQuestion->description = 'Frage löschen';
        $this->auth->add($deleteQuestion);

        // Assign permissions to roles
        $this->auth->addChild($this->admin, $listQuestion);
        $this->auth->addChild($this->admin, $viewQuestion);
        $this->auth->addChild($this->admin, $createQuestion);
        $this->auth->addChild($this->admin, $updateQuestion);
        $this->auth->addChild($this->admin, $deleteQuestion);

        $this->auth->addChild($this->moderator, $listQuestion);
        $this->auth->addChild($this->moderator, $viewQuestion);

        $this->auth->addChild($this->user, $listQuestion);
        $this->auth->addChild($this->user, $viewQuestion);
    }

    /**
     * Permissions for answers controller
     *
     * @throws \Exception
     */
    public function actionAnswers()
    {
        // Create permissions
        $viewAnswer = $this->auth->createPermission('viewAnswer');
        $viewAnswer->description = 'Antwort anzeigen';
        $this->auth->add($viewAnswer);

        $updateAnswer = $this->auth->createPermission('updateAnswer');
        $updateAnswer->description = 'Antwort bearbeiten';
        $this->auth->add($updateAnswer);

        // Assign permissions to roles
        $this->auth->addChild($this->admin, $viewAnswer);
        $this->auth->addChild($this->admin, $updateAnswer);

        $this->auth->addChild($this->moderator, $viewAnswer);
        $this->auth->addChild($this->moderator, $updateAnswer);

        $this->auth->addChild($this->user, $viewAnswer);
        $this->auth->addChild($this->user, $updateAnswer);
    }

    /**
     * Remove all permissions and roles
     *
     * @throws \Exception
     */
    public function actionRefresh()
    {
        $this->auth->removeAllRules();
        $this->auth->removeAllPermissions();

        $this->init();

        $this->actionUsers();
        $this->actionUserRoleAssignment();

        $this->actionCompanies();

        $this->actionQuestions();
        $this->actionAnswers();
        $this->actionQuestionnaires();

        $this->actionElearnings();
    }
}
