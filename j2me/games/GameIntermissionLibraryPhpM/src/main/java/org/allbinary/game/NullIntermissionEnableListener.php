<?php
// Generated Code Do Not Modify
namespace org\allbinary\game;

class NullIntermissionEnableListener extends \java\lang\Object_ implements \org\allbinary\game\IntermissionEnableListenerInterface {
    public static $jci_NullIntermissionEnableListener = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_NullIntermissionEnableListener) {
            return;
        }
        self::$jci_NullIntermissionEnableListener = true;
        self::$SINGLETON = (new \org\allbinary\game\NullIntermissionEnableListener())->jinit_NullIntermissionEnableListener_0();
    }

    public function initFields_NullIntermissionEnableListener() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function jinit_NullIntermissionEnableListener_0() {
        $this->jinit_Object_0();
        $this->initFields_NullIntermissionEnableListener();
        return $this;
    }
    public function notifyIntermission_1($enable) {
    }
}

\org\allbinary\game\NullIntermissionEnableListener::jclinit();

