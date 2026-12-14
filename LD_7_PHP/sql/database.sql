-- ==========================================================
-- Tatami Kauss: datubāze (LD 7)
-- Izveido datubāzi, tabulas un aizpilda tās ar datiem.
-- Importē phpMyAdmin (cilne "Import") vai komandrindā:
--   mysql -u root < database.sql
-- ==========================================================

DROP DATABASE IF EXISTS tatami_kauss;
CREATE DATABASE tatami_kauss CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tatami_kauss;


-- ----------------------------------------------------------
-- 1. tabula: kategorijas (navigācijas elementi)
-- Katra kategorija ir viens izvēlnes punkts un viena vietnes lapa.
-- izvelne = 'galvena' -> augšējā izvēlne, 'papildu' -> raksti labajā kolonnā (veidne t2)
-- ----------------------------------------------------------
CREATE TABLE kategorijas (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nosaukums   VARCHAR(100) NOT NULL,                 -- teksts izvēlnē
    virsraksts  VARCHAR(200) NOT NULL,                 -- lapas virsraksts <h1>
    apraksts    TEXT,                                  -- ievada teksts zem virsraksta
    izvelne     ENUM('galvena', 'papildu') NOT NULL DEFAULT 'galvena',
    seciba      INT NOT NULL DEFAULT 0                 -- secība izvēlnē
) ENGINE=InnoDB;


