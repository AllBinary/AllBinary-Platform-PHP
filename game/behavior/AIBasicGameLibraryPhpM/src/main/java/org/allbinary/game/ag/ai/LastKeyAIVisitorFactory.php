<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class LastKeyAIVisitorFactory extends \java\lang\Object_ {
    public static $jci_LastKeyAIVisitorFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LastKeyAIVisitorFactory) {
            return;
        }
        self::$jci_LastKeyAIVisitorFactory = true;
        self::$instance = (new \org\allbinary\game\ag\ai\LastKeyAIVisitor())->jinit_LastKeyAIVisitor_0();
    }

    public function initFields_LastKeyAIVisitorFactory() {
        return $this;
    }

    public function jinit_LastKeyAIVisitorFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_LastKeyAIVisitorFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\game\ag\ai\LastKeyAIVisitorFactory::jclinit();

