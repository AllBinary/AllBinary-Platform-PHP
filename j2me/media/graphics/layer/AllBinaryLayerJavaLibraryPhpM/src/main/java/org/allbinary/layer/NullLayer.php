<?php
// Generated Code Do Not Modify
namespace org\allbinary\layer;

class NullLayer extends \org\allbinary\layer\Layer {
    public static $jci_NullLayer = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_NullLayer) {
            return;
        }
        self::$jci_NullLayer = true;
        self::$instance = (new \org\allbinary\layer\NullLayer())->jinit_NullLayer_0();
    }

    public function initFields_NullLayer() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_NullLayer_0() {
        $this->jinit_Layer_2(0, 0);
        $this->initFields_NullLayer();
        return $this;
    }
    public function paint_1($graphics) {
    }
}

\org\allbinary\layer\NullLayer::jclinit();

