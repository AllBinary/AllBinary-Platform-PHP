<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\actions\script\condition;

class TimeIntervalActionScriptCondition extends \org\allbinary\input\automation\actions\script\condition\BasicProfileActionScriptCondition implements \org\allbinary\input\automation\actions\script\condition\TimeIntervalActionScriptConditionInterface {
    public $logUtil = null;
    public $timeIntervalActionScriptConditionJPanel = null;
    public $timeHelper = null;
    public static $jci_TimeIntervalActionScriptCondition = false;
    public static $NAME = 'Time Interval';

    public static function jclinit() {
        if (self::$jci_TimeIntervalActionScriptCondition) {
            return;
        }
        self::$jci_TimeIntervalActionScriptCondition = true;
    }

    public function initFields_TimeIntervalActionScriptCondition() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_TimeIntervalActionScriptCondition_1($node) {
        $this->jinit_BasicProfileActionScriptCondition_2(self::$NAME, $node);
        $this->initFields_TimeIntervalActionScriptCondition();
        $actionNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\input\automation\actions\script\condition\TimeIntervalActionScriptConditionData::$NAME, $node->getChildNodes_0());
        if (($actionNode !== null)) {
            $nodeList = $actionNode->getChildNodes_0();
            $index = 0;
            for (; ($index < $nodeList->getLength_0()); $index = \JR::i32($index + 1)) {
                $childNode = $nodeList->item_1($index);
                if ((\JV::compareTo_1($childNode->getNodeName_0(), \org\allbinary\input\automation\actions\script\condition\TimeIntervalActionScriptConditionData::$TIME) == 0)) {
                    $interval = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($childNode);
                    $this->setTimeDelayHelper_1((new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(\java\lang\Integer::valueOf_1($interval)));
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Time Interval Action Script Condition Unknown Node'));
                }
            }
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Time Interval Action Script Condition Node Null'));
        }
        $this->init_0();
        return $this;
    }
    public function jinit_TimeIntervalActionScriptCondition_0() {
        $this->jinit_BasicProfileActionScriptCondition_1(self::$NAME);
        $this->initFields_TimeIntervalActionScriptCondition();
        $this->setTimeDelayHelper_1((new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(0));
        $this->init_0();
        return $this;
    }
    public function init_0() {
        $this->timeIntervalActionScriptConditionJPanel = (new \org\allbinary\input\automation\actions\script\condition\TimeIntervalActionScriptConditionJPanel())->jinit_TimeIntervalActionScriptConditionJPanel_1($this);
    }
    public function showDialog_0() {
        $this->timeIntervalActionScriptConditionJPanel->getTimeIntervalActionJDialog_0()->setVisible_1(true);
    }
    public function toHashMap_0() {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $hashMap->put_2(\org\allbinary\input\automation\actions\script\condition\TimeIntervalActionScriptConditionData::$TIME, \java\lang\Integer::toString_1($this->timeHelper->delay));
        $this->logUtil->putF_3(('HashMap: ' . \JR::s($hashMap->toString_0())), $this, 'toHashMap()');
        return $hashMap;
    }
    public function toXmlNode_1($document) {
        $node = parent::toXmlNode_1($document);
        $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNodeWithValueNodes_3($document, \org\allbinary\input\automation\actions\script\condition\TimeIntervalActionScriptConditionData::$NAME, $this->toHashMap_0()));
        return $node;
    }
    public function log_0() {
        $this->logUtil->putF_3(('Time Interval: ' . ($this->timeHelper->delay)), $this, 'log');
    }
    public function getTimeDelayHelper_0() {
        return $this->timeHelper;
    }
    public function setTimeDelayHelper_1($timeHelper) {
        $this->timeHelper = $timeHelper;
    }
    public function shouldProcess_1($frame) {
        $timeHelper = $this->getTimeDelayHelper_0();
        if ($timeHelper->isTimeTNT_0()) {
            $timeHelper->setStartTimeTNT_0();
            return parent::shouldProcess_1($frame);
        }
        return false;
    }
}

\org\allbinary\input\automation\actions\script\condition\TimeIntervalActionScriptCondition::jclinit();

