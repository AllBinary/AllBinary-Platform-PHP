<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\control\contraints\display\browser;

class DisplayInBrowserContraintsData extends \java\lang\Object_ {
    public static $jci_DisplayInBrowserContraintsData = false;
    public static $NAME = 'DISPLAYBROWSERCONSTRAINTS_NAME';
    public static $FRAMEABLE = 'DISPLAYBROWSERCONSTRAINTS_FRAMEABLE';
    public static $MOUNTABLE = 'DISPLAYBROWSERCONSTRAINTS_MOUNTABLE';
    public static $QUICKFRAMEABLE = 'DISPLAYBROWSERCONSTRAINTS_QUICKFRAMEABLE';
    public static $MOUNTABLELINK = 'DISPLAYBROWSERCONSTRAINTS_MOUNTABLELINK';

    public static function jclinit() {
        if (self::$jci_DisplayInBrowserContraintsData) {
            return;
        }
        self::$jci_DisplayInBrowserContraintsData = true;
    }

    public function initFields_DisplayInBrowserContraintsData() {
        return $this;
    }
    public function jinit_DisplayInBrowserContraintsData_0() {
        $this->jinit_Object_0();
        $this->initFields_DisplayInBrowserContraintsData();
        return $this;
    }
}

\org\allbinary\logic\control\contraints\display\browser\DisplayInBrowserContraintsData::jclinit();

