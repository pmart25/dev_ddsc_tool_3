<?php
/**
 * HtmlFile.php
 *
 * @author      pablo.martinez
 *
 */
namespace common\components;


use Yii;
use yii\helpers\ArrayHelper;
use common\models\Company;
use common\models\gii\CompaniesHasUsers;

use common\models\MindmapQuestionShorttext;
use common\models\MindmapAnswerShorttext;
use common\models\QuestionHasMindmapShorttext;


use common\models\Questionnaire;
use common\models\gii\QuestionnairesHasIndustries;
use common\models\gii\QuestionnairesHasQuestions;
use common\models\QuestionnaireCategory;
use common\models\Question;
use common\models\File;
use common\models\gii\QuestionsHasUserFiles;
use common\models\gii\ViewAnswerByCompanies;
use common\models\QuestionVisibilityRule;

use frontend\controllers\QuestionnairesController;


use common\models\AnswerFieldHasQuestionnaire;
use common\models\AnswerGroup;
use common\models\AnswerField;
use common\models\Answer;


use yii\base\Model;
use yii\db\Query;
use yii\db\Expression;

class HtmlFile 
{


    public static int $debug_mode = 1;

   
	
	/**
     * generate a MindMap file, with the answers given by moderator
     *
     * @param integer $id company Id
     *
     * @return string
     */




     /**
     * check if this question has already complete the conditions for been shown
     *
     * @param integer $id company Id
     *
     * @return string
     */


    public static function visibilityRulesByQuestion(  $companyId, $questionId)
    {
          
         // check if the question has visibility rules -> if not is visible
         //check Question::isVisibleByRule

         $isVisible = 1  ; // is visble

         //


        // $questionVisibilityRules = QuestionVisibilityRule::find()->where([  ])->all();


         if (empty($questionVisibilityRules) )
         {

         }


         return $isVisible;


    }    



        /**
     * Check if user is allowed to access view
     *
     * @param Questionnaire $questionnaireModel
     * @return bool
     */
    private static function validateViewPermission(Questionnaire $questionnaireModel) : bool
    {
        // Block templates for normal users
        if ($questionnaireModel->is_template && Yii::$app->session->get('companyId')) {
            return false;
        }

        // Check this questionnaire is not owned by another company
        if ($questionnaireModel->company_id !== null &&
            $questionnaireModel->company_id !== (int)Yii::$app->session->get('companyId')
        ) {
            return false;
        }

        // Ensure users can only access this questionnaire when they are assigned
        if (Yii::$app->user->can('user') &&
            !Questionnaire::isUserAssigned($questionnaireModel->id, Yii::$app->user->id)
        ) {
            return false;
        }

        // Check if answer/questionnaire rules are blocking this questionnaire
        if (Yii::$app->user->can('moderator') && !$questionnaireModel->isAvailableByAnswers()) {
            return false;
        }

        return true;
    }


     /**
     * check if this question has some short text to substite in the mindmap_short_text table. If yes return the text for substitute.
     *
     * @param integer $id company Id
     *
     * @return string
     */


    public static function substituteQuestionsByShorttext( $question_id, $questionTitle )
    {


        
        
        if ($mindMapShorttext = MindmapQuestionShorttext::find()->where([ 'question_id' => $question_id])->one())
        {
            return $mindMapShorttext->short_text;

        } else {
            return $questionTitle;
        }

    }


    
     /**
     * check if this answer has some short text to substite in the mindmap_short_text table. If yes return the text for substitute.
     *
     * @param integer $id company Id
     *
     * @return string
     */


    public static function substituteAnswersByShorttext( ViewAnswerByCompanies $answer, $answerValue )
    {

        
        if ($mindMapShorttext = MindmapAnswerShorttext::find()->where([ 'answer_field_id' => $answer->answer_field_id])->one())
        {


            if (!empty($mindMapShorttext->short_text))
            {
                return $mindMapShorttext->short_text;
            }
            else
            {
                return $answerValue;
            }


        } else {
            return $answerValue;
        }

    }



        
     /**
     * check if this answer has some short text to substite in the mindmap_short_text table. If yes return the text for substitute.
     *
     * @param integer $id company Id
     *
     * @return string
     */


    public static function substituteAnswersByIcon( ViewAnswerByCompanies $answer )
    {

        
        if ($mindMapShorttext = MindmapAnswerShorttext::find()->where([ 'answer_field_id' => $answer->answer_field_id])->one())
        {

            if(!empty($mindMapShorttext->icon))
            {


                    /*
                        •	<icon BUILTIN="button_ok"/>
                        •	<icon BUILTIN="button_cancel"/>
                        •	<icon BUILTIN="messagebox_warning"/>
                        •	<icon BUILTIN="hourglass"/>
                        •	<icon BUILTIN="info"/>
                        */

                        $index = intval($mindMapShorttext->icon);
                        switch (intval($index)) 
                        {
                             case 1:
                                return '<icon BUILTIN="button_ok"/>';
                                break;
                             case 2:
                                return '<icon BUILTIN="button_cancel"/>';
                                break;
                             case 3:
                                return '<icon BUILTIN="messagebox_warning"/>';
                                break;
                             case 4:
                                return '<icon BUILTIN="hourglass"/>';
                                break;
                             case 5:
                                return '<icon BUILTIN="info"/>';
                                break;
                        }        

                

            } else {
               
                return '';

            }


            

        } else {
            return "";
        }

    }






     /**
     * check if the question has a file uploaded for this company, and return icon of clip
     *
     * @param integer $id company Id
     *
     * @return string
     */


    public static function checkQuestionHasUserFileUpload( $companyId, Question $question )
    {

        
        if ($file = QuestionsHasUserFiles::find()->where([ 'question_id' => $question->id, 'company_id' => $companyId ])->one())
        {

            if(!empty($file))
            {


                    /*
                        •	<icon BUILTIN="attach"/>
                        */

                    
                        return '<icon BUILTIN="attach"/>';
                

            } else {
               
                return '';

            }


            

        } else {
            return "";
        }

    }




