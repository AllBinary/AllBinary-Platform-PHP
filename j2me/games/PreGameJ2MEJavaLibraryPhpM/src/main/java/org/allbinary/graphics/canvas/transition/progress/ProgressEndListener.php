<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\canvas\transition\progress;

class ProgressEndListener extends \java\lang\Object_ {
    public static $jci_ProgressEndListener = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ProgressEndListener) {
            return;
        }
        self::$jci_ProgressEndListener = true;
        self::$instance = (new \org\allbinary\graphics\canvas\transition\progress\ProgressEndListener())->jinit_ProgressEndListener_0();
    }

    public function initFields_ProgressEndListener() {
        return $this;
    }

    public function jinit_ProgressEndListener_0() {
        $this->jinit_Object_0();
        $this->initFields_ProgressEndListener();
        return $this;
    }
    public function onEndEvent_0() {
    }
}

\org\allbinary\graphics\canvas\transition\progress\ProgressEndListener::jclinit();

