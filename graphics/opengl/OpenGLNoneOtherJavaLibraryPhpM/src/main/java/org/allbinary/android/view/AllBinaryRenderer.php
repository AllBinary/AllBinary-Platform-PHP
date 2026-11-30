<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\view;

class AllBinaryRenderer extends \java\lang\Object_ {
    public static $jci_AllBinaryRenderer = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AllBinaryRenderer) {
            return;
        }
        self::$jci_AllBinaryRenderer = true;
        self::$instance = (new \org\allbinary\android\view\AllBinaryRenderer())->jinit_AllBinaryRenderer_0();
    }

    public function initFields_AllBinaryRenderer() {
        return $this;
    }

    public function jinit_AllBinaryRenderer_0() {
        $this->jinit_Object_0();
        $this->initFields_AllBinaryRenderer();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function setRunnable_1($runnable) {
    }
    public function clearRunnable_0() {
    }
}

\org\allbinary\android\view\AllBinaryRenderer::jclinit();

