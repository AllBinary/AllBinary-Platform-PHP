<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\actions\script\condition\processors\output;

class BasicProfileActionScriptOutput extends \org\allbinary\input\automation\actions\script\condition\processors\BasicProfileActionScriptProcessor implements \org\allbinary\input\automation\module\actions\script\condition\processors\output\ProfileActionScriptOutputInterface {
    public static $jci_BasicProfileActionScriptOutput = false;

    public static function jclinit() {
        if (self::$jci_BasicProfileActionScriptOutput) {
            return;
        }
        self::$jci_BasicProfileActionScriptOutput = true;
    }

    public function initFields_BasicProfileActionScriptOutput() {
        return $this;
    }
    public function jinit_BasicProfileActionScriptOutput_2($label, $node) {
        $this->jinit_BasicProfileActionScriptProcessor_2($label, $node);
        $this->initFields_BasicProfileActionScriptOutput();
        return $this;
    }
    public function jinit_BasicProfileActionScriptOutput_1($label) {
        $this->jinit_BasicProfileActionScriptProcessor_1($label);
        $this->initFields_BasicProfileActionScriptOutput();
        return $this;
    }
    public function toXmlNode_1($document) {
        $node = $document->createElement_1(\org\allbinary\input\automation\module\actions\script\condition\processors\output\GenericProfileActionScriptOutputData::$NAME);
        return $node;
    }
}

\org\allbinary\input\automation\module\actions\script\condition\processors\output\BasicProfileActionScriptOutput::jclinit();

