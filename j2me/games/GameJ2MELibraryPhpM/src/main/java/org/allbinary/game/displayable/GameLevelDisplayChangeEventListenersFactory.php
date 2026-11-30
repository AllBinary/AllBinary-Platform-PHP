<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable;

class GameLevelDisplayChangeEventListenersFactory extends \java\lang\Object_ {
    public $list = null;
    public static $jci_GameLevelDisplayChangeEventListenersFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameLevelDisplayChangeEventListenersFactory) {
            return;
        }
        self::$jci_GameLevelDisplayChangeEventListenersFactory = true;
        self::$instance = (new \org\allbinary\game\displayable\GameLevelDisplayChangeEventListenersFactory())->jinit_GameLevelDisplayChangeEventListenersFactory_0();
    }

    public function initFields_GameLevelDisplayChangeEventListenersFactory() {
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }

    public function jinit_GameLevelDisplayChangeEventListenersFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_GameLevelDisplayChangeEventListenersFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function add_1($displayChangeEventListener) {
        $this->list->add_1($displayChangeEventListener);
        \org\allbinary\graphics\displayable\event\DisplayChangeEventHandler::getInstance_0()->addListenerInterface_1($displayChangeEventListener);
    }
    public function clear_0() {
        $displayChangeEventHandler = \org\allbinary\graphics\displayable\event\DisplayChangeEventHandler::getInstance_0();
        $displayChangeEventListener = null;
        $index = $this->list->size_0();
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $displayChangeEventListener = $this->list->objectArray[$index];
            $displayChangeEventHandler->removeListener_1($displayChangeEventListener);
        }
        $this->list->clear_0();
    }
}

\org\allbinary\game\displayable\GameLevelDisplayChangeEventListenersFactory::jclinit();

