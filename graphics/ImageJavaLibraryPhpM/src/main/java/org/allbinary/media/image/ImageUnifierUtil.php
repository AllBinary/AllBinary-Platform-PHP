<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageUnifierUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $imageUtil = null;
    public static $jci_ImageUnifierUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ImageUnifierUtil) {
            return;
        }
        self::$jci_ImageUnifierUtil = true;
        self::$instance = (new \org\allbinary\media\image\ImageUnifierUtil())->jinit_ImageUnifierUtil_0();
    }

    public function initFields_ImageUnifierUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->imageUtil = \org\allbinary\media\image\ImageUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ImageUnifierUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageUnifierUtil();
        return $this;
    }
    public function getDefaultConfiguration_0() {
        $ge = \org\allbinary\media\image\GraphicsEnvironment::getLocalGraphicsEnvironment_0();
        $gd = $ge->getDefaultScreenDevice_0();
        return $gd->getDefaultConfiguration_0();
    }
    public function getImage_2($bufferedImageArray, $imageUnifierProperties) {
        $newBufferedImage = $this->imageUtil->create_2($imageUnifierProperties->getWidth_0(), $imageUnifierProperties->getHeight_0());
        $commonLabels = \org\allbinary\string\CommonLabels::getInstance_0();
        $this->logUtil->putF_3((((('Setting Image - ' . \JR::s($commonLabels->WIDTH_LABEL)) . \JR::str($newBufferedImage->getWidth_0())) . \JR::s($commonLabels->HEIGHT_LABEL)) . \JR::str($newBufferedImage->getHeight_0())), $this, 'getImage');
        $g = $newBufferedImage->createGraphics_0();
        $columnIndex = 0;
        $rowIndex = 0;
        $index = 0;
        for (; ($index < \count($bufferedImageArray)); $index = \JR::i32($index + 1)) {
            $x = \JR::i32(\JV::intValue_0($imageUnifierProperties->getImageUnifierCell_0()->getWidth_0()) * \JR::postInc($columnIndex, +1, 'INT'));
            $y = \JR::i32(\JV::intValue_0($imageUnifierProperties->getImageUnifierCell_0()->getHeight_0()) * $rowIndex);
            $this->logUtil->putF_3(((((('Adding Image: ' . ($index)) . ' x: ') . ($x)) . ' y: ') . ($y)), $this, 'getImage');
            $g->drawImage_6($bufferedImageArray[$index], $x, $y, \JV::intValue_0($imageUnifierProperties->getImageUnifierCell_0()->getWidth_0()), \JV::intValue_0($imageUnifierProperties->getImageUnifierCell_0()->getHeight_0()), null);
            $totalColumnsMinusOne = (\JR::i32(\JV::intValue_0($imageUnifierProperties->getColumns_0()) - 1));
            if (($columnIndex > $totalColumnsMinusOne)) {
                $rowIndex = \JR::i32($rowIndex + 1);
                $columnIndex = 0;
            }
        }
        $g->dispose_0();
        return $newBufferedImage;
    }
}

\org\allbinary\media\image\ImageUnifierUtil::jclinit();

