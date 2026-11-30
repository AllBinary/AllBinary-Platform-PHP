<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class InputProcessorFactory extends \java\lang\Object_ {
    public $inputProcessor = null;
    public static $jci_InputProcessorFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_InputProcessorFactory) {
            return;
        }
        self::$jci_InputProcessorFactory = true;
        self::$instance = (new \org\allbinary\game\input\InputProcessorFactory())->jinit_InputProcessorFactory_0();
    }

    public function initFields_InputProcessorFactory() {
        $this->inputProcessor = (new \org\allbinary\game\input\InputProcessor())->jinit_InputProcessor_0();
        return $this;
    }

    public function jinit_InputProcessorFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_InputProcessorFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getInputProcessor_0() {
        return $this->inputProcessor;
    }
}

\org\allbinary\game\input\InputProcessorFactory::jclinit();

