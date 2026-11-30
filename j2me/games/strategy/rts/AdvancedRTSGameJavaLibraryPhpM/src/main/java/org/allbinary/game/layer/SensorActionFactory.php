<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class SensorActionFactory extends \java\lang\Object_ {
    public $ATTACK = null;
    public $EVADE = null;
    public static $jci_SensorActionFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_SensorActionFactory) {
            return;
        }
        self::$jci_SensorActionFactory = true;
        self::$instance = (new \org\allbinary\game\layer\SensorActionFactory())->jinit_SensorActionFactory_0();
    }

    public function initFields_SensorActionFactory() {
        $this->ATTACK = (new \org\allbinary\game\layer\SensorAction())->jinit_SensorAction_1('Attack');
        $this->EVADE = (new \org\allbinary\game\layer\SensorAction())->jinit_SensorAction_1('Evade');
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_SensorActionFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_SensorActionFactory();
        return $this;
    }
}

\org\allbinary\game\layer\SensorActionFactory::jclinit();

