<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\inventory\item;

class ItemInfo extends \java\lang\Object_ {
    public $type = null;
    public $view = null;
    public $data = null;
    public $creationDate = null;
    public $lastModified = null;
    public static $jci_ItemInfo = false;

    public static function jclinit() {
        if (self::$jci_ItemInfo) {
            return;
        }
        self::$jci_ItemInfo = true;
    }

    public function initFields_ItemInfo() {
        return $this;
    }
    public function jinit_ItemInfo_0() {
        $this->jinit_Object_0();
        $this->initFields_ItemInfo();
        return $this;
    }
}

\org\allbinary\business\user\commerce\inventory\item\ItemInfo::jclinit();

