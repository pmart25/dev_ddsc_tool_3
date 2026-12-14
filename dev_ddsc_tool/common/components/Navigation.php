<?php
/**
 * MailHelper.php
 *
 * @author       web-for-life <info@web-for-life.com>
 *
 */

namespace common\components;

use Yii;
use yii\helpers\Url;

/**
 * Navigation.php
 *
 * @package      common\components
 * @author       web-for-life <info@web-for-life.com>
 * @copyright    Web-For-Life 2018
 * @depends \yii\bootstrap\Nav
 * @depends \yii\helpers\Url
 */
class Navigation
{
    /** @var array $items Holds the navigation items */
    public $items = [];

    /** @var null|array|string $activeItems Holds active element until rendering the widget */
    private $activeItems = null;

    /**
     * Navigation constructor
     */
    public function __construct()
    {
        // Set navigation items

        if (Yii::$app->user->can('superadmin') || Yii::$app->user->can('moderator'))
        { 
        $this->items = [
            'questionnaires' => [
                'label'       => Yii::t('app', 'Datenerfassung'),
                'url'         => Url::to(['questionnaires/index']),
                'visible'     => Yii::$app->user->can('listQuestionnaire'),
            ],

            'companies' => [
                'label'       => Yii::t('app', 'Unternehmen'),
                'url'         => Url::to(['companies/index']),
                'visible'     => Yii::$app->user->can('listCompany')
            ],
            'users' => [
                'label'       => Yii::t('app', 'Mitarbeiter'),
                'url'         => Url::to(['users/index']),
                'visible'     => Yii::$app->user->can('listUser')
            ],
            'elearning' => [
                "label"       => Yii::t('app', "E-Learning"),
                "url"         => Url::to(['elearning/index']),
                'visible'     => Yii::$app->user->can('listElearning')
            ],
			'questions' => [
                "label"       => Yii::t('app', "Fragen"),
                "url"         => Url::to(['questions/list']),
                'visible'     => Yii::$app->user->can('createQuestion')
            ],
        
			'documents' => [
                'label' => Yii::t('app', 'Dokumente'),
                'url' => Url::to(['documents/index']),
            ],

            
            'dataprotection' => [
                'label' => Yii::t('app', 'Datenschutzverletzungen'),
                'url' => Url::to(['dataprotection/index']),
            ],
           

        ];

        if (Yii::$app->user->can('superadmin') || Yii::$app->user->can('admin'))
        {
            $this->items[
                'questionnaires']['items'] = [
                'questionnaires1' => [
                    'label' => 'Organisatorisches',
                    'url' => Url::to(['questionnaires/index', 'category' => 1]),
                ],
                'questionnaires2' => [
                    'label' => 'Datenschutzerklärungen',
                    'url' => Url::to(['questionnaires/index', 'category' => 2]),
                ],
                'questionnaires10' => [
                    'label' => 'Dateninventur',
                    'url' => Url::to(['questionnaires/index', 'category' => 10]),
                ],
                'questionnaires3' => [
                    'label' => 'Verarbeitungsverzeichnis',
                    'url' => Url::to(['questionnaires/index', 'category' => 3]),
                ],
                'questionnaires5' => [
                    'label' => 'IT Sicherheit',
                    'url' => Url::to(['questionnaires/index', 'category' => 5]),
                ],
                'questionnaires12' => [
                    'label' => 'Betroffenenrechte/ Datenschutzverletzungen',
                    'url' => Url::to(['questionnaires/index', 'category' => 12]),
                ]
            ];
        }
       }  elseif ( Yii::$app->user->can('admin')  && !(( Yii::$app->user->can('changeIdentity') && $companyId = (int)Yii::$app->session->get('companyId'))))
       { 

         // case admin: without Mitarbeiter menu 
       $this->items = [
           'questionnaires' => [
               'label'       => Yii::t('app', 'Datenerfassung'),
               'url'         => Url::to(['questionnaires/index']),
               'visible'     => Yii::$app->user->can('listQuestionnaire'),
           ],
 
           'companies' => [
               'label'       => Yii::t('app', 'Unternehmen'),
               'url'         => Url::to(['companies/index']),
               'visible'     => Yii::$app->user->can('listCompany')
           ],
           
           'elearning' => [
               "label"       => Yii::t('app', "E-Learning"),
               "url"         => Url::to(['elearning/index']),
               'visible'     => Yii::$app->user->can('listElearning')
           ],
           'questions' => [
               "label"       => Yii::t('app', "Fragen"),
               "url"         => Url::to(['questions/list']),
               'visible'     => Yii::$app->user->can('createQuestion')
           ],
       
           'documents' => [
               'label' => Yii::t('app', 'Dokumente'),
               'url' => Url::to(['documents/index']),
           ],

           
           'dataprotection' => [
               'label' => Yii::t('app', 'Datenschutzverletzungen'),
               'url' => Url::to(['dataprotection/index']),
           ],
          

       ];

       if (Yii::$app->user->can('superadmin') || Yii::$app->user->can('admin'))
       {
           $this->items[
               'questionnaires']['items'] = [
               'questionnaires1' => [
                   'label' => 'Organisatorisches',
                   'url' => Url::to(['questionnaires/index', 'category' => 1]),
               ],
               'questionnaires2' => [
                   'label' => 'Datenschutzerklärungen',
                   'url' => Url::to(['questionnaires/index', 'category' => 2]),
               ],
               'questionnaires10' => [
                   'label' => 'Dateninventur',
                   'url' => Url::to(['questionnaires/index', 'category' => 10]),
               ],
               'questionnaires3' => [
                   'label' => 'Verarbeitungsverzeichnis',
                   'url' => Url::to(['questionnaires/index', 'category' => 3]),
               ],
               'questionnaires5' => [
                   'label' => 'IT Sicherheit',
                   'url' => Url::to(['questionnaires/index', 'category' => 5]),
               ],
               'questionnaires12' => [
                   'label' => 'Betroffenenrechte/ Datenschutzverletzungen',
                   'url' => Url::to(['questionnaires/index', 'category' => 12]),
               ]
           ];
       }
       
      
    }  elseif ( Yii::$app->user->can('admin')  && (( Yii::$app->user->can('changeIdentity') && $companyId = (int)Yii::$app->session->get('companyId'))))
    { 

        // case admin as AdminAsModerator : with Mitarbeiter menu 
    $this->items = [
        'questionnaires' => [
            'label'       => Yii::t('app', 'Datenerfassung'),
            'url'         => Url::to(['questionnaires/index']),
            'visible'     => Yii::$app->user->can('listQuestionnaire'),
        ],

        'companies' => [
            'label'       => Yii::t('app', 'Unternehmen'),
            'url'         => Url::to(['companies/index']),
            'visible'     => Yii::$app->user->can('listCompany')
        ],

        
        'users' => [
            'label'       => Yii::t('app', 'Mitarbeiter'),
            'url'         => Url::to(['users/index']),
            'visible'     => Yii::$app->user->can('listUser')
        ],
        
        
        'elearning' => [
            "label"       => Yii::t('app', "E-Learning"),
            "url"         => Url::to(['elearning/index']),
            'visible'     => Yii::$app->user->can('listElearning')
        ],
        'questions' => [
            "label"       => Yii::t('app', "Fragen"),
            "url"         => Url::to(['questions/list']),
            'visible'     => Yii::$app->user->can('createQuestion')
        ],
    
        'documents' => [
            'label' => Yii::t('app', 'Dokumente'),
            'url' => Url::to(['documents/index']),
        ],

        
        'dataprotection' => [
            'label' => Yii::t('app', 'Datenschutzverletzungen'),
            'url' => Url::to(['dataprotection/index']),
        ],
       
        /*'questionnaires8' => [
            'label'       => Yii::t('app', 'Wissensdatenbank'),
            'url'         => Url::to(['questionnaires/index', 'category' => 8]),
            'visible'     => Yii::$app->user->can('listQuestionnaire')
        ]*/
    ];

    if (Yii::$app->user->can('superadmin') || Yii::$app->user->can('admin'))
    {
        $this->items[
            'questionnaires']['items'] = [
            'questionnaires1' => [
                'label' => 'Organisatorisches',
                'url' => Url::to(['questionnaires/index', 'category' => 1]),
            ],
            'questionnaires2' => [
                'label' => 'Datenschutzerklärungen',
                'url' => Url::to(['questionnaires/index', 'category' => 2]),
            ],
            'questionnaires10' => [
                'label' => 'Dateninventur',
                'url' => Url::to(['questionnaires/index', 'category' => 10]),
            ],
            'questionnaires3' => [
                'label' => 'Verarbeitungsverzeichnis',
                'url' => Url::to(['questionnaires/index', 'category' => 3]),
            ],
            'questionnaires5' => [
                'label' => 'IT Sicherheit',
                'url' => Url::to(['questionnaires/index', 'category' => 5]),
            ],
            'questionnaires12' => [
                'label' => 'Betroffenenrechte/ Datenschutzverletzungen',
                'url' => Url::to(['questionnaires/index', 'category' => 12]),
            ]
        ];
    }
   } else {
        $this->items = [
            'questionnaires' => [
                'label'       => Yii::t('app', 'Datenerfassung'),
                'url'         => Url::to(['questionnaires/index']),
                'visible'     => Yii::$app->user->can('listQuestionnaire'),
            ],
            /*'questionnaires7' => [
                'label'       => Yii::t('app', 'Aufgaben'),
                'url'         => Url::to(['questionnaires/index', 'category' => 7]),
                'visible'     => Yii::$app->user->can('listQuestionnaire')
            ],*/
            'companies' => [
                'label'       => Yii::t('app', 'Unternehmen'),
                'url'         => Url::to(['companies/index']),
                'visible'     => Yii::$app->user->can('listCompany')
            ],
            'users' => [
                'label'       => Yii::t('app', 'Mitarbeiter'),
                'url'         => Url::to(['users/index']),
                'visible'     => Yii::$app->user->can('listUser')
            ],
            'elearning' => [
                "label"       => Yii::t('app', "E-Learning"),
                "url"         => Url::to(['elearning/index']),
                'visible'     => Yii::$app->user->can('listElearning')
            ],
			'questions' => [
                "label"       => Yii::t('app', "Fragen"),
                "url"         => Url::to(['questions/list']),
                'visible'     => Yii::$app->user->can('createQuestion')
            ],
        
            /*'questionnaires8' => [
                'label'       => Yii::t('app', 'Wissensdatenbank'),
                'url'         => Url::to(['questionnaires/index', 'category' => 8]),
                'visible'     => Yii::$app->user->can('listQuestionnaire')
            ]*/
        ];




       }
    }

