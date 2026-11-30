<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\actions\script\condition\processors\input;

class BasicProfileActionScriptInput extends \org\allbinary\input\automation\actions\script\condition\processors\BasicProfileActionScriptProcessor implements \org\allbinary\input\automation\actions\script\condition\processors\input\ProfileActionScriptInputInterface {
    public $logUtil = null;
    public $inputRobotInterface = null;
    public $time = 0;
    public static $jci_BasicProfileActionScriptInput = false;

    public static function jclinit() {
        if (self::$jci_BasicProfileActionScriptInput) {
            return;
        }
        self::$jci_BasicProfileActionScriptInput = true;
    }

    public function initFields_BasicProfileActionScriptInput() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_BasicProfileActionScriptInput_2($label, $node) {
        $this->jinit_BasicProfileActionScriptProcessor_2($label, $node);
        $this->initFields_BasicProfileActionScriptInput();
        $this->logUtil->putF_3((\JR::s($this->commonStrings->START) . \JR::s($label)), $this, $this->commonStrings->CONSTRUCTOR);
        $actionNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\input\automation\actions\script\condition\processors\input\GenericProfileActionScriptInputData::$TYPE, $node->getChildNodes_0());
        $inputTypeString = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($actionNode);
        $timeNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNodeNoThrow_2(\org\allbinary\input\automation\actions\script\condition\processors\input\GenericProfileActionScriptInputData::$DELAY, $node->getChildNodes_0());
        if (($timeNode !== null)) {
            $delayString = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($timeNode);
            $this->setTime_1(\JV::intValue_0(\java\lang\Integer::valueOf_1($delayString)));
        } else {
            $this->setTime_1(0);
        }
        $this->setInputRobotInterface_1(\org\allbinary\input\automation\robot\InputRobotFactory::getInstance_0()->get_1($inputTypeString));
        return $this;
    }
    public function jinit_BasicProfileActionScriptInput_1($label) {
        $this->jinit_BasicProfileActionScriptProcessor_1($label);
        $this->initFields_BasicProfileActionScriptInput();
        $this->logUtil->putF_3((\JR::s($this->commonStrings->START) . \JR::s($label)), $this, $this->commonStrings->CONSTRUCTOR);
        $inputRobotFactory = \org\allbinary\input\automation\robot\InputRobotFactory::getInstance_0();
        $hashtable = $inputRobotFactory->get_0();
        $set = $hashtable->keySet_0();
        $iterator = $set->iterator_0();
        $this->setInputRobotInterface_1($inputRobotFactory->get_1($iterator->next_0()));
        $this->setTime_1(0);
        return $this;
    }
    public function getTime_0() {
        return $this->time;
    }
    public function setTime_1($time) {
        $this->time = $time;
    }
    public function BasicProfileActionScriptInput_toHashMap_0() {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $hashMap->put_2(\org\allbinary\input\automation\actions\script\condition\processors\input\GenericProfileActionScriptInputData::$TYPE, $this->getInputRobotInterface_0()->getName_0());
        $hashMap->put_2(\org\allbinary\input\automation\actions\script\condition\processors\input\GenericProfileActionScriptInputData::$DELAY, \java\lang\Integer::toString_1($this->getTime_0()));
        $this->logUtil->putF_3(('HashMap: ' . \JR::s($hashMap->toString_0())), $this, 'toHashMap()');
        return $hashMap;
    }
    public function toXmlNode_1($document) {
        $node = \org\allbinary\data\tree\dom\ModDomHelper::createNodeWithValueNodes_3($document, \org\allbinary\input\automation\actions\script\condition\processors\input\GenericProfileActionScriptInputData::$NAME, $this->BasicProfileActionScriptInput_toHashMap_0());
        return $node;
    }
    public function setInputRobotInterface_1($inputRobotInterface) {
        $this->inputRobotInterface = $inputRobotInterface;
    }
    public function getInputRobotInterface_0() {
        return $this->inputRobotInterface;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(parent::toString_0());
        $stringBuffer->append_1(' Input Type: ');
        if (($this->getInputRobotInterface_0() !== null)) {
            $stringBuffer->append_1($this->getInputRobotInterface_0()->getName_0());
        } else {
            $stringBuffer->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->NULL_STRING);
        }
        $stringBuffer->append_1(' Time: ');
        $stringBuffer->appendlong_1($this->getTime_0());
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\input\automation\actions\script\condition\processors\input\BasicProfileActionScriptInput::jclinit();

