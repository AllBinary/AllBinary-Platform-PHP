<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\actions\script\condition\processors\output;

class ImageActionScriptOutput extends \org\allbinary\input\automation\module\actions\script\condition\processors\output\BasicProfileActionScriptOutput implements \org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutputInterface {
    public $logUtil = null;
    public $saved = false;
    public $display = false;
    public $imageTypes = null;
    public $actionScriptOutputJPanel = null;
    public static $jci_ImageActionScriptOutput = false;
    public static $NAME = 'Captures';

    public static function jclinit() {
        if (self::$jci_ImageActionScriptOutput) {
            return;
        }
        self::$jci_ImageActionScriptOutput = true;
    }

    public function initFields_ImageActionScriptOutput() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->saved = false;
        $this->display = false;
        return $this;
    }
    public function jinit_ImageActionScriptOutput_1($node) {
        $this->jinit_BasicProfileActionScriptOutput_2(self::$NAME, $node);
        $this->initFields_ImageActionScriptOutput();
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        $actionNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutputData::$NAME, $node->getChildNodes_0());
        if (($actionNode !== null)) {
            $nodeList = $actionNode->getChildNodes_0();
            $index = 0;
            for (; ($index < $nodeList->getLength_0()); $index = \JR::i32($index + 1)) {
                $childNode = $nodeList->item_1($index);
                if ((\JV::compareTo_1($childNode->getNodeName_0(), \org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutputData::$SAVE) == 0)) {
                    $booleanString = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($childNode);
                    $this->setSaved_1(\JN::booleanValue_0(\JR::box('Boolean', $booleanString)));
                } else if ((\JV::compareTo_1($childNode->getNodeName_0(), \org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutputData::$DISPLAY) == 0)) {
                    $booleanString = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($childNode);
                    $this->setSaved_1(\JN::booleanValue_0(\JR::box('Boolean', $booleanString)));
                } else if ((\JV::compareTo_1($childNode->getNodeName_0(), \org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutputData::$TYPES) == 0)) {
                    $this->setImageTypes_1((new \org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageTypes())->jinit_ImageTypes_1($childNode));
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Action Script Output Unknown Node'));
                }
            }
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Action Script Output Node Null'));
        }
        $this->setAllowsChildren_1(false);
        $this->actionScriptOutputJPanel = (new \org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutputJPanel())->jinit_ImageActionScriptOutputJPanel_1($this);
        return $this;
    }
    public function jinit_ImageActionScriptOutput_0() {
        $this->jinit_BasicProfileActionScriptOutput_1(self::$NAME);
        $this->initFields_ImageActionScriptOutput();
        $this->setImageTypes_1((new \org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageTypes())->jinit_ImageTypes_0());
        $this->setAllowsChildren_1(false);
        $this->actionScriptOutputJPanel = (new \org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutputJPanel())->jinit_ImageActionScriptOutputJPanel_1($this);
        return $this;
    }
    public function getActionScriptOutputJPanel_0() {
        return $this->actionScriptOutputJPanel;
    }
    public function toHashMap_0() {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $hashMap->put_2(\org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutputData::$DISPLAY, \java\lang\Boolean::toString_1($this->isDisplay_0()));
        $hashMap->put_2(\org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutputData::$SAVE, \java\lang\Boolean::toString_1($this->isSaved_0()));
        $this->logUtil->putF_3(('HashMap: ' . \JR::s($hashMap->toString_0())), $this, 'toHashMap()');
        return $hashMap;
    }
    public function toXmlNode_1($document) {
        $node = parent::toXmlNode_1($document);
        $newNode = \org\allbinary\data\tree\dom\ModDomHelper::createNodeWithValueNodes_3($document, \org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutputData::$NAME, $this->toHashMap_0());
        $newNode->appendChild_1($this->getImageTypes_0()->toXmlNode_1($document));
        $node->appendChild_1($newNode);
        return $node;
    }
    public function process_1($frame) {
        \org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutputProcessor::process_2($this, $frame);
    }
    public function showDialog_0() {
        $this->actionScriptOutputJPanel->getCapturedImageActionJDialog_0()->setVisible_1(true);
    }
    public function isSaved_0() {
        return $this->saved;
    }
    public function setSaved_1($saved) {
        $this->saved = $saved;
    }
    public function isDisplay_0() {
        return $this->display;
    }
    public function setDisplay_1($display) {
        $this->display = $display;
    }
    public function future_toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(' Is Save: ');
        $stringBuffer->appendboolean_1($this->isSaved_0());
        $stringBuffer->append_1(' Is Display: ');
        $stringBuffer->appendboolean_1($this->isDisplay_0());
        $stringBuffer->append_1(' ');
        $stringBuffer->append_1($this->getImageTypes_0()->toString_0());
        return $stringBuffer->toString_0();
    }
    public function log_0() {
        $this->logUtil->putF_3($this->future_toString_0(), $this, 'log');
    }
    public function getImageTypes_0() {
        return $this->imageTypes;
    }
    public function setImageTypes_1($imageTypes) {
        $this->imageTypes = $imageTypes;
    }
}

\org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutput::jclinit();

