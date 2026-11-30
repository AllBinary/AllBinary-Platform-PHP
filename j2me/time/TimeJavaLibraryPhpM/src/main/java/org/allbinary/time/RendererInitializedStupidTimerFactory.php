<?php
// Generated Code Do Not Modify
namespace org\allbinary\time;

class RendererInitializedStupidTimerFactory extends \java\lang\Object_ {
    public static $jci_RendererInitializedStupidTimerFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_RendererInitializedStupidTimerFactory) {
            return;
        }
        self::$jci_RendererInitializedStupidTimerFactory = true;
        self::$instance = (new \org\allbinary\time\StupidTimer())->jinit_StupidTimer_0();
    }

    public function initFields_RendererInitializedStupidTimerFactory() {
        return $this;
    }

    public function jinit_RendererInitializedStupidTimerFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_RendererInitializedStupidTimerFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\time\RendererInitializedStupidTimerFactory::jclinit();

