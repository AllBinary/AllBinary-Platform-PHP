<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\combat\destroy\event;

class DestroyEventFactory extends \java\lang\Object_ implements \org\allbinary\logic\util\event\AllBinaryEventObjectFactoryInterface {
    public $combatGameCanvas = null;
    public static $jci_DestroyEventFactory = false;

    public static function jclinit() {
        if (self::$jci_DestroyEventFactory) {
            return;
        }
        self::$jci_DestroyEventFactory = true;
    }

    public function initFields_DestroyEventFactory() {
        return $this;
    }
    public function jinit_DestroyEventFactory_1($combatGameCanvas) {
        $this->jinit_Object_0();
        $this->initFields_DestroyEventFactory();
        $this->combatGameCanvas = $combatGameCanvas;
        return $this;
    }
    public function getInstance_0() {
        return (new \org\allbinary\game\combat\destroy\event\DestroyedEvent())->jinit_DestroyedEvent_1($this->combatGameCanvas);
    }
}

\org\allbinary\game\combat\destroy\event\DestroyEventFactory::jclinit();

