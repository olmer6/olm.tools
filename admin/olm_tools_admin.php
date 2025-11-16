<?
require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_admin_before.php");
require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/olm.tools/lib/OlmTools.php';

use Bitrix\Main\Context;
use Olm\tools\OlmTools;

$APPLICATION->SetTitle('Инструменты');
$request = Context::getCurrent()->getRequest();

require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_admin_after.php");

// Собираем вкладки
$aTabs = [];
foreach (OlmTools::getTools() as $toolName) {
    if ($config = OlmTools::loadToolConfig($toolName)) {

        $aTabs[] = [
            'DIV' => 'tab_'.$toolName,
            'TAB' => $config['TAB'] ?? $toolName,
            'TITLE' => $config['TITLE'] ?? '',
            'ICON' => $config['ICON'] ?? ''
        ];
    }
}

// Рендер интерфейса
$tabControl = new CAdminTabControl("tabControl", $aTabs);
$tabControl->Begin();

foreach ($aTabs as $tab) {
    $tabControl->BeginNextTab();
    $toolName = str_replace('tab_', '', $tab['DIV']);
    OlmTools::renderToolPage($toolName);
}

$tabControl->End();
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_admin.php");