<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class ScreenInfo extends \java\lang\Object_ {
    public $SMALL_WIDTH = 0;
    public $SMALL_HEIGHT = 0;
    public $MEDIUM_WIDTH = 0;
    public $MEDIUM_HEIGHT = 0;
    public static $jci_ScreenInfo = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ScreenInfo) {
            return;
        }
        self::$jci_ScreenInfo = true;
        self::$instance = (new \org\allbinary\graphics\form\ScreenInfo())->jinit_ScreenInfo_0();
    }

    public function initFields_ScreenInfo() {
        $this->SMALL_WIDTH = 320;
        $this->SMALL_HEIGHT = 240;
        $this->MEDIUM_WIDTH = 800;
        $this->MEDIUM_HEIGHT = 600;
        return $this;
    }

    public function jinit_ScreenInfo_0() {
        $this->jinit_Object_0();
        $this->initFields_ScreenInfo();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\graphics\form\ScreenInfo::jclinit();

