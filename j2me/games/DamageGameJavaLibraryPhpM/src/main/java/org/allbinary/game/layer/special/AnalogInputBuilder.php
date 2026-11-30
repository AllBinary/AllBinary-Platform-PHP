<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class AnalogInputBuilder extends \java\lang\Object_ {
    public static $jci_AnalogInputBuilder = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AnalogInputBuilder) {
            return;
        }
        self::$jci_AnalogInputBuilder = true;
        self::$instance = (new \org\allbinary\game\layer\special\AnalogInputBuilder())->jinit_AnalogInputBuilder_0();
    }

    public function initFields_AnalogInputBuilder() {
        return $this;
    }

    public function jinit_AnalogInputBuilder_0() {
        $this->jinit_Object_0();
        $this->initFields_AnalogInputBuilder();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function disable_2($inputProcessorArray, $collidableDestroyableDamageableLayer) {
        $inputProcessorArray[\javax\microedition\lcdui\Canvas::$UP] = (new \org\allbinary\game\layer\special\SpecialUpGameInputProcessor())->jinit_SpecialUpGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $inputProcessorArray[\javax\microedition\lcdui\Canvas::$DOWN] = (new \org\allbinary\game\layer\special\SpecialDownGameInputProcessor())->jinit_SpecialDownGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $inputProcessorArray[\javax\microedition\lcdui\Canvas::$RIGHT] = (new \org\allbinary\game\layer\special\SpecialRightGameInputProcessor())->jinit_SpecialRightGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $inputProcessorArray[\javax\microedition\lcdui\Canvas::$LEFT] = (new \org\allbinary\game\layer\special\SpecialLeftGameInputProcessor())->jinit_SpecialLeftGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $inputProcessorArray[\javax\microedition\lcdui\Canvas::$KEY_NUM0] = (new \org\allbinary\game\layer\special\Special1GameInputProcessor())->jinit_Special1GameInputProcessor_1($collidableDestroyableDamageableLayer);
        $inputProcessorArray[\javax\microedition\lcdui\Canvas::$KEY_NUM5] = (new \org\allbinary\game\layer\special\Special3GameInputProcessor())->jinit_Special3GameInputProcessor_1($collidableDestroyableDamageableLayer);
    }
    public function enable_2($inputProcessorArray, $collidableDestroyableDamageableLayer) {
        $inputProcessorArray[\javax\microedition\lcdui\Canvas::$UP] = (new \org\allbinary\game\layer\special\SpecialAnalogUpGameInputProcessor())->jinit_SpecialAnalogUpGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $inputProcessorArray[\javax\microedition\lcdui\Canvas::$DOWN] = (new \org\allbinary\game\layer\special\SpecialAnalogDownGameInputProcessor())->jinit_SpecialAnalogDownGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $inputProcessorArray[\javax\microedition\lcdui\Canvas::$RIGHT] = (new \org\allbinary\game\layer\special\SpecialAnalogRightGameInputProcessor())->jinit_SpecialAnalogRightGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $inputProcessorArray[\javax\microedition\lcdui\Canvas::$LEFT] = (new \org\allbinary\game\layer\special\SpecialAnalogLeftGameInputProcessor())->jinit_SpecialAnalogLeftGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $inputProcessorArray[\javax\microedition\lcdui\Canvas::$KEY_NUM0] = (new \org\allbinary\game\layer\special\SpecialAnalogLeftTriggerGameInputProcessor())->jinit_SpecialAnalogLeftTriggerGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $inputProcessorArray[\javax\microedition\lcdui\Canvas::$KEY_NUM5] = (new \org\allbinary\game\layer\special\SpecialAnalogRightTriggerGameInputProcessor())->jinit_SpecialAnalogRightTriggerGameInputProcessor_1($collidableDestroyableDamageableLayer);
    }
}

\org\allbinary\game\layer\special\AnalogInputBuilder::jclinit();

