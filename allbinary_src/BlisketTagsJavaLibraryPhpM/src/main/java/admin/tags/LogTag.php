<?php
// Generated Code Do Not Modify
namespace admin\tags;

class LogTag extends \admin\tags\TableTag {
    public static $jci_LogTag = false;

    public static function jclinit() {
        if (self::$jci_LogTag) {
            return;
        }
        self::$jci_LogTag = true;
    }

    public function initFields_LogTag() {
        return $this;
    }
    public function jinit_LogTag_0() {
        $this->jinit_TableTag_0();
        $this->initFields_LogTag();
        $this->setTagHelperFactory_1((new \admin\taghelpers\LogHelperFactory())->jinit_LogHelperFactory_0());
        $this->setTagRequestHelperFactory_1((new \admin\taghelpers\LogHelperFactory())->jinit_LogHelperFactory_0());
        return $this;
    }
}

\admin\tags\LogTag::jclinit();

