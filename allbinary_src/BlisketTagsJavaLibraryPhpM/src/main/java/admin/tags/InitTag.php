<?php
// Generated Code Do Not Modify
namespace admin\tags;

class InitTag extends \admin\tags\TableTag {
    public static $jci_InitTag = false;

    public static function jclinit() {
        if (self::$jci_InitTag) {
            return;
        }
        self::$jci_InitTag = true;
    }

    public function initFields_InitTag() {
        return $this;
    }
    public function jinit_InitTag_0() {
        $this->jinit_TableTag_0();
        $this->initFields_InitTag();
        $this->setTagHelperFactory_1((new \admin\taghelpers\InitHelperFactory())->jinit_InitHelperFactory_0());
        $this->setTagRequestHelperFactory_1((new \admin\taghelpers\InitHelperFactory())->jinit_InitHelperFactory_0());
        return $this;
    }
}

\admin\tags\InitTag::jclinit();

