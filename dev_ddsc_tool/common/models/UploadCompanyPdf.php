<?php
namespace common\models;

use Yii;
use yii\base\Model;

/**
 * Upload Company Pdf File
 */
class UploadCompanyPdf extends Model
{
    public $file;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            // file required
            [['file'], 'required'],
            // file extensions
            [['file'], 'file', 'extensions'=>'pdf'],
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
        ];
    }
    
    public function upload(int $companyID) {
        if (!$company = Company::findIdentity((int)$companyID))
        {
            return false;
        }

        if ($this->validate()) {

			$this->file->saveAs('../../uploads/companies-pdf/users-uploads/'.$company->id.'.'.$this->file->extension);
            return true;
        } else {
            return false;
        }
    }
}
