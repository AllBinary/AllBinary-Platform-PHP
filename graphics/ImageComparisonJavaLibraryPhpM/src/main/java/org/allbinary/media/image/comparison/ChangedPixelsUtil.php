<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\comparison;

class ChangedPixelsUtil extends \java\lang\Object_ {
    public static $jci_ChangedPixelsUtil = false;
    public static $START_X = 0;
    public static $START_Y = 0;
    public static $OFFSET = 0;
    public static $SCAN_SIZE = 0;
    public static $CLEAR_INT_ARRAY = null;

    public static function jclinit() {
        if (self::$jci_ChangedPixelsUtil) {
            return;
        }
        self::$jci_ChangedPixelsUtil = true;
        self::$CLEAR_INT_ARRAY = \JR::newArray(\JR::i32(1800 * 1600), 0);
    }

    public function initFields_ChangedPixelsUtil() {
        return $this;
    }
    public function jinit_ChangedPixelsUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ChangedPixelsUtil();
        return $this;
    }
    public static function generateBufferedImageChacheables_1($imageComparisonInfo) {
        $bufferedImageCacheables = null;
        $originalBufferedImage = $imageComparisonInfo->getBufferedImages_0()[0];
        $bufferedImageCacheables = \JR::newArray(2, null);
        $bufferedImageInfo = \org\allbinary\media\image\cache\BufferedImageInfoFactory::getInstance_3($imageComparisonInfo->imageWidth, $imageComparisonInfo->imageHeight, $originalBufferedImage->getType_0());
        $poolInterface = \org\allbinary\media\image\cache\BufferedImagePoolSingleton::getInstance_0();
        $index = 0;
        for (; ($index < \count($bufferedImageCacheables)); $index = \JR::i32($index + 1)) {
            $bufferedImageCacheable = $poolInterface->remove_1($bufferedImageInfo);
            $bufferedImageCacheables[$index] = $bufferedImageCacheable;
            $bufferedImageCacheables[$index]->getBufferedImage_0()->setRGB_7(self::$START_X, self::$START_Y, $bufferedImageInfo->getWidth_0(), $bufferedImageInfo->getHeight_0(), self::$CLEAR_INT_ARRAY, self::$OFFSET, self::$SCAN_SIZE);
        }
        $vector = $imageComparisonInfo->getNonMatchingPixelVector_0();
        $size = $vector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $pixelDelta = $vector->get_1($index);
            if (($pixelDelta->getColorDelta_0() === null)) {
                \java\lang\System::$out->print_1('ColorDelta');
                \java\lang\System::exit_1(0);
            }
            $bufferedImageCacheables[0]->getBufferedImage_0()->setRGB_3($pixelDelta->getPoint_0()->getX_0(), $pixelDelta->getPoint_0()->getY_0(), $pixelDelta->getColorDelta_0()->getRgb1_0());
            $bufferedImageCacheables[1]->getBufferedImage_0()->setRGB_3($pixelDelta->getPoint_0()->getX_0(), $pixelDelta->getPoint_0()->getY_0(), $pixelDelta->getColorDelta_0()->getRgb2_0());
        }
        return $bufferedImageCacheables;
    }
}

\org\allbinary\media\image\comparison\ChangedPixelsUtil::jclinit();

