<?php
// Generated Code Do Not Modify
namespace org\allbinary\media;

class DisplaysUtil extends \java\lang\Object_ {
    public static $jci_DisplaysUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_DisplaysUtil) {
            return;
        }
        self::$jci_DisplaysUtil = true;
        self::$instance = (new \org\allbinary\media\DisplaysUtil())->jinit_DisplaysUtil_0();
    }

    public function initFields_DisplaysUtil() {
        return $this;
    }

    public function jinit_DisplaysUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_DisplaysUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getPrimaryScreenSize_0() {
        $dimension = \java\awt\Toolkit::getDefaultToolkit_0()->getScreenSize_0();
        return (new \org\allbinary\graphics\Rectangle())->jinit_Rectangle_3(\org\allbinary\graphics\PointFactory::getInstance_0()->ZERO_ZERO, $dimension->width, $dimension->height);
    }
    public function getScreenSizesAsRectangleArray_0() {
        $graphicsEnvironment = \java\awt\GraphicsEnvironment::getLocalGraphicsEnvironment_0();
        $graphicsDeviceArray = $graphicsEnvironment->getScreenDevices_0();
        $graphicsDevice = null;
        $displayMode = null;
        $rectangle = null;
        $size = \count($graphicsDeviceArray);
        $rectangleArray = \JR::newArray($size, null);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $graphicsDevice = $graphicsDeviceArray[$index];
            $displayMode = $graphicsDevice->getDisplayMode_0();
            $rectangle = (new \org\allbinary\graphics\Rectangle())->jinit_Rectangle_3(\org\allbinary\graphics\PointFactory::getInstance_0()->ZERO_ZERO, $displayMode->getWidth_0(), $displayMode->getHeight_0());
            $rectangleArray[$index] = $rectangle;
        }
        return $rectangleArray;
    }
}

\org\allbinary\media\DisplaysUtil::jclinit();

