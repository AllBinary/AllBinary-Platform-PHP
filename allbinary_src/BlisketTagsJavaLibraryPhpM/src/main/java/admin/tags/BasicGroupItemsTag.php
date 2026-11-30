<?php
// Generated Code Do Not Modify
namespace admin\tags;

class BasicGroupItemsTag extends \admin\tags\TableTag {
    public $propertiesHashMap = null;
    public static $jci_BasicGroupItemsTag = false;

    public static function jclinit() {
        if (self::$jci_BasicGroupItemsTag) {
            return;
        }
        self::$jci_BasicGroupItemsTag = true;
    }

    public function initFields_BasicGroupItemsTag() {
        return $this;
    }
    public function jinit_BasicGroupItemsTag_0() {
        $this->jinit_TableTag_0();
        $this->initFields_BasicGroupItemsTag();
        $this->setTagHelperFactory_1((new \admin\taghelpers\BasicGroupItemsHelperFactory())->jinit_BasicGroupItemsHelperFactory_0());
        $this->setTagRequestHelperFactory_1((new \admin\taghelpers\BasicGroupItemsRequestHelperFactory())->jinit_BasicGroupItemsRequestHelperFactory_0());
        return $this;
    }
}

\admin\tags\BasicGroupItemsTag::jclinit();

