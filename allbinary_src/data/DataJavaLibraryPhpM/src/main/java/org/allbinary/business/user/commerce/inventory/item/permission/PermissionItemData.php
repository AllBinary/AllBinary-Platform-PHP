<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\inventory\item\permission;

class PermissionItemData extends \java\lang\Object_ {
    public static $jci_PermissionItemData = false;
    public static $WHO = 'PERMISSIONSITEM_WHO';
    public static $WHAT = 'PERMISSIONSITEM_WHAT';
    public static $TYPE = 'PERMISSIONSITEM_TYPE';
    public static $START_TIME = 'PERMISSIONSITEM_START_TIME';
    public static $END_TIME = 'PERMISSIONSITEM_END_TIME';
    public static $REMOTE_ADDR = 'PERMISSIONSITEM_REMOTE_ADDR';

    public static function jclinit() {
        if (self::$jci_PermissionItemData) {
            return;
        }
        self::$jci_PermissionItemData = true;
    }

    public function initFields_PermissionItemData() {
        return $this;
    }

    public function jinit_PermissionItemData_0() {
        $this->jinit_Object_0();
        $this->initFields_PermissionItemData();
        return $this;
    }
}

\org\allbinary\business\user\commerce\inventory\item\permission\PermissionItemData::jclinit();

