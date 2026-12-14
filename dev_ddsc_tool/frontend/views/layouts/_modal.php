<?php
/** @var string $modalId */

use frontend\assets\AppAsset;

/** @var string $modalLabel */
/** @var string $modalClass */
/** @var string $modalSize */
/** @var mixed $modalContent */
/** @var bool $showLogo */

$appAssets = AppAsset::register($this);

if (!isset($modalClass)) {
    $modalClass = "";
}

if (!isset($modalSize)) {
    $modalSize = "";
}

if (!isset($showLogo)) {
    $showLogo = false;
}

if (!isset($modalConfirmButtons)) {
    $modalConfirmButtons = false;
}
$this->registerCss(".modal .modal-logo { width: 15rem; }");
?>

<div id="<?= $modalId; ?>" tabindex="-1" role="dialog"
     data-backdrop="static"
     class="modal fade <?= $modalClass; ?>"
     aria-labelledby="#<?= $modalId; ?>-label">
    <div class="modal-dialog <?= $modalSize; ?>" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <?php if ($showLogo) : ?>
                    <img class="modal-logo"
                         srcset="<?= $appAssets->baseUrl; ?>/images/logo-pdf.jpg 1x,
                            <?= $appAssets->baseUrl; ?>/images/logo-pdf.jpg 2x"
                         src="<?= $appAssets->baseUrl; ?>/images/logo-pdf.jpg" />
                <?php endif; ?>
                
                <h5 class="modal-title" id="<?= $modalId; ?>-label"><?=
                    $modalLabel; ?></h5>
                
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span class="fas fa-times" aria-hidden="true"></span>
                </button>
            </div>

            <div class="error-container top"></div>
            
            <div class="modal-body">
                <?php if (isset($modalContent)) : ?>
                    <?= $modalContent; ?>
                <?php endif; ?>
            </div>
            
            <?php if ($modalConfirmButtons) : ?>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary confirm-button">Ok</button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>