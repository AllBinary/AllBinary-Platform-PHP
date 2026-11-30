<?php
// Generated Code Do Not Modify
namespace admin\tags;

class XmlOptionItemsTag extends \admin\tags\TableTag {
    public static $jci_XmlOptionItemsTag = false;

    public static function jclinit() {
        if (self::$jci_XmlOptionItemsTag) {
            return;
        }
        self::$jci_XmlOptionItemsTag = true;
    }

    public function initFields_XmlOptionItemsTag() {
        return $this;
    }
    public function jinit_XmlOptionItemsTag_0() {
        $this->jinit_TableTag_0();
        $this->initFields_XmlOptionItemsTag();
        $this->setTagHelperFactory_1((new \admin\taghelpers\XmlOptionItemsHelperFactory())->jinit_XmlOptionItemsHelperFactory_0());
        $this->setTagRequestHelperFactory_1((new \admin\taghelpers\XmlOptionItemsRequestHelperFactory())->jinit_XmlOptionItemsRequestHelperFactory_0());
        return $this;
    }
}

\admin\tags\XmlOptionItemsTag::jclinit();

