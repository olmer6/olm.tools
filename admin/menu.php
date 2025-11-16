<?php
$aMenu = array(
    "parent_menu" => "global_menu_services",
    "section" => "olm.tools",
    "sort" => 100,
    "text" => GetMessage("OLM_TOOLS_MENU_TITLE"),
    "title" => GetMessage("OLM_TOOLS_MENU_TITLE"),
    "icon" => "olm_tools_icon",
    "page_icon" => "olm_tools_icon",
    "items_id" => "menu_olm_tools",
    "url" => "olm_tools_admin.php?lang=".LANGUAGE_ID,

);
return $aMenu;