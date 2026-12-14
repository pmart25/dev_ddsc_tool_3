<?php

use common\models\gii\Answers;
use yii\db\Migration;

/**
 * Class m180611_111127_default_answers
 */
class m180611_111127_default_answers extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(
            Answers::tableName(),
            'is_default',
            $this->tinyInteger(1)->notNull()->defaultValue(0)->after('user_id')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(Answers::tableName(), 'is_default');
    }
}
