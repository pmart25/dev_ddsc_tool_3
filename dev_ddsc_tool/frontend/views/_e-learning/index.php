<?php

use frontend\assets\ELearningAsset;

const ID_WELCOME = "welcome";
const ID_PRIVACY = "privacy";
const ID_PERSONAL_DATA = "personalData";
const ID_PROCESSING = "processing";
const ID_LEGAL_BASICS = "legalBasics";
const ID_THIRD_PARTIES = "thirdParties";
const ID_RIGHTS = "rights";

$assets = ELearningAsset::register($this);
?>

<section id="eLearning--top" class="eLearning-container">
    <h1 id="eLearning--title" class="container"><?= Yii::t('app', "Datenschutz für Mitarbeiter"); ?></h1>

    <div id="eLearning--anchors" class="eLearning--max-container">
        <?php
        $anchors = [
            [
                "id"    => "eLearning--" . ID_WELCOME,
                "label" => Yii::t('app', "Begrüßung")
            ],
            [
                "id"    => "eLearning--" . ID_PRIVACY,
                "label" => Yii::t('app', "Was ist Datenschutz")
            ],
            [
                "id"    => "eLearning--" . ID_PERSONAL_DATA,
                "label" => Yii::t('app', "Personenbezogene Daten")
            ],
            [
                "id"    => "eLearning--" . ID_PROCESSING,
                "label" => Yii::t('app', "Verarbeitungsformen und Einwilligung")
            ],
            [
                "id"    => "eLearning--" . ID_LEGAL_BASICS,
                "label" => Yii::t('app', "Weitere Rechtsgrundlagen")
            ],
            [
                "id"    => "eLearning--" . ID_THIRD_PARTIES,
                "label" => Yii::t('app', "Datenübermittlung an Dritte")
            ],
            [
                "id"    => "eLearning--" . ID_RIGHTS,
                "label" => Yii::t('app', "Betroffenenrechte")
            ]
        ];
        ?>
        
        <?php for ($i = 0; $i < count((array)$anchors); $i++) : ?>
            <a href="#<?php echo $anchors[$i]["id"]; ?>" class="eLearning--anchor-item">
                <span class="item-counter"><?php echo $i + 1; ?></span>
                <span class="item-text"><?php echo $anchors[$i]["label"]; ?></span>
            </a>
        <?php endfor; ?>
    </div>

    <article id="eLearning--<?= ID_WELCOME; ?>">
        <header class="container eLearning--section-header">
            <span class="circle">1</span>
            <h2 class="eLearning--section-title"><?= Yii::t('app', "1. Herzlich Willkommen"); ?></h2>
        </header>

        <p class="container"><?= Yii::t('app', "Schön, dass Sie sich die Zeit nehmen, sich
         diese Schulungsserie anzusehen! Wir sind uns dessen bewusst, dass nicht alle das Thema Datenschutz mit der
         gleichen Leidenschaft erfüllt wie uns, daher wollen wir es möglichst kurz und schmerzlos für Sie gestalten.
         Deshalb haben wir das ganze in leicht verdauliche, kurze Informationshäppchen aufgeteilt, die Sie
         zwischenschieben können, wann es Ihnen gerade passt.");
        ?></p>

        <p class="container"><?= Yii::t('app', "Diese allgemeine Datenschutzschulung führt Sie
         in die allgemeinen Konzepte des Datenschutzes ein. Weitere Schulungen, die einzelne Themenbereiche etwas
         genauer unter die Lupe nehmen, sind in Arbeit.");
        ?></p>
    </article>
</section>

<article id="eLearning--<?= ID_PRIVACY; ?>-container" class="eLearning-container">
    <p class="container"><?= Yii::t('app', "Genug mit den organisatorischen Ankündigungen,
     steigen wir doch gleich einmal in die Materie ein. Und was gäbe es für einen besseren Einstieg in eine neue
     Materie, als sich zu fragen");
    ?></p>
    <p><span id="eLearning--<?= ID_PRIVACY; ?>-icon" class="icon material-icons">face</span></p>
    
    <p class="container"><b><?= Yii::t('app', "\"Worum geht´s da überhaupt?\"."); ?></b></p>
    
    <section id="eLearning--<?= ID_PRIVACY; ?>" class="container eLearning-colored-section">
        <header class="eLearning--section-header">
            <span class="circle">2</span>
            <h2 class="eLearning--section-title"><?= Yii::t('app', "2. Was ist Datenschutz"); ?></h2>
        </header>

        <div class="vimeo" data-video-index="1">
            <iframe src="https://player.vimeo.com/video/274493228" frameborder="0"
                    webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
        </div>
        
        <section class="eLearning--article">
            <h3><?= Yii::t('app', "Warum überhaupt Datenschutz?"); ?></h3>
            
            <p><?= Yii::t('app', "Aber was hat es denn nun mit dem Datenschutz auf sich, dass er
             sich so auf personenbezogene Daten einschießt? Warum ist Datenschutz denn überhaupt so wichtig?");
            ?></p>
            
            <p class="eLearning--video-caption"><?= Yii::t('app', "Fragen wir doch dazu einmal
             einen Anwalt:"); ?></p>
        </section>

        <div class="vimeo mb-large" data-video-index="2">
            <iframe src="https://player.vimeo.com/video/274652567" frameborder="0"
                    webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
        </div>

        <section class="eLearning--summary" style="margin-bottom: 30px;">
            <h3><?= Yii::t('app', "Zusammenfassung"); ?></h3>

            <ul>
                <li><?= Yii::t('app', "Datenschutz schützt keine Daten."); ?></li>
                <li><?= Yii::t('app', "Datenschutz schützt die freie Entfaltung der Persönlichkeit!");
                    ?></li>
            </ul>
        </section>

        <div class="vimeo" data-video-index="3">
            <iframe src="https://player.vimeo.com/video/274487199" frameborder="0"
                    webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
        </div>

        <section class="eLearning--summary">
            <h3><?= Yii::t('app', "Zusammenfassung"); ?></h3>
            
            <ul>
                <li><?= Yii::t('app', "Bei Nichteinhaltung drohen hohe Bußgelder"); ?></li>
                <li><?= Yii::t('app', "Unternehmen müssen die Einhaltung nachweisen können");
                    ?></li>
            </ul>
        </section>
    </section>
</article><!-- article#eLearning--<?= ID_PRIVACY; ?>-container -->

<article id="eLearning--<?= ID_PERSONAL_DATA; ?>-container" class="eLearning-container">
    <section id="eLearning--<?= ID_PERSONAL_DATA; ?>" class="container eLearning-colored-section color-red">
        <header class="eLearning--section-header">
            <span class="circle">3</span>
            <h2 class="eLearning--section-title"><?= Yii::t('app', "3. Personenbezogene Daten"); ?></h2>
        </header>

        <div class="vimeo" data-video-index="4">
            <iframe src="https://player.vimeo.com/video/274488097" frameborder="0"
                    webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
        </div>

        <section class="eLearning--summary">
            <h3><?= Yii::t('app', "Zusammenfassung"); ?></h3>
            
            <ul>
                <li><?= Yii::t('app', "Personenbezogene Daten = Informationen, die sich auf
                 eine bestimmbare natürliche Person zurückführen lassen"); ?></li>
            </ul>
        </section>

        <div class="vimeo" data-video-index="5">
            <iframe src="https://player.vimeo.com/video/274488626" frameborder="0"
                    webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
        </div>

        <section class="eLearning--summary">
            <h3><?= Yii::t('app', "Zusammenfassung"); ?></h3>

            <ul>
                <li><?= Yii::t('app', "Grundsätzlich: alle personenbezogenen Daten genießen
                 geichermaßen Schutz"); ?></li>
                <li><?= Yii::t('app', "Besondere Arten personenbezogener Daten genießen
                 besonderen Schutz"); ?></li>
            </ul>
        </section>
    </section>
</article><!-- article#eLearning--<?= ID_PERSONAL_DATA; ?>-container -->

<article id="eLearning--<?= ID_PROCESSING; ?>-container" class="eLearning-container">
    <section id="eLearning--<?= ID_PROCESSING; ?>" class="container eLearning-colored-section">
        <header class="eLearning--section-header">
            <span class="circle">4</span>
            <h2 class="eLearning--section-title"><?= Yii::t('app', "4. Grundprinzipien der
             Verarbeitung"); ?></h2>
        </header>
        
        <section  class="text-center">
            <h3><?= Yii::t('app', "Was regelt das Gesetzt in Bezug auf personenbezogene Daten?"); ?></h3>
            
            <p><?= Yii::t('app', "Die DSGVO regelt, wie zuvor schon das BDSG, genau, wie mit
             personenbezogenen Daten umzugehen ist. Es definiert auch, was unter \"mit personenbezogenen Daten
             umgehen\" alles gemeint ist. Das Gesetzt fasst unter dem Begriff \"Verarbeitung\" den gesamten Lebenszyklus
             von personenbezogenen Daten zusammen."); ?></p>
            
            <p><?= Yii::t('app', "Sehen Sie im folgenden Video, was alles zur Verarbeitung von
             Daten gehört:"); ?></p>
        </section>

        <div class="vimeo" data-video-index="6">
            <iframe src="https://player.vimeo.com/video/274489852" frameborder="0"
                    webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
        </div>
    </section>
</article><!-- article#eLearning--<?= ID_PROCESSING; ?>-container -->

<article id="eLearning--<?= ID_PROCESSING; ?>-additional-container" class="eLearning-container">
    <section id="eLearning--<?= ID_PROCESSING; ?>-additional">
        <header class="container text-center">
            <h3><?= Yii::t('app', "Grundsätze der Datenverarbeitung"); ?></h3>
        </header>
        
        <p class="container text-center"><?= Yii::t('app', "Bevor wir jetzt endlich dazu kommen,
         was denn nun erlaubt ist und was nicht, werfen wir erst noch einen kurzen Blick auf die Grundprinzipien des
         Datenschutzes.");
        ?></p>
        
        <div id="eLearning--basisPriciples" class="eLearning--max-container">
            <?php
            $basisPrinciples = [
                [
                    "title" => Yii::t('app', "Transparenz"),
                    "text" => Yii::t('app', "Der Betroffene soll immer wissen, dass und welche
                     Daten über ihn erhoben werden - und von wem. Er kann ja seine Rechte gar nicht wahrnehmen, wenn er
                     von dem ganzen Vorgang gar nichts erfährt. Man muss ihm schon mitteilen, wenn man Daten über ihn
                     sammelt.")
                ],
                [
                    "title" => Yii::t('app', "Datensparsamkeit"),
                    "text" => Yii::t('app', "Überhaupt sollten immer so wenig Daten wie möglich
                     erhoben werden, vorhanden sein und verarbeitet werden. Je weniger personenbezogene Daten, desto
                     weniger Probleme. Daher sollte man sich bei Prozessen immer fragen \"brauchen wir diese Daten denn
                     wirklich?\". Und natürlich: sobald man feststellt, dass man die Daten nicht mehr braucht, sind sie
                     zu löschen - sofern nicht gesetzliche Archivierungspflichten dagegenstehen, versteht sich.")
                ],
                [
                    "title" => Yii::t('app', "Privacy by Design"),
                    "text" => Yii::t('app', "Wenn man neue Prozesse oder Produkte gestaltet,
                     muss man den Datenschutz schon bei der Konzeption als Anforderung mit bedenken. Mit dem fertigen
                     Prozess oder Produkt zum Datenschutzbeauftragten laufen und wenn der Einwände hat, dann zu
                     argumentieren \"dann müssten wir aber noch mal ganz von vorne anfangen\", greift nicht.")
                ],
                [
                    "title" => Yii::t('app', "Privacy by Default"),
                    "text" => Yii::t('app', "Neue Prozesse oder Produkte müssen auch in
                     datenschutzfreundlichen Standardeinstellungen ausgeliefert werden. Seit Geltung der DSGVO ist es
                     nicht mehr zulässig, dem Betroffenen die ganze Arbeit zu überlassen, auf Datensammelei getrimmte
                     Dienstleistungen oder Produkte zurechtzustutzen - in der Hoffnung, dass ein Großteil der
                     Endanwender das ohnehin nicht hinbekommt.")
                ],
                [
                    "title" => Yii::t('app', "Zweckgebundenheit"),
                    "text" => Yii::t('app', "Den Zweck, zu dem Daten erhoben werden, muss man
                     immer genau definieren. Das ist erst mal kein Problem - aber der Haken: an diesen Zweck ist man
                     anschließend gebunden! Man kann zum Beispiel als Arzt nicht einfach mal die Geburtsdaten aus der
                     Krankenakte verwenden, um den eigenen Patienten zum Geburtstag telefonisch zu gratulieren. Für
                     diesen Zweck wurden die Daten nicht erhoben.")
                ]
            ];
            ?>
            
            <?php foreach ($basisPrinciples as $basisPrinciple) : ?>
            <section class="eLearning--basic-principle">
                <h3><?= $basisPrinciple["title"]; ?></h3>
                
                <p><?= $basisPrinciple["text"]; ?></p>
            </section>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="eLearning--summary container in-between-summary">
        <ul>
            <li><?= Yii::t('app', "Das Gesetzt regelt den gesamten Lebenszyklus von Daten"); ?></li>
            <li><?= Yii::t('app', "Datensparsamkeit, Transparenz, Zweckgebundenheit sowie Privacy
         by Design und Privacy by Default sind die Grundprinzipien, nach denen sich die Verarbeitung richten muss.");
                ?></li>
        </ul>
    </section>
</article><!-- article#eLearning--<?= ID_PROCESSING; ?>-additional-container -->

<article id="eLearning--<?= ID_PROCESSING; ?>-last-container" class="eLearning-container">
    <section id="eLearning--<?= ID_PROCESSING; ?>-last" class="container eLearning-colored-section">
        <header class="eLearning--section-header">
            <span class="circle">5</span>
            <h2 class="eLearning--section-title"><?= Yii::t('app', "5. Was ist erlaubt?"); ?></h2>
        </header>

        <div class="vimeo" data-video-index="7">
            <iframe src="https://player.vimeo.com/video/274491277" frameborder="0"
                    webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
        </div>

        <section class="eLearning--summary">
            <h3><?= Yii::t('app', "Zusammenfassung"); ?></h3>

            <ul>
                <li><?= Yii::t('app', "Man braucht für jede Verarbeitung von
                 personenbezogenen Daten eine gesetzliche Erlaubnis"); ?></li>
                <li><?= Yii::t('app', "Eine Einwilligung muss freiwillig, informiert und für
                 einen spezifischen Zweck erteilt werden und ist jederzeit widerrufbar."); ?></li>
            </ul>
        </section>
    </section>
</article>

<article id="eLearning--<?= ID_LEGAL_BASICS; ?>-container" class="eLearning-container">
    <section id="eLearning--<?= ID_LEGAL_BASICS; ?>" class="container eLearning-colored-section">
        <header class="eLearning--section-header x-small">
            <h4 class="eLearning--section-title"><?= Yii::t('app', "5. Weitere Rechtsgrundlagen"); ?></h4>
        </header>

        <section>
            <h3><?= Yii::t('app', "Zur Vertragserfüllung erforderlich"); ?></h3>

            <p><?= Yii::t('app', "Neben der Einwilligung kennt das Gesetzt natürlich auch noch
             weitere Rechtsgrundlagen. Wenn man die Daten zum Beispiel braucht, um einen Vertrag mit dem Betroffenen zu
             erfüllen, dann muss man diese Daten dafür zwingend auch weiterverarbeiten dürfen. Es wäre ja ziemlich
             unsinnig, wenn ein Versandhändler bestellte Waren nicht versenden könnte, weil er die dafür benötigte
             Versandadresse nicht aufnehmen dürfte. Wir erinnern uns aber, dass auch hier gilt, dass die
             Rechtsgrundlage zweckgebunden ist! Möchte man die Adressdaten des Kunden anschließend für etwas
             anderes nutzen als für die Erfüllung des Vertrags (etwa, um ihm Werbung zuzuschicken...) benötigt man
             dafür natürlich wieder eine neue Rechtsgrundlage, die genau das erlaubt. Denn das wäre ja wieder eine
             neue Verarbeitungsform dieser Daten."); ?></p>
        </section>

        <h3><?= Yii::t('app', "Zur Wahrung berechtigter Interessen"); ?></h3>
        
        <div class="column">
            <p><?= Yii::t('app', "Die wohl meistgebrauchte Rechtsgrundlage erlaubt die
             Verarbeitung zur Wahrung berechtigter Interessen. Und hier wird es jetzt spannend. Denn wenn man
             denjenigen fragt, der die Daten verarbeiten möchte, kann der meistens aus dem Stehgreif eine ganze
             Reihe Gründe nennen, warum er die Daten gerne hätte, und sei es schlicht \"Neugier\". Ganz so einfach
             macht es der Gesetzgeber aber aus gutem Grund nicht. Die Verarbeitung muss zur Wahrung berechtigter
             Interessen erforderlich sein und schutzwürdige Belange des Betroffenen dürften nicht überwiegen. Da
             stecken gleich eine ganze Reihe Anforderungen drin."); ?></p>
            
            <p><?= Yii::t('app', "Zunächst muss das Interese ein \"berechtigtes\" sein."); ?></p>
            
            <p><?= Yii::t('app', "Da muss man natürlich abwägen, und im Ergebnis kommt es
             darauf an, ob das formulierte Interesse objektiv nachvollziehbar und sinnvoll ist. So ist es zweifelsfrei
             ein berechtigtes Interesse, den eigenen Geschäftsbetrieb am Laufen zu halten oder den Umsatz zu steigern.
             Irgendwo von muss man ja leben."); ?></p>
            
            <p><?= Yii::t('app', "Der nächste Schritt ist die Frage, ob die Daten für die
             Wahrung dieses Interesses überhaupt erforderlich sind.<br />Denn wie das so ist, werden oft gerne alle
             möglichen Daten erhoben, nur für den Fall, dass man sie später einmal braucht. Aber braucht man die
             Daten wirklich? Wenn man das berechtigte Interesse auch auf anderem Wege ohne die Daten sinnvoll erreichen kann, 
             dann sind diese Daten eben nicht erforderlich, und wir müssen uns auf die Suche nach einer anderen Rechtsgrundlage machen. 
             Wenn wir aber jetzt festgestellt haben, dass das Interesse hinter
             der Verarbeitung auch berechtigt ist und die Daten auch erforderlich sind, um dieses Interesse zu
             wahren, dann kommen wir vor die letzte Abwägung."); ?></p>
            
            <p><?= Yii::t('app', "Jetzt müssen wir feststellen, ob das berechtigte Interesse
             schwerer wiegt als die schutzwürdigen Belange des Betroffenen. Also macht man, wie der Jurist so schön
             sagt, eine \"wertende Betrachtung der Gesamtumstände des Einzelfalls\". Es versteht sich von selbst, dass
             man hier so objektiv wie möglich herangehen muss, schließlich muss man auch die Interessen der Partei in
             die Abwägung mit einfließen lassen, die man gerade nicht vertritt. Das fällt nicht immer leicht. Im
             Zweifel fragt man an dieser Stelle besser den Datenschutzbeauftragten."); ?></p>
        </div>
    </section>
    
    <section id="eLearning--<?= ID_LEGAL_BASICS; ?>-video"
             class="container eLearning-colored-section color-red">
        <header class="eLearning--section-header small">
            <h4 class="eLearning--section-title"><?= Yii::t('app', "Rechtsgrundlagen bei
             besonderen Kategorien personenbezogener Daten"); ?></h4>
        </header>
        
        <div class="vimeo" data-video-index="8">
            <iframe src="https://player.vimeo.com/video/274491777" frameborder="0"
                    webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
        </div>

        <section class="eLearning--summary">
            <h3><?= Yii::t('app', "Zusammenfassung"); ?></h3>

            <p><?= Yii::t('app', "Die Verarbeitung besonderer Kategorien von personenbezogenen 
                            Daten ist grundsätzlich untersagt, es sei denn, sie ist erforderlich:"); ?></p>

            <ul>
                <li><?= Yii::t('app', "zur Wahrung arbeitsrechtlicher oder sozialer Rechte"); ?></li>
                <li><?= Yii::t('app', "zum Schutz lebenswichtiger Interessen"); ?></li>
                <li><?= Yii::t('app', "zur gesundheitlichen Versorgung oder Vorsorge"); ?></li>
                <li><?= Yii::t('app', "aus Gründen eines übergeordneten öffentlichen Interesses"); ?></li>
            </ul>
            
            <p><?= Yii::t('app', "Im Übrigen grundsätzlich nur, soweit der Betroffene die
             Daten ausdrücklich öffentlich gemacht hat oder eine Einwilligung vorliegt."); ?></p>
        </section>
    </section>
</article><!-- article#eLearning--<?= ID_LEGAL_BASICS; ?>-container -->

<article id="eLearning--<?= ID_THIRD_PARTIES; ?>-container" class="eLearning-container">
    <section id="eLearning--<?= ID_THIRD_PARTIES; ?>"
             class="container eLearning-colored-section <?= ID_THIRD_PARTIES; ?>-container concept">
        <header class="eLearning--section-header">
            <span class="circle">6</span>
            <h2 class="eLearning--section-title"><?= Yii::t('app', "6. Datenübertragung an Dritte"); ?></h2>
        </header>
        
        <h3 class="text-center"><?= Yii::t('app', "Konzept der Auftragsverarbeitung"); ?></h3>
        
        <div class="column">
            <p><?= Yii::t('app', "Früher oder später kommt man an den Punkt, an dem man
             personenbezogene Daten an ein anderes Unternehmen übergeben möchte. Sei es, weil man die Lohnbuchhaltung
             an einen Steuerberater abgibt, weil man keinen eigenen Email-Server betreiben und warten möchte oder
             sonst weil Spezialunternehmen bestimmte Prozesse einfach professioneller umsetzen können als man
             selbst. Wenn dabei personenbezogene Daten fließen, muss man unterscheiden:"); ?></p>
        
            <p><?= Yii::t('app', "gibt man die Daten einen Dritten, der damit anstellen kann, was
             er mag?"); ?></p>
            
            <p><?= Yii::t('app', "Oder gibt man die Daten einem Dritten, der damit anstellt, was
             man ihm sagt?"); ?></p>
            
            <p><?= Yii::t('app', "Bei ersterem benötigen wir eine entsprechende Rechtsgrundlage
             für den Übermittlungsvorgang, also in der Regel eine Einwilligung des Betroffenen, die natürlich die
             Übergabe und die möglichen Verarbeitungen beim Dritten auch mit abdecken muss. Wenn der Empfangende aber
             grundsätzlich nur vorab besprochene Dinge mit den Daten anstellen darf, dann handelt es sich regelmäßig
             um eine sogenannte Auftragsverarbeitung. Der Gesetztgeber hat hierfür eine ganze Reihe von Vorschriften
             erlassen - was eine gute Sache ist, denn sonst wäre es ja verboten (wir erinnern uns: Verbot mit
             Erlaubnisvorbehalt).");
            ?></p>
            
            <p><?= Yii::t('app', "Sehen Sie hier im Video, wie ein Vertrag für die
             Auftragsverarbeitung aussehen muss:"); ?></p>
        </div>

        <div class="vimeo" data-video-index="9">
            <iframe src="https://player.vimeo.com/video/274492401" frameborder="0"
                    webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
        </div>
    </section>

    <section class="container <?= ID_THIRD_PARTIES; ?>-container eLearning-colored-section transfer">
        <h3><?= Yii::t('app', "Datenübermittlung ins Ausland"); ?></h3>

        <p><?= Yii::t('app', "Jetzt kann es natürlich vorkommen, dass im Rahmen der
            Auftragsverarbeitung Daten grenzüberschreitend übermittelt werden. Da wird es ein wenig kniffliger
            - fragen wir dazu doch am besten noch einmal einen Anwalt:"); ?></p>

        <div class="vimeo" data-video-index="10">
            <iframe src="https://player.vimeo.com/video/274664171" frameborder="0"
                    webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
        </div>

        <div class="redBoxes-container">
            <?php
            $redBoxes = [
                [
                    "label" => Yii::t('app', "EWR und anerkannte Drittstaaten")
                ],
                [
                    "label" => Yii::t('app', "sonstige<br />Drittstaaten")
                ],
                [
                    "label" => Yii::t('app', "Dokumentationen der Übermittlung")
                ],
                [
                    "label" => Yii::t('app', "Auftragsverarbeitungsvertrag")
                ],
                [
                    "label" => Yii::t('app', "Auftragsverarbeitungsvertrag")
                ],
                [
                    "label" => Yii::t('app', "Dokumentation<br />des Datenschutzniveaus")
                ],
                [
                    "label" => Yii::t('app', "Nicht erforderlich")
                ],
                [
                    "label" => Yii::t('app', "EU-Standardvertragsklauseln BCR")
                ]
            ];
            ?>
            
            <div class="redbox-placeholder"></div>
            
            <?php foreach ($redBoxes as $redBox) : ?>
                <div class="redbox">
                    <span class="text"><?php echo $redBox["label"]; ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="container <?= ID_THIRD_PARTIES; ?>-container eLearning-colored-section summary">
        <h3><?= Yii::t('app', "Wir fassen noch einmal zusammen"); ?></h3>

        <p><?= Yii::t('app', "innerhalb des EWR und einer Handvoll anerkannter
                 Drittstaaten ist allein der Auftragsverarbeitungsvertrag erforderlich. Für einen Transfer in andere
                 Staaten muss zusätzlich dazu noch eine Vereinbarung getroffen werden, die ein angemessenes
                 Datenschutzniveau herstellt. Hierfür bieten sich die Standardvertragsklauseln an, die die EU
                 bereitstellt."); ?></p>
    </section>
</article><!-- #eLearning--<?= ID_THIRD_PARTIES; ?>-container -->

<article id="eLearning--<?= ID_RIGHTS; ?>-container" class="eLearning-container">
    <section id="eLearning--<?= ID_RIGHTS; ?>" class="container eLearning-colored-section">
        <header class="eLearning--section-header">
            <span class="circle">7</span>
            <h2 class="eLearning--section-title"><?= Yii::t('app', "7. Betroffenenrechte"); ?></h2>
        </header>
        
        <p class="text-center"><?= Yii::t('app', "Wir haben jetzt viel darüber geredet, was
         Unternehmen alles so mit Daten anfangen dürfen. Aber wie sieht es denn mit den Betroffenen aus, was dürfen
         die denn? Das Gesetzt gibt den Betroffenen gleich eine ganze Reihe von Rechten in die Hand, mit der sie
         ihre Privatsphäre verteidigen können."); ?></p>

        <div class="vimeo" data-video-index="11">
            <iframe src="https://player.vimeo.com/video/274492816" frameborder="0"
                    webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
        </div>

        <section class="eLearning--summary">
            <h3><?= Yii::t('app', "Zusammenfassung"); ?></h3>

            <p><?= Yii::t('app', "Jeder Verbraucher hat Betroffenenrechte auf:"); ?></p>

            <ul>
                <li><?= Yii::t('app', "Information"); ?></li>
                <li><?= Yii::t('app', "Auskunft"); ?></li>
                <li><?= Yii::t('app', "Berichtigung"); ?></li>
                <li><?= Yii::t('app', "Einschränkung der Verarbeitung"); ?></li>
                <li><?= Yii::t('app', "Datenübertragbarkeit"); ?></li>
                <li><?= Yii::t('app', "Löschung"); ?></li>
            </ul>
        </section>
    </section>
</article><!-- #eLearning--<?= ID_RIGHTS; ?>-container -->