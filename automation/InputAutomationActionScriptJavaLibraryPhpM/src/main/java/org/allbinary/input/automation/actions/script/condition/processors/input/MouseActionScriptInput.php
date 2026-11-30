<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\actions\script\condition\processors\input;

class MouseActionScriptInput extends \org\allbinary\input\automation\actions\script\condition\processors\input\BasicProfileActionScriptInput implements \org\allbinary\input\automation\actions\script\condition\processors\input\MouseActionScriptInputInterface {
    public $logUtil = null;
    public $point = null;
    public $buttons = 0;
    public $mouseActionScriptInputJPanel = null;
    public static $jci_MouseActionScriptInput = false;
    public static $NAME = 'Mouse';

    public static function jclinit() {
        if (self::$jci_MouseActionScriptInput) {
            return;
        }
        self::$jci_MouseActionScriptInput = true;
    }

    public function initFields_MouseActionScriptInput() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_MouseActionScriptInput_1($node) {
        $this->jinit_BasicProfileActionScriptInput_2(self::$NAME, $node);
        $this->initFields_MouseActionScriptInput();
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        $this->point = (new \org\allbinary\input\automation\actions\script\condition\processors\input\Point())->jinit_Point_0();
        $actionNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\input\automation\actions\script\condition\processors\input\MouseActionScriptInputData::$NAME, $node->getChildNodes_0());
        if (($actionNode !== null)) {
            $nodeList = $actionNode->getChildNodes_0();
            $index = 0;
            for (; ($index < $nodeList->getLength_0()); $index = \JR::i32($index + 1)) {
                $childNode = $nodeList->item_1($index);
                if ((\JV::compareTo_1($childNode->getNodeName_0(), \org\allbinary\input\automation\actions\script\condition\processors\input\MouseActionScriptInputData::$BUTTONS) == 0)) {
                    $buttons = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($childNode);
                    $this->setButtonClicks_1(\JV::intValue_0(\java\lang\Integer::valueOf_1($buttons)));
                } else if ((\JV::compareTo_1($childNode->getNodeName_0(), \org\allbinary\input\automation\actions\script\condition\processors\input\MouseActionScriptInputData::$MOVE) == 0)) {
                    $mouseXNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\input\automation\actions\script\condition\processors\input\MouseActionScriptInputData::$MOVE_X, $childNode->getChildNodes_0());
                    $mouseXString = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($mouseXNode);
                    $mouseXInteger = \java\lang\Integer::valueOf_1($mouseXString);
                    $mouseYNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\input\automation\actions\script\condition\processors\input\MouseActionScriptInputData::$MOVE_Y, $childNode->getChildNodes_0());
                    $mouseYString = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($mouseYNode);
                    $mouseYInteger = \java\lang\Integer::valueOf_1($mouseYString);
                    $newPoint = (new \org\allbinary\input\automation\actions\script\condition\processors\input\Point())->jinit_Point_2(\JN::intValue_0($mouseXInteger), \JN::intValue_0($mouseYInteger));
                    $this->setPoint_1($newPoint);
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Action Script Input Unknown Node'));
                }
            }
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Action Script Input Node Null'));
        }
        $this->setAllowsChildren_1(false);
        $this->mouseActionScriptInputJPanel = (new \org\allbinary\input\automation\actions\script\condition\processors\input\MouseActionScriptInputJPanel())->jinit_MouseActionScriptInputJPanel_1($this);
        return $this;
    }
    public function jinit_MouseActionScriptInput_0() {
        $this->jinit_BasicProfileActionScriptInput_1(self::$NAME);
        $this->initFields_MouseActionScriptInput();
        $this->point = (new \org\allbinary\input\automation\actions\script\condition\processors\input\Point())->jinit_Point_0();
        $this->setAllowsChildren_1(false);
        $this->mouseActionScriptInputJPanel = (new \org\allbinary\input\automation\actions\script\condition\processors\input\MouseActionScriptInputJPanel())->jinit_MouseActionScriptInputJPanel_1($this);
        return $this;
    }
    public function setPoint_1($point) {
        $this->point = $point;
    }
    public function getPoint_0() {
        return $this->point;
    }
    public function getButtonClicks_0() {
        return $this->buttons;
    }
    public function setButtonClicks_1($buttons) {
        $this->buttons = $buttons;
    }
    public function showDialog_0() {
        $this->mouseActionScriptInputJPanel->getMouseActionJDialog_0()->setVisible_1(true);
    }
    public function toHashMap_0() {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $hashMap->put_2(\org\allbinary\input\automation\actions\script\condition\processors\input\MouseActionScriptInputData::$BUTTONS, \java\lang\Integer::toString_1($this->getButtonClicks_0()));
        $this->logUtil->putF_3(('HashMap: ' . \JR::s($hashMap->toString_0())), $this, 'toHashMap()');
        return $hashMap;
    }
    public function toXmlNode_1($document) {
        $node = parent::toXmlNode_1($document);
        $mouseNode = \org\allbinary\data\tree\dom\ModDomHelper::createNodeWithValueNodes_3($document, \org\allbinary\input\automation\actions\script\condition\processors\input\MouseActionScriptInputData::$NAME, $this->toHashMap_0());
        $node->appendChild_1($mouseNode);
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $hashMap->put_2(\org\allbinary\input\automation\actions\script\condition\processors\input\MouseActionScriptInputData::$MOVE_X, \java\lang\Integer::toString_1($this->getPoint_0()->x));
        $hashMap->put_2(\org\allbinary\input\automation\actions\script\condition\processors\input\MouseActionScriptInputData::$MOVE_Y, \java\lang\Integer::toString_1($this->getPoint_0()->y));
        $mouseNode->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNodeWithValueNodes_3($document, \org\allbinary\input\automation\actions\script\condition\processors\input\MouseActionScriptInputData::$MOVE, $hashMap));
        return $node;
    }
    public function process_1($frame) {
        \org\allbinary\input\automation\actions\script\condition\processors\input\MouseInputAutomationProcessor::process_1($this);
    }
    public function log_0() {
        $buttonStringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $buttonStringBuffer->append_1('1: ');
        $booleanFactory = \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0();
        if (((\JR::bitop('BINARY_AND', $this->getButtonClicks_0(), \java\awt\event\InputEvent::$BUTTON1_MASK)) != 0)) {
            $buttonStringBuffer->append_1($booleanFactory->TRUE_STRING);
        } else {
            $buttonStringBuffer->append_1($booleanFactory->FALSE_STRING);
        }
        $buttonStringBuffer->append_1(' 2: ');
        if (((\JR::bitop('BINARY_AND', $this->getButtonClicks_0(), \java\awt\event\InputEvent::$BUTTON2_MASK)) != 0)) {
            $buttonStringBuffer->append_1($booleanFactory->TRUE_STRING);
        } else {
            $buttonStringBuffer->append_1($booleanFactory->FALSE_STRING);
        }
        $buttonStringBuffer->append_1(' 3: ');
        if (((\JR::bitop('BINARY_AND', $this->getButtonClicks_0(), \java\awt\event\InputEvent::$BUTTON3_MASK)) != 0)) {
            $buttonStringBuffer->append_1($booleanFactory->TRUE_STRING);
        } else {
            $buttonStringBuffer->append_1($booleanFactory->FALSE_STRING);
        }
        $this->logUtil->putF_3(((((('Input Type: ' . \JR::s($this->getInputRobotInterface_0()->getName_0())) . ' Point: ') . \JR::str($this->getPoint_0())) . ' Buttons Clicked: ') . \JR::s($buttonStringBuffer->toString_0())), $this, 'log');
    }
}

\org\allbinary\input\automation\actions\script\condition\processors\input\MouseActionScriptInput::jclinit();

