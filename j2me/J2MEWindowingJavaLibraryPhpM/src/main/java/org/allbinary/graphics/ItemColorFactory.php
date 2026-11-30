<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics;

class ItemColorFactory extends \java\lang\Object_ {
    public $INVERT_PAINT = 0;
    public $PAINT = 0;
    public $TEXT_FIELD_NO_FOCUS = 0;
    public static $jci_ItemColorFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ItemColorFactory) {
            return;
        }
        self::$jci_ItemColorFactory = true;
        self::$instance = (new \org\allbinary\graphics\ItemColorFactory())->jinit_ItemColorFactory_0();
    }

    public function initFields_ItemColorFactory() {
        $this->INVERT_PAINT = \JR::i32(0xFF000000);
        $this->PAINT = \JR::i32(0xFFe07718);
        $this->TEXT_FIELD_NO_FOCUS = 0x7F7F7F;
        return $this;
    }

    public function jinit_ItemColorFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ItemColorFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\graphics\ItemColorFactory::jclinit();

