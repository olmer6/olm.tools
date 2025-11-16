<?
namespace Olm\tools;

class OlmTools
{
    public static function getTools(): array
    {
        $tools = [];
        $toolsDir = __DIR__ . '/../tools';

        if (!is_dir($toolsDir)) {
            return $tools;
        }

        foreach (scandir($toolsDir) as $item) {
            if ($item === '.' || $item === '..') continue;

            $toolPath = "$toolsDir/$item";
            if (is_dir($toolPath)) {
                $tools[] = $item;
            }
        }
        return $tools;
    }

    public static function loadToolConfig(string $toolName)
    {
        $configFile = __DIR__ . "/../tools/$toolName/tabProperty.php";
        if(file_exists($configFile)) include($configFile);
        else return null;
        return $tabProperty;
    }

    public static function renderToolPage(string $toolName): void
    {
        $classFile = __DIR__ . "/../tools/$toolName/class.php";
        if (file_exists($classFile)) {
            include($classFile);
        }
        $pageFile = __DIR__ . "/../tools/$toolName/tabPage.php";
        if (file_exists($pageFile)) {
            include($pageFile);
        }
    }
}