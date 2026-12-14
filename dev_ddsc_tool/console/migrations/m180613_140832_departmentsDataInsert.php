<?php

use yii\db\Migration;

/**
 * Class m180613_140832_departmentsDataInsert
 */
class m180613_140832_departmentsDataInsert extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->batchInsert('{{%departments}}',
            ["id", "name"],
            [
                [
                    'id' => '1',
                    'name' => 'Geschäftsführung (Management)',
                ],
                [
                    'id' => '2',
                    'name' => 'Personalabteilung (Human Resources)',
                ],
                [
                    'id' => '3',
                    'name' => 'Buchhaltung, Rechnungswesen',
                ],
                [
                    'id' => '4',
                    'name' => 'Finanzen',
                ],
                [
                    'id' => '5',
                    'name' => 'Rechtsabteilung (Legal Department)',
                ],
                [
                    'id' => '6',
                    'name' => 'Forschung & Entwicklung',
                ],
                [
                    'id' => '7',
                    'name' => 'Fertigung, Produktion',
                ],
                [
                    'id' => '8',
                    'name' => 'Qualitätssicherung',
                ],
                [
                    'id' => '9',
                    'name' => 'Arbeitssicherheit',
                ],
                [
                    'id' => '10',
                    'name' => 'Öffentlichkeitsarbeit (Public Relations)',
                ],
                [
                    'id' => '11',
                    'name' => 'Marketingabteilung',
                ],
                [
                    'id' => '12',
                    'name' => 'IT (Internet und Dateninfrastruktur)',
                ],
                [
                    'id' => '13',
                    'name' => 'Hardwareadministration und Technik',
                ],
                [
                    'id' => '14',
                    'name' => 'Logistik, Materialwirtschaft',
                ],
                [
                    'id' => '15',
                    'name' => 'Poststelle',
                ],
                [
                    'id' => '16',
                    'name' => 'Kundenbetreuung, ggf. Call Center',
                ],
                [
                    'id' => '17',
                    'name' => 'Hausverwaltung (Facility Management)',
                ],
            ]
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
    }
}