    /**
     *  provide if is present the details of the function
     *
     * @param question $question
     *
     * @return string
     */


    public static function addQuestionsDetails( $question_id )
    {

        
        if ($mindMapShorttext = MindmapQuestionShorttext::find()->where([ 'question_id' => $question_id])->one())
        {

            if(!empty($mindMapShorttext->info_text))
            {


                    /*
                      <richcontent CONTENT-TYPE="xml/" TYPE="DETAILS">
                      <html>
                      <head>
                      </head>
                      <body>
                      <p>
                      So sehen Details aus
                      </p>
                      </body>
                      </html></richcontent>
                     */

                        $details = '
                        
                        <richcontent CONTENT-TYPE="xml/" TYPE="DETAILS">
                        <html>
                        <head>
                        </head>
                        <body>
                        <p>
                        '.$mindMapShorttext->info_text.'
                        </p>
                        </body>
                        </html></richcontent>
                        ';

                       return $details; 

                

            } else {
               
                return '';

            }


            

        } else {
            return "";
        }

    }



    /**
     * generate a Html file, with the answers given by moderator
     *
     * @param integer $id company Id
     * @param integer $debug debug mode on off
     * @param integer $mode dark_mode, or white_mode
     *
     * @return string
     */

    public static function generateHtmlTextFile( $id, $debug, $darkmode = 0): string
    {
        

        
        


        $status = 3;

        //self::$debug_mode = $debug;

        self::$debug_mode = 1;
      

        /*
        $questionnairesForThisCompany = Questionnaire::find()
        ->alias('q')
        ->where([ 'q.status' => $status ])->all(); */
        
        $companyId = $id;
        
        if ($id)
        {
            $industry = 0;
            if ($company = Company::findIdentity($id))
            {
                $industry = $company->industry_id;
                $companyName = $company->name;
            }

        }       
        


        $query = new Query;    
        




                


        $questionnairesForThisCompany = Questionnaire::find()
        ->alias('q')
        ->leftJoin(
            Company::tableName() . ' c',
            'q.company_id = c.id'
        )
        ->leftJoin(
            AnswerFieldHasQuestionnaire::tableName() . ' afq',
            'afq.questionnaire_id = q.id'
        )
        ->leftJoin(
            AnswerField::tableName() . ' af',
            'af.id = afq.answer_field_id AND af.archived = FALSE'
        )
        ->leftJoin(
            Answer::tableName() . ' a',
            'a.answer_field_id = af.id'
        )
        ->leftJoin(
            CompaniesHasUsers::tableName() . ' cu',
            'cu.user_id = a.user_id'
        )
        ->leftJoin(
            QuestionnairesHasIndustries::tableName() . ' qhi',
            'qhi.questionnaire_id = q.id'
        )
                
                // Only global or current companies specific questionnaires
        ->andWhere([
            '=', 'q.status', 1
        ])   
        ->andWhere([
            'OR',
            [ '=', 'q.company_id', $id ],
            [ '=', 'qhi.industry_id', $industry ]
            //[ '!=', 'q.questionnaire_category_id', null ]
        ])
        ->andWhere([
            'IS', 'afq.id', NULL
        ])
        ->orWhere([
            'AND',
            [ 'IS NOT', 'a.is_answered', NULL ],
            [ '=', 'cu.company_id', $id ]
            //[ '!=', 'q.questionnaire_category_id', null ]
        ])
        ->orderBy('questionnaire_category_id')
     
        ->all();





       $content = "";

       if (self::$debug_mode == 0) {
 
        $content = $content  . '<map version="freeplane 1.9.13"> <node TEXT=" Bestandaufnahme - '.$companyName.'  - '.date('d.m.Y').' "   > ';

        
        $content = self::setTemplate($content, $darkmode);

        //$content = self::setTemplate( $content );


       } else {

        $content = $content  . '<html><body> <p> node TEXT= Bestandaufnahme - '.$companyName.'  - '.date('d.m.Y').' "   </p>';

       }
 
       



        //*************************************** */




                //Außenwirkung - start 
                if (self::$debug_mode == 0) {
 
                    $content = $content  .'<node   TEXT=" Außenwirkung  ">  <!-- open Außenwirkung   -->';
                    $content = $content  .'</node>  <!-- close  Außenwirkung   -->';
                    //Außenwirkung - close
                    //Fragen zu hochgeladenen ... - start 
                    $content = $content  .'<node   TEXT=" Fragen zu hochgeladenen Dokumenten ">  <!-- open Fragen zu hochgeladenen Dokumenten  -->';
                    $content = $content  .'</node>  <!-- close  Fragen zu hochgeladenen Dokumenten  -->';
                    //Fragen zu hochgeladenen ... - close
                    //PORTAL - start 
                    $content = $content  .'<node   TEXT=" Portal ">  <!-- open portal  -->';

                } else {
                    $content = $content  . '<p> node   TEXT=" Außenwirkung  ">  !-- open Außenwirkung   --</p>';
                    $content = $content  . '<p> /node>  <!-- close  Außenwirkung   --></p>';
                    //Außenwirkung - close
                    //Fragen zu hochgeladenen ... - start 
                    $content = $content  . '<p> node   TEXT=" Fragen zu hochgeladenen Dokumenten ">  <!-- open Fragen zu hochgeladenen Dokumenten  --</p>';
                    $content = $content  . '<p> /node>  <!-- close  Fragen zu hochgeladenen Dokumenten  --</p>';
                    //Fragen zu hochgeladenen ... - close
                    //PORTAL - start 
                    $content = $content  . '<p> node   TEXT=" Portal ">  -- open portal  --</p>';
  
                }

                $categories = QuestionnaireCategory::find()->all();
   
                foreach ($categories as $category)
                {


                    if (self::$debug_mode == 0) {
 
                        $content = $content  .'<node   TEXT="'.$category->title.' ">';
    
                    } else {
                                
                        $content = $content  .'<p> node   TEXT="'.$category->title.' " </p>';
    
                    }

                   
                    foreach ($questionnairesForThisCompany as $questionnaire)
                    {

                        //check if this quesstionnaire has category --> if not is a child 
                        //then chekc if is a template
                        $questionnaireVisible = self::validateViewPermission($questionnaire);

                        if($questionnaire->is_template === 0) {

                            $parentQuestionnaire = Questionnaire::find()->where([ 'id' => $questionnaire->template_id ])->one();
                            //$questionnaire->questionnaire_category_id = $parentQuestionnaire->questionnaire_category_id;

                        }

                        // *************************************************************************************************************
                        // start here for new implementation

                        if ( (($questionnaire->questionnaire_category_id === $category->id) && ($questionnaire->is_template === 0)   )||
                            isset($parentQuestionnaire)) 
                        {
                            

                                if ( $category-> id === $questionnaire->questionnaire_category_id  || 
                                    $category->id === $parentQuestionnaire->questionnaire_category_id  ) //if for category node
                                {
                            
                                    //echo '<p> &lt;node  TEXT=" questionnaire title : '.$questionnaire->title.' - questionnaire category: '.$questionnaire->questionnaire_category_id.'" &gt;  </p>';
                                    if (self::$debug_mode == 0) {
    
                                        $content = $content   . '<node  LINK="https://tool.ddsc.de/questionnaires/'.$questionnaire->id.'"  TEXT="'.$questionnaire->title.'" >';
                    
                                    } else {
                                                
                                        $content = $content   . '<p> node  LINK="https://tool.ddsc.de/questionnaires/'.$questionnaire->id.'"  TEXT="'.$questionnaire->title.'" </p>';
                    
                                    }


                                    $content = $content . self::callQuestionQuery($companyId, strval($questionnaire->id));

                                    $content = $content   . '</node>   <!-- close questionnaire id:'.$questionnaire->id.' -->'; 

                                }//.if category is in category                
                            
                         

                    }//.questionnaire  
                    
                    //replace character in all content
                    $content = str_replace('&', 'and',$content);
                  
                    //$content = $content   . '</node>   <!-- close category questionnaire id:'.$category->id.' -->\n';
                   }//. foreach questionnaire 
                   $content = $content   . '</node>   <!-- close category questionnaire id:'.$category->id.' -->';
                }//. foreachcategory


                //PORTAL - end
                $content = $content   . '</node>  <!-- close portal  -->';



                if (self::$debug_mode == 0) {
 
                    //echo "<p> &lt;/node&gt;</p>"; //.end of file
                    $content = $content   . '</node>';
                    //echo "<p> &lt;/map&gt;</p>"; //.end of file
                    $content = $content   . '</map>';

                } else {
                            
                    //echo "<p> &lt;/node&gt;</p>"; //.end of file
                    $content = $content   . '</node></node>';
                    //echo "<p> &lt;/map&gt;</p>"; //.end of file
                    $content = $content   . '</map></body></html>';

                }

            
                
        return $content;

    }


