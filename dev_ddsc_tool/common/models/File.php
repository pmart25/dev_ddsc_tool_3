<?php

namespace common\models;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use common\models\gii\Files as giiFiles;

/**
 * File model
 */
class File extends giiFiles
{
    /**
     * Upload scenarios
     */
    const QUESTIONNAIRE_FILES = 'uploadForQuestionnaire';
    const USER_ANSWER_FILES = 'uploadForAnswer';

    /** @var UploadedFile $uploadedFile Yii UploadedFile Object */
    public $uploadedFile;

    /**
     * @inheritdoc
     */
    public function __construct(array $config = [])
    {
        parent::__construct($config);

        // Load file info
        if ($this->uploadedFile) {
            $this->loadFileInfo();
        }
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        return array_merge(parent::scenarios(), [
            self::SCENARIO_DEFAULT => [ 'user_id', 'file_name', 'file_alias', 'file_extension', 'file_size',
                'store_path' ]
        ]);
    }

    /**
     * Define settings similar to yii scenarios, what mime types and file extensions are allowed to upload and by what
     * roles user can upload for that purpose
     *
     * @return array
     */
    public static function uploadScenarios() : array
    {
        return [
            self::QUESTIONNAIRE_FILES => [
                'mimeTypes' => [],                              // Allowed mime types
                'fileExtensions' => [],                         // Allowed file extensions
                'permissions' => ['updateQuestionnaire']        // Can be roles and permissions
            ],
            self::USER_ANSWER_FILES => [
                'mimeTypes' => [],
                'fileExtensions' => [],
                'permissions' => ['moderator', 'user', 'superadmin', 'admin']
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return array_merge(parent::rules(), [
            [[ 'file_name', 'file_alias', 'file_extension', 'file_size', 'store_path' ], 'required'],
            [[ 'file_alias', 'file_extension' ], 'safe']
        ]);
    }

    /**
     * Generate new token or get existing token for given scenario
     *
     * @param string $scenario
     * @return string The token string
     */
    public static function getTokenForScenario(string $scenario) : string
    {
        $registeredScenarios = self::getRegisteredScenarios();

        // Check if token already exists in session for scenario
        if (array_key_exists($scenario, $registeredScenarios)) {
            return $registeredScenarios[$scenario];
        }

        // Create new token
        $token = uniqid(true);

        // Store token
        $registeredScenarios[$scenario] = $token;
        self::setRegisteredScenarios($registeredScenarios);

        return $token;
    }

    /**
     * Map id to token for safe usage of delete methods and other possibilities
     *
     * @param int $id
     * @return string
     */
    public static function getTokenForId(int $id) : string
    {
        $registeredIds = self::getRegisteredIds();

        // Check if token already exists in session for scenario
        if (array_key_exists($id, $registeredIds)) {
            return $registeredIds[$id];
        }

        // Create new token
        $token = uniqid(true);

        // Store token
        $registeredIds[$id] = $token;
        self::setRegisteredIds($registeredIds);

        return $token;
    }

    /**
     * Get id from mapped token in session
     *
     * @param string $token
     * @return int
     */
    public static function getIdFromToken(string $token) : int
    {
        $registeredIds = self::getRegisteredIds();

        if ($id = array_search($token, $registeredIds)) {
            return (int)$id;
        }

        return 0;
    }

    /**
     * Get acceptable mime types from scenario
     *
     * @param string $scenario
     * @return array
     */
    public static function getAcceptedMimeTypes(string $scenario) : array
    {
        $scenario = self::uploadScenarios()[$scenario];

        return $scenario['mimeTypes'];
    }

    /**
     * Check if user is allowed to upload by rules of given scenario
     *
     * @param string $token The token identifying the scenario
     * @param array $errors Will hold validation errors
     * @return bool
     */
    public function validateUploadByToken(string $token, array &$errors = []) : bool
    {
        // Get scenario settings
        $scenario = $this->getSettingsByToken($token);
        if (!count((array)$scenario)) {
            $errors[] = Yii::t('app', 'Ihre Sitzung ist abgelaufen. Bitte laden Sie das Fenster neu.');
            return false;
        }

        // Prepare
        $mimeType = trim(strtolower($this->uploadedFile->type));
        $fileExtension = trim(strtolower($this->file_extension));

        // Check mime type
        if (count((array)$scenario['mimeTypes']) && array_search($mimeType, $scenario['mimeTypes']) === false) {
            $errors[] = Yii::t('app', 'Der Datei-Typ {0} ist nicht gestattet.', [ $mimeType ]);
            return false;
        }

        // Check file extension
        if (count((array)$scenario['fileExtensions']) && array_search($fileExtension, $scenario['fileExtensions']) ===
            false) {
            $errors[] = Yii::t('app', 'Die Dateiendung .{0} ist nicht gestattet.', [ $fileExtension ]);
            return false;
        }

        // Check permissions
        if (count((array)$scenario['permissions'])) {
            foreach ($scenario['permissions'] as $permission) {
                if (Yii::$app->user->can($permission)) {
                    return true;
                }
            }
        }

        $errors[] = Yii::t('app', 'Sie haben nicht Berechtigung, hier eine Datei hochzuladen.');
        return false;
    }

    /**
     * Store the file and create database entry
     * WARNING: NO DB VALIDATION HAPPENS HERE, do ->validate() before ->storeFile()
     *
     * @param array $errors
     * @return bool
     */
    public function storeFile(array &$errors = []) : bool
    {
        // Store data of uploaded file
        $targetFolder = Yii::getAlias('@uploads').'/'.$this->store_path;

        try {
            // Ensure target folder exists
            if (!file_exists($targetFolder)) {
                if (!mkdir($targetFolder, 0755, true)) {
                    $errors[] = Yii::t('app', 'Das Zielverzeichnis konnte nicht angelegt werden.');
                    return false;
                }
            }

            // Set target for file
            $targetPath = "{$targetFolder}/{$this->file_name}.{$this->file_extension}";

            // Move file
            if (!$this->uploadedFile->saveAs($targetPath)) {
                $errors[] = Yii::t('app', 'Die Datei konnte nicht gespeichert werden.');
                return false;
            }

            return $this->save(false);
        } catch (\Throwable $t) {
            Yii::error("Could not store uploaded file: {$t->getMessage()}");
            $errors[] = Yii::t('app', 'Die Datei konnte nicht gespeichert werden.');
            return false;
        }
    }

    /**
     * Open file
     *
     * @throws NotFoundHttpException
     */
    public function deliverFile()
    {
        $filePath = $this->getFullFilePath();

        // Check if file exists
        if (!file_exists($filePath)) {
            Yii::error("Requested file {$filePath} not found.");
            throw new NotFoundHttpException(Yii::t('app', 'Die angeforderte Datei wurde nicht gefunden.'));
        }

        // Return file
        try {
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="'. $this->file_alias.'.'.$this->file_extension.'"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . $this->file_size);
            readfile($filePath);
            exit;
        } catch (\Exception $e) {
            Yii::error("Error during file request. The error was: {$e->getMessage()}");
            throw new NotFoundHttpException(Yii::t('app', 'Die angeforderte Datei wurde nicht gefunden.'));
        }
    }

    /**
     * Delete file with database record
     *
     * @return bool
     */
    public function deleteFile() : bool
    {
        try {
            // Delete record
            if ($this->delete() === false) {
                return false;
            }

            // Delete file
            $filePath = $this->getFullFilePath();
            if (file_exists($filePath)) {
                if (!unlink($filePath)) {
                    return false;
                }

                // Delete folder if it's empty
                $folder = $this->getFullDirectoryPath();
                if (!count((array)glob("{$folder}/*"))) {
                    rmdir($folder);
                }
            }

            return true;
        } catch (\Throwable $t) {
            Yii::error($t->getMessage());
            return false;
        }
    }

    /**
     * Get full path to current file directory
     *
     * @return string
     */
    public function getFullDirectoryPath() : string
    {
        $uploadDir = Yii::getAlias('@uploads');
        return "{$uploadDir}/{$this->store_path}";
    }

    /**
     * Get full file path of current file
     *
     * @return string
     */
    public function getFullFilePath() : string
    {
        $fileDir = $this->getFullDirectoryPath();
        return "{$fileDir}/{$this->file_name}.{$this->file_extension}";
    }

    /**
     * Get and store file info in object
     */
    private function loadFileInfo()
    {
        // Get file info
        $fileInfo = pathinfo($this->uploadedFile->name);

        $this->user_id = Yii::$app->user->id;
        $this->file_name = hash_file('sha256', $this->uploadedFile->tempName);
        $this->file_alias = $fileInfo['filename'];
        $this->file_extension = $fileInfo['extension'];
        $this->file_size = $this->uploadedFile->size;
        $this->store_path = uniqid(true);
    }

    /**
     * Get registered scenarios from session
     *
     * @return array
     */
    private static function getRegisteredScenarios() : array
    {
        $registeredScenarios = Yii::$app->session->get('scenarioTokens');
        if (is_array($registeredScenarios)) {
            return $registeredScenarios;
        }

        return [];
    }

    /**
     * Set registered scenarios ([scenario name => token, scena..]) in session
     *
     * @param array $registeredScenarios
     */
    private static function setRegisteredScenarios(array $registeredScenarios)
    {
        Yii::$app->session->set('scenarioTokens', $registeredScenarios);
    }

    /**
     * Get registered ids from session
     *
     * @return array
     */
    private static function getRegisteredIds() : array
    {
        $registeredIds = Yii::$app->session->get('idTokens');
        if (is_array($registeredIds)) {
            return $registeredIds;
        }

        return [];
    }

    /**
     * Set registered ids ([id => token, id => token, id => t..]) in session
     *
     * @param array $registeredIds
     */
    private static function setRegisteredIds(array $registeredIds)
    {
        Yii::$app->session->set('idTokens', $registeredIds);
    }

    /**
     * Get settings from scenarios by the supplied token
     *
     * @param string $token
     * @return array
     */
    private function getSettingsByToken(string $token) : array
    {
        // Get scenario from token
        $registeredScenarios = self::getRegisteredScenarios();

        if ($scenarioName = array_search($token, $registeredScenarios)) {
            return self::uploadScenarios()[$scenarioName];
        }

        return [];
    }
}
