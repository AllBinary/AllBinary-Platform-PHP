<?php
// Generated Code Do Not Modify
namespace org\allbinary\physics\movement;

class NoMovementFactory extends \java\lang\Object_ {
    public $movement = null;
    public static $jci_NoMovementFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_NoMovementFactory) {
            return;
        }
        self::$jci_NoMovementFactory = true;
        self::$instance = (new \org\allbinary\physics\movement\NoMovementFactory())->jinit_NoMovementFactory_0();
    }

    public function initFields_NoMovementFactory() {
        $this->movement = (new \org\allbinary\physics\movement\Movement())->jinit_Movement_0();
        return $this;
    }

    public function jinit_NoMovementFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_NoMovementFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getMovmentInstance_0() {
        return $this->movement;
    }
}

\org\allbinary\physics\movement\NoMovementFactory::jclinit();

