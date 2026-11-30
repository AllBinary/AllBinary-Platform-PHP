<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log\config\type;

class LogConfigTypes extends \java\lang\Object_ {
    public static $jci_LogConfigTypes = false;
    public static $LOGGING = null;

    public static function jclinit() {
        if (self::$jci_LogConfigTypes) {
            return;
        }
        self::$jci_LogConfigTypes = true;
        self::$LOGGING = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
    }

    public function initFields_LogConfigTypes() {
        return $this;
    }
    public function jinit_LogConfigTypes_0() {
        $this->jinit_Object_0();
        $this->initFields_LogConfigTypes();
        return $this;
    }
}

\org\allbinary\logic\communication\log\config\type\LogConfigTypes::jclinit();

