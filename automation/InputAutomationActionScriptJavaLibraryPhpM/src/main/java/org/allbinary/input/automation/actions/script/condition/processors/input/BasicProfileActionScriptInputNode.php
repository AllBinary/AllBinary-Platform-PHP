<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\actions\script\condition\processors\input;

class BasicProfileActionScriptInputNode extends \java\lang\Object_ {
    public static $jci_BasicProfileActionScriptInputNode = false;

    public static function jclinit() {
        if (self::$jci_BasicProfileActionScriptInputNode) {
            return;
        }
        self::$jci_BasicProfileActionScriptInputNode = true;
    }

    public function initFields_BasicProfileActionScriptInputNode() {
        return $this;
    }
    public function jinit_BasicProfileActionScriptInputNode_1($node) {
        $this->jinit_Object_0();
        $this->initFields_BasicProfileActionScriptInputNode();
        $actionNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\input\automation\actions\script\condition\processors\input\GenericProfileActionScriptInputData::$NAME, $node->getChildNodes_0());
        return $this;
    }
    public function jinit_BasicProfileActionScriptInputNode_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicProfileActionScriptInputNode();
        return $this;
    }
    public function toXmlNode_1($document) {
        $node = $document->createElement_1(\org\allbinary\input\automation\actions\script\condition\processors\input\GenericProfileActionScriptInputData::$NAME);
        return $node;
    }
}

\org\allbinary\input\automation\actions\script\condition\processors\input\BasicProfileActionScriptInputNode::jclinit();

