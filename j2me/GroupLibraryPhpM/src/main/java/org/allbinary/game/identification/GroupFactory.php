<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\identification;

class GroupFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $NULL_GROUP_ARRAY = null;
    public $list = null;
    public $index = 0;
    public static $jci_GroupFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GroupFactory) {
            return;
        }
        self::$jci_GroupFactory = true;
        self::$instance = (new \org\allbinary\game\identification\GroupFactory())->jinit_GroupFactory_0();
    }

    public function initFields_GroupFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->NULL_GROUP_ARRAY = \JR::newArray(0, null);
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->index = 0;
        return $this;
    }

    public function jinit_GroupFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_GroupFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getNextGroup_0() {
        $group = $this->list->objectArray[$this->index];
        $this->index = \JR::i32($this->index + 1);
        return $group;
    }
    public function getNextGroupByName_1($name) {
        $group = $this->getNextGroup_0();
        $group->setName_1($name);
        return $group;
    }
    public function init_2($groups, $nameArray) {
        $stringMaker = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $TEAM = 'Team ';
        $this->list->clear_0();
        $this->index = 0;
        $size = $this->list->size_0();
        $name = null;
        while (($size < $groups)) {
            $name = $stringUtil->EMPTY_STRING;
            if (($size < \count($nameArray))) {
                $name = $nameArray[$size];
            } else {
                $stringMaker->delete_2(0, $stringMaker->length_0());
                $name = $stringMaker->append_1($TEAM)->appendint_1($size)->toString_0();
            }
            $this->list->add_1((new \org\allbinary\game\identification\Group())->jinit_Group_2($name, \JR::i16((\JR::i32($size + 3)))));
            $size = \JR::i32($size + 1);
        }
    }
}

\org\allbinary\game\identification\GroupFactory::jclinit();

