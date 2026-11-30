<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\resource;

class ResourceInitialization extends \org\allbinary\init\Init {
    public static $jci_ResourceInitialization = false;

    public static function jclinit() {
        if (self::$jci_ResourceInitialization) {
            return;
        }
        self::$jci_ResourceInitialization = true;
    }

    public function initFields_ResourceInitialization() {
        return $this;
    }

    public function jinit_ResourceInitialization_0() {
        $this->jinit_Init_0();
        $this->initFields_ResourceInitialization();
        return $this;
    }
}

\org\allbinary\game\resource\ResourceInitialization::jclinit();

