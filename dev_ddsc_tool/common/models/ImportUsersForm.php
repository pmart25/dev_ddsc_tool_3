<?php
namespace common\models;

use Yii;
use yii\base\Model;

/**
 * Import Users form
 * @property string $file
 * @property string $name
 * @property string $email
 */
class ImportUsersForm extends Model
{
    public const SCENARIO_IMPORT = 'import';
    public const SCENARIO_IMPORT_FILE_EMAIL = 'importFileEmail';

    public $file;
	public $name;
	public $email;

    public function scenarios(): array
    {
        $scenarios = parent::scenarios();

        $scenarios[self::SCENARIO_IMPORT] = ['file', 'name', 'email'];
        $scenarios[self::SCENARIO_IMPORT_FILE_EMAIL] = ['file'];

        return $scenarios;
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            // file required
            [['file'], 'required'],
            [['name', 'email'], 'required', 'on' => self::SCENARIO_IMPORT],
            [['email', 'name'], 'string'],
            // file size
            [['file'],'file','extensions'=>'xls, xlsx','maxSize'=>1024 * 1024 * 5],
        ];
    }

    /**
     * Use attribute labels from user
     *
     * @return array
     */
    public function attributeLabels()
    {
        return [
            'file' => Yii::t('app', 'File'),
			'email' => Yii::t('app', 'E-Mail'),
            'name' => Yii::t('app', 'Name')
        ];
    }
    
    public function upload(int $companyID) {
        if (!$company = Company::findIdentity((int)$companyID))
        {
            return false;
        }

        if ($this->validate()) {

			$this->file->saveAs('../../uploads/user-import/'.$company->id.'.'.$this->file->extension);
            return true;
        } else {
            return false;
        }
    }
}
