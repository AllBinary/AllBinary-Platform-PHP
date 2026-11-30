<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\robot;

class TempInputRobotNames extends \java\lang\Object_ {
    public static $jci_TempInputRobotNames = false;
    public static $LOW_NAME = 'Low Level';
    public static $SYS_NAME = 'System Drivers';
    public static $DX_NAME = 'DirectX';

    public static function jclinit() {
        if (self::$jci_TempInputRobotNames) {
            return;
        }
        self::$jci_TempInputRobotNames = true;
    }

    public function initFields_TempInputRobotNames() {
        return $this;
    }
    public function jinit_TempInputRobotNames_0() {
        $this->jinit_Object_0();
        $this->initFields_TempInputRobotNames();
        return $this;
    }
}

\org\allbinary\input\automation\robot\TempInputRobotNames::jclinit();

