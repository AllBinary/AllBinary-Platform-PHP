<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class DiveAndDirectionalTrackingAICompositeVisitorFactory extends \java\lang\Object_ {
    public static $jci_DiveAndDirectionalTrackingAICompositeVisitorFactory = false;

    public static function jclinit() {
        if (self::$jci_DiveAndDirectionalTrackingAICompositeVisitorFactory) {
            return;
        }
        self::$jci_DiveAndDirectionalTrackingAICompositeVisitorFactory = true;
    }

    public function initFields_DiveAndDirectionalTrackingAICompositeVisitorFactory() {
        return $this;
    }

    public function jinit_DiveAndDirectionalTrackingAICompositeVisitorFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_DiveAndDirectionalTrackingAICompositeVisitorFactory();
        return $this;
    }
    public function getInstance_1($diveBombAI) {
        return \org\allbinary\logic\util\visitor\Visitor::getInstance_0();
    }
}

\org\allbinary\game\ag\ai\DiveAndDirectionalTrackingAICompositeVisitorFactory::jclinit();

