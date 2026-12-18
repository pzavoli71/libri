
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
	
		
        <!--?= $form->field($model,'TitoloLibro')->textInput() ?-->

        <?= $form->field($model,'DescLibro')->textInput() ?>
		
	<?= $form->field($model,'AnnoLibro')->textInput(['maxlength'=>5,'size'=>5]);?>
		
	<?= $form->field($model,'MeseLibro')->textInput(['maxlength'=>5,'size'=>5]);?>
		
        <?= $form->field($model,'NumeroRivista')->textInput(['maxlength'=>5,'size'=>5]) ?>
        <?= $form->field($model,'ContenutoSearch')->textInput(['maxlength'=>10])->label('Contenuto') ?>	
        <?= $form->field($model,'TagSearch')->textInput(['maxlength'=>7,'size'=>7])->label('Componente') ?>	
        
	<?= $form->field($model,'NumeroVolume')->textInput(['maxlength'=>5,'size'=>5]); ?>
		
	<?= $form->field($model,'IdCollana')->dropDownList(
			$combo['Collana'],           // Flat array ('id'=>'label')
			[
				'prompt' => Yii::t('app','Scegli la collana')
				//, Questo comando serve a caricare dinamicamente un secondo combo a partire dai valori del primo
				//'onchange'=>'
				//	href = "' . Yii::$app->urlManager->createUrl(["busy/obiettivo/reloadcombo","nomecombo"=>"TpOccup"]) . '";' .
				//	'href += "&params={\"IdArg\":\"" + $(this).val() + "\"}";' .
				//	'href += "&currcombovalue=" + $( "select#obiettivo-tpoccup" ).val();' .
				//	'$.get(href, function(data) {' .
				//	'$( "select#obiettivo-tpoccup" ).html( data ).focus()' .
				//	'})'*/
			]                
	)->label('Collana'); ?>
	

	<!--?= $form->field($model,'TpLibro')->dropDownList(
			$combo['TipoLibro'],           // Flat array ('id'=>'label')
			[
				'prompt' => Yii::t('app','scegli argomento')

			]                
	)->label('Tipo libro'); ?-->
	

	
    <div class="form-group-search">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
	
	</fieldset>
</div>
