<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\actions\script\condition\processors;

class BasicProfileActionScriptProcessorNode extends \java\lang\Object_ {
    public static $jci_BasicProfileActionScriptProcessorNode = false;

    public static function jclinit() {
        if (self::$jci_BasicProfileActionScriptProcessorNode) {
            return;
        }
        self::$jci_BasicProfileActionScriptProcessorNode = true;
    }

    public function initFields_BasicProfileActionScriptProcessorNode() {
        return $this;
    }
    public function jinit_BasicProfileActionScriptProcessorNode_1($node) {
        $this->jinit_Object_0();
        $this->initFields_BasicProfileActionScriptProcessorNode();
        $actionNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\input\automation\actions\script\condition\processors\GenericProfileActionScriptProcessorData::$NAME, $node->getChildNodes_0());
        return $this;
    }
    public function jinit_BasicProfileActionScriptProcessorNode_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicProfileActionScriptProcessorNode();
        return $this;
    }
    public function toXmlNode_1($document) {
        $node = $document->createElement_1(\org\allbinary\input\automation\actions\script\condition\processors\GenericProfileActionScriptProcessorData::$NAME);
        return $node;
    }
}

\org\allbinary\input\automation\actions\script\condition\processors\BasicProfileActionScriptProcessorNode::jclinit();

