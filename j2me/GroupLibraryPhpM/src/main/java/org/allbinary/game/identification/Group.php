<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\identification;

class Group extends \java\lang\Object_ implements \org\allbinary\game\identification\GroupInterface {
    public $name = null;
    public $teamId = 0;
    public $string = null;
    public static $jci_Group = false;

    public static function jclinit() {
        if (self::$jci_Group) {
            return;
        }
        self::$jci_Group = true;
    }

    public function initFields_Group() {
        $this->name = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->string = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        return $this;
    }
    public function jinit_Group_2($teamName, $teamId) {
        $this->jinit_Object_0();
        $this->initFields_Group();
        $this->teamId = $teamId;
        $this->setName_1($teamName);
        return $this;
    }
    public function getGroupName_0() {
        return $this->name;
    }
    public function setName_1($name) {
        $this->name = $name;
        $groupCommonFactory = \org\allbinary\game\identification\GroupCommonFactory::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($groupCommonFactory->GROUP_NAME_LABEL);
        $stringBuffer->append_1($this->name);
        $stringBuffer->append_1($groupCommonFactory->ID_LABEL);
        $stringBuffer->appendshort_1($this->teamId);
        $this->string = $stringBuffer->toString_0();
    }
    public function getGroupId_0() {
        return $this->teamId;
    }
    public function toString_0() {
        return $this->string;
    }
}

\org\allbinary\game\identification\Group::jclinit();

