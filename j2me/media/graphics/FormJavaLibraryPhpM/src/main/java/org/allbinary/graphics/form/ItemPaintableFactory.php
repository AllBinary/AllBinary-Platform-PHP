<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class ItemPaintableFactory extends \org\allbinary\graphics\form\ItemPaintable {
    public static $jci_ItemPaintableFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ItemPaintableFactory) {
            return;
        }
        self::$jci_ItemPaintableFactory = true;
        self::$instance = (new \org\allbinary\graphics\form\ItemPaintableFactory())->jinit_ItemPaintableFactory_0();
    }

    public function initFields_ItemPaintableFactory() {
        return $this;
    }

    public function jinit_ItemPaintableFactory_0() {
        $this->jinit_ItemPaintable_0();
        $this->initFields_ItemPaintableFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getInstanceItemPaintable_1($paintableForm) {
        return self::$instance;
    }
}

\org\allbinary\graphics\form\ItemPaintableFactory::jclinit();

