<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\analog;

class AnalogLocationInputFactory extends \java\lang\Object_ {
    public $list = null;
    public static $jci_AnalogLocationInputFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AnalogLocationInputFactory) {
            return;
        }
        self::$jci_AnalogLocationInputFactory = true;
        self::$instance = (new \org\allbinary\game\input\analog\AnalogLocationInputFactory())->jinit_AnalogLocationInputFactory_0();
    }

    public function initFields_AnalogLocationInputFactory() {
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_AnalogLocationInputFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AnalogLocationInputFactory();
        return $this;
    }
    public function addPlayer_1($playerInputId) {
        $analogLocationInput = \org\allbinary\game\input\analog\AnalogLocationInput::$NULL_ANALOG_LOCATION_INPUT;
        if (($playerInputId < $this->list->size_0())) {
            $analogLocationInput = $this->list->get_1($playerInputId);
        }
        if ((\JR::same($analogLocationInput, \org\allbinary\game\input\analog\AnalogLocationInput::$NULL_ANALOG_LOCATION_INPUT))) {
            $analogLocationInput = (new \org\allbinary\game\input\analog\AnalogLocationInput())->jinit_AnalogLocationInput_1($playerInputId);
            $this->list->add_1($analogLocationInput);
        }
    }
    public function getInstanceForPlayer_1($playerInputId) {
        return $this->list->get_1($playerInputId);
    }
    public function getList_0() {
        return $this->list;
    }
}

\org\allbinary\game\input\analog\AnalogLocationInputFactory::jclinit();

