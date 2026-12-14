
<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\datecontrol\DateControl;
use pzavoli71\widgets\AutocompleteDropdown;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var common\models\libro\Contenuto $model */
/** @var yii\widgets\ActiveForm $form */

?>

<?php $this->params['breadcrumbs'][] = $this->title; 
$this->params['home'] = Url::to(['/libro/contenuto/view','IdContenuto'=>$model->IdContenuto]);  ?>

<div class="contenuto-form">

	<?php $form = ActiveForm::begin([
		//'enableAjaxValidation' => true,
	]); ?>
	
	
	<?= $form->field($model,'IdContenuto')->hiddenInput()->label(false); ?>	
		
		<?= $form->field($model,'TitoloContenuto')->textInput() ?>
		
		<?= $form->field($model,'DescContenuto')->textInput() ?>
		
	<?= $form->field($model,'Pagina')->widget(\yii\widgets\MaskedInput::className(),
			\common\controllers\BaseController::$MASK_INTEGER_PARAMS_WIDGET,
	); ?>
		
		<?= $form->field($model,'NotaContenuto')->textInput() ?>
		
	<?= $form->field($model,'IdLibro')->hiddenInput()->label(false);
	?>
	
	<!--?= $form->field($model, 'imageFile')->fileInput() ?--> <!-- Scommentare per fare fileupload -->
	
    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
		<?php if (!empty($model->IdContenuto)) { ?>
			<?= Html::a('Annulla', Yii::$app->request->referrer, ['class' => 'btn btn-secondary']) ?>
        <?php }?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
