<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\path;

class AbPathUtil extends \java\lang\Object_ {
    public $NO_ABPATH = null;
    public static $jci_AbPathUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AbPathUtil) {
            return;
        }
        self::$jci_AbPathUtil = true;
        self::$instance = (new \org\allbinary\logic\io\path\AbPathUtil())->jinit_AbPathUtil_0();
    }

    public function initFields_AbPathUtil() {
        $this->NO_ABPATH = \org\allbinary\logic\io\path\AbPath::createAbPath_0();
        return $this;
    }

    public function jinit_AbPathUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_AbPathUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\io\path\AbPathUtil::jclinit();

