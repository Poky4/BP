<!doctype html>
<html class="h-100" lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no">
  <meta name="description" content="Drackov webpage">
  <link rel="apple-touch-icon" sizes="180x180" href="img/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="img/icons/drackov logo icon.png">
  <link rel="icon" type="image/png" sizes="16x16" href="img/icons/drackov logo icon.png">
  <link rel="icon" type="image/png" sizes="96x96" href="img/icons/drackov logo icon.png">
  <meta name="author" content="Ondřej Pokorný">
  <meta name="HandheldFriendly" content="true">
  <title>Dráčkov | Právní dokumenty</title>
  <link rel="stylesheet" href="css/theme.css">
  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>

  <style>
    /* inter-300 - latin */
    @font-face {
      font-family: 'Inter';
      font-style: normal;
      font-weight: 300;
      font-display: swap;
      src: local(''),
        url('fonts/inter-v12-latin-300.woff2') format('woff2'),
        /* Chrome 26+, Opera 23+, Firefox 39+ */
        url('fonts/inter-v12-latin-300.woff') format('woff');
      /* Chrome 6+, Firefox 3.6+, IE 9+, Safari 5.1+ */
    }

    /* inter-400 - latin */
    @font-face {
      font-family: 'Inter';
      font-style: normal;
      font-weight: 400;
      font-display: swap;
      src: local(''),
        url('fonts/inter-v12-latin-regular.woff2') format('woff2'),
        /* Chrome 26+, Opera 23+, Firefox 39+ */
        url('fonts/inter-v12-latin-regular.woff') format('woff');
      /* Chrome 6+, Firefox 3.6+, IE 9+, Safari 5.1+ */
    }

    @font-face {
      font-family: 'Inter';
      font-style: normal;
      font-weight: 500;
      font-display: swap;
      src: local(''),
        url('fonts/inter-v12-latin-500.woff2') format('woff2'),
        /* Chrome 26+, Opera 23+, Firefox 39+ */
        url('fonts/inter-v12-latin-500.woff') format('woff');
      /* Chrome 6+, Firefox 3.6+, IE 9+, Safari 5.1+ */
    }

    @font-face {
      font-family: 'Inter';
      font-style: normal;
      font-weight: 700;
      font-display: swap;
      src: local(''),
        url('fonts/inter-v12-latin-700.woff2') format('woff2'),
        /* Chrome 26+, Opera 23+, Firefox 39+ */
        url('fonts/inter-v12-latin-700.woff') format('woff');
      /* Chrome 6+, Firefox 3.6+, IE 9+, Safari 5.1+ */
    }
  </style>
  <?php 
  session_start();
  include 'gtm.php';
  ?>

</head>

