<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\group;

class GroupData extends \java\lang\Object_ {
    public static $jci_GroupData = false;
    public static $NAME = 'GROUP_NAME';

    public static function jclinit() {
        if (self::$jci_GroupData) {
            return;
        }
        self::$jci_GroupData = true;
    }

    public function initFields_GroupData() {
        return $this;
    }
    public function jinit_GroupData_0() {
        $this->jinit_Object_0();
        $this->initFields_GroupData();
        return $this;
    }
}

\org\allbinary\business\user\group\GroupData::jclinit();

