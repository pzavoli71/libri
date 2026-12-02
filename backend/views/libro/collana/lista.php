
<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\LinkPager;
use yii\web\View;

$this->title = 'Titolo della pagina';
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
				
        if ($nomerelaz == "Collana_Tomo") {
            RelazioneCollana_Tomo($model, $rigapos, true);
		}
				
        if ($nomerelaz == "Collana_collanauser") {
            RelazioneCollana_collanauser($model, $rigapos, true);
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
	if ( nome == 'libro\\Collana') {
		dati['IdCollana'] = chiavi[0];
	} else if (nome == 'collanauser') {
		dati['IdCollanauser'] = chiavi[0];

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
	if ( nome == 'libro\\Collana') {
		dati['IdCollana'] = chiavi[0];
	} else if (nome == 'collanauser') {
		dati['IdCollanauser'] = chiavi[0];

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
    <!--?= $thisobj->render('_search', [
		'model' => $searchModel,
    ]) ?-->

    <p style="margin-bottom:0px; margin-top:5px">
		<?php echo common\controllers\BaseController::linkwin('Aggiungi|fa-plus', 'libro/collana/create', [], 'Inserisci un nuovo elemento','document.location.reload(false)',['windowtitle'=>'Inserisci i parametri','windowwidth'=>'700']); ?> 
		<!--a class="btn btn-success" onclick="apriForm(this, '/index.php?r=quiz/create')" href="javascript:void(0)" title="Update" aria-label="Update" data-pjax="0"><span class="fas fa-plus" aria-hidden="true"></span>Create Collana</a-->	
    </p>

    <?= Yii::$app->session->getFlash('kv-detail-success'); ?>

    <?php
		$models = $dataProvider->getModels();?>
		<table class="tabLista kv-grid-table table table-bordered table-striped kv-table-wrap"> 
		<tr >
			<th style="min-width:180px"></th>
			<th data-nomecol='IdCollana'>IdCollana</th>
			<th data-nomecol='DsCollana'>DsCollana</th>
			<th data-nomecol='AnnoCollana'>AnnoCollana</th>
			<th data-nomecol='TpArgomento'>TpArgomento</th>

		</tr>
		<!--td> Per i comandi sulla riga
		</td-->

		<?php
		
		$pos = 1;
		foreach ($models as $riga) {?>
			<tr id='RigaCollana_<?=$pos?>' chiave="<?=$riga->IdCollana?>" class="<?=fmod($pos,2) == 1?'rigaDispari':'rigaPari'; ?>">
				<td class="tdbottonifrontali"><?= showToggleInrelations($riga,$pos,true) ?>
					<?php echo common\controllers\BaseController::linkwin('Edit|fa-edit', 'libro/collana/view', ['IdCollana'=>$riga->IdCollana], 'Apri per modifica','document.location.reload(false)',['windowtitle'=>'Inserisci i parametri','windowwidth'=>'700']); ?>
				</td>   
				<td><span class="headcol">IdCollana:</span><?= $riga->IdCollana ?></td>
				<td><span class="headcol">DsCollana:</span><?= $riga->DsCollana ?></td>
				<td><span class="headcol">AnnoCollana:</span><?= $riga->AnnoCollana ?></td>
				<td><span class="headcol">TpArgomento:</span><?= $riga->TpArgomento?> <?=$riga->tipoargomento->DsArgomento ?></td>
		
			<!--td class="tdbottoni"-->
				<!--?= showToggleInrelations($riga,$pos,true) ?-->
				<!-- Scommentare per richiamare un comando sulla riga -->
				<!--?php echo common\controllers\BaseController::linkcomando('Chiudi|fa-flag-checkered', 'busy/obiettivo/chiudilavoro',$rigarel->IdLavoro, ['IdLavoro'=>$rigarel->IdLavoro], 
						'Esegui il comando'); ?-->                             
				<!--?php echo common\controllers\BaseController::linkcomandocondialog('Chiudi|fa-flag-checkered', 'busy/obiettivo/chiudilavoro',$rigarel->IdLavoro, ['IdLavoro'=>$rigarel->IdLavoro], 
						'Apri per modifica'); ?-->                                        						
			<!--/td-->

			</tr>
			<?= RelazioniCollana($riga,$pos) ?>                         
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
function RelazioniCollana($riga, $rigapos) { ?>

<!-- ============================================ -->
<!--    Relazioni tra i pdc                       -->
<!-- ============================================ -->
	<tr id="RigaRelCollana_<?=$rigapos?>" class="<?=fmod($rigapos,2) == 1?'rigaDispari':'rigaPari'; ?>">
    <td colspan="100" class="closed tdRelazione" >
		
    <div style="margin-left:20px;" id="divRel_Collana_Tomo_<?=$rigapos?>" class="divRelazione" chiave="<?=$riga->IdCollana?>" nomepdc="libro\Collana" nomerelaz="Collana_Tomo">
		<div class="titolorelaz"><a class="refresh_btn cis-button btn_riga" href="javascript:void(0)" onclick="caricaRelazione(this)">
			<i class="fa fa-sync"></i>
		</a>
		<?php echo common\controllers\BaseController::linkwin('Aggiungi un Tomo|fa-plus', 'libro/tomo/create', [], 'Apri per inserimento','caricaRelazione(this.atag)',['windowtitle'=>'Inserisci i parametri','windowwidth'=>'700']); ?>
		&#xA0;
		<span class="titolo1">Relazione Tomo</span>
		<div class="btn_minimax" title="Minimizza"><i class="fa fa-window-minimize"></i></div>
		</div>
		<?php RelazioneCollana_Tomo($riga,$rigapos) ?>
		</div>
				
    <div style="margin-left:20px;" id="divRel_Collana_collanauser_<?=$rigapos?>" class="divRelazione" chiave="<?=$riga->IdCollana?>" nomepdc="libro\Collana" nomerelaz="Collana_collanauser">
		<div class="titolorelaz"><a class="refresh_btn cis-button btn_riga" href="javascript:void(0)" onclick="caricaRelazione(this)">
			<i class="fa fa-sync"></i>
		</a>
		<?php echo common\controllers\BaseController::linkwin('Aggiungi un collanauser|fa-plus', 'libro/collanauser/create', [], 'Apri per inserimento','caricaRelazione(this.atag)',['windowtitle'=>'Inserisci i parametri','windowwidth'=>'700']); ?>
		&#xA0;
		<span class="titolo1">Relazione collanauser</span>
		<div class="btn_minimax" title="Minimizza"><i class="fa fa-window-minimize"></i></div>
		</div>
		<?php RelazioneCollana_collanauser($riga,$rigapos) ?>
		</div>
		

    </td>
	</tr>
<?php } ?>


		
<?php 
function RelazioneCollana_Tomo($riga, $rigapos, $loadable = false) { ?>
	<div class="divLista">
	<!--xsl:call-template name="PaginatoreRelazione"><xsl:with-param name="caricaFunction">caricaRelazione(this)</xsl:with-param></xsl:call-template> -->
	<table border="0" cellpadding="2" cellspacing="0" class="tabLista" id="tabListaCollana_Tomo_<?=$rigapos?>" nomepdc="Collana">
		<?= IntestaTabellaTomo()?>
		<?php $p=1; if ( $loadable)
			foreach ($riga->tomo as $value) {
				RecordTomo($value,$p);
				$p++;
			}?>		
	</table>
	</div>
<?php } ?>	
		
<?php 
function RelazioneCollana_collanauser($riga, $rigapos, $loadable = false) { ?>
	<div class="divLista">
	<!--xsl:call-template name="PaginatoreRelazione"><xsl:with-param name="caricaFunction">caricaRelazione(this)</xsl:with-param></xsl:call-template> -->
	<table border="0" cellpadding="2" cellspacing="0" class="tabLista" id="tabListaCollana_collanauser_<?=$rigapos?>" nomepdc="Collana">
		<?= IntestaTabellacollanauser()?>
		<?php $p=1; if ( $loadable)
			foreach ($riga->collanauser as $value) {
				Recordcollanauser($value,$p);
				$p++;
			}?>		
	</table>
	</div>
<?php } ?>	
		

<?php 
function IntestaTabellaTomo() { ?>
<tr>
<th style="min-width:180px"></th>

     <th data-nomecol="IdLibro" >IdLibro</th>

     <th data-nomecol="TitoloLibro" >TitoloLibro</th>

     <th data-nomecol="DescLibro" >DescLibro</th>

     <th data-nomecol="AnnoLibro" >AnnoLibro</th>

     <th data-nomecol="MeseLibro" >MeseLibro</th>

     <th data-nomecol="NumeroRivista" >NumeroRivista</th>

     <th data-nomecol="NumeroVolume" >NumeroVolume</th>

     <th data-nomecol="IdCollana" >IdCollana</th>

     <th data-nomecol="TpLibro" >TpLibro</th>

</tr>
<?php } ?>	


<!-- ============================================ -->
<!--    Righe tabella                             -->
<!-- ============================================ -->
<?php 
function RecordTomo($rigarel, $pos) { ?>

   <tr id='RigaTomo_<?=$pos?>' chiave='<?=$rigarel->IdLibro?>' class="<?=fmod($pos,2) == 1?'rigaDispari':'rigaPari'; ?>">
		<td class="tdbottonifrontali"><?= showToggleInrelations($rigarel,$pos,true) ?>	
			<?php echo common\controllers\BaseController::linkwin('Edit|fa-edit', 'libro/tomo/view', ['IdLibro'=>$rigarel->IdLibro], 'Apri per modifica','caricaRelazione(this.atag)',['windowtitle'=>'Inserisci i parametri','windowwidth'=>'700']); ?>
		</td>

		<td><span class="headcol">IdLibro:</span><?=$rigarel->IdLibro?></td>

		<td><span class="headcol">TitoloLibro:</span><?=$rigarel->TitoloLibro?></td>

		<td><span class="headcol">DescLibro:</span><?=$rigarel->DescLibro?></td>

		<td><span class="headcol">AnnoLibro:</span><?=$rigarel->AnnoLibro?></td>

		<td><span class="headcol">MeseLibro:</span><?=$rigarel->MeseLibro?></td>

		<td><span class="headcol">NumeroRivista:</span><?=$rigarel->NumeroRivista?></td>

		<td><span class="headcol">NumeroVolume:</span><?=$rigarel->NumeroVolume?></td>

		<td><span class="headcol">IdCollana:</span><?=$rigarel->IdCollana?><?=$rigarel->collana->DsCollana ?></td>

		<td><span class="headcol">TpLibro:</span><?=$rigarel->TpLibro?><?=$rigarel->tipolibro->DsTipoLibro ?></td>

		<!--td class="tdbottoni"-->
			<!--?= showToggleInrelations($rigarel,$pos,true) ?-->	
		
		<!--/td-->
		</tr >

	<!-- RelazioniTomo($rigarel,$pos)-->
<?php } ?>	

		

<?php 
function IntestaTabellaTipoArgomento() { ?>
<tr>
<th style="min-width:180px"></th>

     <th data-nomecol="TpArgomento" >TpArgomento</th>

     <th data-nomecol="DsArgomento" >DsArgomento</th>

</tr>
<?php } ?>	


<!-- ============================================ -->
<!--    Righe tabella                             -->
<!-- ============================================ -->
<?php 
function RecordTipoArgomento($rigarel, $pos) { ?>

   <tr id='RigaTipoArgomento_<?=$pos?>' chiave='<?=$rigarel->TpArgomento?>' class="<?=fmod($pos,2) == 1?'rigaDispari':'rigaPari'; ?>">
		<td class="tdbottonifrontali"><?= showToggleInrelations($rigarel,$pos,true) ?>	
			<?php echo common\controllers\BaseController::linkwin('Edit|fa-edit', 'libro/tipoargomento/view', ['TpArgomento'=>$rigarel->TpArgomento], 'Apri per modifica','caricaRelazione(this.atag)',['windowtitle'=>'Inserisci i parametri','windowwidth'=>'700']); ?>
		</td>

		<td><span class="headcol">TpArgomento:</span><?=$rigarel->TpArgomento?></td>

		<td><span class="headcol">DsArgomento:</span><?=$rigarel->DsArgomento?></td>

		<!--td class="tdbottoni"-->
			<!--?= showToggleInrelations($rigarel,$pos,true) ?-->	
		
		<!--/td-->
		</tr >

	<!-- RelazioniTipoArgomento($rigarel,$pos)-->
<?php } ?>	

		

<?php 
function IntestaTabellacollanauser() { ?>
<tr>
<th style="min-width:180px"></th>

     <th data-nomecol="IdCollanauser" >IdCollanauser</th>

     <th data-nomecol="IdCollana" >IdCollana</th>

     <th data-nomecol="id" >id</th>

</tr>
<?php } ?>	


<!-- ============================================ -->
<!--    Righe tabella                             -->
<!-- ============================================ -->
<?php 
function Recordcollanauser($rigarel, $pos) { ?>

   <tr id='Rigacollanauser_<?=$pos?>' chiave='<?=$rigarel->IdCollanauser?>' class="<?=fmod($pos,2) == 1?'rigaDispari':'rigaPari'; ?>">
		<td class="tdbottonifrontali"><?= showToggleInrelations($rigarel,$pos,true) ?>	
			<?php echo common\controllers\BaseController::linkwin('Edit|fa-edit', 'libro/collanauser/view', ['IdCollanauser'=>$rigarel->IdCollanauser], 'Apri per modifica','caricaRelazione(this.atag)',['windowtitle'=>'Inserisci i parametri','windowwidth'=>'700']); ?>
		</td>

		<td><span class="headcol">IdCollanauser:</span><?=$rigarel->IdCollanauser?></td>

		<td><span class="headcol">IdCollana:</span><?=$rigarel->IdCollana?><?=$rigarel->collana->nome ?></td>

		<td><span class="headcol">id:</span><?=$rigarel->id?><?=$rigarel->user->nome ?></td>

		<!--td class="tdbottoni"-->
			<!--?= showToggleInrelations($rigarel,$pos,true) ?-->	
		
		<!--/td-->
		</tr >

	<!-- Relazionicollanauser($rigarel,$pos)-->
<?php } ?>	

