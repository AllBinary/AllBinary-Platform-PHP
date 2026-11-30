<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class ItemIndexPaintable extends \java\lang\Object_ {
    public static $jci_ItemIndexPaintable = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ItemIndexPaintable) {
            return;
        }
        self::$jci_ItemIndexPaintable = true;
        self::$instance = (new \org\allbinary\graphics\form\ItemIndexPaintable())->jinit_ItemIndexPaintable_0();
    }

    public function initFields_ItemIndexPaintable() {
        return $this;
    }

    public function jinit_ItemIndexPaintable_0() {
        $this->jinit_Object_0();
        $this->initFields_ItemIndexPaintable();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function paint_5($graphics, $index, $item, $dx, $dy) {
        return 0;
    }
}

\org\allbinary\graphics\form\ItemIndexPaintable::jclinit();