     /**
     *  provide if is present the details of the function
     *
     * @param question $question
     *
     * @return string
     */


    public static function callQuestionQuery( $companyId, $questionnaire_id)
    {

       
        $content = "";
        $questionTitle = "";
        $details = "";

        $content = $content  .'<!-- value of function callQuestionQuery questionnaire_id : -->';
       
  
        $id = $questionnaire_id;

        
     


        // Load questionnaire
        if (!$questionnaireModel = Questionnaire::findById($id)) {
            return $content = $content  .' <!-- "error Load questionnaire" -->';
        }
        
        if (Yii::$app->user->can("restrictedadmin") && Yii::$app->session->get('companyID') )
            Yii::$app->session->set('companyId', Yii::$app->session->get('companyID'));


        // Validate permission

     

                // Block templates for normal users
        if ($questionnaireModel->is_template && Yii::$app->session->get('companyId')) {
            return $content = $content  .'<!-- "error Block templates for normal users" --> ';
          }
        
                // Check this questionnaire is not owned by another company

             
                
        if ($questionnaireModel->company_id !== null &&
             $questionnaireModel->company_id !== intval($companyId)
        ) {
            return $content = $content  .'<!-- "error Check this questionnaire is not owned by another company  -->';
          }
        
        
      
          // Redirect to view for company-switched admins
        /*  
        if (!Yii::$app->session->get('companyId')) {
            return $content = $content  .'"error No Company Id" ';
        }
        */

        // Set videos and files
        $videos = $questionnaireModel->questionnaireVideos;
        $files = $questionnaireModel->files;

        // Get data from template questionnaire
        if ($questionnaireModel->template_id) {
            $questionnaireTemplate = Questionnaire::findTemplateById($questionnaireModel->template_id);
            
            if ($questionnaireTemplate)
            {
                // Load template data into questionnaire for output
                $questionnaireModel->questionnaire_category_id = $questionnaireTemplate->questionnaire_category_id;

                // if this questionnaire is derived from Template
                if ($questionnaireModel->introduction == '')
                    $questionnaireModel->introduction = $questionnaireTemplate->introduction;

                $videos = array_merge($questionnaireTemplate->questionnaireVideos, $videos);
                $files = array_merge($questionnaireTemplate->files, $files);
            }
        }

       
        $questionnaireModel = Questionnaire::find()->where([ 'id' => $questionnaire_id])->one();

        
        $questions = ($questionnaireModel->template_id) ? 
                     Question::findQuestionsByQuestionnaireId($questionnaireModel->template_id, $questionnaireModel->id) :
                     Question::findQuestionsByQuestionnaireId($questionnaireModel->id, $questionnaireModel->id);





        foreach ( $questions as $question) 
        {


        $isVisible = 0;
        $icons = "";  //check if the question has a icon

        if($question->isVisibleByRule($questionnaireModel))
            {
                $isVisible = 1;
                $isAnswered = 0;
                if( $question->isAnswered($questionnaire_id))
                    $isAnswered = 1;

               
            }


        if (is_array($question->answerGroups) && count((array)$question->answerGroups)) :

  
                foreach ($question->answerGroups as $answerGroup) :
                    // Extract fields
                    $answerFields = $answerGroup->answerFields;
                    $hasAnswers = false;
                    
                    foreach ($answerFields as $answerField) {
                        $answers = \yii\helpers\ArrayHelper::toArray($answerField->answers);
            
                        array_walk_recursive($answers, function ($item, $key) use (&$hasAnswers) {
                            if ($key === 'is_answered' && (int)$item === 1) {
                                $hasAnswers = true;
                            }
                        });
                    }
            
                    $options = [ 'answerFields' => $answerFields, 'showDefaults' => !$hasAnswers ];

             
                endforeach; //.foreach  $answerGroup
        endif;
      
        if (self::$debug_mode == 0) {
 

            if ($isVisible == 1)   //show if it is visible
            {
                $content = $content  .'<!-- call question Query -->';
                //give the value of questions for mindmap file
                //NORMAL MODE
                $questionTitle =  self::substituteQuestionsByShorttext( $question->id, $question->title );
                $details = self::addQuestionsDetails( $question );
                //$questionTitle =  $question->title ;
                //$details = "";
               
    
                $questionTitle  = self::stringChecks($questionTitle);
    
               
                $content = $content   . '<!--    id:  '.$question->id.'    question title:'.$question->title.'  - questionTitle:'.$questionTitle.' -->';

                if ($isAnswered == 1)   //show if it is visible and answered
                {
                    $content = $content   .  '   <node  TEXT="'.$questionTitle.'" >'.$details; 
                    $content = $content   . self::checkQuestionHasUserFileUpload( $companyId, $question );
                }
                else
                {
                    
                    // background red if it is not answered
                    $content = $content   .  '   <node  TEXT="'.$questionTitle.'"  BACKGROUND_COLOR="#ff3333" >'.$details;    
                }
                
                                
                $content = $content  . self::callAnswerQuery ( $options , $answerGroup, $icons );
                             
                $content = $content  . '</node>';
                $content = $content   . '<!-- close question -->';

            }

           
        } else {
                    

            //DEBUG MODE!
            $content = $content  .'<p>  debug: call question Query questionnaire_id : '.$questionnaire_id.' </p>';
            $content = $content  .'<p> question id: '.$question->id.' -  question title: '.$question->title.' - isVisible: '.$isVisible.' - isAnswered: '.$isAnswered.' </p>';
            //$content = $content  .'<p> callAnswerQuery : '. self::callAnswerQuery ( $options , $answerGroup, $icons ).'</p> '.
            $content = $content  .'<p> callAnswerQueryNew : </p>'. self::callAnswerQueryNew ( $options , $answerGroup, $icons, $questionnaire_id ).'';
            $content = $content   . '<!-- close question -->';
            
      

        }

       }//.foreach question

       return $content;
       

    }


    
    public static function setTemplate( $content, $darkmode )
    {

            //format 
               
            if ($darkmode == true) {
 
               $background = "background='#333333'"; 
               $textcolor = " COLOR='#fdf6e3' BACKGROUND_COLOR='#073642' ";

            } else {

                $background = "";
                $textcolor = "";

            }


            $content = $content  ."
            <hook NAME='accessories/plugins/AutomaticLayout.properties' VALUE='ALL'/>
            <hook NAME='MapStyle' ".$background." zoom='0.494'>
                <properties show_icon_for_attributes='true' edgeColorConfiguration='#808080ff,#ff0000ff,#0000ffff,#00ff00ff,#ff00ffff,#00ffffff,#7c0000ff,#00007cff,#007c00ff,#7c007cff,#007c7cff,#7c7c00ff' show_note_icons='true' associatedTemplateLocation='template:/dark_solarized_template.mm' fit_to_viewport='false'/>

            <map_styles>
            <stylenode LOCALIZED_TEXT='styles.root_node' STYLE='oval' UNIFORM_SHAPE='true' VGAP_QUANTITY='24 pt'>
            <font SIZE='24'/>
            <stylenode LOCALIZED_TEXT='styles.predefined' POSITION='right' STYLE='bubble'>
            <stylenode LOCALIZED_TEXT='default' ID='ID_1664261437' ICON_SIZE='12 pt' FORMAT_AS_HYPERLINK='false' COLOR='#002b36' BACKGROUND_COLOR='#fdf6e3' STYLE='bubble' SHAPE_HORIZONTAL_MARGIN='8 pt' SHAPE_VERTICAL_MARGIN='5 pt' NUMBERED='false' FORMAT='STANDARD_FORMAT' TEXT_ALIGN='DEFAULT' BORDER_WIDTH_LIKE_EDGE='false' BORDER_WIDTH='1.9 px' BORDER_COLOR_LIKE_EDGE='false' BORDER_COLOR='#f0f0f0' BORDER_DASH_LIKE_EDGE='true' BORDER_DASH='SOLID' VGAP_QUANTITY='3 pt' CHILD_NODES_ALIGNMENT='BY_CENTER' MAX_WIDTH='10 cm' MIN_WIDTH='0 cm'>
            <arrowlink SHAPE='CUBIC_CURVE' COLOR='#fdf6e3' WIDTH='2' TRANSPARENCY='255' DASH='' FONT_SIZE='9' FONT_FAMILY='SansSerif' DESTINATION='ID_1664261437' STARTINCLINATION='132.51534 pt;-32.2454 pt;' ENDINCLINATION='132.51534 pt;23.85276 pt;' STARTARROW='NONE' ENDARROW='DEFAULT'/>
            <font NAME='SansSerif' SIZE='11' BOLD='false' STRIKETHROUGH='false' ITALIC='false'/>
            <edge STYLE='bezier' COLOR='#93a1a1' WIDTH='3' DASH='SOLID'/>
            <richcontent CONTENT-TYPE='plain/auto' TYPE='DETAILS'/>
            <richcontent TYPE='NOTE' CONTENT-TYPE='plain/auto'/>
            </stylenode>
            <stylenode LOCALIZED_TEXT='defaultstyle.details' COLOR='#fdf6e3' BACKGROUND_COLOR='#073642' BACKGROUND_ALPHA='0'>
            <font SIZE='10'/>
            </stylenode>
            <stylenode LOCALIZED_TEXT='defaultstyle.attributes'>
            <font SIZE='10'/>
            </stylenode>
            <stylenode LOCALIZED_TEXT='defaultstyle.note' COLOR='#000000' BACKGROUND_COLOR='#2aa198' TEXT_ALIGN='LEFT'>
            <icon BUILTIN='clock2'/>
            <font SIZE='10' ITALIC='true'/>
            </stylenode>
            <stylenode LOCALIZED_TEXT='defaultstyle.selection' COLOR='#333333' BACKGROUND_COLOR='#cccccc' STYLE='bubble' SHAPE_HORIZONTAL_MARGIN='8 pt' SHAPE_VERTICAL_MARGIN='5 pt' BORDER_WIDTH='3.8 px' BORDER_COLOR_LIKE_EDGE='false' BORDER_COLOR='#cc0018'/>
            <stylenode LOCALIZED_TEXT='defaultstyle.floating'>
            <edge STYLE='hide_edge'/>
            <cloud COLOR='#f0f0f0' SHAPE='ROUND_RECT'/>
            </stylenode>
            </stylenode>
            <stylenode LOCALIZED_TEXT='styles.user-defined' POSITION='right' STYLE='bubble'>
            <stylenode LOCALIZED_TEXT='styles.important' ID='ID_1940777954' BORDER_COLOR_LIKE_EDGE='false' BORDER_COLOR='#bf616a'>
            <icon BUILTIN='yes'/>
            <arrowlink COLOR='#bf616a' TRANSPARENCY='255' DESTINATION='ID_1940777954'/>
            <font NAME='Ubuntu' SIZE='12' BOLD='true'/>
            </stylenode>
            <stylenode TEXT='Ursprung' COLOR='#ffffff' BACKGROUND_COLOR='#cc0018' STYLE='bubble' SHAPE_HORIZONTAL_MARGIN='10 pt' SHAPE_VERTICAL_MARGIN='10 pt' BORDER_WIDTH='3.1 px' BORDER_COLOR_LIKE_EDGE='true' BORDER_DASH_LIKE_EDGE='true'>
            <font SIZE='18' BOLD='true'/>
            </stylenode>
            <stylenode TEXT='Inaktiv' COLOR='#858585' BACKGROUND_COLOR='#333333' STYLE='as_parent' SHAPE_HORIZONTAL_MARGIN='8 pt' SHAPE_VERTICAL_MARGIN='5 pt' BORDER_COLOR_LIKE_EDGE='true'>
            <icon BUILTIN='button_cancel'/>
            <font SIZE='11'/>
            </stylenode>
            <stylenode TEXT='Ignore' COLOR='#737373' BACKGROUND_COLOR='#1f1f1f' STYLE='as_parent' SHAPE_HORIZONTAL_MARGIN='8 pt' SHAPE_VERTICAL_MARGIN='5 pt' BORDER_COLOR_LIKE_EDGE='true'>
            <font SIZE='12'/>
            </stylenode>
            <stylenode TEXT='Done' COLOR='#000000' BACKGROUND_COLOR='#02d00c' STYLE='as_parent' SHAPE_HORIZONTAL_MARGIN='8 pt' SHAPE_VERTICAL_MARGIN='5 pt' BORDER_COLOR_LIKE_EDGE='true'>
            <font SIZE='12'/>
            </stylenode>
            </stylenode>
            <stylenode LOCALIZED_TEXT='styles.AutomaticLayout' POSITION='right' STYLE='bubble'>
            <stylenode LOCALIZED_TEXT='AutomaticLayout.level.root' COLOR='#ffffff' BACKGROUND_COLOR='#002b36' STYLE='bubble' SHAPE_HORIZONTAL_MARGIN='10 pt' SHAPE_VERTICAL_MARGIN='10 pt' BORDER_WIDTH='3.1 px' BORDER_COLOR_LIKE_EDGE='true' BORDER_DASH_LIKE_EDGE='true'>
            <font SIZE='18' BOLD='true'/>
            </stylenode>
            <stylenode LOCALIZED_TEXT='AutomaticLayout.level,1' ".$textcolor." STYLE='fork' SHAPE_HORIZONTAL_MARGIN='8 pt' SHAPE_VERTICAL_MARGIN='5 pt'>
            <font SIZE='16'/>
            </stylenode>
            <stylenode LOCALIZED_TEXT='AutomaticLayout.level,2' ".$textcolor." BACKGROUND_ALPHA='0' STYLE='fork' SHAPE_HORIZONTAL_MARGIN='8 pt' SHAPE_VERTICAL_MARGIN='5 pt' BORDER_COLOR='#f0f0f0'>
            <font SIZE='14'/>
            </stylenode>
            <stylenode LOCALIZED_TEXT='AutomaticLayout.level,3' ".$textcolor." BACKGROUND_ALPHA='0' STYLE='fork' SHAPE_HORIZONTAL_MARGIN='8 pt' SHAPE_VERTICAL_MARGIN='5 pt' BORDER_COLOR_LIKE_EDGE='true'>
            <font SIZE='12'/>
            </stylenode>
            <stylenode LOCALIZED_TEXT='AutomaticLayout.level,4' ".$textcolor." BACKGROUND_ALPHA='0' STYLE='fork' SHAPE_HORIZONTAL_MARGIN='8 pt' SHAPE_VERTICAL_MARGIN='5 pt' BORDER_COLOR_LIKE_EDGE='true'>
            <font SIZE='11'/>
            </stylenode>
            <stylenode LOCALIZED_TEXT='AutomaticLayout.level,5' ".$textcolor." BACKGROUND_ALPHA='0' STYLE='fork' SHAPE_HORIZONTAL_MARGIN='8 pt' SHAPE_VERTICAL_MARGIN='5 pt' BORDER_COLOR_LIKE_EDGE='true'>
            <font SIZE='11'/>
            </stylenode>
            <stylenode LOCALIZED_TEXT='AutomaticLayout.level,6' ".$textcolor." BACKGROUND_ALPHA='0' STYLE='fork' SHAPE_HORIZONTAL_MARGIN='8 pt' SHAPE_VERTICAL_MARGIN='5 pt' BORDER_COLOR_LIKE_EDGE='true'>
            <font SIZE='10'/>
            </stylenode>
            <stylenode LOCALIZED_TEXT='AutomaticLayout.level,7' ".$textcolor." BACKGROUND_ALPHA='0' STYLE='fork' SHAPE_HORIZONTAL_MARGIN='8 pt' SHAPE_VERTICAL_MARGIN='5 pt' BORDER_COLOR='#f0f0f0'>
            <font SIZE='10'/>
            </stylenode>
            <stylenode LOCALIZED_TEXT='AutomaticLayout.level,8' ".$textcolor." BACKGROUND_ALPHA='0' STYLE='fork' SHAPE_HORIZONTAL_MARGIN='8 pt' SHAPE_VERTICAL_MARGIN='5 pt' BORDER_COLOR='#f0f0f0'>
            <font SIZE='10'/>
            </stylenode>
            <stylenode LOCALIZED_TEXT='AutomaticLayout.level,9' BORDER_COLOR='#f0f0f0' ".$textcolor." BACKGROUND_ALPHA='0' STYLE='fork' SHAPE_HORIZONTAL_MARGIN='8 pt' SHAPE_VERTICAL_MARGIN='5 pt'>
            <font SIZE='10'/>
            </stylenode>
            <stylenode LOCALIZED_TEXT='AutomaticLayout.level,10' BORDER_COLOR='#f0f0f0' ".$textcolor." BACKGROUND_ALPHA='0' STYLE='fork' SHAPE_HORIZONTAL_MARGIN='8 pt' SHAPE_VERTICAL_MARGIN='5 pt'>
            <font SIZE='9'/>
            </stylenode>
            </stylenode>
            </stylenode>
            </map_styles>
            </hook>
            ";

            //legende
            $content = $content  ."
            <node TEXT='Legende' FOLDED='false' POSITION='left' ID='ID_1372122823' CREATED='1679064483966' MODIFIED='1679064485720'>
            <node TEXT='Fertig' STYLE_REF='Done' ID='ID_624755033' CREATED='1679064488303' MODIFIED='1679064590232'>
            <node TEXT='F1' ID='ID_1192365198' CREATED='1679064552271' MODIFIED='1679064553288'/>
            </node>
            <node TEXT='Node Bearbeiten' ID='ID_1088128879' CREATED='1679064505374' MODIFIED='1679064508520'>
            <node TEXT='F2' ID='ID_377808759' CREATED='1679064554615' MODIFIED='1679064555424'/>
            </node>
            <node TEXT='Details zur Node' ID='ID_297959061' CREATED='1679064495070' MODIFIED='1679064516085'><richcontent CONTENT-TYPE='xml/' TYPE='DETAILS'>
            <html>
              <head>
                
              </head>
              <body>
                <p>
                  So sehen Details aus
                </p>
              </body>
            </html></richcontent>
            <node TEXT='F3' ID='ID_481171730' CREATED='1679064556407' MODIFIED='1679064557192'/>
            </node>
            <node TEXT='Ignorieren' STYLE_REF='Ignore' ID='ID_1705979092' CREATED='1679064517439' MODIFIED='1679064592696'>
            <node TEXT='F4' ID='ID_1681200852' CREATED='1679064558438' MODIFIED='1679064559992'/>
            </node>
            <node TEXT='Ok' ID='ID_891209679' CREATED='1679064524591' MODIFIED='1679064594815'>
            <icon BUILTIN='button_ok'/>
            <node TEXT='F5' ID='ID_1967101755' CREATED='1679064562407' MODIFIED='1679064564953'/>
            </node>
            <node TEXT='Nicht Ok' ID='ID_1307693817' CREATED='1679064527071' MODIFIED='1679064595159'>
            <icon BUILTIN='button_cancel'/>
            <node TEXT='F6' ID='ID_1898585306' CREATED='1679064566119' MODIFIED='1679064567624'/>
            </node>
            <node TEXT='Achtung' ID='ID_841773462' CREATED='1679064530583' MODIFIED='1679064595895'>
            <icon BUILTIN='messagebox_warning'/>
            <node TEXT='F7' ID='ID_1885494883' CREATED='1679064568471' MODIFIED='1679064569880'/>
            </node>
            <node TEXT='In Planung' ID='ID_1196427680' CREATED='1679064535455' MODIFIED='1679064596327'>
            <icon BUILTIN='hourglass'/>
            <node TEXT='F8' ID='ID_611844548' CREATED='1679064572102' MODIFIED='1679064574040'/>
            </node>
            <node TEXT='Hinweis' ID='ID_652142368' CREATED='1679064537847' MODIFIED='1679064596879'>
            <icon BUILTIN='info'/>
            <node TEXT='F9' ID='ID_147386183' CREATED='1679064575119' MODIFIED='1679064576104'/>
            </node>
            <node TEXT='Style zurücksetzen' ID='ID_1884950148' CREATED='1679064576951' MODIFIED='1679064583256'>
            <node TEXT='F12' ID='ID_1515810221' CREATED='1679064584479' MODIFIED='1679064586072'/>
            </node>
            </node>
            ";
           return $content;
        }    


        
         /**
     *  provide if is present the details of the function
     *
     * @param question $question
     *
     * @return string
     */

    
    /**
     *  call AnswerQuery:  function for get answers of the questions and substite icons if question if required.
     * 
     * 
     */

    
    
