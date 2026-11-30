<?php
// Generated Code Do Not Modify
namespace org\allbinary\canvas;

class GameGlobalsFactory extends \java\lang\Object_ {
    public $newCanvas = false;
    public $newDisplaybleTime = 0;
    public $point = null;
    public static $jci_GameGlobalsFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameGlobalsFactory) {
            return;
        }
        self::$jci_GameGlobalsFactory = true;
        self::$instance = (new \org\allbinary\canvas\GameGlobalsFactory())->jinit_GameGlobalsFactory_0();
    }

    public function initFields_GameGlobalsFactory() {
        $this->newCanvas = true;
        $this->newDisplaybleTime = \java\lang\Integer::$MIN_VALUE;
        $this->point = \org\allbinary\graphics\PointFactory::getInstance_0()->ZERO_ZERO;
        return $this;
    }

    public function jinit_GameGlobalsFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_GameGlobalsFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\canvas\GameGlobalsFactory::jclinit();

