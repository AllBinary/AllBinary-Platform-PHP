<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\actions\script\condition\processors\input;

class KeyboardActionScriptInput extends \org\allbinary\input\automation\actions\script\condition\processors\input\BasicProfileActionScriptInput implements \org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputInterface {
    public $logUtil = null;
    public $keyArray = null;
    public $keyboardActionScriptInputJPanel = null;
    public $press = false;
    public $release = false;
    public $delayBetweenKeys = 0;
    public static $jci_KeyboardActionScriptInput = false;
    public static $NAME = 'Keyboard';

    public static function jclinit() {
        if (self::$jci_KeyboardActionScriptInput) {
            return;
        }
        self::$jci_KeyboardActionScriptInput = true;
    }

    public function initFields_KeyboardActionScriptInput() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->keyArray = \JR::arr([\org\allbinary\input\KeySingletonFactory::getInstance_1(\java\awt\event\KeyEvent::$VK_0)]);
        return $this;
    }
    public function jinit_KeyboardActionScriptInput_1($node) {
        $this->jinit_BasicProfileActionScriptInput_2(self::$NAME, $node);
        $this->initFields_KeyboardActionScriptInput();
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        $actionNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputData::$NAME, $node->getChildNodes_0());
        if (($actionNode !== null)) {
            $nodeList = $actionNode->getChildNodes_0();
            $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $index = 0;
            for (; ($index < $nodeList->getLength_0()); $index = \JR::i32($index + 1)) {
                $childNode = $nodeList->item_1($index);
                if (\JV::startsWith_1($childNode->getNodeName_0(), \org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputData::$KEY)) {
                    $keyString = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($childNode);
                    $vector->add_1(\java\lang\Integer::valueOf_1($keyString));
                } else if ((\JV::compareTo_1($childNode->getNodeName_0(), \org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputData::$DELAY_BETWEEN_KEYS) == 0)) {
                    $time = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($childNode);
                    $this->setDelayBetweenKeys_1(\JV::intValue_0(\java\lang\Integer::valueOf_1($time)));
                } else if ((\JV::compareTo_1($childNode->getNodeName_0(), \org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputData::$PRESS) == 0)) {
                    $value = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($childNode);
                    $this->setPress_1(\java\lang\Boolean::valueOf_1($value));
                } else if ((\JV::compareTo_1($childNode->getNodeName_0(), \org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputData::$RELEASE) == 0)) {
                    $value = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($childNode);
                    $this->setRelease_1(\java\lang\Boolean::valueOf_1($value));
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Action Script Input Unknown Node'));
                }
            }
            $this->setKeyArray_1($vector->toArrayType_1(\JR::newArray($vector->size_0(), null)));
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Action Script Input Node Null'));
        }
        $this->setAllowsChildren_1(false);
        if (((!$this->isPress_0()) && (!$this->isRelease_0()))) {
            $this->setNormal_0();
        }
        $this->keyboardActionScriptInputJPanel = (new \org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputJPanel())->jinit_KeyboardActionScriptInputJPanel_1($this);
        return $this;
    }
    public function jinit_KeyboardActionScriptInput_0() {
        $this->jinit_BasicProfileActionScriptInput_1(self::$NAME);
        $this->initFields_KeyboardActionScriptInput();
        if (((!$this->isPress_0()) && (!$this->isRelease_0()))) {
            $this->setNormal_0();
        }
        $this->setAllowsChildren_1(false);
        $this->setTime_1(120);
        $this->keyboardActionScriptInputJPanel = (new \org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputJPanel())->jinit_KeyboardActionScriptInputJPanel_1($this);
        return $this;
    }
    public function getDelayBetweenKeys_0() {
        return $this->delayBetweenKeys;
    }
    public function setDelayBetweenKeys_1($delayBetweenKeys) {
        $this->delayBetweenKeys = $delayBetweenKeys;
    }
    public function isPress_0() {
        return $this->press;
    }
    public function setPress_1($press) {
        $this->press = $press;
    }
    public function isRelease_0() {
        return $this->release;
    }
    public function setRelease_1($release) {
        $this->release = $release;
    }
    public function isNormal_0() {
        return ($this->isRelease_0() && $this->isPress_0());
    }
    public function setNormal_0() {
        $this->setPress_1(true);
        $this->setRelease_1(true);
    }
    public function getKeyArray_0() {
        return $this->keyArray;
    }
    public function setKeyArray_1($keyArray) {
        if (($keyArray !== null)) {
            $this->logUtil->putF_3((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->START) . (\count($keyArray))), $this, 'setKeyArray');
        }
        $this->keyArray = $keyArray;
    }
    public function showDialog_0() {
        $this->keyboardActionScriptInputJPanel->getKeyActionJDialog_0()->setVisible_1(true);
    }
    public function getText_0() {
        return $this->getText_1($this->getKeyArray_0());
    }
    public function setText_1($text) {
        $this->logUtil->putF_3((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->START) . \JR::s($text)), $this, 'setText');
        $integerArray = $this->integerArrayValue_1($text);
        $this->setKeyArray_1($integerArray);
    }
    public static function getText_1($integerArray) {
        $index = 0;
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        while (($index < \count($integerArray))) {
            $nextInteger = $integerArray[$index];
            if (\org\allbinary\input\KeyUtil::isNormallyDisplayed_1($nextInteger)) {
                $stringBuffer->append_1(\java\awt\event\KeyEvent::getKeyText_1($nextInteger));
            } else {
                $stringBuffer->append_1((('&#' . \JR::str($nextInteger)) . ';'));
            }
            $index = \JR::i32($index + 1);
        }
        return $stringBuffer->toString_0();
    }
    public function integerArrayValue_1($text) {
        $this->logUtil->putF_3((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->START) . \JR::s($text)), $this, 'integerArrayValue');
        $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $index = 0;
        while (($index < \JS::length_0($text))) {
            $aChar = \JS::charAt_1($text, $index);
            if (($aChar == 38)) {
                if ((\JS::charAt_1($text, \JR::i32($index + 1)) == 35)) {
                    $endIndex = \JS::indexOf_2($text, 59, \JR::i32($index + 1));
                    if (($endIndex != -1)) {
                        $nextCharString = \JS::substring_2($text, \JR::i32($index + 2), $endIndex);
                        $this->logUtil->putF_3(((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->NEXT) . ' Char String: ') . \JR::s($nextCharString)), $this, 'integerArrayValue');
                        $vector->add_1(\java\lang\Integer::valueOf_1(\JS::substring_2($nextCharString, $index, \JS::length_0($nextCharString))));
                        $index = \JR::i32(\JR::i32($index + \JS::length_0($nextCharString)) + 3);
                        continue;
                    }
                }
            }
            $vector->add_1(\org\allbinary\input\KeySingletonFactory::getHashtable_0()->get_1(\java\lang\String_::valueOf_1($aChar)));
            $index = \JR::i32($index + 1);
        }
        $integerArray = $vector->toArrayType_1(\JR::newArray($vector->size_0(), null));
        return $integerArray;
    }
    public function toHashMap_0() {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $index = 0;
        for (; ($index < \count($this->getKeyArray_0())); $index = \JR::i32($index + 1)) {
            $hashMap->put_2((\JR::s(\org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputData::$KEY) . ($index)), \java\lang\Integer::toString_1($this->getKeyArray_0()[$index]));
        }
        $hashMap->put_2(\org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputData::$DELAY_BETWEEN_KEYS, \java\lang\Integer::toString_1($this->getDelayBetweenKeys_0()));
        $hashMap->put_2(\org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputData::$PRESS, \java\lang\Boolean::toString_1($this->isPress_0()));
        $hashMap->put_2(\org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputData::$RELEASE, \java\lang\Boolean::toString_1($this->isRelease_0()));
        $this->logUtil->putF_3(('HashMap: ' . \JR::s($hashMap->toString_0())), $this, 'toHashMap()');
        return $hashMap;
    }
    public function toXmlNode_1($document) {
        $node = parent::toXmlNode_1($document);
        $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNodeWithValueNodes_3($document, \org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputData::$NAME, $this->toHashMap_0()));
        return $node;
    }
    public function process_1($frame) {
        \org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardInputAutomationProcessor::process_1($this);
    }
    public function log_0() {
        $this->logUtil->putF_3($this->toString_0(), $this, 'log');
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(parent::toString_0());
        $stringBuffer->append_1(' Text: ');
        $stringBuffer->append_1($this->getText_0());
        $stringBuffer->append_1(' isPress: ');
        $stringBuffer->appendboolean_1($this->isPress_0());
        $stringBuffer->append_1(' isRelease: ');
        $stringBuffer->appendboolean_1($this->isRelease_0());
        $stringBuffer->append_1(' Between Key Delay: ');
        $stringBuffer->appendint_1($this->getDelayBetweenKeys_0());
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInput::jclinit();

