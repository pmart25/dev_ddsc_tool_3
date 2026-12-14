<?php

/** @var $message string */
/** @var $title string */
/** @var $type string */

if (isset($message)) : ?>
    <div class="alert alert-<?php echo $type; ?>" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        
        <?php if ($title !== "") : ?>
            <h4 class="alert-heading"><?php echo $title ?></h4>
        <?php endif; ?>
        
        <p><?php echo $message; ?></p>
    </div>
<?php
endif;
?>