     public static function callAnswerQuery ( $options , AnswerGroup $answerGroup, $icons )
    {

        $answerFields = $answerGroup->answerFields;
        $showDefaults = $options['showDefaults'];

        $content = "";

        /*
         //$answerValue =  self::substituteAnswersByShorttext( $answer , $answerValue );
         //$icon = self::substituteAnswersByIcon( $answer );
        */                    
     
          
            //$hasAnswers = false;
       
        //$showDefaults =  $options['showDefaults'];   

            foreach ($answerFields as $answerField)
                    {
                 
                    $answers = \yii\helpers\ArrayHelper::toArray($answerField->answers);

                        
                        switch ($answerGroup->answer_type) {
                            case AnswerGroup::ANSWER_TYPE_TEXT:
                                //echo $this->render('_text', $options);
                                $answerText = '';
                                foreach ($answerField->answers as $answer) {
                                    if (($answer->is_answered && !$showDefaults) || ($answer->is_default && $showDefaults)) {
                                        $answerText = $answer->value;
                                        $answerText = self::stringChecks( $answerText );
                                        $answerText = self::stringChecks( $answerText );
                                        $answerText =  self::substituteAnswersByShorttext( $answer , $answerText );
                                        $icon = self::substituteAnswersByIcon( $answer );
                                        if ( !str_contains($icons, $icon))
                                        {
                                            $icons = $icons . $icon;
                                        }
                                        $content = $content  . '<node TEXT="'.$answerText.'"></node>';
                                    }
                                    
                                }


                                break;
                            
                            case AnswerGroup::ANSWER_TYPE_DROPDOWN:
                                //echo $this->render('_dropdown', $options);
                                foreach ($answerField->answers as $answer) {
                                    if (($answer->is_answered && !$showDefaults) || ($answer->is_default && $showDefaults)) {
                                        $answerText = $answerField->title;
                                        $answerText = self::stringChecks( $answerText );
                                        $answerText =  self::substituteAnswersByShorttext( $answer , $answerText );
                                        $icon = self::substituteAnswersByIcon( $answer );
                                        if ( !str_contains($icons, $icon))
                                        {
                                            $icons = $icons . $icon;
                                        }
                                        $content = $content  . '<node TEXT="'.$answerText.'"></node>';

                                    }
                                }

                                break;
                            
                            case AnswerGroup::ANSWER_TYPE_RADIO:
                                
                                // Get default value for checkbox field
                                $checked = false;
                                $isDefault = false;

                                foreach ($answerField->answers as $answer) {
                                    if ($answer->is_answered && !$showDefaults) {
                                        $checked = true;
                                        $answerText = $answerField->title;
                                        $answerText = self::stringChecks( $answerText );
                                        $answerText =  self::substituteAnswersByShorttext( $answer , $answerText );
                                        $icon = self::substituteAnswersByIcon( $answer );
                                        if ( !str_contains($icons, $icon))
                                        {
                                            $icons = $icons . $icon;
                                        }
                                        $content = $content  . '<node TEXT="'.$answerText.'"></node>';
                                    }
                                    elseif ($answer->is_default && $showDefaults) {
                                        $checked = true;
                                        $isDefault = true;
                                        $answerText = $answerField->title;
                                        $answerText = self::stringChecks( $answerText );
                                        $answerText =  self::substituteAnswersByShorttext( $answer , $answerText );
                                        $icon = self::substituteAnswersByIcon( $answer );
                                        if ( !str_contains($icons, $icon))
                                        {
                                            $icons = $icons . $icon;
                                        }
                                        $content = $content  . '<node TEXT="'.$answerText.'"></node>';

                                    }
                                }
                                
                                
                                break;
                            
                            case AnswerGroup::ANSWER_TYPE_CHECKBOX:
                                

                                foreach ($answerField->answers as $answer) {
                                    $checked = false;
                                    if (($answer->is_answered && !$showDefaults) || ($answer->is_default && $showDefaults)) {
                                        $checked = true;

                                        $answerText = $answerField->title;
                                        $answerText = self::stringChecks( $answerText );
                                        $answerText =  self::substituteAnswersByShorttext( $answer , $answerText );
                                        $icon = self::substituteAnswersByIcon( $answer );
                                        if ( !str_contains($icons, $icon))
                                        {
                                            $icons = $icons . $icon;
                                        }
                                        $content = $content  . '<node TEXT="'.$answerText.'"></node>';
                                    }
                                }
                                break;
            
                            case AnswerGroup::ANSWER_TYPE_DATE:
                                // not relevant
                                break;
                        
                            case AnswerGroup::ANSWER_TYPE_DATETIME:
                                //not relevant
                                break;    
                            
                        };

            } //.foreach answerFields

       

        return $content . $icons;

    }



/**
     *  call AnswerQuery:  function for get answers of the questions and substite icons if question if required.
     * 
     * 
     */

    
    
