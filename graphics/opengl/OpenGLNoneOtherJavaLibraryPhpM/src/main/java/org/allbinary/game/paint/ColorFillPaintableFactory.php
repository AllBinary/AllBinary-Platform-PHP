<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\paint;

class ColorFillPaintableFactory extends \java\lang\Object_ {
    public static $jci_ColorFillPaintableFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ColorFillPaintableFactory) {
            return;
        }
        self::$jci_ColorFillPaintableFactory = true;
        self::$instance = (new \org\allbinary\game\paint\ColorFillPaintableFactory())->jinit_ColorFillPaintableFactory_0();
    }

    public function initFields_ColorFillPaintableFactory() {
        return $this;
    }

    public function jinit_ColorFillPaintableFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ColorFillPaintableFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getInstance_2($basicColor, $forThreedCanvas) {
        $operatingSystem = \org\allbinary\logic\system\os\OperatingSystemFactory::getInstance_0()->getOperatingSystemInstance_0();
        if ($operatingSystem->isOverScan_0()) {
            return (new \org\allbinary\game\paint\OverScanColorFillPaintable())->jinit_OverScanColorFillPaintable_1($basicColor);
        } else {
            return (new \org\allbinary\game\paint\ColorFillPaintable())->jinit_ColorFillPaintable_1($basicColor);
        }
    }
}

\org\allbinary\game\paint\ColorFillPaintableFactory::jclinit();

