<?php

/** @var yii\web\View $this */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'La memoria della tecnologia';

$isGuest = Yii::$app->user->isGuest;

?>

<style>
/* Contenitore principale */
.os-home {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px 15px 50px;
}

/* Hero */
.os-hero {
    background: linear-gradient(135deg, #142d4e, #24618b);
    color: #ffffff;
    padding: 65px 35px;
    border-radius: 16px;
    text-align: center;
    box-shadow: 0 8px 25px rgba(0,0,0,0.12);
}

.os-eyebrow {
    display: inline-block;
    font-size: 0.9rem;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: #b8ddf5;
    margin-bottom: 20px;
}

.os-hero h1 {
    font-size: 2.8rem;
    font-weight: 700;
    margin-bottom: 18px;
}

.os-hero .subtitle {
    font-size: 1.4rem;
    font-weight: 400;
    color: #d8e9f5;
    margin-bottom: 25px;
}

.os-hero .lead {
    max-width: 780px;
    margin: 0 auto 30px;
    font-size: 1.1rem;
    line-height: 1.8;
}

/* Pulsanti */
.os-cta {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 12px;
}

.os-cta .btn {
    padding: 12px 25px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
}

.os-cta .btn-ghost {
    color: white;
    border: 1px solid rgba(255,255,255,0.7);
    background: transparent;
}

.os-cta .btn-ghost:hover {
    color: #142d4e;
    background: white;
}

/* Introduzione */
.os-intro {
    text-align: center;
    padding: 55px 20px 30px;
    max-width: 900px;
    margin: 0 auto;
}

.os-intro h2 {
    color: #183b5d;
    font-weight: 700;
    margin-bottom: 20px;
}

.os-intro p {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #555;
}

/* Schede */
.os-features {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 22px;
    margin-top: 35px;
}

.os-feature-card {
    background: #ffffff;
    border: 1px solid #e5ebf0;
    border-radius: 12px;
    padding: 30px 22px;
    text-align: center;
    box-shadow: 0 4px 14px rgba(0,0,0,0.05);
    transition: transform 0.2s, box-shadow 0.2s;
}

.os-feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.os-feature-icon {
    font-size: 2.3rem;
    color: #2874a6;
    margin-bottom: 20px;
}

.os-feature-card h3 {
    font-size: 1.3rem;
    font-weight: 700;
    color: #183b5d;
    margin-bottom: 15px;
}

.os-feature-card p {
    color: #666;
    font-size: 0.95rem;
    line-height: 1.6;
}

/* Messaggio finale */
.os-footer-message {
    text-align: center;
    margin-top: 55px;
    padding: 30px;
    background: #f1f6fa;
    border-radius: 12px;
}

.os-footer-message p {
    margin: 0;
    color: #345;
    font-size: 1.1rem;
    font-style: italic;
}

/* Responsive */
@media (max-width: 992px) {
    .os-features {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 576px) {
    .os-hero {
        padding: 40px 20px;
    }

    .os-hero h1 {
        font-size: 2rem;
    }

    .os-hero .subtitle {
        font-size: 1.15rem;
    }

    .os-features {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="os-home">

    <!-- HERO -->
    <section class="os-hero">

        <span class="os-eyebrow">
            <i class="fas fa-book-open"></i>
            &nbsp; Archivio della conoscenza tecnica
        </span>

        <h1>La memoria della tecnologia</h1>

        <p class="subtitle">
            La conoscenza tecnica merita di essere conservata.
        </p>

        <p class="lead">
            Un progetto dedicato alla riscoperta di articoli,
            circuiti elettronici e progetti tecnici pubblicati
            su riviste e libri ormai difficili da reperire.

            Un patrimonio di idee, esperienze e conoscenze
            che continua ad avere valore anche oggi.
        </p>

        <div class="os-cta">

            <?= Html::a(
                '<i class="fas fa-info-circle"></i>&nbsp; Scopri il progetto',
                Url::to(['/site/about']),
                ['class' => 'btn btn-light']
            ) ?>
            <?= Html::a(
                '<i class="fas fa-info-circle"></i>&nbsp; Ricerca i libri e riviste',
                Url::to(['/libro/tomo/lista']),
                ['class' => 'btn btn-light']
            ) ?>
            <?php if ($isGuest): ?>

                <!--?= Html::a(
                    '<i class="fas fa-sign-in-alt"></i>&nbsp; Accedi',
                    Url::to(['/site/login']),
                    ['class' => 'btn btn-ghost']
                ) ?-->

                <!--?= Html::a(
                    '<i class="fas fa-user-plus"></i>&nbsp; Registrati',
                    Url::to(['/site/signup']),
                    ['class' => 'btn btn-ghost']
                ) ?-->

                <?= Html::a(
                    '<i class="fas fa-cogs"></i>&nbsp; Amministra il sito',
                    '/admin',
                    ['class' => 'btn btn-ghost']
                ) ?>

            <?php endif; ?>

        </div>

    </section>


    <!-- INTRODUZIONE -->
    <section class="os-intro">

        <h2>
            Un patrimonio tecnico da riscoprire
        </h2>

        <p>
            Nel corso degli anni, riviste e libri specializzati
            hanno documentato migliaia di progetti,
            circuiti elettronici, esperimenti e soluzioni tecniche.
        </p>

        <p>
            Molte di queste pubblicazioni non sono più
            disponibili in commercio e individuare
            un determinato articolo può essere complicato.
        </p>

        <p>
            Questo archivio nasce per rendere più semplice
            la ricerca e l'identificazione dei contenuti,
            mantenendo viva la memoria della tecnologia.
        </p>

    </section>


    <!-- FUNZIONALITÀ -->
    <section class="os-features">

        <!-- LIBRI E RIVISTE -->
        <article class="os-feature-card">

            <div class="os-feature-icon">
                <i class="fas fa-book"></i>
            </div>

            <h3>Libri e Riviste</h3>

            <p>
                Un catalogo di pubblicazioni tecniche
                che raccoglie informazioni su libri
                e riviste, anche del passato.
            </p>

        </article>


        <!-- ARTICOLI -->
        <article class="os-feature-card">

            <div class="os-feature-icon">
                <i class="fas fa-file-alt"></i>
            </div>

            <h3>Articoli e Progetti</h3>

            <p>
                Individua articoli, progetti elettronici
                e approfondimenti tecnici presenti
                nelle pubblicazioni catalogate.
            </p>

        </article>


        <!-- ARGOMENTI -->
        <article class="os-feature-card">

            <div class="os-feature-icon">
                <i class="fas fa-tags"></i>
            </div>

            <h3>Argomenti</h3>

            <p>
                Esplora i contenuti in base agli
                argomenti trattati, per trovare
                più facilmente ciò che ti interessa.
            </p>

        </article>


        <!-- MEMORIA STORICA -->
        <article class="os-feature-card">

            <div class="os-feature-icon">
                <i class="fas fa-history"></i>
            </div>

            <h3>Memoria Tecnica</h3>

            <p>
                Riscopri idee e soluzioni del passato
                che possono ancora offrire spunti
                utili per lo studio e la sperimentazione.
            </p>

        </article>

    </section>


    <!-- MESSAGGIO FINALE -->
    <section class="os-footer-message">

        <p>
            <i class="fas fa-lightbulb"></i>
            &nbsp;
            Le tecnologie cambiano, ma la conoscenza resta.
        </p>

    </section>

</div>