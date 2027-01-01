<?php

/**
 * @license    GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * 
 * @author Imre Nagy <crash2@freemail.hu>
 * @author Szíjártó Levente Pál <szijartoleventepal@gmail.com>
 * 
 * @package DokuWiki\lang\hu\lang
 */
// settings must be present and set appropriately for the language
$lang['encoding']   = 'utf-8';
$lang['direction']  = 'ltr';

// export button
$lang['view'] = 'Oldal exportálása OpenDocument-formátumba';
$lang['export_odt_button'] = 'Exportálás ODT fájlba';
$lang['export_odt_pdf_button'] = 'Exportálás ODT=>PDF fájlba';

// template not found in the directory
$lang['tpl_not_found'] = 'HIBA: A(z) „%s” ODT-sablon nem található a(z) „%s” könyvtárban. Exportálás megszakítva.';

// default TOC and chapter index title
$lang['toc_title']          = 'Tartalomjegyzék';
$lang['chapter_title']      = 'Fejezetjegyzék';
$lang['toc_msg']            = 'Tartalomjegyzék helye.';
$lang['chapter_msg']        = 'Fejezetjegyzék helye.';
$lang['update_toc_msg']     = 'A Tartalomjegyzéket exportálás után frissíteni kell!';
$lang['update_chapter_msg'] = 'A Fejezetjegyzéket exportálás után frissíteni kell!';

$lang['needtitle']         = 'Cím megadása szükséges.';
$lang['needns']            = 'Létező névtér megadása szükséges.';
$lang['empty']             = "A kiválasztott oldalak listája üres.";
$lang['forbidden']         = "Nincs hozzáférése a következő oldalakhoz: %s.<br/><br/>Használja a „Tiltott oldalak kihagyása” lehetőséget a könyv létrehozásához csak az elérhető oldalakból.";

// Error message for failed conversion.
// The following replacments are supported:
// %command%      = the complete command line which was executed
// %errorcode%    = the error code reported after executing the command
// %errormessage% = the detailed error message reported after executing the command
$lang['conversion_failed_msg'] =
'====== Hiba történt az ODT-dokumentum átalakítása közben: ======

Végrehajtott parancs:

<code>%command%</code>

Hibakód: %errorcode%

Hibaüzenet:

<code>%errormessage%</code>

[[%pageid%|Előző oldal]]';

// Error message for failed conversion.
$lang['init_failed_msg'] =
'====== Hiba történt az ODT-dokumentum előkészítése közben: ======

Kompatibilis a DokuWiki jelen verziója az ODT bővítménnyel?

A 2017-02-11-es kiadás óta az ODT bővítmény minimális követelményei közé tartozik a DokuWiki „Detritus” vagy újabb kiadása!
A részletes követelményeket az ODT bővítmény DokuWiki.org webhelyen található szócikkében, a [[https://www.dokuwiki.org/plugin:odt#requirements|Requirements]] szakaszban lehet megtekinteni.

(A DokuWiki jelenleg telepített kiadása: %DWVERSION%)';
