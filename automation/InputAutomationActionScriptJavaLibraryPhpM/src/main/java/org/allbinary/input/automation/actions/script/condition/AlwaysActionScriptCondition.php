<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\actions\script\condition;

class AlwaysActionScriptCondition extends \org\allbinary\input\automation\actions\script\condition\BasicProfileActionScriptCondition implements \org\allbinary\input\automation\actions\script\condition\AlwaysActionScriptConditionInterface {
    public $logUtil = null;
    public $alwaysActionScriptConditionJPanel = null;
    public $isOn = false;
    public static $jci_AlwaysActionScriptCondition = false;
    public static $NAME = 'Always On/Off';

    public static function jclinit() {
        if (self::$jci_AlwaysActionScriptCondition) {
            return;
        }
        self::$jci_AlwaysActionScriptCondition = true;
    }

    public function initFields_AlwaysActionScriptCondition() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_AlwaysActionScriptCondition_1($node) {
        $this->jinit_BasicProfileActionScriptCondition_2(self::$NAME, $node);
        $this->initFields_AlwaysActionScriptCondition();
        $actionNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\input\automation\actions\script\condition\AlwaysActionScriptConditionData::$NAME, $node->getChildNodes_0());
        if (($actionNode !== null)) {
            $nodeList = $actionNode->getChildNodes_0();
            $index = 0;
            for (; ($index < $nodeList->getLength_0()); $index = \JR::i32($index + 1)) {
                $childNode = $nodeList->item_1($index);
                if ((\JV::compareTo_1($childNode->getNodeName_0(), \org\allbinary\input\automation\actions\script\condition\AlwaysActionScriptConditionData::$IS_ON) == 0)) {
                    $booleanString = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($childNode);
                    $this->setIsOn_1(\JN::booleanValue_0(\JR::box('Boolean', $booleanString)));
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Action Script Condition Unknown Node'));
                }
            }
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Action Script Condition Node Null'));
        }
        $this->init_0();
        return $this;
    }
    public function jinit_AlwaysActionScriptCondition_0() {
        $this->jinit_BasicProfileActionScriptCondition_1(self::$NAME);
        $this->initFields_AlwaysActionScriptCondition();
        $this->init_0();
        return $this;
    }
    public function init_0() {
        $this->alwaysActionScriptConditionJPanel = (new \org\allbinary\input\automation\actions\script\condition\AlwaysActionScriptConditionJPanel())->jinit_AlwaysActionScriptConditionJPanel_1($this);
    }
    public function isIsOn_0() {
        return $this->isOn;
    }
    public function setIsOn_1($isOn) {
        $this->isOn = $isOn;
    }
    public function showDialog_0() {
        $this->alwaysActionScriptConditionJPanel->getAlwaysActionJDialog_0()->setVisible_1(true);
    }
    public function toHashMap_0() {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $hashMap->put_2(\org\allbinary\input\automation\actions\script\condition\AlwaysActionScriptConditionData::$IS_ON, \java\lang\Boolean::toString_1($this->isIsOn_0()));
        $this->logUtil->putF_3(('HashMap: ' . \JR::s($hashMap->toString_0())), $this, 'toHashMap()');
        return $hashMap;
    }
    public function toXmlNode_1($document) {
        $node = parent::toXmlNode_1($document);
        $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNodeWithValueNodes_3($document, \org\allbinary\input\automation\actions\script\condition\AlwaysActionScriptConditionData::$NAME, $this->toHashMap_0()));
        return $node;
    }
    public function shouldProcess_1($frame) {
        if ($this->isIsOn_0()) {
            return parent::shouldProcess_1($frame);
        }
        return false;
    }
    public function log_0() {
        $this->logUtil->putF_3(('Is On: ' . \JR::bstr($this->isIsOn_0())), $this, 'log');
    }
}

\org\allbinary\input\automation\actions\script\condition\AlwaysActionScriptCondition::jclinit();

