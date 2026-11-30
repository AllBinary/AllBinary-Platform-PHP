<?php
// Generated Code Do Not Modify
namespace tags\transform\info;

class TransformInfoTableTag extends \admin\tags\TableTag {
    public static $jci_TransformInfoTableTag = false;

    public static function jclinit() {
        if (self::$jci_TransformInfoTableTag) {
            return;
        }
        self::$jci_TransformInfoTableTag = true;
    }

    public function initFields_TransformInfoTableTag() {
        return $this;
    }
    public function jinit_TransformInfoTableTag_0() {
        $this->jinit_TableTag_0();
        $this->initFields_TransformInfoTableTag();
        $this->setTagHelperFactory_1((new \taghelpers\transform\info\TransformInfoHelperFactory())->jinit_TransformInfoHelperFactory_0());
        return $this;
    }
}

\tags\transform\info\TransformInfoTableTag::jclinit();

