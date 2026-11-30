<?php
// Generated Code Do Not Modify
namespace org\allbinary\thread;

class BaseImageLoadingProcessor extends \java\lang\Object_ {
    public static $jci_BaseImageLoadingProcessor = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BaseImageLoadingProcessor) {
            return;
        }
        self::$jci_BaseImageLoadingProcessor = true;
        self::$instance = (new \org\allbinary\thread\BaseImageLoadingProcessor())->jinit_BaseImageLoadingProcessor_0();
    }

    public function initFields_BaseImageLoadingProcessor() {
        return $this;
    }

    public function jinit_BaseImageLoadingProcessor_0() {
        $this->jinit_Object_0();
        $this->initFields_BaseImageLoadingProcessor();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function runTask_0() {
    }
}

\org\allbinary\thread\BaseImageLoadingProcessor::jclinit();

