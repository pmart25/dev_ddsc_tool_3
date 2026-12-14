<?php

use yii\helpers\Html;

/** @var $errors array|string */

$class = "";

if (isset($errors)) : ?>
    <div class="alert alert-danger" role="alert">
        <h4 class="alert-heading"><?php echo Yii::t("error", "Fehler aufgetreten!"); ?></h4>
        
        <?php
        if (is_string($errors)) : ?>
            <p><?php echo $errors; ?></p>
        <?php
        elseif (is_array($errors)) :
            $numberOfErrors = count((array)$errors);
        
            if ($numberOfErrors > 0) :
                foreach ($errors as $index => $error) : ?>
                    <?php
                    if (is_string($error)) :
                        if (is_int($index) && ($index + 1) === $numberOfErrors) {
                            $class .= " mb-0";
                        } ?>
            
                        <p class="<?php echo $class; ?>"><?php echo Html::encode($error); ?></p>
                        
                        <?php if ($index < $numberOfErrors - 1) : ?>
                            <hr/>
                        <?php endif; ?>
                        <?php
                    elseif (is_array($error)) :
                        foreach ($error as $index2 => $error2) {
                            $numberOfErrors2 = count((array)$error);
                            
                            if (is_int($index2) && ($index2 + 1) === $numberOfErrors2) {
                                $class .= " mb-0";
                            } ?>

                            <p class="<?php echo $class; ?>"><?php echo Html::encode($error2); ?></p>
    
                            <?php if ($index2 < $numberOfErrors2 - 1) : ?>
                                <hr/>
                            <?php endif;
                        }
                    endif;
                endforeach;
            endif; //$numberOfErrors > 0
        endif;//is_array($errors) ?>
    </div>
<?php
endif;
?>