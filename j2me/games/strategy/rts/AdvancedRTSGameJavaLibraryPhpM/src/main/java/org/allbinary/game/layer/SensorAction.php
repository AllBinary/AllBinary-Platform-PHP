<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class SensorAction extends \java\lang\Object_ {
    public $name = null;
    public static $jci_SensorAction = false;

    public static function jclinit() {
        if (self::$jci_SensorAction) {
            return;
        }
        self::$jci_SensorAction = true;
    }

    public function initFields_SensorAction() {
        return $this;
    }
    public function jinit_SensorAction_1($name) {
        $this->jinit_Object_0();
        $this->initFields_SensorAction();
        $this->name = $name;
        return $this;
    }
}

\org\allbinary\game\layer\SensorAction::jclinit();

