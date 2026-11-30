<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\pickup;

class PickedUpLayerTypeFactory extends \java\lang\Object_ {
    public $NONE = null;
    public $BEAM = null;
    public $MINE = null;
    public $PROJECTILE = null;
    public $ENHANCEMENT = null;
    public $MORPH = null;
    public $PART = null;
    public $HEAL = null;
    public $LIFE = null;
    public $POINTS = null;
    public static $jci_PickedUpLayerTypeFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PickedUpLayerTypeFactory) {
            return;
        }
        self::$jci_PickedUpLayerTypeFactory = true;
        self::$instance = (new \org\allbinary\game\layer\pickup\PickedUpLayerTypeFactory())->jinit_PickedUpLayerTypeFactory_0();
    }

    public function initFields_PickedUpLayerTypeFactory() {
        $this->NONE = (new \org\allbinary\game\layer\pickup\PickedUpLayerType())->jinit_PickedUpLayerType_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->NULL_STRING);
        $this->BEAM = (new \org\allbinary\game\layer\pickup\PickedUpLayerType())->jinit_PickedUpLayerType_1('BEAM');
        $this->MINE = (new \org\allbinary\game\layer\pickup\PickedUpLayerType())->jinit_PickedUpLayerType_1('MINE');
        $this->PROJECTILE = (new \org\allbinary\game\layer\pickup\PickedUpLayerType())->jinit_PickedUpLayerType_1('PROJECTILE');
        $this->ENHANCEMENT = (new \org\allbinary\game\layer\pickup\PickedUpLayerType())->jinit_PickedUpLayerType_1('Enhancement');
        $this->MORPH = (new \org\allbinary\game\layer\pickup\PickedUpLayerType())->jinit_PickedUpLayerType_1('Morph');
        $this->PART = (new \org\allbinary\game\layer\pickup\PickedUpLayerType())->jinit_PickedUpLayerType_1('Part');
        $this->HEAL = (new \org\allbinary\game\layer\pickup\PickedUpLayerType())->jinit_PickedUpLayerType_1('Heal');
        $this->LIFE = (new \org\allbinary\game\layer\pickup\PickedUpLayerType())->jinit_PickedUpLayerType_1('Life');
        $this->POINTS = (new \org\allbinary\game\layer\pickup\PickedUpLayerType())->jinit_PickedUpLayerType_1('Points');
        return $this;
    }

    public function jinit_PickedUpLayerTypeFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PickedUpLayerTypeFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\game\layer\pickup\PickedUpLayerTypeFactory::jclinit();

