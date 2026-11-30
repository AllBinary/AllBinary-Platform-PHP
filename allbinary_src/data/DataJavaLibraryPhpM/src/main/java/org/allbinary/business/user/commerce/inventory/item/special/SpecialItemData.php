<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\inventory\item\special;

class SpecialItemData extends \java\lang\Object_ {
    public static $jci_SpecialItemData = false;
    public static $START_TIME = 'SPECIALITEM_START_TIME';
    public static $END_TIME = 'SPECIALITEM_END_TIME';

    public static function jclinit() {
        if (self::$jci_SpecialItemData) {
            return;
        }
        self::$jci_SpecialItemData = true;
    }

    public function initFields_SpecialItemData() {
        return $this;
    }

    public function jinit_SpecialItemData_0() {
        $this->jinit_Object_0();
        $this->initFields_SpecialItemData();
        return $this;
    }
}

\org\allbinary\business\user\commerce\inventory\item\special\SpecialItemData::jclinit();

