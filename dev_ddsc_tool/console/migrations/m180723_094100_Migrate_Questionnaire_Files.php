<?php

use yii\db\Migration;

/**
 * Class m180723_094100_Migrate_Questionnaire_Files
 */
class m180723_094100_Migrate_Questionnaire_Files extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $uploadsFolder = Yii::getAlias('@uploads');

        // Load file data
        $files = (new \yii\db\Query())
            ->select('*')
            ->from('questionnaire_files')
            ->all();

        foreach ($files as $file) {
            // Get file info
            $sourceFile = "{$uploadsFolder}/{$file['path']}";
            $fileInfo = pathinfo($sourceFile);

            // Set file params
            $fileName = hash_file('sha256', $sourceFile);
            $fileAlias = $fileInfo['filename'];
            $fileExtension = $fileInfo['extension'];
            $fileSize = $file['filesize'];
            $storePath = uniqid(true);

            // Create folder
            if (!mkdir("{$uploadsFolder}/{$storePath}", 0755, true)) {
                echo "Could not create folder {$uploadsFolder}/{$storePath}";
                return false;
            }

            // Copy file
            if (!copy($sourceFile, "{$uploadsFolder}/{$storePath}/{$fileName}.{$fileExtension}")) {
                echo "Could not copy file {$sourceFile} to {$uploadsFolder}/{$storePath}/{$fileName}.{$fileExtension}";
                return false;
            }

            // Create database record for file
            $this->insert(
                'files',
                [
                    'file_name' => $fileName,
                    'file_alias' => $fileAlias,
                    'file_extension' => $fileExtension,
                    'file_size' => $fileSize,
                    'store_path' => $storePath
                ]
            );

            // Create connection from file to question
            $fileRecord = (new \yii\db\Query())->select('*')->from('files')
                ->where([ 'file_name' => $fileName ])->one();


            // check if connection already exists
            $fileConnection = (new \yii\db\Query())
                ->select('questionnaire_id')
                ->from('questionnaires_has_files')
                ->where([
                    'questionnaire_id' => $file['questionnaire_id'],
                    'file_id' => $fileRecord['id'],
                ])
                ->exists();

            if (!$fileConnection) {
                $this->insert(
                    'questionnaires_has_files',
                    [
                        'questionnaire_id' => $file['questionnaire_id'],
                        'file_id' => $fileRecord['id'],
                    ]
                );
            }
        }

        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180723_094100_Migrate_Questionnaire_Files cannot be reverted.\n";

        return false;
    }
}