     public static function callAnswerQueryNew ( $options , AnswerGroup $answerGroup, $icons,$questionnaire_id )
    {

        $answerFields = $answerGroup->answerFields;
        $showDefaults = $options['showDefaults'];

        $content = "";

        /*
         //$answerValue =  self::substituteAnswersByShorttext( $answer , $answerValue );
         //$icon = self::substituteAnswersByIcon( $answer );
        */                    
     
          
            //$hasAnswers = false;
       
        //$showDefaults =  $options['showDefaults'];   

            foreach ($answerFields as $answerField)
                    {
                 
                    $answers = QuestionnairesController::getAnswersByQuestionnaireId( $answerGroup, $questionnaire_id) ;

                        
                        switch ($answerGroup->answer_type) {
                            case AnswerGroup::ANSWER_TYPE_TEXT:
                                //echo $this->render('_text', $options);
                                $answerText = '';
                                foreach ($answerField->answers as $answer) {
                                    if (($answer['is_answered'] && !$showDefaults) || ($answer['is_default'] && $showDefaults)) {
                                        $answerText = $answer->value;
                                        $answerText = self::stringChecks( $answerText );
                                        $answerText = self::stringChecks( $answerText );
                                        $answerText =  self::substituteAnswersByShorttext( $answer , $answerText );
                                        $icon = self::substituteAnswersByIcon( $answer );
                                        if ( !str_contains($icons, $icon))
                                        {
                                            $icons = $icons . $icon;
                                        }
                                        
                                        if (self::$debug_mode == 1){
                                            $content = $content  . '<node TEXT="'.$answerText.' - answer_id: '.$answer['id'].'  - company_id: '.$answer['company_id'].' - user_id: '.$answer['user_id'].' </p>';
                                        } else {

                                            $content = $content  . '<node TEXT="'.$answerText.'"></node>';
                                        }




                                    }
                                    
                                }


                                break;
                            
                            case AnswerGroup::ANSWER_TYPE_DROPDOWN:
                                //echo $this->render('_dropdown', $options);
                                foreach ($answerField->answers as $answer) {
                                    if (($answer['is_answered'] && !$showDefaults) || ($answer-['is_default'] && $showDefaults)) {
                                        $answerText = $answerField->title;
                                        $answerText = self::stringChecks( $answerText );
                                        $answerText =  self::substituteAnswersByShorttext( $answer , $answerText );
                                        $icon = self::substituteAnswersByIcon( $answer );
                                        if ( !str_contains($icons, $icon))
                                        {
                                            $icons = $icons . $icon;
                                        }
                                        if (self::$debug_mode == 1){
                                            $content = $content  . '<node TEXT="'.$answerText.' - answer_id: '.$answer['id'].'  - company_id: '.$answer['company_id'].' - user_id: '.$answer['user_id'].' </p>';
                                        } else {

                                            $content = $content  . '<node TEXT="'.$answerText.'"></node>';
                                        }

                                    }
                                }

                                break;
                            
                            case AnswerGroup::ANSWER_TYPE_RADIO:
                                
                                // Get default value for checkbox field
                                $checked = false;
                                $isDefault = false;

                                foreach ($answerField->answers as $answer) {
                                    if ($answer['is_answered'] && !$showDefaults) {
                                        $checked = true;
                                        $answerText = $answerField->title;
                                        $answerText = self::stringChecks( $answerText );
                                        $answerText =  self::substituteAnswersByShorttext( $answer , $answerText );
                                        $icon = self::substituteAnswersByIcon( $answer );
                                        if ( !str_contains($icons, $icon))
                                        {
                                            $icons = $icons . $icon;
                                        }
                                        if (self::$debug_mode == 1){
                                            $content = $content  . '<node TEXT="'.$answerText.' - answer_id: '.$answer['id'].'  - company_id: '.$answer['company_id'].' - user_id: '.$answer['user_id'].' </p>';
                                        } else {

                                            $content = $content  . '<node TEXT="'.$answerText.'"></node>';
                                        }
                                    }
                                    elseif ($answer['is_default'] && $showDefaults) {
                                        $checked = true;
                                        $isDefault = true;
                                        $answerText = $answerField->title;
                                        $answerText = self::stringChecks( $answerText );
                                        $answerText =  self::substituteAnswersByShorttext( $answer , $answerText );
                                        $icon = self::substituteAnswersByIcon( $answer );
                                        if ( !str_contains($icons, $icon))
                                        {
                                            $icons = $icons . $icon;
                                        }
                                        if (self::$debug_mode == 1){
                                            $content = $content  . '<node TEXT="'.$answerText.' - answer_id: '.$answer['id'].'  - company_id: '.$answer['company_id'].' - user_id: '.$answer['user_id'].' </p>';
                                        } else {

                                            $content = $content  . '<node TEXT="'.$answerText.'"></node>';
                                        }

                                    }
                                }
                                
                                
                                break;
                            
                            case AnswerGroup::ANSWER_TYPE_CHECKBOX:
                                

                                foreach ($answerField->answers as $answer) {
                                    $checked = false;
                                    if (($answer['is_answered'] && !$showDefaults) || ($answer['is_default'] && $showDefaults)) {
                                        $checked = true;

                                        $answerText = $answerField->title;
                                        $answerText = self::stringChecks( $answerText );
                                        $answerText =  self::substituteAnswersByShorttext( $answer , $answerText );
                                        $icon = self::substituteAnswersByIcon( $answer );
                                        if ( !str_contains($icons, $icon))
                                        {
                                            $icons = $icons . $icon;
                                        }
                                        if (self::$debug_mode == 1){
                                            $content = $content  . '<node TEXT="'.$answerText.' - answer_id: '.$answer['id'].'  - company_id: '.$answer['company_id'].' - user_id: '.$answer['user_id'].' </p>';
                                        } else {

                                            $content = $content  . '<node TEXT="'.$answerText.'"></node>';
                                        }
                                    }
                                }
                                break;
            
                            case AnswerGroup::ANSWER_TYPE_DATE:
                                // not relevant
                                break;
                        
                            case AnswerGroup::ANSWER_TYPE_DATETIME:
                                //not relevant
                                break;    
                            
                        };

            } //.foreach answerFields


        if (self::$debug_mode == 1){
            $content = str_replace('<node', '<p  style=color:blue;>',  $content);
            $content = str_replace('"', '',  $content);
            $content = str_replace('></node>', '</p>',  $content);            
            $icons = "";
        }


        return $content . $icons;

    }

   
     /**
     *  stringChecks:  function for remove problematic characters with .mm files
     * 
     * 
     */


    public static function stringChecks( $inputString )
    {

        $inputString = str_replace('"', '',  $inputString);
        $inputString = str_replace('\n', '', $inputString);
        return $inputString;
  
    }
        



   
}