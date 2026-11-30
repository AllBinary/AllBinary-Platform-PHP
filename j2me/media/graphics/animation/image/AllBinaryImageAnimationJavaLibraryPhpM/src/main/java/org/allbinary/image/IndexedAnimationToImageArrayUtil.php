<?php
// Generated Code Do Not Modify
namespace org\allbinary\image;

class IndexedAnimationToImageArrayUtil extends \java\lang\Object_ {
    public static $jci_IndexedAnimationToImageArrayUtil = false;

    public static function jclinit() {
        if (self::$jci_IndexedAnimationToImageArrayUtil) {
            return;
        }
        self::$jci_IndexedAnimationToImageArrayUtil = true;
    }

    public function initFields_IndexedAnimationToImageArrayUtil() {
        return $this;
    }

    public function jinit_IndexedAnimationToImageArrayUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_IndexedAnimationToImageArrayUtil();
        return $this;
    }
    public static function getInstance_3($width, $height, $sequentialAnimationInterface) {
        $size = $sequentialAnimationInterface->getAnimationSize_0();
        $imageArray = \JR::newArray($size, null);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $sequentialAnimationInterface->setFrame_1($index);
            $imageArray[$index] = \org\allbinary\image\AnimationFrameToImageUtil::getInstance_0()->getInstanceWH_3($width, $height, $sequentialAnimationInterface);
        }
        return $imageArray;
    }
}

\org\allbinary\image\IndexedAnimationToImageArrayUtil::jclinit();

