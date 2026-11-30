<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\actions\script\condition\processors;

class BasicProfileActionScriptProcessor extends \org\allbinary\input\automation\actions\script\ProfileActionScriptItem implements \org\allbinary\input\automation\actions\script\condition\processors\ProfileActionScriptProcessorInterface {
    public static $jci_BasicProfileActionScriptProcessor = false;

    public static function jclinit() {
        if (self::$jci_BasicProfileActionScriptProcessor) {
            return;
        }
        self::$jci_BasicProfileActionScriptProcessor = true;
    }

    public function initFields_BasicProfileActionScriptProcessor() {
        return $this;
    }
    public function jinit_BasicProfileActionScriptProcessor_2($label, $node) {
        $this->jinit_ProfileActionScriptItem_2($label, $node);
        $this->initFields_BasicProfileActionScriptProcessor();
        return $this;
    }
    public function jinit_BasicProfileActionScriptProcessor_1($label) {
        $this->jinit_ProfileActionScriptItem_1($label);
        $this->initFields_BasicProfileActionScriptProcessor();
        return $this;
    }
    public function actionPerformed_1($actionEvent) {
        parent::actionPerformed_1($actionEvent);
        if ((\JV::compareTo_1($actionEvent->getActionCommand_0(), \org\allbinary\input\automation\actions\script\ProfileActionScriptItem::$DELETE) == 0)) {
            if (($this->getParent_0() instanceof \org\allbinary\input\automation\actions\script\condition\ProfileActionScriptConditionInterface)) {
                $profileActionScriptConditionInterface = $this->getParent_0();
                $profileActionScriptConditionInterface->removeProcessor_1($this);
                \org\allbinary\input\automation\actions\script\JTreeInterfaceFactory::getInstance_0()->getJTreeInterface_0()->updateJTree_0();
            }
        }
    }
    public function toXmlNode_1($document) {
        $node = $document->createElement_1(\org\allbinary\input\automation\actions\script\condition\processors\GenericProfileActionScriptProcessorData::$NAME);
        return $node;
    }
}

\org\allbinary\input\automation\actions\script\condition\processors\BasicProfileActionScriptProcessor::jclinit();

