<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\resource;

class ResourceLoadingLevel extends \java\lang\Object_ {
    public $name = null;
    public $level = 0;
    public static $jci_ResourceLoadingLevel = false;

    public static function jclinit() {
        if (self::$jci_ResourceLoadingLevel) {
            return;
        }
        self::$jci_ResourceLoadingLevel = true;
    }

    public function initFields_ResourceLoadingLevel() {
        return $this;
    }
    public function jinit_ResourceLoadingLevel_2($name, $level) {
        $this->jinit_Object_0();
        $this->initFields_ResourceLoadingLevel();
        $this->name = $name;
        $this->level = $level;
        return $this;
    }
    public function getLevel_0() {
        return $this->level;
    }
    public function getName_0() {
        return $this->name;
    }
}

\org\allbinary\game\resource\ResourceLoadingLevel::jclinit();

