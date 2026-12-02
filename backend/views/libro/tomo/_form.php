
<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\datecontrol\DateControl;
use pzavoli71\widgets\AutocompleteDropdown;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var common\models\libro\Tomo $model */
/** @var yii\widgets\ActiveForm $form */

?>

<?php $this->params['breadcrumbs'][] = $this->title; 
$this->params['home'] = Url::to(['/libro/tomo/view','IdLibro'=>$model->IdLibro]);  ?>

<div class="tomo-form">

	<?php $form = ActiveForm::begin([
		//'enableAjaxValidation' => true,
	]); ?>
	
	
	<?= $form->field($model,'IdLibro')->hiddenInput()->label(false); ?>	
		
		<?= $form->field($model,'TitoloLibro')->textInput() ?>
		
		<?= $form->field($model,'DescLibro')->textInput() ?>
		
	<?= $form->field($model,'AnnoLibro')->widget(\yii\widgets\MaskedInput::className(),
			\common\controllers\BaseController::$MASK_INTEGER_PARAMS_WIDGET,
	); ?>
		
	<?= $form->field($model,'MeseLibro')->widget(\yii\widgets\MaskedInput::className(),
			\common\controllers\BaseController::$MASK_INTEGER_PARAMS_WIDGET,
	); ?>
		
		<?= $form->field($model,'NumeroRivista')->textInput() ?>
		
	<?= $form->field($model,'NumeroVolume')->widget(\yii\widgets\MaskedInput::className(),
			\common\controllers\BaseController::$MASK_INTEGER_PARAMS_WIDGET,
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
	
	<!--?= $form->field($model, 'imageFile')->fileInput() ?--> <!-- Scommentare per fare fileupload -->
	
    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
		<?php if (!empty($model->IdLibro)) { ?>
			<?= Html::a('Annulla', Yii::$app->request->referrer, ['class' => 'btn btn-secondary']) ?>
        <?php }?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
