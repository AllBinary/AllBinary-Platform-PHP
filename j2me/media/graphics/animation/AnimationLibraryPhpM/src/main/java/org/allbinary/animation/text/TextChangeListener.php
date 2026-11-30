<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\text;

class TextChangeListener extends \java\lang\Object_ {
    public static $jci_TextChangeListener = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TextChangeListener) {
            return;
        }
        self::$jci_TextChangeListener = true;
        self::$instance = (new \org\allbinary\animation\text\TextChangeListener())->jinit_TextChangeListener_0();
    }

    public function initFields_TextChangeListener() {
        return $this;
    }

    public function jinit_TextChangeListener_0() {
        $this->jinit_Object_0();
        $this->initFields_TextChangeListener();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function onMeasure_0() {
    }
}

\org\allbinary\animation\text\TextChangeListener::jclinit();

