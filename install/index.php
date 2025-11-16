<?php
IncludeModuleLangFile(__FILE__);

class olm_tools extends CModule
{
    public $MODULE_ID = "olm.tools";
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;
    public $MODULE_NAME;
    public $MODULE_DESCRIPTION;

    public function __construct()
    {
        $arModuleVersion = array();
        include(__DIR__.'/version.php');
        $this->MODULE_VERSION = $arModuleVersion["VERSION"];
        $this->MODULE_VERSION_DATE = $arModuleVersion["VERSION_DATE"];
        $this->MODULE_NAME = GetMessage("OLM_TOOLS_NAME");
        $this->MODULE_DESCRIPTION = GetMessage("OLM_TOOLS_DESCRIPTION");
    }

    public function DoInstall()
    {
        global $APPLICATION;
        $this->InstallDB();
        $this->InstallEvents();
        $this->InstallFiles();
        RegisterModule($this->MODULE_ID);
    }

    public function InstallDB()
    {
        global $DB;
        $DB->RunSQLBatch(__DIR__.'/sql/install.sql');
        return true;
    }

    public function InstallFiles()
    {

        CopyDirFiles($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/olm.tools/install/admin", $_SERVER["DOCUMENT_ROOT"]."/bitrix/admin", true);
        return true;
    }

    public function InstallEvents()
    {
    }

    public function DoUninstall()
    {
        global $APPLICATION;
        $this->UnInstallDB();
        $this->UnInstallEvents();
        $this->UnInstallFiles();
        UnRegisterModule($this->MODULE_ID);
    }

    public function UnInstallDB()
    {
        global $DB;
        // пример удаления таблицы
        // $DB->Query("DROP TABLE IF EXISTS b_olm_pricehistory_order_price_history");
        return true;
    }

    public function UnInstallFiles()
    {
        DeleteDirFilesEx($_SERVER['DOCUMENT_ROOT'].'/bitrix/admin/olm_tools_admin.php');
        return true;
    }

    public function UnInstallEvents()
    {
    }

    public function GetModuleRightList() {
        return [];
    }

    public function GetModuleDependencies() {
        return [];
    }
    public function GetUpdateServerUrl() {
        return false; // Отключаем проверку обновлений
    }
}
