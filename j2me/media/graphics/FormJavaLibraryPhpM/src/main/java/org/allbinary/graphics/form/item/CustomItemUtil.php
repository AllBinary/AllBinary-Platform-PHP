<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form\item;

class CustomItemUtil extends \java\lang\Object_ {
    public $CUSTOM_ITEM_ARRAY = null;
    public static $jci_CustomItemUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_CustomItemUtil) {
            return;
        }
        self::$jci_CustomItemUtil = true;
        self::$instance = (new \org\allbinary\graphics\form\item\CustomItemUtil())->jinit_CustomItemUtil_0();
    }

    public function initFields_CustomItemUtil() {
        $this->CUSTOM_ITEM_ARRAY = \JR::newArray(0, null);
        return $this;
    }

    public function jinit_CustomItemUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_CustomItemUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\graphics\form\item\CustomItemUtil::jclinit();