-- ----------------------------------------------------------
-- 2. tabula: ieraksti (lapu saturs)
-- Katrs ieraksts ir viena lapas sadaļa ar virsrakstu <h2>.
-- kategorija_id sasaista ierakstu ar kategoriju (ārējā atslēga).
-- ----------------------------------------------------------
CREATE TABLE ieraksti (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    kategorija_id    INT NOT NULL,
    virsraksts       VARCHAR(200) NOT NULL,            -- sadaļas virsraksts <h2>
    saturs           TEXT NOT NULL,                    -- sadaļas teksts (HTML)
    attels           VARCHAR(255) NULL,                -- attēla ceļš, piem. img/jostas.svg
    attela_alt       VARCHAR(255) NULL,                -- attēla alternatīvais teksts
    attela_paraksts  VARCHAR(255) NULL,                -- paraksts zem attēla
    saite            VARCHAR(255) NULL,                -- saite sadaļas beigās
    saites_teksts    VARCHAR(150) NULL,
    seciba           INT NOT NULL DEFAULT 0,           -- secība lapā
    created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kategorija_id) REFERENCES kategorijas(id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- ----------------------------------------------------------
-- 3. tabula: turniri (turnīru kalendārs)
-- Strukturēti dati, no kuriem PHP izveido turnīru tabulu.
-- ----------------------------------------------------------
CREATE TABLE turniri (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    kategorija_id      INT NOT NULL,                   -- lapa, kurā rādīt turnīru
    datums             DATE NOT NULL,
    nosaukums          VARCHAR(150) NOT NULL,
    veids              ENUM('dzudo', 'bjj') NOT NULL,  -- nosaka krāsaino birku
    disciplina         VARCHAR(50) NOT NULL,           -- teksts birkā
    pilseta            VARCHAR(100) NOT NULL,
    vecuma_grupas      VARCHAR(150) NOT NULL,
    pieteiksanas_lidz  DATE NOT NULL,
    FOREIGN KEY (kategorija_id) REFERENCES kategorijas(id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- ----------------------------------------------------------
-- 4. tabula: users (lietotāji autentifikācijai, LD 6.1)
-- Parole glabājas kā password_hash() rezultāts, nevis atklātā tekstā.
-- Administratoru izveido fails create_admin.php.
-- ----------------------------------------------------------
CREATE TABLE users (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    username  VARCHAR(50) NOT NULL UNIQUE,
    password  VARCHAR(255) NOT NULL,
    role      VARCHAR(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB;


-- ==========================================================
-- Dati
-- ==========================================================

INSERT INTO kategorijas (id, nosaukums, virsraksts, apraksts, izvelne, seciba) VALUES
(1, 'Sākums', 'Džudo un džiu-džitsu turnīri vienuviet',
 'Tatami Kauss apkopo informāciju par džudo un Brazīlijas džiu-džitsu (BJJ) sacensībām Latvijā: kur un kad notiek turnīri, kādi ir galvenie noteikumi un kā sagatavoties savai pirmajai cīņai uz tatami.',
 'galvena', 1),
(2, 'Turnīri', 'Turnīru kalendārs: 2027. gada pavasaris',
 'Šeit apkopoti gaidāmie džudo un BJJ turnīri. Pirms pieteikšanās vienmēr pārbaudi konkrētā turnīra nolikumu, jo svara kategorijas un vecuma grupas var atšķirties.',
 'galvena', 2),
(3, 'Noteikumi', 'Sacensību noteikumi īsumā',
 'Šis ir vienkāršots pārskats iesācējiem. Oficiālie noteikumi ir Starptautiskās džudo federācijas (<a href="https://www.ijf.org">IJF</a>) un Starptautiskās Brazīlijas džiu-džitsu federācijas (<a href="https://ibjjf.com">IBJJF</a>) mājaslapās.',
 'galvena', 3),
(4, 'Sagatavošanās', 'Kā sagatavoties savam pirmajam turnīram',
 'Pirmais turnīrs ir satraucošs pat tiem, kas trenējas jau gadiem. Laba sagatavošanās palīdz uz tatami domāt par cīņu, nevis par aizmirstu jostu vai nokavētu svēršanos.',
 'galvena', 4),
(5, 'Par mums', 'Par Tatami Kauss',
 'Tatami Kauss ir izdomāts turnīru portāls, kas izveidots kā mācību darbs kursā “Satura pārvaldes sistēmas”. Turnīri un datumi šajā vietnē ir piemēri, bet noteikumu apraksts balstās uz reālajiem džudo un BJJ sacensību principiem.',
 'galvena', 5),
(6, 'Džudo vēsture', 'Džudo un BJJ vēsture īsumā',
 'Abas cīņas mākslas ir radniecīgas: Brazīlijas džiu-džitsu izauga no džudo, ko 20. gadsimta sākumā uz Dienvidameriku aizveda japāņu meistari.',
 'papildu', 1),
(7, 'Kā krist droši', 'Kā krist droši: ukemi pamati',
 'Pirmā lieta, ko iesācējs apgūst džudo zālē, nav metiens, bet kritiens. Pareizi krītot, metienu var uzņemt bez traumām.',
 'papildu', 2),
(8, 'Traumu profilakse', 'Traumu profilakse cīņas sportā',
 'Lielāko daļu traumu var novērst ar vienkāršiem ieradumiem: iesildīšanos, higiēnu un laicīgu padošanos.',
 'papildu', 3);


INSERT INTO ieraksti (kategorija_id, virsraksts, saturs, attels, attela_alt, attela_paraksts, saite, saites_teksts, seciba) VALUES

-- ----- 1. Sākums -----
(1, 'Ko atradīsi šajā vietnē',
 '<ul class="card-list">
    <li><a href="index.php?page=2"><strong>Turnīru kalendārs</strong></a> — gaidāmās sacensības ar datumiem, pilsētām, vecuma grupām un pieteikšanās termiņiem.</li>
    <li><a href="index.php?page=3"><strong>Noteikumi</strong></a> — kā tiek piešķirti punkti džudo un BJJ, cik ilgi ilgst cīņa un kādas ir svara kategorijas.</li>
    <li><a href="index.php?page=4"><strong>Sagatavošanās</strong></a> — praktisks kontrolsaraksts pirms turnīra: svēršanās, forma, ēšana un ko ņemt līdzi.</li>
    <li><a href="index.php?page=5"><strong>Par mums</strong></a> — kas veido šo vietni un kā ar mums sazināties.</li>
</ul>',
 NULL, NULL, NULL, 'index.php?page=2', 'Skatīt turnīru kalendāru →', 1),

(1, 'Džudo un džiu-džitsu: kāda ir atšķirība?',
 '<p>Abas cīņas mākslas sakņojas Japānas džiu-džitsu tradīcijā, taču sacensībās tās vērtē dažādi. <strong>Džudo</strong> galvenais mērķis ir tīrs metiens, kas pretinieku nogāž uz muguras, tāpēc cīņa lielākoties notiek stāvus. <strong>Brazīlijas džiu-džitsu</strong> uzsvars ir uz cīņu parterā: kontrolējošām pozīcijām, sviru paņēmieniem un žņaugšanu, ar kuriem pretinieku piespiež padoties.</p>
<p>Daudzi sportisti trenējas abos stilos, jo džudo metieni noder BJJ cīņas sākumā, bet BJJ parterā apgūtais palīdz džudo zemes cīņā. Vairāk par vērtēšanu lasi sadaļā <a href="index.php?page=3">Noteikumi</a>.</p>',
 'img/tatami.svg', 'Divi cīkstoņi uz sacensību tatami ar tiesnesi centrā', 'Sacensību laukums: cīņa notiek iekšējā laukumā, apkārt ir drošības zona.', NULL, NULL, 2),

-- ----- 2. Turnīri -----
(2, 'Kā pieteikties turnīram',
 '<ol>
    <li>Izvēlies turnīru un izlasi tā nolikumu: vecuma grupas, svara kategorijas un dalības maksu.</li>
    <li>Saskaņo dalību ar savu treneri. Daudzos turnīros sportistu piesaka klubs, nevis pats dalībnieks.</li>
    <li>Pārbaudi, vai tev ir derīga sporta ārsta izziņa un, ja nepieciešams, federācijas licence.</li>
    <li>Aizpildi pieteikumu līdz norādītajam termiņam un samaksā dalības maksu.</li>
    <li>Dienu pirms turnīra pārbaudi publicēto dalībnieku sarakstu un svēršanās laiku.</li>
</ol>',
 NULL, NULL, NULL, NULL, NULL, 1),

(2, 'Ko nozīmē vecuma grupas',
 '<ul>
    <li><strong>U10, U12, U14:</strong> bērnu grupas, kurās bieži ir vienkāršoti noteikumi (piemēram, aizliegta žņaugšana un sviras).</li>
    <li><strong>U15 un U18:</strong> jaunieši un kadeti.</li>
    <li><strong>U21:</strong> juniori.</li>
    <li><strong>Pieaugušie:</strong> sportisti no 18 gadu vecuma.</li>
    <li><strong>Masters 30+:</strong> pieredzējuši sportisti, kas cīnās savā vecuma grupā.</li>
</ul>',
 'img/medala.svg', 'Zelta medaļa ar sarkanu lenti', 'Džudo turnīros parasti ir divas bronzas medaļas katrā kategorijā.',
 'index.php?page=4', 'Pirmais turnīrs? Izlasi mūsu sagatavošanās padomus →', 2),

-- ----- 3. Noteikumi -----
(3, 'Džudo',
 '<p>Džudo cīņa pieaugušajiem ilgst <strong>4 minūtes</strong>. Ja laiks beidzas ar neizšķirtu rezultātu, sākas <em>golden score</em> papildlaiks bez laika ierobežojuma: uzvar tas, kurš pirmais iegūst punktu vai kura pretinieks saņem sodu.</p>
<h3>Kā tiek iegūti punkti</h3>
<ul>
    <li><strong>Ippon:</strong> tīrs, spēcīgs metiens uz muguras, 20 sekunžu turēšana vai pretinieka padošanās. Cīņa uzreiz beidzas.</li>
    <li><strong>Waza-ari:</strong> metiens, kam pietrūkst kāda ippon elementa, vai turēšana 10 līdz 19 sekundes. Divi waza-ari ir ippon.</li>
    <li><strong>Shido:</strong> neliels sods, piemēram, par pasīvu cīņu. Trešais shido nozīmē zaudējumu (<em>hansoku-make</em>).</li>
</ul>',
 NULL, NULL, NULL, NULL, NULL, 1),

(3, 'Džudo svara kategorijas pieaugušajiem',
 '<div class="table-wrap">
    <table>
        <caption>Olimpiskās svara kategorijas (kg)</caption>
        <thead>
            <tr><th scope="col">Vīrieši</th><th scope="col">Sievietes</th></tr>
        </thead>
        <tbody>
            <tr><td>līdz 60</td><td>līdz 48</td></tr>
            <tr><td>līdz 66</td><td>līdz 52</td></tr>
            <tr><td>līdz 73</td><td>līdz 57</td></tr>
            <tr><td>līdz 81</td><td>līdz 63</td></tr>
            <tr><td>līdz 90</td><td>līdz 70</td></tr>
            <tr><td>līdz 100</td><td>līdz 78</td></tr>
            <tr><td>virs 100</td><td>virs 78</td></tr>
        </tbody>
    </table>
</div>',
 NULL, NULL, NULL, NULL, NULL, 2),

(3, 'Brazīlijas džiu-džitsu (BJJ)',
 '<p>BJJ cīņā uzvar tas, kurš panāk pretinieka padošanos ar sviru vai žņaugšanu. Ja padošanās nav, uzvarētāju nosaka pēc punktiem, tad pēc priekšrocībām (<em>advantages</em>) un visbeidzot ar tiesnešu lēmumu.</p>
<h3>Punkti par pozīcijām</h3>
<ul>
    <li><strong>2 punkti:</strong> nogāšana (<em>takedown</em>), apgāšana no aizsardzības (<em>sweep</em>), ceļš uz vēdera (<em>knee on belly</em>).</li>
    <li><strong>3 punkti:</strong> aizsardzības apiešana (<em>guard pass</em>).</li>
    <li><strong>4 punkti:</strong> sēdēšana virsū (<em>mount</em>) vai kontrole no muguras (<em>back control</em>).</li>
</ul>
<p>Lai saņemtu punktus, pozīcija jānoturi vismaz 3 sekundes.</p>',
 NULL, NULL, NULL, NULL, NULL, 3),

(3, 'Jostas un cīņas laiks BJJ',
 '<p>Pieaugušie BJJ sportisti cīnās savas jostas līmenī. Jo augstāka josta, jo garāka cīņa:</p>
<ol>
    <li>Baltā josta: 5 minūtes</li>
    <li>Zilā josta: 6 minūtes</li>
    <li>Violetā josta: 7 minūtes</li>
    <li>Brūnā josta: 8 minūtes</li>
    <li>Melnā josta: 10 minūtes</li>
</ol>',
 'img/jostas.svg', 'Piecas BJJ jostas: balta, zila, violeta, brūna un melna', 'BJJ pieaugušo jostu secība.',
 'index.php?page=2', '← Atpakaļ uz turnīru kalendāru', 4),

-- ----- 4. Sagatavošanās -----
(4, 'Divas līdz četras nedēļas pirms turnīra',
 '<ol>
    <li>Kopā ar treneri izvēlies svara kategoriju, kurā vari cīnīties bez straujas svara dzīšanas.</li>
    <li>Regulāri sveries vienā un tajā pašā laikā, lai saprastu, kā svārstās tavs svars.</li>
    <li>Treniņos vairāk cīnies sparingā un pēc katra raunda pārrunā kļūdas ar treneri.</li>
    <li>Pārliecinies, ka tava forma atbilst noteikumiem: džudo parasti vajadzīgs balts un zils <em>judogi</em>, BJJ gi turnīros tikai balts, zils vai melns gi.</li>
</ol>',
 NULL, NULL, NULL, NULL, NULL, 1),

(4, 'Svēršanās',
 '<p>Džudo turnīros svēršanās parasti notiek iepriekšējā vakarā vai sacensību rītā. BJJ turnīros sportistus bieži sver tieši pirms pirmās cīņas, turklāt kopā ar gi. Ja tavs svars pārsniedz kategorijas robežu, tevi var diskvalificēt, tāpēc nekad neatstāj svara jautājumu uz pēdējo dienu.</p>',
 NULL, NULL, NULL, NULL, NULL, 2),

(4, 'Ko ņemt līdzi',
 '<ul class="checklist">
    <li>Tīru, nesaplēstu formu un pareizās krāsas jostu</li>
    <li>Personu apliecinošu dokumentu un sportista licenci</li>
    <li>Ūdeni un vieglas uzkodas, piemēram, banānus vai rīsu galetes</li>
    <li>Čības vai iešļūcenes, ar kurām pārvietoties ārpus tatami</li>
    <li>Siltu jaku vai treniņtērpu, lai starp cīņām neatdziestu</li>
    <li>Mazu aptieciņu: teipu, plāksterus un elastīgo saiti</li>
</ul>',
 'img/jostas.svg', 'Sakārtotas sporta jostas dažādās krāsās', 'Pārbaudi, vai somā ir tieši tava josta.', NULL, NULL, 3),

(4, 'Sacensību dienā',
 '<p>Ierodies vismaz stundu pirms savas kategorijas sākuma. Atrodi savu tatami laukumu un izseko izlozes tabulai, jo cīņu secība dienas laikā var mainīties. Iesildies 15 līdz 20 minūtes pirms cīņas un starp cīņām uzturies siltumā.</p>
<p>Higiēna ir obligāta: nagiem jābūt īsi apgrieztiem, garus matus sasien, un rotaslietas jānoņem. Tiesnesis var neielaist cīņā sportistu, kurš šīs prasības neievēro.</p>',
 NULL, NULL, NULL, NULL, NULL, 4),

(4, 'Pēc turnīra',
 '<p>Neatkarīgi no rezultāta pieraksti, kas izdevās un kas ne. Ja kāds cīņas video ir pieejams, noskatieties to kopā ar treneri. Zaudējums pirmajā turnīrā ir normāla daļa no ceļa, un tieši šīs cīņas parāda, kam treniņos pievērst uzmanību.</p>',
 NULL, NULL, NULL, 'index.php?page=2', 'Gatavs? Izvēlies savu turnīru kalendārā →', 5),

-- ----- 5. Par mums -----
(5, 'Mūsu mērķis',
 '<p>Informācija par cīņas sporta turnīriem bieži ir izkaisīta pa klubu mājaslapām un sociālajiem tīkliem. Iesācējam ir grūti saprast, kur pieteikties un kas sagaida sacensību dienā. Mēs vēlamies šo informāciju sakārtot vienā vietā un uzrakstīt to vienkāršā valodā.</p>',
 NULL, NULL, NULL, NULL, NULL, 1),

(5, 'Kam domāta šī vietne',
 '<ul>
    <li>Sportistiem, kas gatavojas savam pirmajam turnīram</li>
    <li>Vecākiem, kuru bērni trenējas džudo vai džiu-džitsu</li>
    <li>Treneriem, kuri plāno sezonu un meklē sacensības saviem audzēkņiem</li>
    <li>Skatītājiem, kas vēlas saprast, kā tiek skaitīti punkti</li>
</ul>',
 NULL, NULL, NULL, NULL, NULL, 2),

(5, 'Noderīgas saites',
 '<ul>
    <li><a href="https://www.ijf.org">Starptautiskā džudo federācija (IJF)</a>: oficiālie džudo noteikumi un pasaules turnīri</li>
    <li><a href="https://ibjjf.com">Starptautiskā Brazīlijas džiu-džitsu federācija (IBJJF)</a>: BJJ noteikumi un jostu sistēma</li>
</ul>',
 NULL, NULL, NULL, NULL, NULL, 3),

(5, 'Sazināties',
 '<p>Ja vēlies pievienot savu turnīru kalendāram vai pamanīji kļūdu, raksti mums uz <a href="mailto:info@tatamikauss.example">info@tatamikauss.example</a>. Atbildam darba dienās.</p>',
 NULL, NULL, NULL, 'index.php?page=1', '← Atpakaļ uz sākumu', 4),

-- ----- 6. Raksts: Džudo vēsture -----
(6, 'Džudo dzimšana Japānā',
 '<p>Džudo 1882. gadā Tokijā izveidoja <strong>Džigoro Kano</strong>, dibinot skolu Kodokan. Viņš no tradicionālā džiu-džitsu atlasīja drošākos paņēmienus un izslēdza bīstamākos, lai cīņu varētu trenēt ar pilnu spēku, bet bez traumām. Nosaukums “džudo” nozīmē “maigais ceļš”.</p>
<p>Kano džudo balstīja uz diviem principiem:</p>
<ul>
    <li><strong>Maksimāla efektivitāte:</strong> izmantot pretinieka spēku un līdzsvaru, nevis cīnīties spēks pret spēku.</li>
    <li><strong>Savstarpējs labums:</strong> treniņš ir kopīgs darbs, kurā abi partneri kļūst labāki.</li>
</ul>',
 NULL, NULL, NULL, NULL, NULL, 1),

(6, 'Ceļš uz olimpiskajām spēlēm',
 '<p>Vīriešu džudo pirmo reizi tika iekļauts olimpiskajās spēlēs 1964. gadā Tokijā, bet sieviešu džudo kļuva par olimpisko sporta veidu 1992. gadā Barselonā. Mūsdienās džudo trenējas visā pasaulē, arī daudzos Latvijas klubos.</p>',
 NULL, NULL, NULL, NULL, NULL, 2),

(6, 'No džudo līdz Brazīlijas džiu-džitsu',
 '<p>Kano skolnieks <strong>Mitsujo Maeda</strong> ceļoja pa pasauli un rādīja džudo cīņas. Brazīlijā viņš sāka mācīt Gracie ģimeni, kas paņēmienus attīstīja tālāk, liekot uzsvaru uz cīņu parterā. Tā radās Brazīlijas džiu-džitsu, kurā fiziski vājāks cīkstonis ar pareizu tehniku var uzvarēt spēcīgāku.</p>',
 NULL, NULL, NULL, NULL, NULL, 3),

-- ----- 7. Raksts: Kā krist droši -----
(7, 'Trīs galvenie kritieni',
 '<ul>
    <li><strong>Uširo ukemi:</strong> kritiens atpakaļ. Zods piespiests pie krūtīm, lai galva nesaskartos ar tatami.</li>
    <li><strong>Joko ukemi:</strong> kritiens uz sāniem. Rokas sitiens pa tatami notiek vienlaikus ar ķermeņa piezemēšanos.</li>
    <li><strong>Mae mavari ukemi:</strong> kūlenis pār plecu uz priekšu. Ripo pa muguru pa diagonāli, nevis pāri kaklam.</li>
</ul>',
 NULL, NULL, NULL, NULL, NULL, 1),

(7, 'Biežākās kļūdas',
 '<ul class="checklist">
    <li>Nekad neliec taisnu roku, lai “noķertu” kritienu: tā rodas elkoņa un atslēgas kaula traumas.</li>
    <li>Turi zodu pie krūtīm, lai pakausis neatsistos pret tatami.</li>
    <li>Sit pa tatami ar visu plaukstu un apakšdelmu, apmēram 45 grādu leņķī pret ķermeni.</li>
    <li>Izelpo, kad piezemējies: tas mazina triecienu.</li>
</ul>',
 NULL, NULL, NULL, NULL, NULL, 2),

(7, 'Kā trenēt',
 '<p>Sāc no zemas pozīcijas (sēdus vai tupus) un tikai tad krīti no stāvus. Pirms katra treniņa izpildi dažus kritienus katrā virzienā kā daļu no iesildīšanās. Labi kritieni ir drošības pamats gan džudo, gan BJJ, jo arī BJJ cīņa sākas stāvus.</p>',
 NULL, NULL, NULL, NULL, NULL, 3),

-- ----- 8. Raksts: Traumu profilakse -----
(8, 'Pirms treniņa',
 '<ul class="checklist">
    <li>Iesildies vismaz 10–15 minūtes: viegls skrējiens, locītavu kustības un kritieni.</li>
    <li>Apgriez nagus uz rokām un kājām, lai nesavainotu partneri.</li>
    <li>Noņem rotaslietas, pulksteni un gredzenus.</li>
    <li>Ja pirksti ir jutīgi, aptin tos ar sporta teipu.</li>
</ul>',
 NULL, NULL, NULL, NULL, NULL, 1),

(8, 'Treniņa laikā',
 '<ul class="checklist">
    <li><strong>Padodies laicīgi.</strong> BJJ un džudo parterā sviras un žņaugšana jāpārtrauc, tiklīdz partneris piesit ar roku. Labāk padoties vienu reizi par daudz nekā par maz.</li>
    <li>Kontrolē paņēmienus un neizpildi sviras ar strauju rāvienu.</li>
    <li>Dzer ūdeni starp cīņām.</li>
</ul>',
 NULL, NULL, NULL, NULL, NULL, 2),

(8, 'Pēc treniņa',
 '<ul class="checklist">
    <li>Nomazgājies uzreiz pēc treniņa un izmazgā kimono vai rashguard katru reizi: tā mazina ādas infekciju risku.</li>
    <li>Ja uz ādas parādās izsitumi, netrenējies, kamēr nav konsultēts ārsts.</li>
    <li>Pietiekami izgulies: atjaunošanās ir daļa no treniņa.</li>
</ul>',
 NULL, NULL, NULL, NULL, NULL, 3);


INSERT INTO turniri (kategorija_id, datums, nosaukums, veids, disciplina, pilseta, vecuma_grupas, pieteiksanas_lidz) VALUES
(2, '2027-01-24', 'Rīgas Ziemas kauss',      'dzudo', 'Džudo',             'Rīga',       'U15, U18, pieaugušie',    '2027-01-17'),
(2, '2027-02-07', 'Kurzemes BJJ Open',       'bjj',   'BJJ (gi un no-gi)', 'Liepāja',    'Pieaugušie, masters 30+', '2027-01-31'),
(2, '2027-02-28', '“Pirmais solis”',         'dzudo', 'Džudo',             'Jelgava',    'U10, U12, U14',           '2027-02-21'),
(2, '2027-03-20', 'Vidzemes grand prix',     'dzudo', 'Džudo',             'Valmiera',   'U18, U21, pieaugušie',    '2027-03-13'),
(2, '2027-04-17', 'Baltijas BJJ čempionāts', 'bjj',   'BJJ (gi)',          'Rīga',       'Pieaugušie, masters 30+', '2027-04-07'),
(2, '2027-05-15', 'Latgales kauss',          'dzudo', 'Džudo',             'Daugavpils', 'U12, U15, U18',           '2027-05-08');


-- ==========================================================
-- Glabājamās procedūras (LD 7) - tas pats saturs kā sql/procedures.sql
-- ==========================================================
DROP PROCEDURE IF EXISTS getNavigacija;
DROP PROCEDURE IF EXISTS getSakumaKategorija;
DROP PROCEDURE IF EXISTS getKategorija;
DROP PROCEDURE IF EXISTS getIerakstiByKategorija;
DROP PROCEDURE IF EXISTS getTurniriByKategorija;
DROP PROCEDURE IF EXISTS getTuvakieTurniri;
DROP PROCEDURE IF EXISTS getNavigacijaArSaturu;

DELIMITER $$

-- ----------------------------------------------------------
-- 1. Navigācijas elementi (izvēlnes punkti)
--    p_izvelne: 'galvena' (augšējā izvēlne) vai 'papildu' (raksti, veidne t2)
--    CALL getNavigacija('galvena');
-- ----------------------------------------------------------
CREATE PROCEDURE getNavigacija(IN p_izvelne VARCHAR(10))
BEGIN
    SELECT id, nosaukums
    FROM kategorijas
    WHERE izvelne = p_izvelne
    ORDER BY seciba;
END$$

-- ----------------------------------------------------------
-- 2. Sākumlapas kategorija: pirmā galvenās izvēlnes kategorija
--    CALL getSakumaKategorija();
-- ----------------------------------------------------------
CREATE PROCEDURE getSakumaKategorija()
BEGIN
    SELECT id
    FROM kategorijas
    WHERE izvelne = 'galvena'
    ORDER BY seciba
    LIMIT 1;
END$$

-- ----------------------------------------------------------
-- 3. Vienas kategorijas (lapas) dati: nosaukums, virsraksts, ievads
--    CALL getKategorija(3);
-- ----------------------------------------------------------
CREATE PROCEDURE getKategorija(IN p_kategorijas_id INT)
BEGIN
    SELECT id, nosaukums, virsraksts, apraksts
    FROM kategorijas
    WHERE id = p_kategorijas_id;
END$$

-- ----------------------------------------------------------
-- 4. Ar kategoriju saistītais saturs: visas lapas sadaļas secībā
--    CALL getIerakstiByKategorija(3);
-- ----------------------------------------------------------
CREATE PROCEDURE getIerakstiByKategorija(IN p_kategorijas_id INT)
BEGIN
    SELECT id, virsraksts, saturs, attels, attela_alt, attela_paraksts, saite, saites_teksts
    FROM ieraksti
    WHERE kategorija_id = p_kategorijas_id
    ORDER BY seciba;
END$$

-- ----------------------------------------------------------
-- 5. Ar kategoriju saistītie turnīri (lapa "Turnīri")
--    CALL getTurniriByKategorija(2);
-- ----------------------------------------------------------
CREATE PROCEDURE getTurniriByKategorija(IN p_kategorijas_id INT)
BEGIN
    SELECT id, datums, nosaukums, veids, disciplina, pilseta, vecuma_grupas, pieteiksanas_lidz
    FROM turniri
    WHERE kategorija_id = p_kategorijas_id
    ORDER BY datums;
END$$

-- ----------------------------------------------------------
-- 6. Tuvākie turnīri sākumlapā (no šodienas)
--    CALL getTuvakieTurniri(3);
-- ----------------------------------------------------------
CREATE PROCEDURE getTuvakieTurniri(IN p_skaits INT)
BEGIN
    SELECT datums, nosaukums, disciplina, pilseta, kategorija_id
    FROM turniri
    WHERE datums >= CURDATE()
    ORDER BY datums
    LIMIT p_skaits;
END$$

-- ----------------------------------------------------------
-- 7. Navigācijas elementi kopā ar saistīto saturu (JOIN)
--    Viens saraksts: izvēlnes punkts + tā sadaļu virsraksti.
--    PHP to izmanto lapā "Vietnes karte" (index.php?karte=1).
--    CALL getNavigacijaArSaturu();
-- ----------------------------------------------------------
CREATE PROCEDURE getNavigacijaArSaturu()
BEGIN
    SELECT k.id AS kategorijas_id,
           k.nosaukums AS izvelnes_punkts,
           k.izvelne,
           i.id AS ieraksta_id,
           i.virsraksts AS sadala
    FROM kategorijas k
    LEFT JOIN ieraksti i ON i.kategorija_id = k.id
    ORDER BY k.izvelne, k.seciba, i.seciba;
END$$

DELIMITER ;
