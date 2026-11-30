<?php
// Generated Code Do Not Modify
namespace admin\tags;

class PermissionItemsTag extends \admin\tags\TableTag {
    public static $jci_PermissionItemsTag = false;

    public static function jclinit() {
        if (self::$jci_PermissionItemsTag) {
            return;
        }
        self::$jci_PermissionItemsTag = true;
    }

    public function initFields_PermissionItemsTag() {
        return $this;
    }
    public function jinit_PermissionItemsTag_0() {
        $this->jinit_TableTag_0();
        $this->initFields_PermissionItemsTag();
        $this->setTagHelperFactory_1((new \admin\taghelpers\PermissionItemsHelperFactory())->jinit_PermissionItemsHelperFactory_0());
        $this->setTagRequestHelperFactory_1((new \admin\taghelpers\PermissionItemsRequestHelperFactory())->jinit_PermissionItemsRequestHelperFactory_0());
        return $this;
    }
}

\admin\tags\PermissionItemsTag::jclinit();

