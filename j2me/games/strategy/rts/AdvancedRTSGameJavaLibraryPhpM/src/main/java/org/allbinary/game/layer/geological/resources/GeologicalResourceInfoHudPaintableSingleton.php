<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\geological\resources;

class GeologicalResourceInfoHudPaintableSingleton extends \java\lang\Object_ {
    public static $jci_GeologicalResourceInfoHudPaintableSingleton = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GeologicalResourceInfoHudPaintableSingleton) {
            return;
        }
        self::$jci_GeologicalResourceInfoHudPaintableSingleton = true;
        self::$instance = (new \org\allbinary\game\layer\geological\resources\GeologicalResourceInfoHudPaintable())->jinit_GeologicalResourceInfoHudPaintable_0();
    }

    public function initFields_GeologicalResourceInfoHudPaintableSingleton() {
        return $this;
    }

    public function jinit_GeologicalResourceInfoHudPaintableSingleton_0() {
        $this->jinit_Object_0();
        $this->initFields_GeologicalResourceInfoHudPaintableSingleton();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\game\layer\geological\resources\GeologicalResourceInfoHudPaintableSingleton::jclinit();

