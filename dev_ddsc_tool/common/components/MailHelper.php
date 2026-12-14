<?php
/**
 * MailHelper.php
 *
 * @author       web-for-life <info@web-for-life.com>
 *
 */

namespace common\components;

use Yii;
use yii\helpers\ArrayHelper;
use yii\web\UploadedFile;

/**
 * MailHelper.php
 *
 * @package      common\components
 * @author       web-for-life <info@web-for-life.com>
 * @copyright    Web-For-Life 2018
 *
 */
class MailHelper
{
    /**
     * Send invitation mail
     *
     * @param array $mailData [email, firstname, expireDate, token]
     *
     * @return bool
     */
    public static function sendInvitationMail(array $mailData) : bool
    {
        try {
            Yii::$app->mailer->view->params['companyName'] = $mailData['companyName'];
            return Yii::$app
                ->mailer
                ->compose(
                    [
                        'text' => 'invitation-text',
                        'html' => 'invitation-html',
                    ],
                    [
                        'mailData' => $mailData,
                    ]
                )
                ->setFrom(Yii::$app->params['supportEmail'])
                ->setTo(ArrayHelper::getValue($mailData, 'email'))
                ->setSubject(Yii::t('app', 'Benutzeraktivierung Datenschutz-Tool'))
                ->send();
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }

    /**
     * Send invitation mail
     *
     * @param array $mailData [email, firstname, expireDate, token]
     *
     * @return bool
     */
    public static function sendInvitationMailAsAdmin(array $mailData) : bool
    {
        try {
            Yii::$app->mailer->view->params['companyName'] = $mailData['companyName'];
            return Yii::$app
                ->mailer
                ->compose(
                    [
                        'text' => 'invitation-as-admin-text',
                        'html' => 'invitation-as-admin-html',
                    ],
                    [
                        'mailData' => $mailData,
                    ]
                )
                ->setFrom(Yii::$app->params['supportEmail'])
                ->setTo(ArrayHelper::getValue($mailData, 'email'))
                ->setSubject(Yii::t('app', 'Benutzeraktivierung Datenschutz-Tool'))
                ->send();
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }

	/**
     * Send invitation mail by Super user Import
     *
     * @param array $mailData [email, firstname, expireDate, token]
     *
     * @return bool
     */
    public static function sendImportInvitationMail(array $mailData) : bool
    {
        try {
            Yii::$app->mailer->view->params['companyName'] = $mailData['companyName'];
            return Yii::$app
            ->mailer
            ->compose(
                [
                    'text' => 'import-invitation-text',
                    'html' => 'import-invitation-html',
                ],
                [
                    'mailData' => $mailData,
                ]
                )
                ->setFrom(Yii::$app->params['supportEmail'])
                ->setTo(ArrayHelper::getValue($mailData, 'email'))
                ->setSubject(Yii::t('app', 'Benutzeraktivierung Datenschutz-Tool'))
                ->send();
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }

    /**
     * Send company invitation mail
     *
     * @param array $mailData [email, salutation, firstname, lastname, expireDate, token]
     *
     * @return bool
     */
    public static function sendCompanyInvitationMail(array $mailData) : bool
    {
        try {
            Yii::$app->mailer->view->params['companyName'] = $mailData['companyName'];
            Yii::$app->mailer->view->params['companyInvitation'] = $mailData['companyInvitation'];
            return Yii::$app
                ->mailer
                ->compose(
                    [
                        'text' => 'company-invitation-text',
                        'html' => 'company-invitation-html',
                    ],
                    [
                        'mailData' => $mailData,
                    ]
                )
                ->setFrom(Yii::$app->params['supportEmail'])
                ->setTo(ArrayHelper::getValue($mailData, 'email'))
                ->setSubject(Yii::t('app', 'Benutzeraktivierung Datenschutz-Tool'))
                ->send();
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }

    /**
     * Send password reset token mail
     *
     * @param array $mailData [email, firstname, token]
     * @return bool
     */
    public static function sendPasswordResetTokenMail(array $mailData) : bool
    {
        try {

            Yii::$app->mailer->view->params['companyName'] = $mailData['companyName'];
            return Yii::$app
                ->mailer
                ->compose(
                    [
                        'text' => 'passwordResetToken-text',
                        'html' => 'passwordResetToken-html',
                    ],
                    [
                        'mailData' => $mailData,
                    ]
                )
                ->setFrom(Yii::$app->params['supportEmail'])
                ->setTo(ArrayHelper::getValue($mailData, 'email'))
                ->setSubject(Yii::t('app', 'Password zurücksetzen'))
                ->send();
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }
    
    /**
     * Send schulung success mail
     *
     * @param array $mailData [email, salutation, firstname, lastname, token, $elearningModel]
     *
     * @return bool
     */
    public static function sendSchulungSuccessMail(array $mailData) : bool
    {
        try {
            Yii::$app->mailer->view->params['companyName'] = $mailData['companyName'];
            return Yii::$app
            ->mailer
            ->compose(
                [
                    'text' => 'schulung-success-text',
                    'html' => 'schulung-success-html',
                ],
                [
                    'mailData' => $mailData,
                ]
                )
                ->setFrom(Yii::$app->params['supportEmail'])
                ->setTo(ArrayHelper::getValue($mailData, 'email'))
                ->setSubject(Yii::t('app', 'Schulung erfolgreich abgeschlossen Datenschutz-Tool'))
                ->send();
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }
	
	/**
     * Send questionnaire assign mail
     *
     * @param array $mailData [email, salutation, firstname, lastname, token]
     *
     * @return bool
     */
    public static function sendQuestionnaireAssignMail(array $mailData) : bool
    {
        try {
            Yii::$app->mailer->view->params['companyName'] = $mailData['companyName'];
            return Yii::$app
            ->mailer
            ->compose(
                [
                    'text' => 'questionnaire-assign-text',
                    'html' => 'questionnaire-assign-html',
                ],
                [
                    'mailData' => $mailData,
                ]
                )
                ->setFrom(Yii::$app->params['supportEmail'])
                ->setTo(ArrayHelper::getValue($mailData, 'email'))
                ->setSubject(Yii::t('app', 'Datenschutz-Management-Portal: zugewiesener Fragebogen'))
                ->send();
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }
	
	
    /**
     * Send Elearning assign mail
     *
     * @param array $mailData [email, salutation, firstname, lastname]
     *
     * @return bool
     */
    public static function sendElearningAssignMail(array $mailData) : bool
    {
        try {
            Yii::$app->mailer->view->params['companyName'] = $mailData['companyName'];
            return Yii::$app
            ->mailer
            ->compose(
                [
                    'text' => 'elearning-assign-text',
                    'html' => 'elearning-assign-html',
                ],
                [
                    'mailData' => $mailData,
                ]
                )
                ->setFrom(Yii::$app->params['supportEmail'])
                ->setTo(ArrayHelper::getValue($mailData, 'email'))
                ->setSubject(Yii::t('app', 'Datenschutz-Management-Portal: zugewiesene Schulung'))
                ->send();
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }
	    
    /**
     * Send User Help mail to Administrator
     *
     * @param array $mailData [email, salutation, firstname, lastname, questionnaireModel, company, helpText, helpphone]
     *
     * @return bool
     */
    public static function sendQuestionnaireHelpMail(array $mailData) : bool
    {
		$company = ArrayHelper::getValue($mailData, 'company');
        try {
            Yii::$app->mailer->view->params['companyName'] = $mailData['companyName'];
            return Yii::$app
            ->mailer
            ->compose(
                [
                    'text' => 'questionnaire-help-text',
                    'html' => 'questionnaire-help-html',
                ],
                [
                    'mailData' => $mailData,
                ]
                )
                ->setFrom(Yii::$app->params['supportEmail'])
                ->setTo('beratung@ddsc.de')
                ->setReplyTo(ArrayHelper::getValue($mailData, 'email'))
                ->setSubject(Yii::t('app', 'Anfrage von '.$mailData['companyName'].' zum Portal'))
                ->send();
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }
	
	/**
     * Send User questionnaires Finished mail to Administrator
     *
     * @param array $mailData [email, salutation, firstname, lastname, company]
     *
     * @return bool
     */
    public static function sendQuestionnaireFinishMail(array $mailData) : bool
    {
        $company = ArrayHelper::getValue($mailData, 'company');
        try {
            Yii::$app->mailer->view->params['companyName'] = $mailData['companyName'];
            return Yii::$app
            ->mailer
            ->compose(
                [
                    'text' => 'questionnaire-finish-text',
                    'html' => 'questionnaire-finish-html',
                ],
                [
                    'mailData' => $mailData,
                ]
                )
                ->setFrom(Yii::$app->params['supportEmail'])
                ->setTo('beratung@ddsc.de')
                ->setReplyTo(ArrayHelper::getValue($mailData, 'email'))
                ->setSubject(Yii::t('app', ''.$company->name.' hat alle Fragebögen beantwortet'))
                ->send();
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }
	
    /**
     * Send User questionnaires Complete mail to Administrator
     *
     * @param array $mailData [email, salutation, firstname, lastname, company, questionnaireModel]
     *
     * @return bool
     */
    public static function sendQuestionnaireCompleteMail(array $mailData) : bool
    {
        $company = ArrayHelper::getValue($mailData, 'company');
		$questionnaireModel = ArrayHelper::getValue($mailData, 'questionnaireModel');
        try {
            Yii::$app->mailer->view->params['companyName'] = $mailData['companyName'];
            return Yii::$app
            ->mailer
            ->compose(
                [
                    'text' => 'questionnaire-complete-text',
                    'html' => 'questionnaire-complete-html',
                ],
                [
                    'mailData' => $mailData,
                ]
                )
                ->setFrom(Yii::$app->params['supportEmail'])
                ->setTo('beratung@ddsc.de')
                ->setReplyTo(ArrayHelper::getValue($mailData, 'email'))
                ->setSubject(Yii::t('app', ''.$company->name.' hat den Fragebogen '.$questionnaireModel->title.' beantwortet'))
                ->send();
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }
	/**
     * Send Newsletter to the User
     *
     * @param array $mailData [email, salutation, firstname, lastname]
     *
     * @return bool
     */
    public static function sendNewsletterMail(array $mailData) : bool
    {
        try {
            Yii::$app->mailer->view->params['companyName'] = $mailData['companyName'];
            $newsletterModerator = 1;
            Yii::$app->mailer->view->params['newsletterModerator'] = $newsletterModerator;
            $message = Yii::$app->mailer->compose(
                    [
                        'text' => 'newsletter-text',
                        'html' => 'newsletter-html',
                    ],
                    [
                        'mailData' => $mailData,
                    ]
                )->setFrom(Yii::$app->params['supportEmail'])->setTo(ArrayHelper::getValue($mailData, 'email'))->setReplyTo('beratung@ddsc.de')->setSubject(Yii::t('app', ArrayHelper::getValue($mailData, 'emailSubject')));

            /** @var UploadedFile $attachment */
            foreach (ArrayHelper::getValue($mailData, 'attachments') as $attachment)
            {
                $message->attach($attachment->tempName, ['fileName' => $attachment->name]);
            }

            return $message->send();
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }
    
    /**
     * Send Userlist mail to administrator
     *
     * @param array $mailData [email, salutation, firstname, lastname, company]
     * @return bool
     */
    public static function sendImportUserlistMail(array $mailData) : bool
    {
        $company = ArrayHelper::getValue($mailData, 'company');
        $subject = $company->name.' wünscht Mitarbeiterimport';
        Yii::$app->mailer->view->params['companyName'] = $mailData['companyName'];
        try {
            return Yii::$app
            ->mailer
            ->compose(
                [
                    'text' => 'importUserList-text',
                    'html' => 'importUserList-html',
                ],
                [
                    'mailData' => $mailData,
                ]
                )
                ->setFrom(Yii::$app->params['supportEmail'])
                ->setTo('beratung@ddsc.de')
                //->setTo('javed.sarwar@ad20.de')
                ->setReplyTo(ArrayHelper::getValue($mailData, 'email'))
                ->attach(ArrayHelper::getValue($mailData, 'file'))
                ->setSubject(Yii::t('app', $subject))
                ->send();
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }
    
    /**
     * Send Company Pdf Upload mail to administrator
     *
     * @param array $mailData [email, salutation, firstname, lastname, company]
     * @return bool
     */
    public static function sendCompanyPdfUploadMail(array $mailData) : bool
    {        
        try {
            Yii::$app->mailer->view->params['companyName'] = $mailData['companyName'];
            return Yii::$app
            ->mailer
            ->compose(
                [
                    'text' => 'companyPdfUpload-text',
                    'html' => 'companyPdfUpload-html',
                ],
                [
                    'mailData' => $mailData,
                ]
                )
                ->setFrom(Yii::$app->params['supportEmail'])
                ->setTo('beratung@ddsc.de')
                //->setTo('javed.sarwar@ad20.de')
            ->setReplyTo(ArrayHelper::getValue($mailData, 'email'))
            ->attach(ArrayHelper::getValue($mailData, 'file'))
            ->setSubject(Yii::t('app', 'AV-Vertrag unterzeichnet'))
            ->send();
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }
	
	    /**
     * Send schulung again mail
     *
     * @param array $mailData [email, salutation, firstname, lastname]
     *
     * @return bool
     */
    public static function sendSchulungAgainMail(array $mailData) : bool
    {
        try {
            Yii::$app->mailer->view->params['companyName'] = $mailData['companyName'];
            return Yii::$app
            ->mailer
            ->compose(
                [
                    'text' => 'schulung-again-text',
                    'html' => 'schulung-again-html',
                ],
                [
                    'mailData' => $mailData,
                ]
                )
                ->setFrom(Yii::$app->params['supportEmail'])
                ->setTo(ArrayHelper::getValue($mailData, 'email'))
                ->setSubject(ArrayHelper::getValue($mailData, 'subject'))
                ->send();
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }



   /**
     * Reminder special code run only once
     *
     * @param array $mailData [email, salutation, firstname, lastname]
     *
     * @return bool
     */
    public static function sendSchulungAgainMailReminder(array $mailData) : bool
    {
        try {
            Yii::$app->mailer->view->params['companyName'] = $mailData['companyName'];
            return Yii::$app
            ->mailer
            ->compose(
                [
                    'text' => 'schulung-reminder-text',
                    'html' => 'schulung-reminder-html',
                ],
                [
                    'mailData' => $mailData,
                ]
                )
                ->setFrom(Yii::$app->params['supportEmail'])
                ->setTo(ArrayHelper::getValue($mailData, 'email'))
                ->setSubject(Yii::t('app', 'Datenschutz-Management-Portal: Wiederholung Schulung'))
                ->send();
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }

    /**
     * Reminder special code run only once
     *
     * @param array $mailData [email, salutation, firstname, lastname]
     *
     * @return bool
     */
    public static function sendSchulungAgainMailSpecialReminder(array $mailData) : bool
    {
        try {
            Yii::$app->mailer->view->params['companyName'] = $mailData['companyName'];
            return Yii::$app
            ->mailer
            ->compose(
                [
                    'text' => 'schulung-reminder-special-text',
                    'html' => 'schulung-reminder-special-html',
                ],
                [
                    'mailData' => $mailData,
                ]
                )
                ->setFrom(Yii::$app->params['supportEmail'])
                ->setTo(ArrayHelper::getValue($mailData, 'email'))
                ->setSubject(ArrayHelper::getValue($mailData, 'subject'))
                ->send();
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }


       /**
     * Reminder special code run a week before due_date
     *
     * @param array $mailData [email, salutation, firstname, lastname]
     *
     * @return bool
     */
    public static function sendSchulungMailReminderBeforeDueDate(array $mailData) : bool
    {
        try {
            Yii::$app->mailer->view->params['companyName'] = $mailData['companyName'];
            return Yii::$app
            ->mailer
            ->compose(
                [
                    'text' => 'schulung-reminder-before-duedate-text',
                    'html' => 'schulung-reminder-before-duedate-html',
                ],
                [
                    'mailData' => $mailData,
                ]
                )
                ->setFrom(Yii::$app->params['supportEmail'])
                ->setTo(ArrayHelper::getValue($mailData, 'email'))
                ->setSubject(ArrayHelper::getValue($mailData, 'subject'))
                ->send();
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }


       /**
     * Reminder special code run a week before due_date
     *
     * @param array $mailData [email, salutation, firstname, lastname]
     *
     * @return bool
     */
    public static function sendSchulungMailReminderAfterDueDate(array $mailData) : bool
    {
        try {
            Yii::$app->mailer->view->params['companyName'] = $mailData['companyName'];
            return Yii::$app
            ->mailer
            ->compose(
                [
                    'text' => 'schulung-reminder-after-duedate-text',
                    'html' => 'schulung-reminder-after-duedate-html',
                ],
                [
                    'mailData' => $mailData,
                ]
                )
                ->setFrom(Yii::$app->params['supportEmail'])
                ->setTo(ArrayHelper::getValue($mailData, 'email'))
                ->setSubject(ArrayHelper::getValue($mailData, 'subject'))
                ->send();
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }

}
