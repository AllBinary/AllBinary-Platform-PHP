<?php
// Generated Code Do Not Modify
namespace admin\tags;

class WorkFlowTag extends \admin\tags\TableTag {
    public static $jci_WorkFlowTag = false;

    public static function jclinit() {
        if (self::$jci_WorkFlowTag) {
            return;
        }
        self::$jci_WorkFlowTag = true;
    }

    public function initFields_WorkFlowTag() {
        return $this;
    }
    public function jinit_WorkFlowTag_0() {
        $this->jinit_TableTag_0();
        $this->initFields_WorkFlowTag();
        $this->setTagHelperFactory_1((new \admin\taghelpers\WorkFlowHelperFactory())->jinit_WorkFlowHelperFactory_0());
        $this->setTagRequestHelperFactory_1((new \admin\taghelpers\WorkFlowHelperFactory())->jinit_WorkFlowHelperFactory_0());
        return $this;
    }
}

\admin\tags\WorkFlowTag::jclinit();

