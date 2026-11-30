<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class ItemIndexDx extends \java\lang\Object_ {
    public static $jci_ItemIndexDx = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ItemIndexDx) {
            return;
        }
        self::$jci_ItemIndexDx = true;
        self::$instance = (new \org\allbinary\graphics\form\ItemIndexDx())->jinit_ItemIndexDx_0();
    }

    public function initFields_ItemIndexDx() {
        return $this;
    }

    public function jinit_ItemIndexDx_0() {
        $this->jinit_Object_0();
        $this->initFields_ItemIndexDx();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getDx_4($index, $item, $dx, $dy) {
        return 0;
    }
}

\org\allbinary\graphics\form\ItemIndexDx::jclinit();