<body class="bg-black text-white mt-0" data-bs-spy="scroll" data-bs-target="#navScroll">

  <nav id="navScroll" class="navbar navbar-expand-lg navbar-dark bg-black fixed-top px-vw-5" tabindex="0">
    <div class="container-fluid">
      <div class="col-12 col-md-auto text-center">
        <a class="navbar-brand pe-md-4 fs-4 col-12 col-md-auto text-center" href="index.php">
          <img src="img/icons/drackov logo white.png" width="40" height="40" fill="currentColor" class="bi bi-stack"
            viewBox="0 0 16 16">
          <span class="ms-md-1 mt-1 fw-bolder me-md-5">Dráčkov</span>
        </a>
        <button class="navbar-toggler " type="button" data-toggle="collapse" data-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
      </div>
      <div class="collapse navbar-collapse text-center" id="navbarNavAltMarkup">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0 list-group">
          <li class="nav-item active">
            <a class="nav-link fs-5 active" href="index.php" aria-label="Domovská stránka">
              Domů
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link fs-5" href="products.php" aria-label="Produkty">
              Produkty
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link fs-5" href="info.php" aria-label="Informace o obchodu">
              Info
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link fs-5" href="cart.php" aria-label="košík">
              Košík <?php if (isset($_SESSION["cart"])) {
                      echo "(" . sizeof($_SESSION["cart"]) . ")";
                    } else {
                      echo "(0)";
                    } ?>
            </a>
          </li>
          <?php if (isset($_SESSION["User"])): ?>
            <?php if ($_SESSION["User"]["Admin"] == 1): ?>
              <li class="nav-item">
                <a class="nav-link fs-5 text-success" href="admin.php" aria-label="Admin panel">
                  Admin panel
                </a>
              </li>
            <?php endif; ?>
          <?php endif; ?>
        </ul>


        <?php if (isset($_SESSION["User"])): ?>
          <small>Uživatel: <?= $_SESSION["User"]["Name"] ?></small>
          <a href="logout.php" aria-label="logout" class="btn text-secondary m-2">
            <small><u>Odhlásit se</u></small>
          </a>
        <?php else: ?>
          <a href="login.php" aria-label="login" class="btn btn-outline-light m-1">
            <small>Přihlásit se</small>
          </a>
          <a href="register.php" aria-label="register" class="btn btn-outline-light m-1">
            <small>Registrovat</small>
          </a>
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <main>
    <div class="w-100 overflow-hidden position-relative bg-black text-white" data-aos="fade">
      <div class="position-absolute w-100 h-100 bg-black opacity-75 top-0 start-0"></div>
      <div class="container pt-vh-4 position-relative mt-5 px-vw-5 text-center">
        <div class="row d-flex align-items-center justify-content-center py-vh-5">
          <div class="col-12 col-xl-10">
            <span class="h5 text-secondary fw-lighter">Dráčkov</span>
            <h1 class="display-huge mt-3 mb-3 lh-1">Právní dokumenty</h1>

            <div id="obchodni-podminky" class="mt-5">
              <h2>
                Obchodní podmínky
              </h2>
              <div class="text-secondary">
                1. Úvodní ustanovení <br>
                Tyto obchodní podmínky blíže vymezují a upřesňují práva a povinnosti prodávajícího a kupujícího v rámci
                smluvních vztahů uzavřených prostřednictvím internetového obchodu www.drackov.cz. S těmito
                obchodními podmínkami má kupující možnost se seznámit před odesláním své objednávky a je na ně
                dostatečně předem upozorněn. Kupující odesláním své objednávky potvrzuje, že se s těmito obchodními
                podmínkami seznámil a že s nimi souhlasí.<br>
                Prodávajícím a provozovatelem internetového obchodu www.drackov.cz je Dita Jursová Pokorná se
                sídlem Franze Kafky 443, 563 01 Lanškroun, IČO: 09200886, Podnikatel je zapsán v živ.rejstříku MÚ
                Lanškroun.<br>
                Veškeré smluvní vztahy se řídí právním řádem České republiky. <br>
                <hr>
                1.1 Charakteristika produktů a bezpečnostní upozornění<br>
                Prodávané produkty jsou 3D tištěné dekorativní předměty vyrobené z materiálu PLA (polylaktid). Tyto produkty:<br>
                • Nejsou certifikovanými hračkami a nejsou určeny pro děti do 14 let<br>
                • Jsou určeny jako dekorativní předměty a sběratelské předměty<br>
                • Mohou obsahovat malé části a ostré hrany<br>
                • Nejsou určeny k hraní nebo manipulaci dětmi<br>
                • Nejsou určeny k vystavení vysokým teplotám nebo přímému slunečnímu záření<br>
                • Mohou obsahovat drobné nedokonalosti typické pro 3D tisk<br>
                Kupující bere na vědomí, že tyto produkty nejsou certifikovanými hračkami a nejsou určeny pro děti. Prodávající nenese odpovědnost za jakékoliv škody způsobené nesprávným použitím nebo manipulací s produkty.<br>
                <hr>
                2. Vymezení pojmů<br>
                • Spotřebitelská smlouva – kupní smlouva, případně jiné smlouvy dle občanského zákoníku, pokud smluvními
                stranami jsou na jedné straně spotřebitel a na druhé straně prodávající.<br>
                • Spotřebitel – je fyzická osoba, která při uzavírání a plnění smlouvy nejedná v rámci své obchodní nebo
                jiné podnikatelské činnosti nebo v rámci samostatného výkonu svého povolání.<br>
                • Kupující, který není spotřebitel – je osoba, která při uzavírání a plnění smlouvy jedná v rámci své
                obchodní nebo jiné podnikatelské činnosti nebo v rámci samostatného výkonu svého povolání.<br>
                <hr>
                3. Uzavření kupní smlouvy<br>
                Řádně vyplněná a prostřednictvím internetového obchodu www.drackov.cz odeslaná popř.
                prostřednictvím telefonu nebo e-mailu učiněná objednávka kupujícího je závazným návrhem na uzavření
                kupní smlouvy s prodávajícím, přičemž kupující je svým návrhem na uzavření kupní smlouvy vázán po dobu
                21 dní od odeslání objednávky.<br>
                Prodávající potvrdí neprodleně obdržení objednávky ve smyslu § 1827 odst. 1 občanského zákoníku
                prostřednictvím e-mailu na e-mailovou adresu uvedenou kupujícím v objednávce, přičemž toto potvrzení
                není akceptací návrhu na uzavření kupní smlouvy. Samotná kupní smlouva je uzavřena akceptací návrhu na
                uzavření kupní smlouvy ze strany prodávajícího, přičemž za akceptaci se považuje odeslání zboží ze
                strany prodávajícího kupujícímu nebo výslovná akceptace návrhu na uzavření kupní smlouvy ze strany
                prodávajícího prostřednictvím e-mailu nebo telefonicky.<br>
                Spotřebitel má právo zrušit objednávku, tedy odvolat svůj návrh na uzavření kupní smlouvy, bez
                jakýchkoli sankcí až do okamžiku odeslání zboží. Tuto skutečnost je spotřebitel povinen prodávajícímu
                oznámit e-mailem nebo telefonicky.<br>
                V případě, že kupující chce zrušit objednávku na zboží, které bylo pro něj speciálně po dohodě
                objednáno, je stanoven storno poplatek ve výši 50 % z kupní ceny zboží.<br>
                Kupní smlouva se uzavírá v českém jazyce. Kupní smlouva je po uzavření archivována pouze po dobu
                nezbytně nutnou pro její vyřízení, přičemž po tuto dobu je možné ji na písemnou žádost spotřebitele
                zpřístupnit. Měnit objednávku a opravovat chyby lze do okamžiku předání zboží k odeslání.<br>
                <hr>
                4. Odstoupení spotřebitele od smlouvy dle § 1829 odst. 1 občanského zákoníku<br>
                Spotřebitel má právo odstoupit od smlouvy bez udání důvodu ve lhůtě 14 dnů ode dne převzetí zboží (u
                kupní smlouvy, jejímž předmětem je několik druhů zboží nebo dodání několika částí, ode dne převzetí
                poslední dodávky zboží; u kupní smlouvy, jejímž předmětem je pravidelná opakovaná dodávka zboží, ode dne
                převzetí první dodávky zboží).<br>
                Pro účely uplatnění práva na odstoupení od smlouvy musí spotřebitel o svém odstoupení od této smlouvy
                informovat prodávajícího Dita Jursová Pokorná se sídlem Franze Kafky 443, 563 01 Lanškroun, IČO:
                09200886, Podnikatel je zapsán v živ.rejstříku MÚ Lanškroun nebo e-mail: dita@ow.cz formou
                jednostranného právního jednání (například dopisem zaslaným prostřednictvím provozovatele poštovních
                služeb, nebo e-mailem). Aby byla dodržena lhůta pro odstoupení od této smlouvy, postačuje odeslat
                odstoupení od smlouvy před uplynutím příslušné lhůty.<br>
                Pokud spotřebitel odstoupí od kupní smlouvy, budou mu vráceny bez zbytečného odkladu, nejpozději do 14
                dnů ode dne, kdy prodávajícímu dojde oznámení o odstoupení od kupní smlouvy, všechny platby, které od
                spotřebitele obdržel, včetně nákladů na dodání (kromě dodatečných nákladů vzniklých v důsledku zvoleného
                způsobu dodání, který je jiný než nejlevnější způsob standardního dodání nabízený prodávajícím). Pro
                vrácení plateb použije prodávající stejný platební prostředek, který spotřebitel použil pro provedení
                počáteční transakce, pokud spotřebitel výslovně neurčil jinak. V žádném případě tím nevzniknou
                spotřebiteli další náklady. Platbu vrátí prodávající až po obdržení vráceného zboží nebo prokáže-li
                spotřebitel, že zboží odeslal zpět, podle toho, co nastane dříve. Zboží bez zbytečného odkladu,
                nejpozději do 14 dnů ode dne, kdy došlo k odstoupení od kupní smlouvy, musí spotřebitel zaslat zpět nebo
                je předat na adrese Franze Kafky 443, 563 01 Lanškroun přičemž spotřebitel ponese přímé náklady spojené
                s vrácením zboží. Lhůta se považuje za zachovanou, pokud spotřebitel odešle prodávajícímu zboží zpět
                před uplynutím 14 dnů. Spotřebitel odpovídá pouze za snížení hodnoty zboží v důsledku nakládání s tímto
                zbožím jiným způsobem, než který je nutný k obeznámení se s povahou a vlastnostmi zboží, včetně jeho
                funkčnosti.<br>
                Spotřebitel nemůže v souladu s § 1837 občanského zákoníku odstoupit od smlouvy:<br>
                • a) o poskytování služeb, jestliže byly splněny s jeho předchozím výslovným souhlasem před uplynutím
                lhůty pro odstoupení od smlouvy a podnikatel před uzavřením smlouvy sdělil spotřebiteli, že v takovém
                případě nemá právo na odstoupení od smlouvy,<br>
                • b) o dodávce zboží nebo služby, jejichž cena závisí na výchylkách finančního trhu nezávisle na vůli
                podnikatele a k němuž může dojít během lhůty pro odstoupení od smlouvy,<br>
                • c) o dodání alkoholických nápojů, jež mohou být dodány až po uplynutí třiceti dnů a jejichž cena
                závisí na výchylkách finančního trhu nezávislých na vůli podnikatele,<br>
                • d) o dodávce zboží, které bylo upraveno podle přání spotřebitele nebo pro jeho osobu,<br>
                • e) o dodávce zboží, které podléhá rychlé zkáze, jakož i zboží, které bylo po dodání nenávratně smíseno
                s jiným zbožím,<br>
                • f) o opravě nebo údržbě provedené v místě určeném spotřebitelem na jeho žádost; to však neplatí v
                případě následného provedení jiných než vyžádaných oprav či dodání jiných než vyžádaných náhradních
                dílů,<br>
                • g) o dodávce zboží v uzavřeném obalu, které spotřebitel z obalu vyňal a z hygienických důvodů jej není
                možné vrátit,<br>
                • h) o dodávce zvukové nebo obrazové nahrávky nebo počítačového programu, pokud porušil jejich původní
                obal,<br>
                • i) o dodávce novin, periodik nebo časopisů,<br>
                • j) o ubytování, dopravě, stravování nebo využití volného času, pokud podnikatel tato plnění poskytuje
                v určeném termínu,<br>
                • k) uzavírané na základě veřejné dražby podle zákona upravujícího veřejné dražby, nebo<br>
                • l) o dodání digitálního obsahu, pokud nebyl dodán na hmotném nosiči a byl dodán s předchozím výslovným
                souhlasem spotřebitele před uplynutím lhůty pro odstoupení od smlouvy a podnikatel před uzavřením
                smlouvy sdělil spotřebiteli, že v takovém případě nemá právo na odstoupení od smlouvy.<br>
                Odstoupit od smlouvy bez udání důvodu nelze, pokud bylo zboží již částečně spotřebováno. Nelze také
                odstoupit od smlouvy na zboží, jehož charakter to vylučuje, zejména z hygienických důvodů. Pokud bude
                vrácené zboží neúplné, poškozené či viditelně opotřebené, může prodávající uplatnit náhradu škody.<br>
                <hr>
                5. Odstoupení kupujícího, který není spotřebitelem, od smlouvy<br>
                V případě kupujícího, který není spotřebitelem, není možné od smlouvy odstoupit.<br>
                <hr>
                6. Doprava<br>
                Náklady na poštovné i balné, které kupující zvolil v objednávce, nese kupující a tyto náklady se řídí
                aktuálním ceníkem prodávajícího, který se nachází na internetových stránkách v detailním náhledu u každé
                položky.<br>
                <hr>
                7. Platební podmínky<br>
                • Dobírka - peníze za zboží platí kupující až při převzetí zboží poštovnímu doručovateli (kurýrovi) nebo
                na poště.<br>
                • Bankovní převod - po obdržení objednávky (návrhu na uzavření kupní smlouvy) zašle prodávající
                kupujícímu výši kupní ceny, číslo účtu a variabilní symbol platby. Zboží zaplatí kupující na bankovní
                účet prodávajícího před odesláním zboží, v opačném případě nebude zboží odesláno popř. předáno. Tento
                způsob úhrady kupní ceny je považován za zálohovou platbu na kupní cenu.<br>
                <hr>
                8. Práva z vadného plnění<br>
                Právo kupujícího z vadného plnění zakládá vada, kterou má věc při přechodu nebezpečí škody na
                kupujícího, byť se projeví až později. Právo kupujícího založí i později vzniklá vada, kterou
                prodávající způsobil porušením své povinnosti.<br>
                Je-li vadné plnění podstatným porušením smlouvy, má kupující právo:<br>
                • a) na odstranění vady dodáním nové věci bez vady nebo dodáním chybějící věci,<br>
                • b) na odstranění vady opravou věci,<br>
                • c) na přiměřenou slevu z kupní ceny, nebo<br>
                • d) odstoupit od smlouvy.<br>
                Kupující sdělí prodávajícímu, jaké právo si zvolil, při oznámení vady, nebo bez zbytečného odkladu po
                oznámení vady. Provedenou volbu nemůže kupující změnit bez souhlasu prodávajícího; to neplatí, žádal-li
                kupující opravu vady, která se ukáže jako neopravitelná. Neodstraní-li prodávající vady v přiměřené
                lhůtě či oznámí-li kupujícímu, že vady neodstraní, může kupující požadovat místo odstranění vady
                přiměřenou slevu z kupní ceny, nebo může od smlouvy odstoupit.<br>
                Nezvolí-li kupující své právo včas, má práva jako při nepodstatném porušení smlouvy.<br>
                Je-li vadné plnění nepodstatným porušením smlouvy, má kupující právo na odstranění vady, anebo na
                přiměřenou slevu z kupní ceny.<br>
                Dokud kupující neuplatní právo na slevu z kupní ceny nebo neodstoupí od smlouvy, může prodávající dodat
                to, co chybí, nebo odstranit právní vadu. Jiné vady může prodávající odstranit podle své volby opravou
                věci nebo dodáním nové věci; volba nesmí kupujícímu způsobit nepřiměřené náklady.<br>
                Neodstraní-li prodávající vadu věci včas nebo vadu věci odmítne odstranit, může kupující požadovat slevu
                z kupní ceny, anebo může od smlouvy odstoupit. Provedenou volbu nemůže kupující změnit bez souhlasu
                prodávajícího.<br>
                Kupující nemůže odstoupit od smlouvy, ani požadovat dodání nové věci, nemůže-li věc vrátit v tom stavu,
                v jakém ji obdržel. To neplatí,<br>
                • a) došlo-li ke změně stavu v důsledku prohlídky za účelem zjištění vady věci,<br>
                • b) použil-li kupující věc ještě před objevením vady,<br>
                • c) nezpůsobil-li kupující nemožnost vrácení věci v nezměněném stavu jednáním anebo opomenutím,
                nebo<br>
                • d) prodal-li kupující věc ještě před objevením vady, spotřeboval-li ji, anebo pozměnil-li věc při
                obvyklém použití; stalo-li se tak jen zčásti, vrátí kupující prodávajícímu, co ještě vrátit může, a dá
                prodávajícímu náhradu do výše, v níž měl z použití věci prospěch.<br>
                Neoznámil-li kupující vadu věci včas, pozbývá právo odstoupit od smlouvy.<br>
                Práva z vady se uplatňují u prodávajícího na této adrese: www.drackov.cz – Dita Jursová Pokorná,
                Franze Kafky 443, 563 01 Lanškroun<br>
                <hr>
                9. Práva z vadného plnění a záruka za jakost v případě kupujícího, který je spotřebitelem<br>
                Prodávající odpovídá kupujícímu, který je spotřebitelem, že zboží při převzetí nemá vady, zejména
                prodávající odpovídá kupujícímu, že v době, kdy kupující věc převzal,<br>
                • a) má věc vlastnosti, které si strany ujednaly, a chybí-li ujednání, takové vlastnosti, které
                prodávající nebo výrobce popsal nebo které kupující očekával s ohledem na povahu zboží a na základě
                reklamy jimi prováděné,<br>
                • b) se věc hodí k účelu, který pro její použití prodávající uvádí nebo ke kterému se věc tohoto druhu
                obvykle používá,<br>
                • c) věc odpovídá jakostí nebo provedením smluvenému vzorku nebo předloze, byla-li jakost nebo provedení
                určeno podle smluveného vzorku nebo předlohy,<br>
                • d) je věc v odpovídajícím množství, míře nebo hmotnosti a<br>
                • e) věc vyhovuje požadavkům právních předpisů.<br>
                Kupující je oprávněn uplatnit právo z vady do 24 měsíců od převzetí zboží.<br>
                Nemá-li věc výše uvedené vlastnosti, může kupující požadovat i dodání nové věci bez vad, pokud to není
                vzhledem k povaze vady nepřiměřené, ale pokud se vada týká pouze součásti věci, může kupující požadovat
                jen výměnu součásti; není-li to možné, může odstoupit od smlouvy. Je-li to však vzhledem k povaze vady
                neúměrné, zejména lze-li vadu odstranit bez zbytečného odkladu, má kupující právo na bezplatné
                odstranění vady.<br>
                Právo na dodání nové věci, nebo výměnu součásti má kupující i v případě odstranitelné vady, pokud nemůže
                věc řádně užívat pro opakovaný výskyt vady po opravě nebo pro větší počet vad. V takovém případě má
                kupující i právo od smlouvy odstoupit.<br>
                Neodstoupí-li kupující od smlouvy nebo neuplatní-li právo na dodání nové věci bez vad, na výměnu její
                součásti nebo na opravu věci, může požadovat přiměřenou slevu. Kupující má právo na přiměřenou slevu i v
                případě, že mu prodávající nemůže dodat novou věc bez vad, vyměnit její součást nebo věc opravit, jakož
                i v případě, že prodávající nezjedná nápravu v přiměřené době nebo že by zjednání nápravy spotřebiteli
                působilo značné obtíže.<br>
                Práva z vady se uplatňují u prodávajícího na této adrese: www.drackov.cz – Dita Jursová Pokorná,
                Franze Kafky 443, 563 01 Lanškroun<br>
                Požádá-li o to kupující, potvrdí mu prodávající v písemné formě, v jakém rozsahu a po jakou dobu trvají
                jeho povinnosti v případě vadného plnění. Nebrání-li tomu povaha věci, lze potvrzení nahradit dokladem o
                zakoupení věci obsahujícím uvedené údaje.<br>
                Uplatní-li kupující právo z vadného plnění, potvrdí mu prodávající v písemné formě, kdy právo uplatnil,
                jakož i provedení opravy a dobu jejího trvání.<br>
                <hr>
                10. Záruka za jakost v případě kupujícího, který není spotřebitelem<br>
                Prodávající neposkytuje kupujícímu, který není spotřebitelem, záruku za jakost zboží, není-li tak
                výslovně mezi smluvními stranami sjednáno. Odpovědnost prodávajícího za vady se v takovém případě řídí
                občanským zákoníkem.<br>
                <hr>
                11. Ceny a platnost nabídky<br>
                Všechny ceny jsou uvedeny bez DPH. Prodávající není plátce DPH. Součástí dodávky zboží je řádný daňový
                doklad. Veškeré ceny zboží včetně akčních platí do odvolání nebo vyprodání zásob.<br>
                <hr>
                12. Ochrana osobních údajů a zasílání obchodních sdělení<br>
                · a) Ochrana osobních údajů kupujícího, který je fyzickou osobou, je poskytována zákonem č. 101/2000
                Sb., o ochraně osobních údajů, ve znění pozdějších předpisů.<br>
                · b) Kupující souhlasí se zpracováním těchto svých osobních údajů: jméno a příjmení, adresa bydliště,
                identifikační číslo, daňové identifikační číslo, adresa elektronické pošty, telefonní číslo (dále
                společně vše jen jako „osobní údaje").<br>
                · c) Kupující souhlasí se zpracováním osobních údajů prodávajícím, a to pro účely realizace práv a
                povinností z kupní smlouvy a pro účely zasílání informací a obchodních sdělení prodávajícímu.<br>
                · d) Kupující bere na vědomí, že je povinen své osobní údaje (při registraci, ve svém uživatelském účtu,
                při objednávce provedené z webového rozhraní obchodu) uvádět správně a pravdivě a že je povinen bez
                zbytečného odkladu informovat prodávajícího o změně ve svých osobních údajích.<br>
                · e) Zpracováním osobních údajů kupujícího může prodávající pověřit třetí osobu, jakožto zpracovatele.
                Kromě osob dopravujících zboží nebudou osobní údaje prodávajícím bez předchozího souhlasu kupujícího
                předávány třetím osobám.<br>
                · f) Osobní údaje budou zpracovávány po dobu neurčitou. Osobní údaje budou zpracovávány v elektronické
                podobě automatizovaným způsobem nebo v tištěné podobě neautomatizovaným způsobem.<br>
                · g) Kupující potvrzuje, že poskytnuté osobní údaje jsou přesné a že byl poučen o tom, že se jedná o
                dobrovolné poskytnutí osobních údajů. Kupující prohlašuje, že byl poučen o tom, že souhlas se
                zpracováním osobních údajů může ve vztahu k prodávajícímu odvolat písemným oznámením doručeným na adresu
                prodávajícího.<br>
                · h) V případě, že by se kupující domníval, že prodávající nebo zpracovatel (čl. 9.5) provádí zpracování
                jeho osobních údajů, které je v rozporu s ochranou soukromého a osobního života kupujícího nebo v
                rozporu se zákonem, zejména jsou-li osobní údaje nepřesné s ohledem na účel jejich zpracování, může:<br>
                o požádat prodávajícího nebo zpracovatele o vysvětlení,<br>
                o požadovat, aby prodávající nebo zpracovatel odstranil takto vzniklý stav. Zejména se může jednat o
                blokování, provedení opravy, doplnění nebo likvidaci osobních údajů. Je-li žádost kupujícího podle
                předchozí věty shledána oprávněnou, prodávající nebo zpracovatel odstraní neprodleně závadný stav.
                Nevyhoví-li prodávající nebo zpracovatel žádosti, má kupující právo obrátit se přímo na Úřad pro ochranu
                osobních údajů. Tímto ustanovením není dotčeno oprávnění kupujícího obrátit se se svým podnětem na Úřad
                pro ochranu osobních údajů přímo.<br>
                · i) Požádá-li kupující o informaci o zpracování svých osobních údajů, je mu prodávající povinen tuto
                informaci předat. Prodávající má právo za poskytnutí informace podle předchozí věty požadovat přiměřenou
                úhradu nepřevyšující náklady nezbytné na poskytnutí informace.<br>
                · j) Kupující souhlasí se zasíláním informací souvisejících se zbožím, službami nebo podnikem
                prodávajícího na elektronickou adresu kupujícího a dále souhlasí se zasíláním obchodních sdělení
                prodávajícím na elektronickou adresu kupujícího.<br>
                14. Závěrečné ujednání<br>
                Objednávka spotřebitele je po svém doručení prodávajícímu jako návrh na uzavření kupní smlouvy
                archivována za účelem jejího splnění a další evidence. Jednotlivé technické kroky vedoucí k uzavření
                smlouvy jsou spotřebiteli zřejmé z vlastního procesu objednávky. Kupující má možnost zjišťovat a
                opravovat chyby vzniklé při zadávání dat před podáním objednávky. Náklady na použití komunikačních
                prostředků na dálku (telefon, internet atd.) pro uskutečnění samotné objednávky nese kupující. Tyto
                obchodní podmínky spotřebiteli umožňují jejich archivaci a reprodukci.<br>
                <hr>
                15. Mimosoudní řešení spotřebitelských sporů<br>
                V případě, že dojde mezi námi a spotřebitelem ke vzniku spotřebitelského sporu z kupní smlouvy nebo ze smlouvy o poskytování služeb, který se nepodaří vyřešit vzájemnou dohodou, může spotřebitel podat návrh na mimosoudní řešení takového sporu určenému subjektu mimosoudního řešení spotřebitelských sporů, kterým je:<br><br>

                Česká obchodní inspekce<br>
                Ústřední inspektorát – oddělení ADR<br>
                Gorazdova 1969/24<br>
                120 00 Praha 2<br><br>

                Email: adr@coi.gov.cz<br>
                Web: adr.coi.gov.cz<br><br>

                Spotřebitel může využít rovněž platformu pro řešení sporů online, která je zřízena Evropskou komisí na adrese http://ec.europa.eu/consumers/odr/
                <hr>
              </div>
            </div>
            <div id="reklamacni-rad" class="mt-5">
              <h2>
                Reklamační řád
              </h2>
              <div class="text-secondary">
                1. Všeobecná ustanovení<br>
                1.1 Tento reklamační řád se vydává v souladu a ve smyslu zákona č. 89/2012 Sb., ve znění pozdějších
                předpisů (občanský zákoník) a zákona č. 634/1992 Sb., o ochraně spotřebitele ve znění pozdějších
                předpisů.<br>
                1.2 Poučení pro spotřebitele - reklamační řád je nedílnou součástí obchodních podmínek prodávajícího a
                popisuje postup, jakým způsobem uplatnit reklamaci zboží, které je předmětem kupní smlouvy mezi ním a
                prodávajícím.<br>
                1.3 Kupující je povinen se seznámit s reklamačním řádem a obchodními podmínkami před uzavřením
                smlouvy.<br>
                1.4 Kupující bere na vědomí, že je povinen poskytnout prodávajícímu potřebnou součinnost nezbytnou pro
                vyřízení reklamace, v opačném případě se lhůty adekvátně prodlužují o čas, ve kterém kupující neposkytl
                požadovanou součinnost.<br>
                1.5 Uzavřením smlouvy kupující souhlasí s tímto reklamačním řádem. Práva kupujícího vyplývající ze
                zákona nejsou reklamačním řádem dotčena.<br>
                <hr>
                2. Záruční podmínky<br>
                2.1 Při výběru zboží je nutné, aby se kupující seznámil s druhem, variantami, vlastnostmi a dalšími
                informacemi o produktu.<br>
                2.2 Virtuální prostor prodávajícího obsahuje informace o zboží, a to včetně uvedení cen jednotlivého
                zboží. Ceny zboží zůstávají v platnosti po dobu, kdy jsou zobrazovány ve virtuálním prostoru
                prodávajícího. Tímto ustanovením není omezena možnost prodávajícího uzavřít kupní smlouvu za
                individuálně sjednaných podmínek.<br>
                2.3 Po celou dobu užívání zakoupených produktů je nutné, aby kupující věnoval dostatečnou pozornost
                základním pravidlům užívání tohoto zboží. Zvláště je nutné zvážit všechny faktory nepříznivě ovlivňující
                plnou funkčnost a životnost produktů, jako např.: nadměrnou intenzitu jejich užívání, užívání k
                nevhodnému účelu.<br>
                2.4 Nevhodná volba produktu nebo jeho poškození způsobené užíváním, které neodpovídá jeho povaze nejsou
                důvody k pozdější reklamaci. Také vada, která vznikla neodbornou manipulací nebo neodborným uvedením do
                provozu nemůže být důvodem k reklamaci.<br>
                2.5 Další nutnou podmínkou pro zachování dobrého stavu zboží a jeho funkčnosti je jeho pravidelná
                údržba.<br>
                <hr>
                3. Podmínky reklamace<br>
                3.1 Vyskytne-li se u zakoupeného produktu v záruční době vada, má kupující právo tuto vadu
                reklamovat.<br>
                3.2 Záruka se vztahuje pouze na výrobní vady, vady materiálu nebo nekompletnost. Nikoliv na běžné
                opotřebení. Za vadu nelze považovat změnu stavu produktu, která vznikla v průběhu záruční doby v
                důsledku jeho opotřebení, nesprávného užívání nebo zásahu, nedostatečné nebo nevhodné údržby.<br>
                3.3 Kupující musí oznámit prodávajícímu vady, jakmile tyto zjistí, nejpozději však do 24 měsíců od
                převzetí produktu.<br>
                3.4 Kupující má v případě odstranitelné vady nárok na odstranění vady, doplnění toho, co chybí a nebo
                přiměřenou slevu z kupní ceny zboží.<br>
                3.5 V případě neodstranitelné vady může kupující odstoupit od smlouvy či se domáhat přiměřené slevy z
                kupní ceny zboží.<br>
                3.6 Dále nelze uplatňovat nároky na vady produktu, o které kupující věděl před koupí nebo pokud byla z
                důvodu existence vady poskytnuta sleva z kupní ceny zboží. Prodávající neodpovídá za vadu, která vyplývá
                z povahy věci. Pokud se jedná o vadu, kterou lze odstranit, nemá kupující právo na odstoupení od smlouvy
                či výměnu zboží nárok.<br>
                3.7 Reklamace se považuje za řádně uplatněnou, jestliže je reklamovaný produkt kompletní a reklamaci
                nebrání obecné zásady hygieny. Kupující je povinen předložit reklamované zboží vyčištěné, zbavené všech
                nečistot a hygienicky nezávadné. Prodávající může odmítnout převzít k reklamačnímu řízení produkty,
                které nebudou splňovat výše uvedené zásady obecné hygieny.<br>
                3.8 Reklamace včetně odstranění vady bude vyřízena bez zbytečného odkladu, nejpozději do 30 dnů, kdy
                lhůta začíná běžet dnem následujícím po převzetí zboží.<br>
                <hr>
                4. Postup reklamace<br>
                4.1 Reklamaci vad produktu uplatňuje kupující u prodávajícího.<br>
                4.2 Kupující může uplatnit reklamaci odesláním zboží s popisem vady a faktury na adresu
                prodávajícího.<br>
                4.3 Místo pro uplatnění reklamace je místo určené a označené prodávajícím v jeho obchodních podmínkách
                jako místo pro uplatnění práv z vadného plnění a pro vrácení zboží.<br>
                4.4 Prodávající se zavazuje informovat kupujícího o příjmu reklamace nejpozději do 10 pracovních dnů od
                obdržení reklamace.<br>
                <hr>
                5. Lhůty pro uplatnění reklamace<br>
                5.1 Právo z odpovědnosti za vady musí být uplatněno v záruční době. Reklamaci je nezbytně nutné uplatnit
                bez zbytečného odkladu, ihned jakmile se vada objevila. Případné prodlení při pokračujícím užívání zboží
                může zapříčinit prohloubení vady, znehodnocení zboží a může být důvodem odmítnutí reklamace. Záruční
                doba je 24 měsíců a začíná běžet ode dne převzetí zboží.<br>
                5.2 Pokud je výsledkem reklamačního řízení výměna reklamovaného produktu, začne běžet záruční doba znovu
                od převzetí nového produktu. Při výměně vadné součásti se vztahuje nová záruční doba na vyměněnou
                součást.<br>
                5.3 Záruční dobu nelze zaměňovat s životností produktu, tj. dobou, po kterou při správném používání a
                správném ošetřování včetně údržby může produkt vzhledem ke svým vlastnostem, danému účelu a rozdílnosti
                v intenzitě jeho užívání vydržet.<br>
                <hr>
                6. Závěrečná ustanovení<br>
                6.1 V případě, že tento reklamační řád neobsahuje pravidla nebo informace pro úspěšné uplatnění
                reklamace, využijí se k tomuto účelu ustanovení obchodních podmínek na základě nichž byla uzavřena kupní
                smlouva o produktu, který je předmětem reklamace.<br>
                6.2 Prodávající si vyhrazuje právo měnit tento reklamační řád.<br>
                <hr>
              </div>
            </div>
            <div id="ochrana-udaju" class="mt-5">
              <h2>
                Ochrana osobních údajů
              </h2>
              <div class="text-secondary">
                Správcem osobních údajů dle nařízení GDPR je prodávající.<br>
                Osobními údaji se rozumí veškeré informace o identifikované nebo identifikovatelné
                fyzické osobě; identifikovatelnou fyzickou osobou je fyzická osoba, kterou lze přímo či
                nepřímo identifikovat, zejména odkazem na určitý identifikátor, například jméno, identifikační
                číslo, lokační údaje, síťový identifikátor nebo na jeden či více zvláštních prvků fyzické,
                fyziologické, genetické, psychické, ekonomické, kulturní nebo společenské identity této
                fyzické osoby.<br>
                Prodávající nejmenoval pověřence pro ochranu osobních údajů. Prodávající zpracovává osobní údaje, které
                mu kupující poskytl nebo osobní údaje, které
                získal na základě plnění objednávky.<br>
                Prodávající zpracovává identifikační a kontaktní údaje a údaje nezbytné pro plnění
                smlouvy kupujícího.<br>
                <hr>
                Zákonným důvodem zpracování osobních údajů je:<br>
                - plnění kupní smlouvy podle obchodních podmínek b) GDPR,<br>
                - oprávněný zájem prodávajícího na poskytování přímého marketingu (zejména pro<br>
                zasílání obchodních sdělení a newsletterů<br>
                <hr>
                Účelem zpracování osobních údajů je:<br>
                - vyřízení objednávky a výkon práv a povinností vyplývajících z kupní smlouvy; při
                objednávce jsou vyžadovány osobní údaje, které jsou nutné pro úspěšné vyřízení
                objednávky, poskytnutí osobních údajů je nutným požadavkem pro uzavření a plnění
                kupní smlouvy, bez poskytnutí osobních údajů není možné kupní smlouvu uzavřít či jí
                ze strany prodávajícího plnit,<br>
                - zasílání obchodních sdělení a činění dalších marketingových aktivit.
                Ze strany prodávajícího dochází k automatickému individuálnímu rozhodování ve smyslu
                GDPR. S takovým zpracováním dává kupující svůj výslovný souhlas.<br>
                <hr>
                Prodávající uchovává osobní údaje:<br>
                - po dobu nezbytnou k výkonu práv a povinností vyplývajících z kupní smlouvy a
                uplatňování nároků z ní eventuálně vyplývajících (po dobu 15 let od ukončení
                smluvního vztahu),<br>
                - po dobu, než je odvolán souhlas se zpracováním osobních údajů pro účely
                marketingu, nejdéle 5 let, jsou-li osobní údaje zpracovávány na základě souhlasu.
                Po uplynutí doby uchovávání osobních údajů prodávající osobní údaje vymaže.<br>
                <hr>
                Příjemci osobních údajů (subdodavatelé prodávajícího) jsou subjekty:<br>
                - podílející se na dodání zboží / služeb / realizaci plateb na základě kupní smlouvy<br>
                - zajišťující služby virtuálního prostoru<br>
                - zajišťující marketingové služby<br>
                Prodávající má v úmyslu předat osobní údaje do třetí země (do země mimo EU) nebo
                mezinárodní organizaci.<br>
                <hr>
                Za podmínek stanovených v GDPR má kupující právo:<br>
                - právo na přístup ke svým osobním údajům GDPR,<br>
                - právo opravu osobních údajů GDPR, popřípadě omezení zpracování GDPR,<br>
                - právo na výmaz osobních údajů GDPR,<br>
                - právo vznést námitku proti zpracování GDPR<br>
                - právo na přenositelnost údajů GDPR<br>
                - právo odvolat souhlas se zpracováním osobních údajů elektronicky na adresu
                helpdesku<br>
                <hr>
                Dále má kupující právo podat stížnost u Úřadu pro ochranu osobních údajů v případě,
                že se domnívá, že bylo porušeno jeho právo na ochranu osobních údajů.<br>
                Prodávající prohlašuje, že přijal veškerá vhodná technická a organizační opatření k
                zabezpečení osobních údajů.<br>
                Prodávající prohlašuje, že k osobním údajům mají přístup pouze jím pověřené osoby.<br>
                Odesláním objednávky potvrzuje kupující, že se seznámil s podmínkami ochrany
                osobních údajů a že je v celém rozsahu přijímá.<br>
                Kupující s těmito podmínkami ochrany osobních údajů souhlasí a prohlašuje, že je s
                nimi seznámen a že je v celém rozsahu přijímá uzavřením kupní smlouvy, účastí v soutěži,
                přihlášením se k odběru novinek, přispěním v diskusi, použitím zákaznického servisu,
                vyplněním emailové adresy i při neodeslání objednávky, přihlášením k odběru notifikací v
                prohlížeči aj.<br>
                Prodávající je oprávněn tyto podmínky změnit. O novém znění podmínek bude kupující
                informován.
                <hr>
              </div>
            </div>
            <div id="cookie-policy" class="mt-5">
              <h2>
                Zásady používání souborů cookie
              </h2>
              <div class="text-secondary">
                <p>Naše webová stránka používá soubory cookie pro zlepšení vašeho zážitku při procházení webu. Níže najdete obecné informace o typech souborů cookie, které používáme, a o tom, jak s nimi můžete pracovat.</p>

                <h3 class="h4 mt-4 mb-3">Typy souborů cookie, které používáme</h3>
                
                <h4 class="h5 mt-3 mb-2">1. Nezbytné soubory cookie</h4>
                <p>Tyto soubory cookie jsou nezbytné pro základní funkce webové stránky, jako je správa košíku, přihlášení a bezpečnostní funkce. Tyto soubory cookie nelze vypnout, protože jsou důležité pro správné fungování webu.</p>

                <h4 class="h5 mt-3 mb-2">2. Analytické soubory cookie</h4>
                <p>Tyto soubory cookie nám pomáhají pochopit, jak návštěvníci používají náš web. Sbírají anonymní informace o počtu návštěvníků, nejnavštěvovanějších stránkách a způsobu pohybu po webu. Tyto informace nám pomáhají zlepšovat naše služby.</p>

                <h4 class="h5 mt-3 mb-2">3. Marketingové soubory cookie</h4>
                <p>Tyto soubory cookie jsou používány pro zobrazování relevantních reklam a marketingových sdělení. Mohou být použity k personalizaci obsahu a reklam podle vašich zájmů.</p>

                <h3 class="h4 mt-4 mb-3">Jak můžete kontrolovat soubory cookie</h3>
                <p>Můžete nastavit svůj prohlížeč tak, aby blokoval nebo vás upozornil na soubory cookie. Níže najdete odkazy na informace o tom, jak to udělat v nejpopulárnějších prohlížečích:</p>
                <div class="d-flex justify-content-center flex-wrap gap-3 mt-3">
                    <a href="https://support.google.com/chrome/answer/95647" target="_blank" class="text-secondary">Google Chrome</a>
                    <a href="https://support.mozilla.org/cs/kb/cookies-informace-ktere-si-weby-ukladaji-na-vas" target="_blank" class="text-secondary">Mozilla Firefox</a>
                    <a href="https://support.microsoft.com/cs-cz/microsoft-edge/mazání-souborů-cookie-v-prohlížeči-microsoft-edge-63947406-40ac-c3b8-57b9-2a946a29ae09" target="_blank" class="text-secondary">Microsoft Edge</a>
                    <a href="https://support.apple.com/cs-cz/guide/safari/sfri11471/mac" target="_blank" class="text-secondary">Safari</a>
                </div>

                <p class="mt-4">Můžete také použít naše nastavení souborů cookie, které najdete v patičce webu, pro správu vašich preferencí.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>



  </main>

  <footer class="bg-black border-top border-dark">
    <div class="container py-vh-4 text-secondary fw-lighter">
      <div class="row">
        <div class="col-12 col-lg-5 py-4 text-center text-lg-start">
          <a class="navbar-brand pe-md-4 fs-4 col-12 col-md-auto text-center" href="index.php">
            <img width="30" height="30" class="bi bi-stack" viewBox="0 0 16 16" src="img/icons/drackov logo white.png">
            <span class="ms-md-1 mt-1 fw-bolder me-md-5">Dráčkov</span>
          </a>

        </div>
        <div class="col border-end border-dark">
          <span class="h6">Odkazy</span>
          <ul class="nav flex-column">
            <li class="nav-item">
              <a href="index.php" class="link-fancy link-fancy-light">Domů</a>
            </li>
            <li class="nav-item">
              <a href="products.php" class="link-fancy link-fancy-light">Produkty</a>
            </li>

            <li class="nav-item">
              <a href="cart.php" class="link-fancy link-fancy-light">Košík</a>
            </li>
            <li class="nav-item">
              <a href="profile.php" class="link-fancy link-fancy-light">Uživatelský Profil</a>
            </li>
          </ul>
        </div>
        <div class="col border-end border-dark">
          <span class="h6">Informace</span>
          <ul class="nav flex-column">
            <li class="nav-item">
              <a href="info.php#contact" class="link-fancy link-fancy-light">Kontakt</a>
            </li>
            <li class="nav-item">
              <a href="info.php#legal-documents" class="link-fancy link-fancy-light">Ochrana údajů</a>
            </li>
            <li class="nav-item">
              <a href="info.php#legal-documents" class="link-fancy link-fancy-light">Reklamační řád</a>
            </li>
            <li class="nav-item">
              <a href="info.php#legal-documents" class="link-fancy link-fancy-light">Smluvní podmínky</a>
            </li>
            <li class="nav-item">
              <a href="info.php#cookie-policy" class="link-fancy link-fancy-light">Soubory cookie</a>
            </li>
          </ul>
        </div>
        <div class="col">
          <span class="h6">Kontakty</span>
          <ul class="nav flex-column">
            <li class="nav-item">
              <p class="link-fancy link-fancy-light mb-0">info@drackov.cz</a>
            </li>
            <br>
            <li class="nav-item">
              <p class="link-fancy link-fancy-light  mb-0">+420 777 324 235</a>
            </li>
            <li class="nav-item">
              <p class="link-fancy link-fancy-light  mb-0">+420 774 599 235</a>
            </li>


          </ul>
        </div>
      </div>
    </div>
    <div class="container text-center small py-vh-2 border-top border-dark">
            Vytvořil <a href="https://www.instagram.com/mikinavlete/" class="link-fancy link-fancy-light" target="_blank">Ondřej Pokorný</a> 
            <span class="text-secondary ms-2 opacity-50">| S využitím <a href="https://templatedeck.com/templates/klar" class="text-secondary text-decoration-none" target="_blank">Klar</a></span>
        </div>
  </footer>








  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="js/aos.js"></script>
  <script>
    AOS.init({
      duration: 800, // values from 0 to 3000, with step 50ms
    });
  </script>
  <script>
    let scrollpos = window.scrollY
    const header = document.querySelector(".navbar")
    const header_height = header.offsetHeight

    const add_class_on_scroll = () => header.classList.add("scrolled", "shadow-sm")
    const remove_class_on_scroll = () => header.classList.remove("scrolled", "shadow-sm")

    window.addEventListener('scroll', function() {
      scrollpos = window.scrollY;

      if (scrollpos >= header_height) {
        add_class_on_scroll()
      } else {
        remove_class_on_scroll()
      }
    })
  </script>

</body>

</html>