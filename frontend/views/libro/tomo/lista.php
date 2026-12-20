
<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\LinkPager;
use yii\web\View;

$this->title = 'Ricerca riviste e libri';
$this->registerJsFile(
    '@web/js/app.js',
    ['depends' => [\yii\web\JqueryAsset::class, \yii\jui\JuiAsset::class]]
);
$this->registerJs(
    "AppGlob.registraFunzioniPerListe(apriMenu, apriRigaRelazioni);",
    yii\web\View::POS_READY,'my_script_id'
);

//Fix for closing icon (x) not showing up in dialog
$this->registerJs("if ($.fn.button && $.fn.button.noConflict) {
                var bootstrapButton = $.fn.button.noConflict(); 
                $.fn.bootstrapBtn = bootstrapButton;
            }",
            \yii\web\View::POS_READY
);
$this->registerJs(
    "setTimeout(function() {AppGlob.resize2(window); $('#scripttimeout').remove();},300);",
    yii\web\View::POS_READY,'my_script_id'
);
?>

<?php
    $hrefpage = "";
    if (empty($nomerelaz)) {
		if ( empty($parametri))
			$parametri = [];
        creaLista($this, $dataProvider, $searchModel, $combo, $parametri);
        $hrefpage = "";
    }
    else {
        $rigapos = 1;
        $models = $dataProvider->getModels();
        $model = $models[0];
				
        if ($nomerelaz == "Tomo_Contenuto") {
            RelazioneTomo_Contenuto($model, $rigapos, true);
		}
				
        if ($nomerelaz == "Tomo_LibroTag") {
            RelazioneTomo_LibroTag($model, $rigapos, true);
		}
		
		resizeAll();
    }    
?>

<?php function resizeAll() {?>
<script language="javascript" id="scripttimeout">
    setTimeout(function() {AppGlob.resize2(window); $('#scripttimeout').remove();},300);
</script>
<?php }?>

<?php $this->registerJs(
"AppGlob.registraFunzioniPerListe(apriMenu, apriRigaRelazioni);AppGlob.inizializzaLista();	",
View::POS_READY,
'resize-page-script'
);?>
	
