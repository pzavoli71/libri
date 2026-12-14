
<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\datecontrol\DateControl;

/** @var yii\web\View $this */
/** @var common\models\libro\Tomo $model */
/** @var yii\widgets\ActiveForm $form */

?>

<div class="tomo-search searchform">
    <style>
        .tomo-search .form-control {
            /*width:initial;*/
        }    
    </style>

    <fieldset>
        <legend>Inserisci il filtro</legend>
	<?php $form = ActiveForm::begin([
		//'enableAjaxValidation' => true,
        'action' => ['lista'],
        'method' => 'get',		
	]); ?>
	
		
        <?= $form->field($model,'TitoloLibro')->textInput() ?>

        <?= $form->field($model,'DescLibro')->textInput() ?>
		
	<?= $form->field($model,'AnnoLibro')->widget(\yii\widgets\MaskedInput::className(),
			\frontend\controllers\BaseController::$MASK_INTEGER_PARAMS_WIDGET,
	); ?>
		
	<?= $form->field($model,'MeseLibro')->widget(\yii\widgets\MaskedInput::className(),
			\frontend\controllers\BaseController::$MASK_INTEGER_PARAMS_WIDGET,
	); ?>
		
        <?= $form->field($model,'NumeroRivista')->textInput() ?>
        <?= $form->field($model,'ContenutoSearch')->textInput() ?>	
        <?= $form->field($model,'TagSearch')->textInput() ?>	
        
	<?= $form->field($model,'NumeroVolume')->widget(\yii\widgets\MaskedInput::className(),
			\frontend\controllers\BaseController::$MASK_INTEGER_PARAMS_WIDGET,
	); ?>
		
	<?= $form->field($model,'IdCollana')->dropDownList(
			$combo['Collana'],           // Flat array ('id'=>'label')
			[
				'prompt' => Yii::t('app','scegli argomento')
				//, Questo comando serve a caricare dinamicamente un secondo combo a partire dai valori del primo
				//'onchange'=>'
				//	href = "' . Yii::$app->urlManager->createUrl(["busy/obiettivo/reloadcombo","nomecombo"=>"TpOccup"]) . '";' .
				//	'href += "&params={\"IdArg\":\"" + $(this).val() + "\"}";' .
				//	'href += "&currcombovalue=" + $( "select#obiettivo-tpoccup" ).val();' .
				//	'$.get(href, function(data) {' .
				//	'$( "select#obiettivo-tpoccup" ).html( data ).focus()' .
				//	'})'*/
			]                
	); ?>
	

	<?= $form->field($model,'TpLibro')->dropDownList(
			$combo['TipoLibro'],           // Flat array ('id'=>'label')
			[
				'prompt' => Yii::t('app','scegli argomento')
				//, Questo comando serve a caricare dinamicamente un secondo combo a partire dai valori del primo
				//'onchange'=>'
				//	href = "' . Yii::$app->urlManager->createUrl(["busy/obiettivo/reloadcombo","nomecombo"=>"TpOccup"]) . '";' .
				//	'href += "&params={\"IdArg\":\"" + $(this).val() + "\"}";' .
				//	'href += "&currcombovalue=" + $( "select#obiettivo-tpoccup" ).val();' .
				//	'$.get(href, function(data) {' .
				//	'$( "select#obiettivo-tpoccup" ).html( data ).focus()' .
				//	'})'*/
			]                
	); ?>
	

	
    <div class="form-group-search">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
	
	</fieldset>
</div>
