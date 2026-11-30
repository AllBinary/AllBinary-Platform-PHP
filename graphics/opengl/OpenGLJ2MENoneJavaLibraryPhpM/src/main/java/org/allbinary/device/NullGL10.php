<?php
// Generated Code Do Not Modify
namespace org\allbinary\device;

class NullGL10 extends \java\lang\Object_ implements \javax\microedition\khronos\opengles\GL10 {
    public static $jci_NullGL10 = false;
    public static $NULL_GL10 = null;

    public static function jclinit() {
        if (self::$jci_NullGL10) {
            return;
        }
        self::$jci_NullGL10 = true;
        self::$NULL_GL10 = (new \org\allbinary\device\NullGL10())->jinit_NullGL10_0();
    }

    public function initFields_NullGL10() {
        return $this;
    }

    public function jinit_NullGL10_0() {
        $this->jinit_Object_0();
        $this->initFields_NullGL10();
        return $this;
    }
}

\org\allbinary\device\NullGL10::jclinit();

