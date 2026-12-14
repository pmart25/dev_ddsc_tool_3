<?php
use yii\helpers\Html;
use yii\helpers\Url;
/* @var $this yii\web\View */

$this->title = Yii::t('app', 'Willkommen beim Dashboard der DDSC!');
?>
<style>


.widget-dashboard{
        padding: 9px;
    }
.dashboard-box{
        background-color: #f4f4f4;
        border-radius: 15px;
        padding: 15px;
        width: 48%;
        max-width: 570px;
        height: 300px;
        display: inline-flex;
        margin: 7px;
        margin-block: 7px;
}

.dashboard-content{
        position: absolute;
        margin: 40px;
     
}


@media only screen and (max-width: 992px) {

    .dashboard-box{
        width: 94%;
    }
}

</style>
<div class="container">
    <div class="col-md-12">
              
                
                <h1>id: <?php echo $blogArticle->id;  ?> - <?php echo $blogArticle->title;  ?></h1>
                  </br>
                <p><?php echo $blogArticle->article;  ?></p>
                <a href="../dashboard/"><p>zurück zum Dashboard</p></a>
              
    </div><!-- .col-md-12 -->
</div><!-- .container -->




<style>
.upload-pdf{
	color: #FFF !important;
	font-size: 0.85rem;
	/*padding: 0.10rem 3.670rem 0.10rem 1.875rem !important;*/
	text-align: inherit;
	box-shadow: none !important;
}
.download-pdf{
	font-size: 0.85rem;
	padding: 0.72rem 0.875rem  !important;
	box-shadow: none !important;
}
.upload-check{
	font-size: 22px;
	position: absolute;
	margin: -2px 0px 0px 6px;
}
</style>
