<?php
// Generated Code Do Not Modify
namespace admin\tags;

class AdminConfigurationTag extends \admin\tags\TableTag {
    public static $jci_AdminConfigurationTag = false;

    public static function jclinit() {
        if (self::$jci_AdminConfigurationTag) {
            return;
        }
        self::$jci_AdminConfigurationTag = true;
    }

    public function initFields_AdminConfigurationTag() {
        return $this;
    }
    public function jinit_AdminConfigurationTag_0() {
        $this->jinit_TableTag_0();
        $this->initFields_AdminConfigurationTag();
        $this->setTagHelperFactory_1((new \admin\taghelpers\AdminConfigurationHelperFactory())->jinit_AdminConfigurationHelperFactory_0());
        $this->setTagRequestHelperFactory_1((new \admin\taghelpers\AdminConfigurationRequestHelperFactory())->jinit_AdminConfigurationRequestHelperFactory_0());
        return $this;
    }
}

\admin\tags\AdminConfigurationTag::jclinit();

