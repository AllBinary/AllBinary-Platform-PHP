<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\transition\shake;

class ShakeEventFactory extends \java\lang\Object_ {
    public $MICRO = null;
    public $SMALL = null;
    public $MEDIUM = null;
    public $LARGE = null;
    public static $jci_ShakeEventFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ShakeEventFactory) {
            return;
        }
        self::$jci_ShakeEventFactory = true;
        self::$instance = (new \org\allbinary\animation\transition\shake\ShakeEventFactory())->jinit_ShakeEventFactory_0();
    }

    public function initFields_ShakeEventFactory() {
        $this->MICRO = (new \org\allbinary\animation\transition\shake\ShakeEvent())->jinit_ShakeEvent_0();
        $this->SMALL = (new \org\allbinary\animation\transition\shake\ShakeEvent())->jinit_ShakeEvent_0();
        $this->MEDIUM = (new \org\allbinary\animation\transition\shake\ShakeEvent())->jinit_ShakeEvent_0();
        $this->LARGE = (new \org\allbinary\animation\transition\shake\ShakeEvent())->jinit_ShakeEvent_0();
        return $this;
    }

    public function jinit_ShakeEventFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ShakeEventFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function init_0() {
    }
}

\org\allbinary\animation\transition\shake\ShakeEventFactory::jclinit();

