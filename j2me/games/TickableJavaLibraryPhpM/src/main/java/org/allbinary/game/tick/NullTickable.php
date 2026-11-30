<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\tick;

class NullTickable extends \java\lang\Object_ implements \org\allbinary\game\tick\TickableInterface {
    public $NAME = null;
    public static $jci_NullTickable = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_NullTickable) {
            return;
        }
        self::$jci_NullTickable = true;
        self::$SINGLETON = (new \org\allbinary\game\tick\NullTickable())->jinit_NullTickable_0();
    }

    public function initFields_NullTickable() {
        $this->NAME = 'NulLTickable';
        return $this;
    }

    public function jinit_NullTickable_0() {
        $this->jinit_Object_0();
        $this->initFields_NullTickable();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function processTick_1($allBinaryLayerManager) {
    }
    public function getName_0() {
        return $this->NAME;
    }
}

\org\allbinary\game\tick\NullTickable::jclinit();

