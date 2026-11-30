<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\comparison;

class ImageComparator extends \java\lang\Object_ {
    public $imageComparatorConstraintsInterface = null;
    public static $jci_ImageComparator = false;

    public static function jclinit() {
        if (self::$jci_ImageComparator) {
            return;
        }
        self::$jci_ImageComparator = true;
    }

    public function initFields_ImageComparator() {
        return $this;
    }
    public function jinit_ImageComparator_1($imageComparatorConstraintsInterface) {
        $this->jinit_Object_0();
        $this->initFields_ImageComparator();
        $this->imageComparatorConstraintsInterface = $imageComparatorConstraintsInterface;
        return $this;
    }
    public function process_2($imageComparisonInfo, $point) {
        $isCollsionWithAvoidRectangles = $this->imageComparatorConstraintsInterface->isCollisionWithAvoidRectangles_1($point);
        if ((!$isCollsionWithAvoidRectangles)) {
            $rgb1 = $imageComparisonInfo->getBufferedImages_0()[0]->getRGB_2($point->getX_0(), $point->getY_0());
            $rgb2 = $imageComparisonInfo->getBufferedImages_0()[1]->getRGB_2($point->getX_0(), $point->getY_0());
            $automaticCacheInterface = \org\allbinary\graphics\color\ColorCacheFactory::getInstance_0();
            $colorInteger = \java\lang\Integer::valueOf_1($rgb1);
            $colorCacheable = $automaticCacheInterface->get_1($colorInteger);
            $color = $colorCacheable->getColor_0();
            $colorInteger2 = \java\lang\Integer::valueOf_1($rgb2);
            $colorCacheable2 = $automaticCacheInterface->get_1($colorInteger);
            $color2 = $colorCacheable->getColor_0();
            if (($this->imageComparatorConstraintsInterface->isColorAllowed_3(0, $point, $color) || $this->imageComparatorConstraintsInterface->isColorAllowed_3(1, $point, $color2))) {
                if ((\java\lang\Math::abs_1(\JR::i32($rgb1 - $rgb2)) <= $imageComparisonInfo->getTolerance_0())) {
                    $imageComparisonInfo->pixelsThatMatch = \JR::i32($imageComparisonInfo->pixelsThatMatch + 1);
                } else {
                    $imageComparisonInfo->add_1(\org\allbinary\media\image\comparison\pixel\PixelDeltaFactory::getInstance_4($point->getX_0(), $point->getY_0(), $rgb1, $rgb2));
                }
            }
        } else {
            $imageComparisonInfo->pixelsIgnored = \JR::i32($imageComparisonInfo->pixelsIgnored + 1);
        }
    }
    public function compare_5($bufferedImage1, $bufferedImage2, $frameOne, $frameTwo, $tolerance) {
        return $this->compare_6($bufferedImage1, $bufferedImage2, $frameOne, $frameTwo, $tolerance, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
    }
    public function compare_6($bufferedImage1, $bufferedImage2, $frameOne, $frameTwo, $tolerance, $name) {
        if ((($bufferedImage1 === null) || ($bufferedImage2 === null))) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Input images must not be null.'));
        }
        $imageComparisonInfo = (new \org\allbinary\media\image\comparison\ImageComparisonResult())->jinit_ImageComparisonResult_6($name, $bufferedImage1, $bufferedImage2, $frameOne, $frameTwo, $tolerance);
        $indexY = 0;
        for (; ($indexY < $imageComparisonInfo->imageHeight); $indexY = \JR::i32($indexY + 1)) {
            $indexX = 0;
            for (; ($indexX < $imageComparisonInfo->imageWidth); $indexX = \JR::i32($indexX + 1)) {
                $this->process_2($imageComparisonInfo, \org\allbinary\graphics\PointFactory::getInstance_0()->createXY_2($indexX, $indexY));
                if (($imageComparisonInfo->getNonMatchingPixelVector_0()->size_0() > $this->imageComparatorConstraintsInterface->getMaxNonMatchingPixelDeltas_0())) {
                    break;
                }
            }
        }
        return $imageComparisonInfo;
    }
}

\org\allbinary\media\image\comparison\ImageComparator::jclinit();

