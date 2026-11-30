<?php
// Generated Code Do Not Modify
namespace org\allbinary\midlet;

class MidletExitProcessorFactory extends \java\lang\Object_ {
    public static $jci_MidletExitProcessorFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_MidletExitProcessorFactory) {
            return;
        }
        self::$jci_MidletExitProcessorFactory = true;
        self::$instance = (new \org\allbinary\midlet\MidletExitProcessorFactory())->jinit_MidletExitProcessorFactory_0();
    }

    public function initFields_MidletExitProcessorFactory() {
        return $this;
    }

    public function jinit_MidletExitProcessorFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_MidletExitProcessorFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getExitInstance_1($midlet) {
        if ((\org\allbinary\AppletUtil::isAppletLoader_1($midlet) || \org\allbinary\J2MEUtil::isJ2ME_0())) {
            return \org\allbinary\canvas\Processor::getInstance_0();
        } else {
            return (new \org\allbinary\midlet\MidletExitProcessor())->jinit_MidletExitProcessor_1($midlet);
        }
    }
}

\org\allbinary\midlet\MidletExitProcessorFactory::jclinit();

