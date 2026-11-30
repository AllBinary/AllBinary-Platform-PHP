<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\vector;

class LineAnimationFactory extends \java\lang\Object_ implements \org\allbinary\animation\AnimationInterfaceFactoryInterface {
    public $basicColor = null;
    public static $jci_LineAnimationFactory = false;

    public static function jclinit() {
        if (self::$jci_LineAnimationFactory) {
            return;
        }
        self::$jci_LineAnimationFactory = true;
    }

    public function initFields_LineAnimationFactory() {
        return $this;
    }
    public function jinit_LineAnimationFactory_1($basicColor) {
        $this->jinit_Object_0();
        $this->initFields_LineAnimationFactory();
        $this->basicColor = $basicColor;
        return $this;
    }
    public function getInstance_1($instanceId) {
        return (new \org\allbinary\animation\vector\LineAnimation())->jinit_LineAnimation_1($this->basicColor);
    }
    public function setInitialScale_1($scaleProperties) {
    }
}

\org\allbinary\animation\vector\LineAnimationFactory::jclinit();

