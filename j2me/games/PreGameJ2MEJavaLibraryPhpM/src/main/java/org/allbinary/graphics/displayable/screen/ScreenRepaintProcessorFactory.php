<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\displayable\screen;

class ScreenRepaintProcessorFactory extends \java\lang\Object_ {
    public static $jci_ScreenRepaintProcessorFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ScreenRepaintProcessorFactory) {
            return;
        }
        self::$jci_ScreenRepaintProcessorFactory = true;
        self::$instance = (new \org\allbinary\graphics\displayable\screen\ScreenRepaintProcessorFactory())->jinit_ScreenRepaintProcessorFactory_0();
    }

    public function initFields_ScreenRepaintProcessorFactory() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ScreenRepaintProcessorFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ScreenRepaintProcessorFactory();
        return $this;
    }
    public function create_1($displayable) {
        if ((!\org\allbinary\J2MEUtil::isJ2ME_0())) {
            return (new \org\allbinary\graphics\displayable\screen\ScreenRepaintProcessor())->jinit_ScreenRepaintProcessor_1($displayable);
        } else {
            return \org\allbinary\canvas\Processor::getInstance_0();
        }
    }
}

\org\allbinary\graphics\displayable\screen\ScreenRepaintProcessorFactory::jclinit();

