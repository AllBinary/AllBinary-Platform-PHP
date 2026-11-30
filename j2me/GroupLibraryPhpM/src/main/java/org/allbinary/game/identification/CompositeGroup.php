<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\identification;

class CompositeGroup extends \java\lang\Object_ {
    public $logUtil = null;
    public $groupInterface = null;
    public $list = null;
    public static $jci_CompositeGroup = false;

    public static function jclinit() {
        if (self::$jci_CompositeGroup) {
            return;
        }
        self::$jci_CompositeGroup = true;
    }

    public function initFields_CompositeGroup() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_CompositeGroup_1($groupInterface) {
        $this->jinit_Object_0();
        $this->initFields_CompositeGroup();
        $this->groupInterface = $groupInterface;
        return $this;
    }
    public function clear_0() {
        $this->list->clear_0();
    }
    public function add_1($groupInterface) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $groupCommonFactory = \org\allbinary\game\identification\GroupCommonFactory::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($groupCommonFactory->ADDING_LABEL);
        $stringBuffer->append_1($groupInterface->toString_0());
        $stringBuffer->append_1($groupCommonFactory->TO_LABEL);
        $stringBuffer->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($this->groupInterface));
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $commonStrings->ADD);
        $this->list->add_1($groupInterface);
    }
    public function isInGroup_1($groupInterface) {
        if ($this->list->contains_1($groupInterface)) {
            return true;
        } else {
            return false;
        }
    }
    public function getGroup_0() {
        return $this->groupInterface;
    }
}

\org\allbinary\game\identification\CompositeGroup::jclinit();

