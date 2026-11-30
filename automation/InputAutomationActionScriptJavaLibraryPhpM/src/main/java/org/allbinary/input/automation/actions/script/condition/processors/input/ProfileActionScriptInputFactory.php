<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\actions\script\condition\processors\input;

class ProfileActionScriptInputFactory extends \java\lang\Object_ {
    public static $jci_ProfileActionScriptInputFactory = false;

    public static function jclinit() {
        if (self::$jci_ProfileActionScriptInputFactory) {
            return;
        }
        self::$jci_ProfileActionScriptInputFactory = true;
    }

    public function initFields_ProfileActionScriptInputFactory() {
        return $this;
    }
    public function jinit_ProfileActionScriptInputFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ProfileActionScriptInputFactory();
        return $this;
    }
    public static function getInstance_1($node) {
        $profileActionScriptInputInterface = null;
        if ((\org\allbinary\data\tree\dom\DomSearchHelper::getNodeNoThrow_2(\org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputData::$NAME, $node->getChildNodes_0()) !== null)) {
            $profileActionScriptInputInterface = (new \org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInput())->jinit_KeyboardActionScriptInput_1($node);
        } else if ((\org\allbinary\data\tree\dom\DomSearchHelper::getNodeNoThrow_2(\org\allbinary\input\automation\actions\script\condition\processors\input\MouseActionScriptInputData::$NAME, $node->getChildNodes_0()) !== null)) {
            $profileActionScriptInputInterface = (new \org\allbinary\input\automation\actions\script\condition\processors\input\MouseActionScriptInput())->jinit_MouseActionScriptInput_1($node);
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Such ActionScript Input'));
        }
        return $profileActionScriptInputInterface;
    }
}

\org\allbinary\input\automation\actions\script\condition\processors\input\ProfileActionScriptInputFactory::jclinit();

