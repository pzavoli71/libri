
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
		
	<?= $form->field($model,'IdLibro')->dropDownList(
			$combo['Tomo'],           // Flat array ('id'=>'label')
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
	
	<?= $form->field($model,'IdLibro')->widget(AutocompleteDropdown::className(), [
                'source' => Url::toRoute('/libro/contenuto/combo'),
                'autocompleteOptions' => ['placeholder'=>'Cerca soggetto...'],				
                'textValue' => $model->soggetto->Cognome . ' ' . $model->soggetto->Nome,
                'callbackBeforeSend'=>'function(dati, term) {
                    dati.IdSocieta = 1;
                }',
                'callRenderItem' => 'function(ul, item) {
                    return $( "<li>" ).append( "<div>" + item.id + "<br>" + item.value + "</div>" ).appendTo( ul );
                }',
                'callAfterSelect' => 'function(event, ui) {
                    $( "#prova" ).val( ui.item.value );
                    return false;
                }',
            
        ]) ?>
	

	
	<!--?= $form->field($model, 'imageFile')->fileInput() ?--> <!-- Scommentare per fare fileupload -->
	
    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
		<?php if (!empty($model->IdContenuto)) { ?>
			<?= Html::a('Annulla', Yii::$app->request->referrer, ['class' => 'btn btn-secondary']) ?>
        <?php }?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
