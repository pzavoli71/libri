<?php

/** @var yii\web\View $this */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Gestione libri e riviste online';
$isGuest = Yii::$app->user->isGuest;
?>
<div class="os-home">

    <section class="os-hero">
        <span class="os-eyebrow"><i class="fas fa-graduation-cap"></i>&nbsp; Piattaforma di amministrazione per gestione libri e riviste</span>
        <h1>Gestione Libri e Riviste Online</h1>
        <p class="lead">
            Gestisci in un'unica piattaforma i libri e le riviste, anche quelle più vecchie, 
            per facilitarne la conservazione storica.
        </p>
        <div class="os-cta">
            <?php if ($isGuest): ?>
                <?= Html::a('<i class="fas fa-sign-in-alt"></i>&nbsp; Accedi', Url::to(['/site/login']), ['class' => 'btn btn-light']) ?>
                <?= Html::a('<i class="fas fa-user-plus"></i>&nbsp; Registrati', Url::to(['/site/signup']), ['class' => 'btn btn-ghost']) ?>
            <?php else: ?>
                <!--?= Html::a('<i class="fas fa-bullseye"></i>&nbsp; Vai agli obiettivi', Url::to(['/busy/obiettivo/index']), ['class' => 'btn btn-light']) ?-->
                <!--?= Html::a('<i class="fas fa-question-circle"></i>&nbsp; Quiz', Url::to(['/patente/quiz/index']), ['class' => 'btn btn-ghost']) ?-->
            <?php endif; ?>
        </div>
    </section>

    <section class="os-features">
        <article class="os-feature-card">
            <div class="os-feature-icon"><i class="fas fa-bullseye"></i></div>
            <h3>Libri</h3>
            <p>Aggiorna imetadati dei libri.</p>
        </article>
        <article class="os-feature-card">
            <div class="os-feature-icon"><i class="fas fa-book"></i></div>
            <h3>Argomenti</h3>
            <p>Gestisci gli argomenti possibili.</p>
        </article>
        <article class="os-feature-card">
            <div class="os-feature-icon"><i class="fas fa-question-circle"></i></div>
            <h3>Attributi</h3>
            <p>Definisci quali devono essere gli attributi associabili ad un libro.</p>
        </article>
        <article class="os-feature-card">
            <div class="os-feature-icon"><i class="fas fa-chart-line"></i></div>
            <h3>Prodotti finanziari</h3>
            <p>Consulta e confronta i prodotti finanziari e gli investimenti collegati all'attività.</p>
        </article>
    </section>

</div>
