<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\inventory\item;

class ItemFactoryUnused extends \java\lang\Object_ {
    public static $jci_ItemFactoryUnused = false;

    public static function jclinit() {
        if (self::$jci_ItemFactoryUnused) {
            return;
        }
        self::$jci_ItemFactoryUnused = true;
    }

    public function initFields_ItemFactoryUnused() {
        return $this;
    }
    public function jinit_ItemFactoryUnused_0() {
        $this->jinit_Object_0();
        $this->initFields_ItemFactoryUnused();
        return $this;
    }
    public static function getInstance_1_HashMap($hashMap) {
        return (new \org\allbinary\business\user\commerce\inventory\item\Item())->jinit_Item_1($hashMap);
    }
    public static function getInstance_1_HttpServletRequest($request) {
        return (new \org\allbinary\business\user\commerce\inventory\item\Item())->jinit_Item_1((new \org\allbinary\logic\communication\http\request\RequestParams())->jinit_RequestParams_1($request)->toHashMap_0());
    }
    public static function getInstance_1($a1) {
        if (\JR::isA($a1, 'HashMap')) {
            return self::getInstance_1_HashMap($a1);
        }
        if (\JR::isA($a1, 'HttpServletRequest')) {
            return self::getInstance_1_HttpServletRequest($a1);
        }
        return self::getInstance_1_HashMap($a1);
    }
}

\org\allbinary\business\user\commerce\inventory\item\ItemFactoryUnused::jclinit();

