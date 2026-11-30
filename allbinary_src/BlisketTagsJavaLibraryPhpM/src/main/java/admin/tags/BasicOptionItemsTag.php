<?php
// Generated Code Do Not Modify
namespace admin\tags;

class BasicOptionItemsTag extends \admin\tags\TableTag {
    public $propertiesHashMap = null;
    public static $jci_BasicOptionItemsTag = false;

    public static function jclinit() {
        if (self::$jci_BasicOptionItemsTag) {
            return;
        }
        self::$jci_BasicOptionItemsTag = true;
    }

    public function initFields_BasicOptionItemsTag() {
        return $this;
    }
    public function jinit_BasicOptionItemsTag_0() {
        $this->jinit_TableTag_0();
        $this->initFields_BasicOptionItemsTag();
        $this->setTagHelperFactory_1((new \admin\taghelpers\BasicOptionItemsHelperFactory())->jinit_BasicOptionItemsHelperFactory_0());
        $this->setTagRequestHelperFactory_1((new \admin\taghelpers\BasicOptionItemsRequestHelperFactory())->jinit_BasicOptionItemsRequestHelperFactory_0());
        return $this;
    }
}

\admin\tags\BasicOptionItemsTag::jclinit();