    /**
     * Set active navigation item
     *
     * @param array|string|int $id
     */
    public function setActive($id)
    {
        $this->activeItems = $id;
    }

    /**
     * @return string
     * @throws \Exception
     */
    public function widget() : string
    {
        // Do various preparations on items
        $this->prepareMenu($this->items);

        // Make active item active
        if (!is_null($this->activeItems)) {
            $this->makeItemsActive($this->items);
        }

        
        return \yii\bootstrap\Nav::widget([
            'items'   => $this->items,
            'options' => ['class' => 'navbar-nav mr-auto'],
        ]);
    }

    /**
     * Prepare menu before injenction into nav widget
     *
     * @param array $items
     * @return void
     */
    private function prepareMenu(array &$items)
    {
        foreach ($items as $key => $item) {
            $items[$key]['linkOptions'] = [
                'class' => 'nav-link'
            ];
        }
    }

    /**
     * On Widget render go through array and make selected items active
     *
     * @param array $items
     * @return bool
     */
    private function makeItemsActive(array &$items)
    {
        if (count((array)$items) === 0) {
            $items = &$this->items;
        }

        $foundActive = false;

        foreach ($items as $key => $item) {
            $hasActiveChildren = false;
            if (isset($item['items']) && count((array)$item['items']) > 0) {
                $hasActiveChildren = $this->makeItemsActive($items[$key]['items']);
            }

            if ($key === $this->activeItems
                || $hasActiveChildren
                || is_array($this->activeItems) && array_search($key, $this->activeItems) !== false
            ) {
                $items[$key]['active'] = true;
                $foundActive = true;
            } else {
                $items[$key]['active'] = false;
            }
        }

        return $foundActive;
    }
}
