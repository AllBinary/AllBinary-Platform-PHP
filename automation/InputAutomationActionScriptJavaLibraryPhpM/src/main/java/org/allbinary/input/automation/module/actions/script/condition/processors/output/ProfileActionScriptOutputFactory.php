<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\actions\script\condition\processors\output;

class ProfileActionScriptOutputFactory extends \java\lang\Object_ {
    public static $jci_ProfileActionScriptOutputFactory = false;

    public static function jclinit() {
        if (self::$jci_ProfileActionScriptOutputFactory) {
            return;
        }
        self::$jci_ProfileActionScriptOutputFactory = true;
    }

    public function initFields_ProfileActionScriptOutputFactory() {
        return $this;
    }
    public function jinit_ProfileActionScriptOutputFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ProfileActionScriptOutputFactory();
        return $this;
    }
    public static function getInstance_1($node) {
        $profileActionScriptOutputInterface = null;
        if ((\org\allbinary\data\tree\dom\DomSearchHelper::getNodeNoThrow_2(\org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutputData::$NAME, $node->getChildNodes_0()) !== null)) {
            $profileActionScriptOutputInterface = (new \org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutput())->jinit_ImageActionScriptOutput_1($node);
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Such ActionScript Output'));
        }
        return $profileActionScriptOutputInterface;
    }
}

\org\allbinary\input\automation\module\actions\script\condition\processors\output\ProfileActionScriptOutputFactory::jclinit();

