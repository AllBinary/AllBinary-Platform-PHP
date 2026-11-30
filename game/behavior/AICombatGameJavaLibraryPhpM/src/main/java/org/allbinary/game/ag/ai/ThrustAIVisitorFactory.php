<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class ThrustAIVisitorFactory extends \java\lang\Object_ {
    public static $jci_ThrustAIVisitorFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ThrustAIVisitorFactory) {
            return;
        }
        self::$jci_ThrustAIVisitorFactory = true;
        self::$instance = (new \org\allbinary\game\ag\ai\ThrustAIVisitor())->jinit_ThrustAIVisitor_0();
    }

    public function initFields_ThrustAIVisitorFactory() {
        return $this;
    }

    public function jinit_ThrustAIVisitorFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ThrustAIVisitorFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\game\ag\ai\ThrustAIVisitorFactory::jclinit();