<?php function creaLista($thisobj, $dataProvider, $searchModel, $combo, $parametri) {?>

<script type="text/javascript">
// Apre una riga sotto quella corrente, per visualizzare le relazioni aperte con altri pdc
function apriRigaRelazioni(chiave, nomepdc, riga, rigarel) {
    // La riga corrispondente all'elemento selezionato e' la seguente
	var spezzanome = nomepdc.split('.');
	var nome = spezzanome[spezzanome.length - 1];                   
	var tr = riga; 
	var chiavi = chiave.split('_'); 
	var dati = {};
	if ( nome == 'libro\\Tomo') {
		dati['IdLibro'] = chiavi[0];
	} else if (nome == 'Contenuto') {
		dati['IdContenuto'] = chiavi[0];

	}
	// Scommentare per fare il caricamento manuale ogni volta che si clicca sul + di questa relazione
	riga.next().find('.refresh_btn.btn_riga').click();
}

// Apre il menu contestuale in corrispondenza della riga
function apriMenu(chiave, nomepdc, riga) {

}

var ajaxrequest = null;
// Apre il menu contestuale in corrispondenza della riga
function caricaRelazione(obj) { 
	// Devo andare a ritroso nel dom fino a trovare un div con class="divRelazione"
	var odivRelaz = AppGlob.trovaDivRelazione(obj);
	if ( odivRelaz == null)
		return;

	var nomepdc = odivRelaz.attr("nomepdc");
	var nomerelazione = odivRelaz.attr("nomerelaz");
	var chiave = odivRelaz.attr("chiave");
    
	var dati = {};
	var spezzanome = nomepdc.split('.');
	var nome = spezzanome[spezzanome.length - 1];           
	var chiavi = chiave.split('_'); 
    
	if(odivRelaz.find('.rowsPerPage')) {
		dati['rpp']=odivRelaz.find('.rowsPerPage').val();
	}
	if(odivRelaz.find('.currPage')) {
		if($(obj).hasClass('nextPage')) {
			dati['page']=parseInt(odivRelaz.find('.currPage').val())+1;
		}
		else if($(obj).hasClass('prevPage')) {
			dati['page']=parseInt(odivRelaz.find('.currPage').val())-1;
		}
		else {
			dati['page']=odivRelaz.find('.currPage').val();
		}
	}
	if ( nome == 'libro\\Tomo') {
		dati['IdLibro'] = chiavi[0];
	} else if (nome == 'Contenuto') {
		dati['IdContenuto'] = chiavi[0];

	}
	<?php $currentcontroller = Yii::$app->controller->id; ?>
	
	AppGlob.reloadRelazione('<?= Url::toRoute($currentcontroller . "/reloadrelazione")?>',nomepdc,nomerelazione,dati,odivRelaz, function(dati, data) {
		AppGlob.inizializzaLista();
    });
}

function richiestaComandoConDialog(nomecomando, chiave, dati, href,callback,startcomando) {
	// Qui posso variare il contenuto dell'area dati, aggiungendo attributi con nome e valore
	// che verranno riportati alla servlet come parametri.
	var chiavi = chiave.split('_');
	dati.IdDocumento=chiavi[0];
	$('#dialog').dialog({
		autoOpen: true,
		modal:true,
		title:'Inserisci i parametri e premi ok',
		position:{ my: 'top', at: 'top+150' },
		width:600,
		show: {
        	effect: "blind",
        	duration: 100
      	},
      	hide: {
        	effect: "explode",
        	duration: 400
      	},	
		buttons: {
        	Ok: function() {
				var NoteCompl = $( this ).find('#NoteCompl').val();
				//var anno = $( this ).find('#AnnoCompl').val();
				//var mese = $( this ).find('#MeseCompl').val();
				dati.NotaLavoro = NoteCompl;
                                dati.IdLavoro = chiave;
				//dati.AnnoCompl=anno;
				//dati.MeseCompl=mese;
                                debugger;
				startcomando(nomecomando,chiave, dati, callback);
          		$( this ).dialog( "close" );	
        	},
        	Annulla: function() {
          		$( this ).dialog( "close" );
        	}
      	}      	
        });	
	return true;
}

function richiestaComando(nomecomando, chiave, dati) {
	// Qui posso variare il contenuto dell'area dati, aggiungendo attributi con nome e valore
	// che verranno riportati alla servlet come parametri.
	var valore = prompt('inserisci il comando per ',chiave);
	//if ( nomecomando == 'busy/obiettivo/chiudilavoro') {
	//	dati.IdLavoro = chiave;
	//}	
	dati.Cognome='xxxxx';
	return true;
}

// Funzione che gestisce il ritorno del comando
function comandoTerminato(nomecomando, chiave, data, href, callback) {
	function terminaComando() {
		if ( nomecomando == 'busy/obiettivo/chiudilavoro') {
			var id = nomecomando.replace(/\//g,'_');
			id += '_' + chiave;                    
			$a = $('#' + id);
			//caricaRelazione($a);
		}                        
	}
	if ( data && data.error) {
		var errore = data.error;
		AppGlob.emettiErrore(errore, function() {
			terminaComando();
		});
	} else {
		terminaComando();
	}
}
</script>


<style>
.cis-field-container label {
	width:150px;
}
/*.cis-field-container .ValoreAttributo {
	width:350px;
}*/
.screen-s .cis-field-container, .screen-m .cis-field-container {
	display:inline-block;
}	
</style>


<!-- Inizio form -->
<div class="quiz-index">
    
	<!-- Dialog per richiesta parametri, normalmente invisibile -->
	<div id="dialog" class="dialogcomando">
        <div class="cis-field-container" id="CampoNoteCompl">
            <label style="">Aggiungi una nota</label>
            <div class="ValoreAttributo" style=""><textarea name="NoteCompl" class="cis-input-textarea" origvalue="seconda prova, spero che vada a buon fine" cols="30" rows="4" id="NoteCompl" title="" placeholder="inserisci una nota..."></textarea>
            </div>
        </div>					
    </div>
	
    <h4><?= Html::encode($thisobj->title) ?></h4>
    
    <!-- Maschera per la ricerca -->
    <?= $thisobj->render('_search', [
		'model' => $searchModel,
        'combo' => isset($combo) ? $combo: null,
		// Eventuali items per i combo
        //'itemsTpOccup'=>$itemsTpOccup,   
    ]) ?>

    <p style="margin-bottom:0px; margin-top:5px">
		<?php echo common\controllers\BaseController::linkwin('Aggiungi|fa-plus', 'libro/tomo/create', [], 'Inserisci un nuovo elemento','document.location.reload(false)',['windowtitle'=>'Inserisci i parametri','windowwidth'=>'700']); ?> 
		<!--a class="btn btn-success" onclick="apriForm(this, '/index.php?r=quiz/create')" href="javascript:void(0)" title="Update" aria-label="Update" data-pjax="0"><span class="fas fa-plus" aria-hidden="true"></span>Create Tomo</a-->	
    </p>

    <?= Yii::$app->session->getFlash('kv-detail-success'); ?>

    <?php
		$models = $dataProvider->getModels();?>
		<table class="tabLista kv-grid-table table table-bordered table-striped kv-table-wrap"> 
		<tr >
			<th ></th>
			<th data-nomecol='TitoloLibro'>Titolo</th>
			<th data-nomecol='DescLibro'>Descrizione</th>
			<th data-nomecol='MeseLibro'>Mese</th>
			<th data-nomecol='NumeroRivista'>Numero Rivista</th>
			<th data-nomecol='NumeroVolume'>Numero Volume</th>
			<th data-nomecol='IdCollana'>Collana</th>
			<th data-nomecol='TpLibro'>Tipo</th>
			<th data-nomecol='Tags'>Tags</th>
                        <th></th>
		</tr>
		<!--td> Per i comandi sulla riga
		</td-->

		<?php
		
		$pos = 1;
		foreach ($models as $riga) {?>
			<tr id='RigaTomo_<?=$pos?>' chiave="<?=$riga->IdLibro?>" class="<?=fmod($pos,2) == 1?'rigaDispari':'rigaPari'; ?>">
				<td class="tdbottonifrontali"><?= showToggleInrelations($riga,$pos,true) ?>
					<?php echo common\controllers\BaseController::linkwin('Edit|fa-edit', 'libro/tomo/view', ['IdLibro'=>$riga->IdLibro], 'Apri per modifica','document.location.reload(false)',['windowtitle'=>'Inserisci i parametri','windowwidth'=>'700']); ?>
				</td>   
				<td><span class="headcol">Titolo:</span><?= $riga->TitoloLibro ?></td>
				<td><span class="headcol">Descrizione:</span><?= $riga->DescLibro ?></td>
				<td><span class="headcol">Mese:</span><?= $riga->MeseLibro ?>/<?= $riga->AnnoLibro ?></td>
				<td><span class="headcol">Numero Rivista:</span>
                                    <?php if (!empty($riga->NumeroRivista)) {?>                    
                                        <a class="btn btn-success" title="Visualizza la rivista" target="_blank" href="https://win.adrirobot.it/nuova_elettronica/pdf/nuova-elettronica-<?=sprintf("%03d",$riga->NumeroRivista)?>.pdf"><?= $riga->NumeroRivista ?></a>
                                    <?php }?>                                                    
                                </td>
				<td><span class="headcol">Numero Volume:</span><?= $riga->NumeroVolume ?></td>
				<td><span class="headcol">Collana:</span><?=$riga->collana->DsCollana ?></td>
				<td><span class="headcol">Tipo:</span><?=$riga->tipolibro->DsTipoLibro ?></td>
		                <td><span class="headcol">Componenti:</span>
                                <?php $precval = 0;
                                    foreach ($riga->librotag as $value) {
                                        if ($value->tag->TpTag === 1 && $precval != $value->tag->IdTag) {
                                            ?>             
                                            <!--a class="btn" onclick="AppGlob.apriForm(this, 'index.php?r=libro/tomo/lista&TomoSearch[TagSearch]=<?=htmlspecialchars($value->tag->NomeTag)?>','',{width:900})" href="javascript:void(0)" title="Visualizza opzioni" aria-label="Update" data-pjax="0"--><!--?=htmlspecialchars($value->tag->NomeTag)?></a-->
                                            <a class="btn" href="'index.php?r=libro/tomo/lista&TomoSearch[TagSearch]=<?=htmlspecialchars($value->tag->NomeTag)?>" target="_blank" title="Ricerca per questo Tag" aria-label="Update" data-pjax="0"><?=htmlspecialchars($value->tag->NomeTag)?></a>
                                            <?php $precval = $value->tag->IdTag;
                                        }                                        
                                        //echo($value->tag->NomeTag . ', ');                           
                                        //$precval = $value->tag->IdTag;
                                    //}
                                }?>                                    
                                </td>
			<!--td class="tdbottoni"-->
				<!--?= showToggleInrelations($riga,$pos,true) ?-->
				<!-- Scommentare per richiamare un comando sulla riga -->
				<!--?php echo common\controllers\BaseController::linkcomando('Chiudi|fa-flag-checkered', 'busy/obiettivo/chiudilavoro',$rigarel->IdLavoro, ['IdLavoro'=>$rigarel->IdLavoro], 
						'Esegui il comando'); ?-->                             
				<!--?php echo common\controllers\BaseController::linkcomandocondialog('Chiudi|fa-flag-checkered', 'busy/obiettivo/chiudilavoro',$rigarel->IdLavoro, ['IdLavoro'=>$rigarel->IdLavoro], 
						'Apri per modifica'); ?-->                                        						
			<!--/td-->
                            <td class="tdbottoni">
                                    <?= showToggleInrelations($riga,$pos,true) ?>	

                            </td>
			</tr>
			<?= RelazioniTomo($riga,$pos) ?>                         
			<?php $pos++;?>
		<?php } ?>            

		</table>

		<!-- Paginatore  -->
		<?php
		echo LinkPager::widget([
			'pagination' => $dataProvider->getPagination(),
			'pageCssClass' => 'page-item',
			'linkOptions' => ['class' => 'page-link'],
            //,'onclick' => 'Tabs.openLinkInCurrentTab(this); return false;'],
		]);	
		?>		
	
</div> <!-- div generale -->
<?php }?>	<!-- function lista() -->
	
	
<?php function showToggleInrelations($model, $pos, $ramochiuso) { ?>
    <a class="togglerelazione" pos="<?=$pos?>" href="javascript:void(0)" style="margin-left:1px; margin-right:5px" onclick="AppGlob.apriRigaRelazioni(this, '<?= str_replace("\\",".",get_class($model))?>')" >
        <i class="far <?php if ($ramochiuso == false) echo('fa-minus-square'); else  echo('fa-plus-square');?>">
        </i>        
    </a>
<?php } ?>

	

<?php 
// ============================================ 
//    Righe Relazione                             
// ============================================ 
function RelazioniTomo($riga, $rigapos) { ?>

<!-- ============================================ -->
<!--    Relazioni tra i pdc                       -->
<!-- ============================================ -->
	<tr id="RigaRelTomo_<?=$rigapos?>" class="<?=fmod($rigapos,2) == 1?'rigaDispari':'rigaPari'; ?>">
    <td colspan="100" class="closed tdRelazione" >
		
    <div style="margin-left:20px;" id="divRel_Tomo_Contenuto_<?=$rigapos?>" class="divRelazione" chiave="<?=$riga->IdLibro?>" nomepdc="libro\Tomo" nomerelaz="Tomo_Contenuto">
		<div class="titolorelaz"><a class="refresh_btn cis-button btn_riga" href="javascript:void(0)" onclick="caricaRelazione(this)">
			<i class="fa fa-sync"></i>
		</a>
		<?php echo common\controllers\BaseController::linkwin('Aggiungi un Contenuto|fa-plus', 'libro/contenuto/create', [], 'Apri per inserimento','caricaRelazione(this.atag)',['windowtitle'=>'Inserisci i parametri','windowwidth'=>'700']); ?>
		&#xA0;
		<span class="titolo1">Contenuti</span>
		<div class="btn_minimax" title="Minimizza"><i class="fa fa-window-minimize"></i></div>
		</div>
		<?php RelazioneTomo_Contenuto($riga,$rigapos) ?>
		</div>
		
    </td>
	</tr>
<?php } ?>


		
<?php 
function RelazioneTomo_Contenuto($riga, $rigapos, $loadable = false) { ?>
	<div class="divLista">
	<!--xsl:call-template name="PaginatoreRelazione"><xsl:with-param name="caricaFunction">caricaRelazione(this)</xsl:with-param></xsl:call-template> -->
	<table border="0" cellpadding="2" cellspacing="0" class="tabLista" id="tabListaTomo_Contenuto_<?=$rigapos?>" nomepdc="Tomo">
		<?= IntestaTabellaContenuto()?>
		<?php $p=1; if ( $loadable)
			foreach ($riga->contenuto as $value) {
				RecordContenuto($value,$p);
				$p++;
			}?>		
	</table>
	</div>
<?php } ?>	
		
<?php 
function RelazioneTomo_LibroTag($riga, $rigapos, $loadable = false) { ?>
	<div class="divLista">
	<!--xsl:call-template name="PaginatoreRelazione"><xsl:with-param name="caricaFunction">caricaRelazione(this)</xsl:with-param></xsl:call-template> -->
	<table border="0" cellpadding="2" cellspacing="0" class="tabLista" id="tabListaTomo_LibroTag_<?=$rigapos?>" nomepdc="Tomo">
		<?= IntestaTabellaLibroTag()?>
		<?php $p=1; if ( $loadable)
			foreach ($riga->librotag as $value) {
				RecordLibroTag($value,$p);
				$p++;
			}?>		
	</table>
	</div>
<?php } ?>	
		

<?php 
function IntestaTabellaContenuto() { ?>
<tr>

     <th data-nomecol="TitoloContenuto" >Titolo</th>

     <th data-nomecol="DescContenuto" >Descrizione</th>

     <th data-nomecol="Pagina" >Pagina</th>

     <th data-nomecol="NotaContenuto" >Nota Contenuto</th>
     
     <th>Tags</th>
     
</tr>
<?php } ?>	


<!-- ============================================ -->
<!--    Righe tabella                             -->
<!-- ============================================ -->
<?php 
function RecordContenuto($rigarel, $pos) { ?>

   <tr id='RigaContenuto_<?=$pos?>' chiave='<?=$rigarel->IdContenuto?>' class="<?=fmod($pos,2) == 1?'rigaDispari':'rigaPari'; ?>">
		<!--td class="tdbottonifrontali"--><!--?= showToggleInrelations($rigarel,$pos,true) ?-->	
			<!--?php echo common\controllers\BaseController::linkwin('Edit|fa-edit', 'libro/contenuto/view', ['IdContenuto'=>$rigarel->IdContenuto], 'Apri per modifica','caricaRelazione(this.atag)',['windowtitle'=>'Inserisci i parametri','windowwidth'=>'700']); --?>
		<!--/td-->

		<td><span class="headcol">Titolo Contenuto:</span><?=$rigarel->TitoloContenuto?></td>

		<td><span class="headcol">Descrizione Contenuto:</span><?=$rigarel->DescContenuto?></td>

		<td><span class="headcol">Pagina:</span>
                    <?php if (!empty($rigarel->Pagina)) {?>                    
                        <a target="_blank" href="https://win.adrirobot.it/nuova_elettronica/pdf/nuova-elettronica-<?=sprintf("%03d",$rigarel->tomo->NumeroRivista)?>.pdf#page=<?=$rigarel->Pagina+2?>"><?=$rigarel->Pagina?></a>
                    <?php }?>                    
                </td>

		<td><span class="headcol">Nota:</span><?=$rigarel->NotaContenuto?></td>

                <td><span class="headcol">Componenti:</span>
                               <?php $precval = 0;
                                    foreach ($rigarel->librotag as $value) {
                                    if ($value->tag->TpTag === 1 && $precval != $value->tag->IdTag) {
                                        ?>             
                                        <!--a class="btn btn-success" onclick="AppGlob.apriForm(this, 'index.php?r=libro/tomo/lista&TomoSearch[TagSearch]=<?=htmlspecialchars($value->tag->NomeTag)?>','',{width:800})" href="javascript:void(0)" title="Visualizza opzioni" aria-label="Update" data-pjax="0"--><!--?=htmlspecialchars($value->tag->NomeTag)?></a-->	                                                               
                                        <a class="btn" href="'index.php?r=libro/tomo/lista&TomoSearch[TagSearch]=<?=htmlspecialchars($value->tag->NomeTag)?>" target="_blank" title="Ricerca per questo Tag" aria-label="Update" data-pjax="0"><?=htmlspecialchars($value->tag->NomeTag)?></a>
                                        
                                        <?php $precval = $value->tag->IdTag;
                                    }
                                }?>                   
                </td>

		</tr >

	<!-- RelazioniContenuto($rigarel,$pos)-->
<?php } ?>	

		

<?php 
function IntestaTabellaLibroTag() { ?>
<tr>
<th style="min-width:180px"></th>

     <th data-nomecol="IdLibrotag" >IdLibrotag</th>

     <th data-nomecol="IdTag" >IdTag</th>

     <th data-nomecol="IdContenuto" >IdContenuto</th>

</tr>
<?php } ?>	


<!-- ============================================ -->
<!--    Righe tabella                             -->
<!-- ============================================ -->
<?php 
function RecordLibroTag($rigarel, $pos) { ?>

   <tr id='RigaLibroTag_<?=$pos?>' chiave='<?=$rigarel->IdLibrotag?>' class="<?=fmod($pos,2) == 1?'rigaDispari':'rigaPari'; ?>">
		<td class="tdbottonifrontali"><?= showToggleInrelations($rigarel,$pos,true) ?>	
			<?php echo common\controllers\BaseController::linkwin('Edit|fa-edit', 'libro/librotag/view', ['IdLibrotag'=>$rigarel->IdLibrotag], 'Apri per modifica','caricaRelazione(this.atag)',['windowtitle'=>'Inserisci i parametri','windowwidth'=>'700']); ?>
		</td>

		<td><span class="headcol">IdLibrotag:</span><?=$rigarel->IdLibrotag?></td>

		<td><span class="headcol">IdTag:</span><?=$rigarel->IdTag?><?=$rigarel->tag->NomeTag ?></td>

		<td><span class="headcol">IdContenuto:</span><?=$rigarel->IdContenuto?><?=$rigarel->contenuto->TitoloContenuto ?></td>

		<!--td class="tdbottoni"-->
			<!--?= showToggleInrelations($rigarel,$pos,true) ?-->	
		
		<!--/td-->
		</tr >

	<!-- RelazioniLibroTag($rigarel,$pos)-->
<?php } ?>	

